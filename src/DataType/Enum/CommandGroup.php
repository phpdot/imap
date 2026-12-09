<?php

declare(strict_types=1);

/**
 * Command groups mapping IMAP commands to valid connection states.
 *
 * @author Omar Hamdan <omar@phpdot.com>
 * @license MIT
 */

namespace PHPdot\Mail\IMAP\DataType\Enum;

enum CommandGroup: string
{
    case ANY = 'ANY';
    case NON_AUTH = 'NON_AUTH';
    case AUTH = 'AUTH';
    case SELECTED = 'SELECTED';

    public function isAllowedIn(ConnectionState $state): bool
    {
        return match ($this) {
            self::ANY => true,
            self::NON_AUTH => $state === ConnectionState::NOT_AUTHENTICATED,
            self::AUTH => $state === ConnectionState::AUTHENTICATED || $state === ConnectionState::SELECTED,
            self::SELECTED => $state === ConnectionState::SELECTED,
        };
    }
}
