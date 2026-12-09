<?php

declare(strict_types=1);

/**
 * FETCH macros: ALL, FAST, FULL — expand to predefined attribute sets.
 *
 * @author Omar Hamdan <omar@phpdot.com>
 * @license MIT
 */

namespace PHPdot\Mail\IMAP\DataType\Enum;

enum FetchMacro: string
{
    case ALL = 'ALL';
    case FAST = 'FAST';
    case FULL = 'FULL';

    /**
     * @return list<FetchAttribute>
     */
    public function expand(): array
    {
        return match ($this) {
            self::ALL => [
                FetchAttribute::FLAGS,
                FetchAttribute::INTERNAL_DATE,
                FetchAttribute::RFC822_SIZE,
                FetchAttribute::ENVELOPE,
            ],
            self::FAST => [
                FetchAttribute::FLAGS,
                FetchAttribute::INTERNAL_DATE,
                FetchAttribute::RFC822_SIZE,
            ],
            self::FULL => [
                FetchAttribute::FLAGS,
                FetchAttribute::INTERNAL_DATE,
                FetchAttribute::RFC822_SIZE,
                FetchAttribute::ENVELOPE,
                FetchAttribute::BODY,
            ],
        };
    }
}
