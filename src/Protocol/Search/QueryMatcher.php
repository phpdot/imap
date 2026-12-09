<?php

declare(strict_types=1);

/**
 * Evaluates IMAP SEARCH queries against message data in memory.
 *
 * @author Omar Hamdan <omar@phpdot.com>
 * @license MIT
 */

namespace PHPdot\Mail\IMAP\Protocol\Search;

use PHPdot\Mail\IMAP\DataType\DTO\SearchQuery;
use PHPdot\Mail\IMAP\DataType\Enum\SearchKey;
use PHPdot\Mail\IMAP\DataType\ValueObject\SequenceSet;
use PHPdot\Mail\IMAP\Exception\InvalidArgumentException;

/**
 * Evaluates search queries against message data in memory.
 *
 * Message data is represented as an associative array with keys:
 * - flags: list<string>
 * - internalDate: DateTimeInterface
 * - headerDate: null|DateTimeInterface
 * - size: int
 * - headers: array<string, string>
 * - bodyText: string
 * - uid: int
 * - sequenceNumber: int
 * - modseq: int (optional, CONDSTORE)
 *
 * @phpstan-type MessageData array{
 *     flags: list<string>,
 *     internalDate: \DateTimeInterface,
 *     headerDate: ?\DateTimeInterface,
 *     size: int,
 *     headers: array<string, string>,
 *     bodyText: string,
 *     uid: int,
 *     sequenceNumber: int,
 *     modseq?: int,
 * }
 */
final class QueryMatcher
{
    /**
     * @param MessageData $message
     * @param int $maxSequence Highest sequence number in the mailbox (resolves `*` in a bare sequence set)
     * @param int $maxUid Highest UID in the mailbox (resolves `*` in `UID <set>`)
     */
    public function matches(SearchQuery $query, array $message, int $maxSequence = 0, int $maxUid = 0): bool
    {
        return match ($query->key) {

            SearchKey::ALL => $this->matchesAll($query->children, $message, $maxSequence, $maxUid),

            SearchKey::ANSWERED => $this->hasFlag($message, '\\Answered'),
            SearchKey::DELETED => $this->hasFlag($message, '\\Deleted'),
            SearchKey::DRAFT => $this->hasFlag($message, '\\Draft'),
            SearchKey::FLAGGED => $this->hasFlag($message, '\\Flagged'),
            SearchKey::SEEN => $this->hasFlag($message, '\\Seen'),
            SearchKey::RECENT => $this->hasFlag($message, '\\Recent'),
            SearchKey::UNANSWERED => !$this->hasFlag($message, '\\Answered'),
            SearchKey::UNDELETED => !$this->hasFlag($message, '\\Deleted'),
            SearchKey::UNDRAFT => !$this->hasFlag($message, '\\Draft'),
            SearchKey::UNFLAGGED => !$this->hasFlag($message, '\\Flagged'),
            SearchKey::UNSEEN => !$this->hasFlag($message, '\\Seen'),
            SearchKey::NEW_ => $this->hasFlag($message, '\\Recent') && !$this->hasFlag($message, '\\Seen'),
            SearchKey::OLD => !$this->hasFlag($message, '\\Recent'),
            SearchKey::KEYWORD => $this->hasFlag($message, (string) $query->value),
            SearchKey::UNKEYWORD => !$this->hasFlag($message, (string) $query->value),

            SearchKey::BEFORE => $this->compareDate($message['internalDate'], (string) $query->value, '<'),
            SearchKey::ON => $this->compareDate($message['internalDate'], (string) $query->value, '='),
            SearchKey::SINCE => $this->compareDate($message['internalDate'], (string) $query->value, '>='),
            SearchKey::SENT_BEFORE => $this->compareHeaderDate($message, (string) $query->value, '<'),
            SearchKey::SENT_ON => $this->compareHeaderDate($message, (string) $query->value, '='),
            SearchKey::SENT_SINCE => $this->compareHeaderDate($message, (string) $query->value, '>='),

            SearchKey::LARGER => $message['size'] > (int) $query->value,
            SearchKey::SMALLER => $message['size'] < (int) $query->value,

            SearchKey::BCC => $this->headerContains($message, 'bcc', (string) $query->value),
            SearchKey::CC => $this->headerContains($message, 'cc', (string) $query->value),
            SearchKey::FROM => $this->headerContains($message, 'from', (string) $query->value),
            SearchKey::TO => $this->headerContains($message, 'to', (string) $query->value),
            SearchKey::SUBJECT => $this->headerContains($message, 'subject', (string) $query->value),
            SearchKey::BODY => str_contains(
                mb_strtolower($message['bodyText']),
                mb_strtolower((string) $query->value),
            ),
            SearchKey::TEXT => $this->textContains($message, (string) $query->value),
            SearchKey::HEADER => $this->headerContains($message, (string) $query->header, (string) $query->value),

            SearchKey::UID => $this->inSet(
                (string) $query->value,
                $message['uid'],
                max($maxUid, $message['uid']),
            ),
            SearchKey::SEQUENCE_SET => $this->inSet(
                (string) $query->value,
                $message['sequenceNumber'],
                max($maxSequence, $message['sequenceNumber']),
            ),

            SearchKey::NOT => $query->children !== []
                && !$this->matches($query->children[0], $message, $maxSequence, $maxUid),
            SearchKey::OR_ => $query->children !== [] && count($query->children) >= 2
                && ($this->matches($query->children[0], $message, $maxSequence, $maxUid)
                    || $this->matches($query->children[1], $message, $maxSequence, $maxUid)),

            SearchKey::MODSEQ => !isset($message['modseq']) || $message['modseq'] >= (int) $query->value,
        };
    }

