<?php

declare(strict_types=1);

namespace RunApi\Omnihuman\Models;

use RunApi\Core\Support\Payload;

/** Completed mask task response returned by `run()`; masks are guaranteed present. */
readonly class CompletedMaskTaskResponse extends MaskTaskResponse
{
    /**
     * Hydrate a completed task response and require generated masks.
     *
     * @param array<string, mixed> $raw
     */
    public static function fromArray(array $raw): self
    {
        return new self(id: Payload::string($raw, 'id'), status: Payload::string($raw, 'status'), error: self::error($raw), masks: self::masks($raw, required: true), raw: $raw);
    }

    /** Narrow a polled task response after completion has been confirmed. */
    public static function fromResponse(MaskTaskResponse $response): self
    {
        return self::fromArray($response->toArray());
    }
}
