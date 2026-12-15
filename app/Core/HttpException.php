<?php

declare(strict_types=1);

namespace App\Core;

/** HTTP-level exception mapped to an error response. */
final class HttpException extends \RuntimeException
{
    public function __construct(
        private int $status,
        private string $reason = ''
    ) {
        parent::__construct('HTTP ' . $status . ($reason !== '' ? ' ' . $reason : ''));
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function getReason(): string
    {
        return $this->reason;
    }
}
