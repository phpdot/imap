<?php

declare(strict_types=1);

/**
 * Maps IMAP command names to their allowed connection state groups.
 *
 * @author Omar Hamdan <omar@phpdot.com>
 * @license MIT
 */

namespace PHPdot\Mail\IMAP\Protocol\StateMachine;

use PHPdot\Mail\IMAP\DataType\Enum\CommandGroup;

/**
 * Maps IMAP command names to their allowed connection state groups.
 */
final class CommandRegistry
{
    /** @var array<string, CommandGroup> */
    private static array $commands = [

        'CAPABILITY' => CommandGroup::ANY,
        'NOOP' => CommandGroup::ANY,
        'LOGOUT' => CommandGroup::ANY,

        'STARTTLS' => CommandGroup::NON_AUTH,
        'LOGIN' => CommandGroup::NON_AUTH,
        'AUTHENTICATE' => CommandGroup::NON_AUTH,
        'AUTHENTICATE PLAIN' => CommandGroup::NON_AUTH,
        'AUTHENTICATE PLAIN-CLIENTTOKEN' => CommandGroup::NON_AUTH,
        'AUTHENTICATE XOAUTH2' => CommandGroup::NON_AUTH,
        'AUTHENTICATE OAUTHBEARER' => CommandGroup::NON_AUTH,

        'ENABLE' => CommandGroup::AUTH,
        'SELECT' => CommandGroup::AUTH,
        'EXAMINE' => CommandGroup::AUTH,
        'CREATE' => CommandGroup::AUTH,
        'DELETE' => CommandGroup::AUTH,
        'RENAME' => CommandGroup::AUTH,
        'SUBSCRIBE' => CommandGroup::AUTH,
        'UNSUBSCRIBE' => CommandGroup::AUTH,
        'LIST' => CommandGroup::AUTH,
        'XLIST' => CommandGroup::AUTH,
        'LSUB' => CommandGroup::AUTH,
        'NAMESPACE' => CommandGroup::AUTH,
        'STATUS' => CommandGroup::AUTH,
        'APPEND' => CommandGroup::AUTH,
        'IDLE' => CommandGroup::AUTH,
        'ID' => CommandGroup::ANY,
        'GETQUOTA' => CommandGroup::AUTH,
        'GETQUOTAROOT' => CommandGroup::AUTH,
        'SETQUOTA' => CommandGroup::AUTH,

        'GETACL' => CommandGroup::AUTH,
        'SETACL' => CommandGroup::AUTH,
        'DELETEACL' => CommandGroup::AUTH,
        'LISTRIGHTS' => CommandGroup::AUTH,
        'MYRIGHTS' => CommandGroup::AUTH,

        'GETMETADATA' => CommandGroup::AUTH,
        'SETMETADATA' => CommandGroup::AUTH,

        'CHECK' => CommandGroup::SELECTED,
        'CLOSE' => CommandGroup::SELECTED,
        'UNSELECT' => CommandGroup::SELECTED,
        'EXPUNGE' => CommandGroup::SELECTED,
        'SEARCH' => CommandGroup::SELECTED,
        'FETCH' => CommandGroup::SELECTED,
        'STORE' => CommandGroup::SELECTED,
        'COPY' => CommandGroup::SELECTED,
        'MOVE' => CommandGroup::SELECTED,
        'UID SEARCH' => CommandGroup::SELECTED,
        'UID FETCH' => CommandGroup::SELECTED,
        'UID STORE' => CommandGroup::SELECTED,
        'UID COPY' => CommandGroup::SELECTED,
        'UID MOVE' => CommandGroup::SELECTED,
        'UID EXPUNGE' => CommandGroup::SELECTED,
        'COMPRESS' => CommandGroup::AUTH,
        'XAPPLEPUSHSERVICE' => CommandGroup::AUTH,
    ];

    /** @var array<string, CommandGroup> */
    private array $custom = [];

    public function getGroup(string $command): CommandGroup|null
    {
        $upper = strtoupper(trim($command));
        return $this->custom[$upper] ?? self::$commands[$upper] ?? null;
    }

    public function register(string $command, CommandGroup $group): void
    {
        $this->custom[strtoupper(trim($command))] = $group;
    }

    public function isKnown(string $command): bool
    {
        $upper = strtoupper(trim($command));
        return isset($this->custom[$upper]) || isset(self::$commands[$upper]);
    }

    /**
     * @return list<string>
     */
    public function allCommands(): array
    {
        return array_keys(array_merge(self::$commands, $this->custom));
    }
}
