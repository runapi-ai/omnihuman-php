<?php

declare(strict_types=1);

namespace RunApi\Omnihuman\Resources;

use RunApi\Core\Http\HttpClient;
use RunApi\Core\Models\TaskCreateResponse;
use RunApi\Core\RequestOptions;
use RunApi\Core\Resources\TypedConfiguredResource;
use RunApi\Omnihuman\Models\CompletedMaskTaskResponse;
use RunApi\Omnihuman\Models\MaskTaskResponse;
use RunApi\Omnihuman\Types;

/** Subject detection operations for OmniHuman. */
readonly class SubjectDetection extends TypedConfiguredResource
{
    /**
     * Create a subject detection task and return immediately with a task id.
     *
     * @param array{
     *   model: string,
     *   source_image_url: string,
     *   callback_url?: string
     * } $params
     */
    public function create(array $params, ?RequestOptions $options = null): TaskCreateResponse
    {
        return parent::create($params, $options);
    }

    /** Fetch the current status of a subject detection task. */
    public function get(string $id, ?RequestOptions $options = null): MaskTaskResponse
    {
        $response = parent::get($id, $options);

        /** @var MaskTaskResponse $response */
        return $response;
    }

    /**
     * Create a subject detection task and poll until it completes.
     *
     * @param array{
     *   model: string,
     *   source_image_url: string,
     *   callback_url?: string
     * } $params
     */
    public function run(array $params, ?RequestOptions $options = null): CompletedMaskTaskResponse
    {
        $response = parent::run($params, $options);

        /** @var CompletedMaskTaskResponse $response */
        return $response;
    }

    /** Create the resource using the shared RunAPI HTTP transport. */
    public static function fromHttp(HttpClient $http): self
    {
        return new self(
            $http,
            '/api/v1/omnihuman/subject_detection',
            'omnihuman/subject-detection',
            MaskTaskResponse::class,
            CompletedMaskTaskResponse::class,
            Types::SUBJECT_DETECTION_MODELS,
            'subject-detection',
            MaskTaskResponse::class,
            CompletedMaskTaskResponse::class,
        );
    }
}
