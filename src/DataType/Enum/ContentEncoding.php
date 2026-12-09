<?php

declare(strict_types=1);

/**
 * Content transfer encodings: 7BIT, 8BIT, BASE64, QUOTED-PRINTABLE.
 *
 * @author Omar Hamdan <omar@phpdot.com>
 * @license MIT
 */

namespace PHPdot\Mail\IMAP\DataType\Enum;

enum ContentEncoding: string
{
    case SEVEN_BIT = '7BIT';
    case EIGHT_BIT = '8BIT';
    case BINARY = 'BINARY';
    case BASE64 = 'BASE64';
    case QUOTED_PRINTABLE = 'QUOTED-PRINTABLE';

    public static function tryFromCaseInsensitive(string $value): self|null
    {
        return self::tryFrom(strtoupper($value));
    }
}
