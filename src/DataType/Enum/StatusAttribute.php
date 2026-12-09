<?php

declare(strict_types=1);

/**
 * STATUS command data items: MESSAGES, UIDNEXT, UIDVALIDITY, UNSEEN, etc.
 *
 * @author Omar Hamdan <omar@phpdot.com>
 * @license MIT
 */

namespace PHPdot\Mail\IMAP\DataType\Enum;

enum StatusAttribute: string
{
    case MESSAGES = 'MESSAGES';
    case UID_NEXT = 'UIDNEXT';
    case UID_VALIDITY = 'UIDVALIDITY';
    case UNSEEN = 'UNSEEN';
    case DELETED = 'DELETED';
    case SIZE = 'SIZE';
    case HIGHEST_MODSEQ = 'HIGHESTMODSEQ';
    case RECENT = 'RECENT';
}
