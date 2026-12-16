<?php

declare(strict_types=1);

namespace App\Core;

/** HTTP response with status, headers and body. */
final class Response
{
    public function __construct(
        private string $body = '',
        private int $status = 200,
        /** @var array<string,string> */
        private array $headers = []
    ) {
    }

    public static function html(string $body, int $status = 200): self
    {
        return new self($body, $status, ['Content-Type' => 'text/html; charset=utf-8']);
    }

    public static function text(string $body, int $status, string $contentType): self
    {
        return new self($body, $status, ['Content-Type' => $contentType]);
    }

    public static function redirect(string $to, int $status = 302): self
    {
        return new self('', $status, ['Location' => $to]);
    }

    public function withHeader(string $name, string $value): self
    {
        $clone = clone $this;
        $clone->headers[$name] = $value;
        return $clone;
    }

    public function status(): int
    {
        return $this->status;
    }

    public function body(): string
    {
        return $this->body;
    }

    /** @return array<string,string> */
    public function headers(): array
    {
        return $this->headers;
    }

    public function send(): void
    {
        // CLI (php-wasm gateway): persist status + headers for the Node bridge.
        $outFile = getenv('RESP_HEADERS');
        if (PHP_SAPI === 'cli' && $outFile) {
            $lines = [(string) $this->status];
            foreach ($this->headers as $name => $value) {
                $lines[] = $name . ': ' . $value;
            }
            file_put_contents($outFile, implode("\n", $lines));
            echo $this->body;
            return;
        }
        if (!headers_sent()) {
            http_response_code($this->status);
            foreach ($this->headers as $name => $value) {
                header($name . ': ' . $value);
            }
        }
        echo $this->body;
    }
}
