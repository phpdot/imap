<?php

declare(strict_types=1);

/**
 * IMAP SEARCH command keys as defined in RFC 9051.
 *
 * @author Omar Hamdan <omar@phpdot.com>
 * @license MIT
 */

namespace PHPdot\Mail\IMAP\DataType\Enum;

enum SearchKey: string
{
    case ALL = 'ALL';
    case ANSWERED = 'ANSWERED';
    case BCC = 'BCC';
    case BEFORE = 'BEFORE';
    case BODY = 'BODY';
    case CC = 'CC';
    case DELETED = 'DELETED';
    case DRAFT = 'DRAFT';
    case FLAGGED = 'FLAGGED';
    case FROM = 'FROM';
    case HEADER = 'HEADER';
    case KEYWORD = 'KEYWORD';
    case LARGER = 'LARGER';
    case NEW_ = 'NEW';
    case NOT = 'NOT';
    case OLD = 'OLD';
    case ON = 'ON';
    case OR_ = 'OR';
    case RECENT = 'RECENT';
    case SEEN = 'SEEN';
    case SENT_BEFORE = 'SENTBEFORE';
    case SENT_ON = 'SENTON';
    case SENT_SINCE = 'SENTSINCE';
    case SINCE = 'SINCE';
    case SMALLER = 'SMALLER';
    case SUBJECT = 'SUBJECT';
    case TEXT = 'TEXT';
    case TO = 'TO';
    case UID = 'UID';
    case UNANSWERED = 'UNANSWERED';
    case UNDELETED = 'UNDELETED';
    case UNDRAFT = 'UNDRAFT';
    case UNFLAGGED = 'UNFLAGGED';
    case UNKEYWORD = 'UNKEYWORD';
    case UNSEEN = 'UNSEEN';
    case MODSEQ = 'MODSEQ';

    /**
     * A bare sequence-set search key (RFC 3501 §6.4.4 `<sequence set>`):
     * message sequence numbers, as opposed to `UID <sequence set>`.
     * Not a wire keyword — the parser produces it, clients never send it.
     */
    case SEQUENCE_SET = 'SEQUENCE-SET';
}