    /**
     * @param MessageData $message
     * @param list<SearchQuery> $queries
     */
    public function matchesAll(array $queries, array $message, int $maxSequence = 0, int $maxUid = 0): bool
    {
        foreach ($queries as $query) {
            if (!$this->matches($query, $message, $maxSequence, $maxUid)) {
                return false;
            }
        }
        return true;
    }

    /**
     * @param MessageData $message
     */
    private function hasFlag(array $message, string $flag): bool
    {
        foreach ($message['flags'] as $f) {
            if (strcasecmp($f, $flag) === 0) {
                return true;
            }
        }
        return false;
    }

    private function inSet(string $set, int $number, int $max): bool
    {
        try {
            return SequenceSet::fromString($set)->contains($number, $max);
        } catch (InvalidArgumentException) {
            return false;
        }
    }

    private function compareDate(\DateTimeInterface $date, string $dateStr, string $operator): bool
    {

        $target = \DateTimeImmutable::createFromFormat('!j-M-Y', $dateStr);
        if ($target === false) {
            return false;
        }

        $dateDay = $date->format('Y-m-d');
        $targetDay = $target->format('Y-m-d');

        return match ($operator) {
            '<' => $dateDay < $targetDay,
            '=' => $dateDay === $targetDay,
            '>=' => $dateDay >= $targetDay,
            default => false,
        };
    }

    /**
     * @param MessageData $message
     */
    private function compareHeaderDate(array $message, string $dateStr, string $operator): bool
    {
        $date = $message['headerDate'] ?? $message['internalDate'];
        return $this->compareDate($date, $dateStr, $operator);
    }

    /**
     * @param MessageData $message
     */
    private function headerContains(array $message, string $headerName, string $value): bool
    {
        $headerName = mb_strtolower($headerName);
        foreach ($message['headers'] as $name => $headerValue) {
            if (mb_strtolower($name) === $headerName) {
                if ($value === '') {
                    return true;
                }
                return str_contains(mb_strtolower($headerValue), mb_strtolower($value));
            }
        }
        return false;
    }

    /**
     * @param MessageData $message
     */
    private function textContains(array $message, string $value): bool
    {
        $lower = mb_strtolower($value);

        foreach ($message['headers'] as $headerValue) {
            if (str_contains(mb_strtolower($headerValue), $lower)) {
                return true;
            }
        }

        return str_contains(mb_strtolower($message['bodyText']), $lower);
    }
}
