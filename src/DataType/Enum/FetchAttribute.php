<?php

declare(strict_types=1);

/**
 * FETCH command data items: ENVELOPE, FLAGS, BODY, BODYSTRUCTURE, UID, etc.
 *
 * @author Omar Hamdan <omar@phpdot.com>
 * @license MIT
 */

namespace PHPdot\Mail\IMAP\DataType\Enum;

enum FetchAttribute: string
{
    case ENVELOPE = 'ENVELOPE';
    case FLAGS = 'FLAGS';
    case INTERNAL_DATE = 'INTERNALDATE';
    case RFC822_SIZE = 'RFC822.SIZE';
    case BODY = 'BODY';
    case BODY_STRUCTURE = 'BODYSTRUCTURE';
    case UID = 'UID';
    case BINARY = 'BINARY';
    case BINARY_PEEK = 'BINARY.PEEK';
    case BINARY_SIZE = 'BINARY.SIZE';
    case BODY_SECTION = 'BODY[';
    case BODY_PEEK = 'BODY.PEEK[';
    case MODSEQ = 'MODSEQ';
    case RFC822 = 'RFC822';
    case RFC822_HEADER = 'RFC822.HEADER';
    case RFC822_TEXT = 'RFC822.TEXT';
}
