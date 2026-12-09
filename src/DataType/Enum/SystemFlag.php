<?php

declare(strict_types=1);

/**
 * IMAP system flags: \Answered, \Flagged, \Deleted, \Seen, \Draft.
 *
 * @author Omar Hamdan <omar@phpdot.com>
 * @license MIT
 */

namespace PHPdot\Mail\IMAP\DataType\Enum;

enum SystemFlag: string
{
    case ANSWERED = '\\Answered';
    case FLAGGED = '\\Flagged';
    case DELETED = '\\Deleted';
    case SEEN = '\\Seen';
    case DRAFT = '\\Draft';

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
