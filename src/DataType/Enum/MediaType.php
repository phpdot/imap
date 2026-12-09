<?php

declare(strict_types=1);

/**
 * MIME media types for BODYSTRUCTURE: TEXT, APPLICATION, IMAGE, etc.
 *
 * @author Omar Hamdan <omar@phpdot.com>
 * @license MIT
 */

namespace PHPdot\Mail\IMAP\DataType\Enum;

enum MediaType: string
{
    case APPLICATION = 'APPLICATION';
    case AUDIO = 'AUDIO';
    case FONT = 'FONT';
    case IMAGE = 'IMAGE';
    case MESSAGE = 'MESSAGE';
    case MODEL = 'MODEL';
    case MULTIPART = 'MULTIPART';
    case TEXT = 'TEXT';
    case VIDEO = 'VIDEO';

    public static function tryFromCaseInsensitive(string $value): self|null
    {
        return self::tryFrom(strtoupper($value));
    }
}
