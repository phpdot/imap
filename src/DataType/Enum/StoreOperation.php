<?php

declare(strict_types=1);

/**
 * STORE command operations: FLAGS, +FLAGS, -FLAGS with SILENT variants.
 *
 * @author Omar Hamdan <omar@phpdot.com>
 * @license MIT
 */

namespace PHPdot\Mail\IMAP\DataType\Enum;

enum StoreOperation: string
{
    case SET = 'FLAGS';
    case SET_SILENT = 'FLAGS.SILENT';
    case ADD = '+FLAGS';
    case ADD_SILENT = '+FLAGS.SILENT';
    case REMOVE = '-FLAGS';
    case REMOVE_SILENT = '-FLAGS.SILENT';

    public function isSilent(): bool
    {
        return match ($this) {
            self::SET_SILENT, self::ADD_SILENT, self::REMOVE_SILENT => true,
            default => false,
        };
    }

    public function action(): string
    {
        return match ($this) {
            self::SET, self::SET_SILENT => 'set',
            self::ADD, self::ADD_SILENT => 'add',
            self::REMOVE, self::REMOVE_SILENT => 'remove',
        };
    }

    public static function fromString(string $value): self
    {
        $upper = strtoupper(trim($value));
        return self::from($upper);
    }
}
