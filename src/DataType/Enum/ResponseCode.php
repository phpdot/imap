<?php

declare(strict_types=1);

/**
 * IMAP response codes: ALERT, CAPABILITY, UIDVALIDITY, APPENDUID, etc.
 *
 * @author Omar Hamdan <omar@phpdot.com>
 * @license MIT
 */

namespace PHPdot\Mail\IMAP\DataType\Enum;

enum ResponseCode: string
{
    case ALERT = 'ALERT';
    case BAD_CHARSET = 'BADCHARSET';
    case CAPABILITY = 'CAPABILITY';
    case PARSE = 'PARSE';
    case PERMANENT_FLAGS = 'PERMANENTFLAGS';
    case READ_ONLY = 'READ-ONLY';
    case READ_WRITE = 'READ-WRITE';
    case TRY_CREATE = 'TRYCREATE';
    case UID_NEXT = 'UIDNEXT';
    case UID_VALIDITY = 'UIDVALIDITY';
    case APPEND_UID = 'APPENDUID';
    case COPY_UID = 'COPYUID';
    case UID_NOT_STICKY = 'UIDNOTSTICKY';
    case UNAVAILABLE = 'UNAVAILABLE';
    case AUTHENTICATION_FAILED = 'AUTHENTICATIONFAILED';
    case AUTHORIZATION_FAILED = 'AUTHORIZATIONFAILED';
    case EXPIRED = 'EXPIRED';
    case PRIVACY_REQUIRED = 'PRIVACYREQUIRED';
    case CONTACT_ADMIN = 'CONTACTADMIN';
    case NO_PERM = 'NOPERM';
    case IN_USE = 'INUSE';
    case EXPUNGE_ISSUED = 'EXPUNGEISSUED';
    case CORRUPTION = 'CORRUPTION';
    case SERVER_BUG = 'SERVERBUG';
    case CLIENT_BUG = 'CLIENTBUG';
    case CANNOT = 'CANNOT';
    case LIMIT = 'LIMIT';
    case OVER_QUOTA = 'OVERQUOTA';
    case ALREADY_EXISTS = 'ALREADYEXISTS';
    case NON_EXISTENT = 'NONEXISTENT';
    case NOT_SAVED = 'NOTSAVED';
    case HAS_CHILDREN = 'HASCHILDREN';
    case CLOSED = 'CLOSED';
    case UNKNOWN_CTE = 'UNKNOWN-CTE';
    case HIGHEST_MODSEQ = 'HIGHESTMODSEQ';
    case MODIFIED = 'MODIFIED';
    case COMPRESSED = 'COMPRESSED';
    case TEMP_FAIL = 'TEMPFAIL';
}
