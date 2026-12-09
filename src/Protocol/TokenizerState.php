<?php

declare(strict_types=1);

/**
 * Internal states for the IMAP protocol tokenizer.
 *
 * @author Omar Hamdan <omar@phpdot.com>
 * @license MIT
 */

namespace PHPdot\Mail\IMAP\Protocol;

enum TokenizerState: int
{
    case NORMAL = 0;
    case ATOM = 1;
    case STRING_ = 2;
    case LITERAL = 3;
    case SEQUENCE = 4;
    case PARTIAL = 5;
    case TEXT = 6;
}
