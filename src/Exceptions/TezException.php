<?php

declare(strict_types=1);

namespace Cloudfort\Tez\Exceptions;

use RuntimeException;

/** The server refused a request ($statusCode set) or could not be reached ($statusCode 0). */
final class TezException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $statusCode,
        public readonly ?string $errorCode = null,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $statusCode, $previous);
    }
}
