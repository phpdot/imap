<?php

declare(strict_types=1);

/**
 * IMAP mailbox attributes for LIST responses including SPECIAL-USE.
 *
 * @author Omar Hamdan <omar@phpdot.com>
 * @license MIT
 */

namespace PHPdot\Mail\IMAP\DataType\Enum;

enum MailboxAttribute: string
{
    case NON_EXISTENT = '\\NonExistent';
    case NOSELECT = '\\Noselect';
    case MARKED = '\\Marked';
    case UNMARKED = '\\Unmarked';

    case HAS_CHILDREN = '\\HasChildren';
    case HAS_NO_CHILDREN = '\\HasNoChildren';

    case NOINFERIORS = '\\Noinferiors';
    case SUBSCRIBED = '\\Subscribed';
    case REMOTE = '\\Remote';

    case ALL = '\\All';
    case ARCHIVE = '\\Archive';
    case DRAFTS = '\\Drafts';
    case FLAGGED = '\\Flagged';
    case JUNK = '\\Junk';
    case SENT = '\\Sent';
    case TRASH = '\\Trash';

    public static function tryFromCaseInsensitive(string $value): self|null
    {
        $lower = strtolower($value);
        foreach (self::cases() as $case) {
            if (strtolower($case->value) === $lower) {
                return $case;
            }
        }
        return null;
    }
}
