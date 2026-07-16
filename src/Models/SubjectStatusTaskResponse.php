<?php

declare(strict_types=1);

namespace RunApi\Omnihuman\Models;

use RunApi\Core\Models\TaskResponse;
use RunApi\Core\Support\Payload;

/** Async subject-status response for human identification tasks. */
readonly class SubjectStatusTaskResponse extends TaskResponse
{
    /**
     * @param array<string, mixed> $raw Raw response payload preserved by `toArray()`.
     */
    public function __construct(?string $id, string $status, ?string $error = null, public ?int $subjectStatus = null, array $raw = [])
    {
        parent::__construct(id: $id, status: $status, error: $error, raw: $raw === [] ? ['id' => $id, 'status' => $status, 'error' => $error, 'subject_status' => $subjectStatus] : $raw);
    }

    /**
     * Hydrate a task status response from a RunAPI response object.
     *
     * @param array<string, mixed> $raw
     */
    public static function fromArray(array $raw): self
    {
        return new self(id: Payload::string($raw, 'id'), status: Payload::string($raw, 'status'), error: self::error($raw), subjectStatus: self::subjectStatus($raw), raw: $raw);
    }

    /**
     * @param array<string, mixed> $raw
     */
    protected static function subjectStatus(array $raw, bool $required = false): ?int
    {
        if (!array_key_exists('subject_status', $raw) && !$required) {
            return null;
        }

        return Payload::int($raw, 'subject_status');
    }
}
