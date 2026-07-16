<?php

declare(strict_types=1);

namespace RunApi\Omnihuman\Resources;

use RunApi\Core\Http\HttpClient;
use RunApi\Core\Models\TaskCreateResponse;
use RunApi\Core\RequestOptions;
use RunApi\Core\Resources\TypedConfiguredResource;
use RunApi\Omnihuman\Models\CompletedSubjectStatusTaskResponse;
use RunApi\Omnihuman\Models\SubjectStatusTaskResponse;
use RunApi\Omnihuman\Types;

/** Human identification operations for OmniHuman. */
readonly class HumanIdentification extends TypedConfiguredResource
{
    /**
     * Create a human identification task and return immediately with a task id.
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

    /** Fetch the current status of a human identification task. */
    public function get(string $id, ?RequestOptions $options = null): SubjectStatusTaskResponse
    {
        $response = parent::get($id, $options);

        /** @var SubjectStatusTaskResponse $response */
        return $response;
    }

    /**
     * Create a human identification task and poll until it completes.
     *
     * @param array{
     *   model: string,
     *   source_image_url: string,
     *   callback_url?: string
     * } $params
     */
    public function run(array $params, ?RequestOptions $options = null): CompletedSubjectStatusTaskResponse
    {
        $response = parent::run($params, $options);

        /** @var CompletedSubjectStatusTaskResponse $response */
        return $response;
    }

    /** Create the resource using the shared RunAPI HTTP transport. */
    public static function fromHttp(HttpClient $http): self
    {
        return new self(
            $http,
            '/api/v1/omnihuman/human_identification',
            'omnihuman/human-identification',
            SubjectStatusTaskResponse::class,
            CompletedSubjectStatusTaskResponse::class,
            Types::HUMAN_IDENTIFICATION_MODELS,
            'human-identification',
            SubjectStatusTaskResponse::class,
            CompletedSubjectStatusTaskResponse::class,
        );
    }
}
