<?php

declare(strict_types=1);

/**
 * Token types produced by the IMAP protocol tokenizer.
 *
 * @author Omar Hamdan <omar@phpdot.com>
 * @license MIT
 */

namespace PHPdot\Mail\IMAP\DataType\Enum;

enum TokenType: string
{
    case ATOM = 'ATOM';
    case STRING_ = 'STRING';
    case LITERAL = 'LITERAL';
    case LITERAL8 = 'LITERAL8';
    case NUMBER = 'NUMBER';
    case SEQUENCE = 'SEQUENCE';
    case PARTIAL = 'PARTIAL';
    case LIST_ = 'LIST';
    case SECTION = 'SECTION';
    case NIL = 'NIL';
}
