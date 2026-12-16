<?php

declare(strict_types=1);

namespace MonkeysLegion\Search\Support;

/**
 * MonkeysLegion Framework — Search Package
 *
 * Immutable HTTP response wrapper.
 *
 * @copyright 2026 MonkeysCloud Team
 * @license   MIT
 */
final readonly class HttpResponse
{
    public bool $isSuccess;
    public bool $isClientError;
    public bool $isServerError;

    public function __construct(
        public int $statusCode,
        public string $body,
    ) {
        $this->isSuccess = $statusCode >= 200 && $statusCode < 300;
        $this->isClientError = $statusCode >= 400 && $statusCode < 500;
        $this->isServerError = $statusCode >= 500;
    }

    /**
     * Decode the response body as JSON.
     *
     * @return array<string, mixed>
     *
     * @throws \JsonException On invalid JSON.
     */
    public function json(): array
    {
        if ($this->body === '') {
            return [];
        }

        /** @var array<string, mixed> */
        return json_decode($this->body, true, 512, JSON_THROW_ON_ERROR);
    }
}
