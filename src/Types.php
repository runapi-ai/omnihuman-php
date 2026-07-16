<?php

declare(strict_types=1);

namespace RunApi\Omnihuman;

final class Types
{
    /**
     * Allowed model slugs for audio to video requests.
     *
     * @var list<string>
     */
    public const AUDIO_TO_VIDEO_MODELS = ['omnihuman-1.5'];

    /**
     * Allowed model slugs for human identification requests.
     *
     * @var list<string>
     */
    public const HUMAN_IDENTIFICATION_MODELS = ['omnihuman-1.5-human-identification'];

    /**
     * Allowed model slugs for subject detection requests.
     *
     * @var list<string>
     */
    public const SUBJECT_DETECTION_MODELS = ['omnihuman-1.5-subject-detection'];

    private function __construct()
    {
    }
}
