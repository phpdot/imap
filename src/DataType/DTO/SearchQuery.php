<?php

declare(strict_types=1);

/**
 * Parsed IMAP SEARCH query tree with NOT/OR operators.
 *
 * @author Omar Hamdan <omar@phpdot.com>
 * @license MIT
 */

namespace PHPdot\Mail\IMAP\DataType\DTO;

use PHPdot\Mail\IMAP\DataType\Enum\SearchKey;

readonly class SearchQuery
{
    /**
     * @param list<SearchQuery> $children
     */
    public function __construct(
        public SearchKey $key,
        public string|int|null $value = null,
        public string|null $header = null,
        public string|null $operator = null,
        public array $children = [],
    ) {}

    public function isCompound(): bool
    {
        return $this->key === SearchKey::NOT
            || $this->key === SearchKey::OR_
            || $this->children !== [];
    }

    public static function all(): self
    {
        return new self(SearchKey::ALL);
    }

    public static function not(self $child): self
    {
        return new self(SearchKey::NOT, children: [$child]);
    }

    public static function or_(self $left, self $right): self
    {
        return new self(SearchKey::OR_, children: [$left, $right]);
    }
}
