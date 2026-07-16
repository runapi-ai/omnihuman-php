<?php

declare(strict_types=1);

namespace RunApi\Omnihuman;

use RunApi\Core\BaseClient;
use RunApi\Core\ClientOptions;
use RunApi\Omnihuman\Resources\AudioToVideo;
use RunApi\Omnihuman\Resources\HumanIdentification;
use RunApi\Omnihuman\Resources\SubjectDetection;

/**
 * OmniHuman RunAPI PHP client.
 *
 * The client exposes typed model resources plus the universal `files` and
 * `account` resources.
 */
final class OmnihumanClient extends BaseClient
{
    /** Audio to video operations for OmniHuman. */
    public readonly AudioToVideo $audioToVideo;
    /** Human identification operations for OmniHuman. */
    public readonly HumanIdentification $humanIdentification;
    /** Subject detection operations for OmniHuman. */
    public readonly SubjectDetection $subjectDetection;

    /** Create a OmniHuman client with optional API key, base URL, and transport overrides. */
    public function __construct(ClientOptions $options = new ClientOptions())
    {
        parent::__construct($options);
        $this->audioToVideo = AudioToVideo::fromHttp($this->http);
        $this->humanIdentification = HumanIdentification::fromHttp($this->http);
        $this->subjectDetection = SubjectDetection::fromHttp($this->http);
    }
}
