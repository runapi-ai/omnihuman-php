<?php

declare(strict_types=1);

namespace RunApi\Omnihuman\Resources;

use RunApi\Core\Http\HttpClient;
use RunApi\Core\Models\TaskCreateResponse;
use RunApi\Core\RequestOptions;
use RunApi\Core\Resources\TypedConfiguredResource;
use RunApi\Omnihuman\Models\CompletedVideoTaskResponse;
use RunApi\Omnihuman\Models\VideoTaskResponse;
use RunApi\Omnihuman\Types;

/** Audio to video operations for OmniHuman. */
readonly class AudioToVideo extends TypedConfiguredResource
{
    /**
     * Create a audio to video task and return immediately with a task id.
     *
     * @param array{
     *   model: string,
     *   source_audio_url: string,
     *   source_image_url: string,
     *   callback_url?: string,
     *   enable_fast_mode?: bool,
     *   mask_urls?: list<string>,
     *   output_resolution?: string,
     *   prompt?: string,
     *   seed?: int
     * } $params
     */
    public function create(array $params, ?RequestOptions $options = null): TaskCreateResponse
    {
        return parent::create($params, $options);
    }

    /** Fetch the current status of a audio to video task. */
    public function get(string $id, ?RequestOptions $options = null): VideoTaskResponse
    {
        $response = parent::get($id, $options);

        /** @var VideoTaskResponse $response */
        return $response;
    }

    /**
     * Create a audio to video task and poll until it completes.
     *
     * @param array{
     *   model: string,
     *   source_audio_url: string,
     *   source_image_url: string,
     *   callback_url?: string,
     *   enable_fast_mode?: bool,
     *   mask_urls?: list<string>,
     *   output_resolution?: string,
     *   prompt?: string,
     *   seed?: int
     * } $params
     */
    public function run(array $params, ?RequestOptions $options = null): CompletedVideoTaskResponse
    {
        $response = parent::run($params, $options);

        /** @var CompletedVideoTaskResponse $response */
        return $response;
    }

    /** Create the resource using the shared RunAPI HTTP transport. */
    public static function fromHttp(HttpClient $http): self
    {
        return new self(
            $http,
            '/api/v1/omnihuman/audio_to_video',
            'omnihuman/audio-to-video',
            VideoTaskResponse::class,
            CompletedVideoTaskResponse::class,
            Types::AUDIO_TO_VIDEO_MODELS,
            'audio-to-video',
            VideoTaskResponse::class,
            CompletedVideoTaskResponse::class,
        );
    }
}
