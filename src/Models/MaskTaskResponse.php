<?php

declare(strict_types=1);

namespace RunApi\Omnihuman\Models;

use RunApi\Core\Models\TaskResponse;
use RunApi\Core\Support\Payload;

/** Async mask task response with lifecycle status and output masks. */
readonly class MaskTaskResponse extends TaskResponse
{
    /**
     * @param list<Mask> $masks Generated mask files when the task has completed.
     * @param array<string, mixed> $raw Raw response payload preserved by `toArray()`.
     */
    public function __construct(?string $id, string $status, ?string $error = null, public array $masks = [], array $raw = [])
    {
        parent::__construct(id: $id, status: $status, error: $error, raw: $raw === [] ? ['id' => $id, 'status' => $status, 'error' => $error, 'masks' => array_map(static fn (Mask $mask): array => $mask->toArray(), $masks)] : $raw);
    }

    /**
     * Hydrate a task status response from a RunAPI response object.
     *
     * @param array<string, mixed> $raw
     */
    public static function fromArray(array $raw): self
    {
        return new self(id: Payload::string($raw, 'id'), status: Payload::string($raw, 'status'), error: self::error($raw), masks: self::masks($raw), raw: $raw);
    }

    /**
     * @param array<string, mixed> $raw
     *
     * @return list<Mask>
     */
    protected static function masks(array $raw, bool $required = false): array
    {
        return Payload::listOf($raw, 'masks', Mask::fromArray(...), $required);
    }
}
