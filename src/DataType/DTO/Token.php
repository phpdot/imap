<?php

declare(strict_types=1);

/**
 * Token produced by the IMAP protocol tokenizer.
 *
 * @author Omar Hamdan <omar@phpdot.com>
 * @license MIT
 */

namespace PHPdot\Mail\IMAP\DataType\DTO;

use PHPdot\Mail\IMAP\DataType\Enum\TokenType;

readonly class Token
{
    /**
     * @param list<Token> $children
     */
    public function __construct(
        public TokenType $type,
        public string|int|null $value = null,
        public array $children = [],
    ) {}

    public function isNil(): bool
    {
        return $this->type === TokenType::NIL;
    }

    public function isAtom(): bool
    {
        return $this->type === TokenType::ATOM;
    }

    public function isList(): bool
    {
        return $this->type === TokenType::LIST_;
    }

    public function isString(): bool
    {
        return $this->type === TokenType::STRING_;
    }

    public function isLiteral(): bool
    {
        return $this->type === TokenType::LITERAL;
    }

    public function isLiteral8(): bool
    {
        return $this->type === TokenType::LITERAL8;
    }

    public function isNumber(): bool
    {
        return $this->type === TokenType::NUMBER;
    }

    public function isSequence(): bool
    {
        return $this->type === TokenType::SEQUENCE;
    }

    public function isSection(): bool
    {
        return $this->type === TokenType::SECTION;
    }

    /**
     * Returns the string representation of the value.
     */
    public function stringValue(): string
    {
        if ($this->value === null) {
            return '';
        }
        return (string) $this->value;
    }

    /**
     * Returns the integer representation of the value.
     */
    public function intValue(): int
    {
        return (int) $this->value;
    }
}
