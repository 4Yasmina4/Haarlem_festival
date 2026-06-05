<?php

namespace App\Models;

class JazzActDetail{
    private int $jazzActDetailId;
    private int $sessionId;
    private ?string $websiteLink;
    private ?string $facebookLink;
    private ?string $spotifyLink;

    public function __construct(int $jazzActDetailId, int $sessionId, ?string $websiteLink, ?string $facebookLink, ?string $spotifyLink)
    {
        $this->jazzActDetailId = $jazzActDetailId;
        $this->sessionId = $sessionId;
        $this->websiteLink = $websiteLink;
        $this->facebookLink = $facebookLink;
        $this->spotifyLink = $spotifyLink;
    }

    public function getJazzActDetailId(): int {
    return $this->jazzActDetailId;
    }

    public function getSessionId(): int {
        return $this->sessionId;
    }

    public function getWebsiteLink(): ?string {
        return $this->websiteLink;
    }

    public function getFacebookLink(): ?string {
        return $this->facebookLink;
    }

    public function getSpotifyLink(): ?string {
        return $this->spotifyLink;
    }
}