<?php

declare(strict_types=1);

/**
 * FETCH BODY section text specifiers: HEADER, TEXT, MIME.
 *
 * @author Omar Hamdan <omar@phpdot.com>
 * @license MIT
 */

namespace PHPdot\Mail\IMAP\DataType\Enum;

enum SectionText: string
{
    case HEADER = 'HEADER';
    case HEADER_FIELDS = 'HEADER.FIELDS';
    case HEADER_FIELDS_NOT = 'HEADER.FIELDS.NOT';
    case TEXT = 'TEXT';
    case MIME = 'MIME';
}
