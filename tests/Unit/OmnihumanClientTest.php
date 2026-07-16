<?php

declare(strict_types=1);

namespace RunApi\Omnihuman\Tests\Unit;

use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use RunApi\Core\ClientOptions;
use RunApi\Core\Errors\ValidationException;
use RunApi\Core\Tests\Fixtures\QueueHttpClient;
use RunApi\Omnihuman\Models\CompletedSubjectStatusTaskResponse;
use RunApi\Omnihuman\OmnihumanClient;
use RunApi\Omnihuman\Resources\AudioToVideo;
use RunApi\Omnihuman\Resources\HumanIdentification;
use RunApi\Omnihuman\Resources\SubjectDetection;

final class OmnihumanClientTest extends TestCase
{
    public function testExposesTypedResources(): void
    {
        $client = new OmnihumanClient(new ClientOptions(apiKey: 'k', httpClient: new QueueHttpClient([]), maxRetries: 0));

        self::assertInstanceOf(AudioToVideo::class, $client->audioToVideo);
        self::assertInstanceOf(HumanIdentification::class, $client->humanIdentification);
        self::assertInstanceOf(SubjectDetection::class, $client->subjectDetection);
    }

    public function testCreatePostsCompactedBodyToCorrectPath(): void
    {
        $transport = new QueueHttpClient([
            new Response(200, [], '{"id":"task_1"}'),
        ]);
        $client = new OmnihumanClient(new ClientOptions(apiKey: 'k', httpClient: $transport, maxRetries: 0));

        $task = $client->humanIdentification->create([
            'model' => 'omnihuman-1.5-human-identification',
            'source_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
            'callback_url' => '',
            'seed' => null,
        ]);

        $body = json_decode((string) $transport->requests[0]->getBody(), true, flags: JSON_THROW_ON_ERROR);

        self::assertSame('task_1', $task->id);
        self::assertSame('/api/v1/omnihuman/human_identification', $transport->requests[0]->getUri()->getPath());
        self::assertSame('omnihuman-1.5-human-identification', $body['model']);
        self::assertArrayNotHasKey('callback_url', $body);
        self::assertArrayNotHasKey('seed', $body);
    }

    public function testRunReturnsTypedCompletedResponseAndPreservesUnknownFields(): void
    {
        $transport = new QueueHttpClient([
            new Response(200, [], '{"id":"task_1"}'),
            new Response(200, [], '{"id":"task_1","status":"completed","subject_status":1,"extra_field":"kept"}'),
        ]);
        $client = new OmnihumanClient(new ClientOptions(apiKey: 'k', httpClient: $transport, maxRetries: 0));

        $result = $client->humanIdentification->run([
            'model' => 'omnihuman-1.5-human-identification',
            'source_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
        ]);

        self::assertInstanceOf(CompletedSubjectStatusTaskResponse::class, $result);
        self::assertSame(1, $result->subjectStatus);
        self::assertSame('kept', $result->toArray()['extra_field']);
        self::assertSame('/api/v1/omnihuman/human_identification/task_1', $transport->requests[1]->getUri()->getPath());
    }

    public function testCompletedResponseRequiresResultFiles(): void
    {
        $transport = new QueueHttpClient([
            new Response(200, [], '{"id":"task_1"}'),
            new Response(200, [], '{"id":"task_1","status":"completed"}'),
        ]);
        $client = new OmnihumanClient(new ClientOptions(apiKey: 'k', httpClient: $transport, maxRetries: 0));

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('subject_status must be an integer');

        $client->humanIdentification->run([
            'model' => 'omnihuman-1.5-human-identification',
            'source_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
        ]);
    }

    public function testRejectsInvalidContractEnum(): void
    {
        $client = new OmnihumanClient(new ClientOptions(apiKey: 'k', httpClient: new QueueHttpClient([]), maxRetries: 0));

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('output_resolution must be one of the allowed values');

        $client->audioToVideo->create([
        'model' => 'omnihuman-1.5',
        'enable_fast_mode' => true,
        'mask_urls' => ['https://cdn.runapi.ai/public/samples/mask.png'],
        'prompt' => 'A product render',
        'seed' => 1,
        'source_audio_url' => 'https://cdn.runapi.ai/public/samples/voice.mp3',
        'source_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
        'output_resolution' => 'not-valid',
        ]);
    }

    public function testSecondaryResourceUsesItsOwnPath(): void
    {
        $transport = new QueueHttpClient([
            new Response(200, [], '{"id":"task_2"}'),
        ]);
        $client = new OmnihumanClient(new ClientOptions(apiKey: 'k', httpClient: $transport, maxRetries: 0));

        $client->audioToVideo->create([
            'model' => 'omnihuman-1.5',
            'enable_fast_mode' => true,
            'mask_urls' => ['https://cdn.runapi.ai/public/samples/mask.png'],
            'output_resolution' => '720p',
            'prompt' => 'A product render',
            'seed' => 1,
            'source_audio_url' => 'https://cdn.runapi.ai/public/samples/voice.mp3',
            'source_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
        ]);

        self::assertSame('/api/v1/omnihuman/audio_to_video', $transport->requests[0]->getUri()->getPath());
    }
}
