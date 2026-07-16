<?php

declare(strict_types=1);

namespace RunApi\Omnihuman\Models;

use RunApi\Core\Support\Payload;

/** Completed subject-status response returned by `run()`; subject_status is guaranteed present. */
readonly class CompletedSubjectStatusTaskResponse extends SubjectStatusTaskResponse
{
    /**
     * Hydrate a completed task response and require subject_status.
     *
     * @param array<string, mixed> $raw
     */
    public static function fromArray(array $raw): self
    {
        return new self(id: Payload::string($raw, 'id'), status: Payload::string($raw, 'status'), error: self::error($raw), subjectStatus: self::subjectStatus($raw, required: true), raw: $raw);
    }

    /** Narrow a polled task response after completion has been confirmed. */
    public static function fromResponse(SubjectStatusTaskResponse $response): self
    {
        return self::fromArray($response->toArray());
    }
}
