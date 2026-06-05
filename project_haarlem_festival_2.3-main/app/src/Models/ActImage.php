<?php

namespace App\Models;

class ActImage
{
    private int $actImageId;
    private int $episodeId;
    private string $imageUrl;

    public function __construct(int $actImageId, int $episodeId, string $imageUrl)
    {
        $this->actImageId = $actImageId;
        $this->episodeId = $episodeId;
        $this->imageUrl = $imageUrl;
    }

    public function getActImageId(): int { return $this->actImageId; }
    public function getEpisodeId(): int { return $this->episodeId; }
    public function getImageUrl(): string { return $this->imageUrl; }
}
