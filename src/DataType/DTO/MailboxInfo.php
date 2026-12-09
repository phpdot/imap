<?php

declare(strict_types=1);

/**
 * IMAP LIST response: mailbox name, delimiter, attributes.
 *
 * @author Omar Hamdan <omar@phpdot.com>
 * @license MIT
 */

namespace PHPdot\Mail\IMAP\DataType\DTO;

use PHPdot\Mail\IMAP\DataType\Enum\MailboxAttribute;
use PHPdot\Mail\IMAP\DataType\ValueObject\Mailbox;

readonly class MailboxInfo
{
    /**
     * @param list<MailboxAttribute> $attributes
     * @param array<string, mixed> $extended
     */
    public function __construct(
        public Mailbox $mailbox,
        public string|null $delimiter,
        public array $attributes = [],
        public array $extended = [],
    ) {}

    public function hasAttribute(MailboxAttribute $attribute): bool
    {
        return in_array($attribute, $this->attributes, true);
    }

    public function isSelectable(): bool
    {
        return !$this->hasAttribute(MailboxAttribute::NOSELECT)
            && !$this->hasAttribute(MailboxAttribute::NON_EXISTENT);
    }

    public function hasChildren(): bool
    {
        return $this->hasAttribute(MailboxAttribute::HAS_CHILDREN);
    }

    public function specialUse(): MailboxAttribute|null
    {
        $specialUse = [
            MailboxAttribute::ALL,
            MailboxAttribute::ARCHIVE,
            MailboxAttribute::DRAFTS,
            MailboxAttribute::FLAGGED,
            MailboxAttribute::JUNK,
            MailboxAttribute::SENT,
            MailboxAttribute::TRASH,
        ];

        foreach ($this->attributes as $attr) {
            if (in_array($attr, $specialUse, true)) {
                return $attr;
            }
        }

        return null;
    }
}
