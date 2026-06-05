<?php

namespace App\Models;

class ActEpisode
{
    private int $actEpisodeId;
    private int $actId;
    private string $title;          
    private string $theme;          
    private ?string $description;   
    private ?string $episodeNumber; 
    private ?string $episodeTitle;  
    private ?string $episodeImageUrl;  

    public function __construct(
        int $actEpisodeId,
        int $actId,
        string $title,
        string $theme,
        ?string $description,
        ?string $episodeNumber,
        ?string $episodeTitle,
        ?string $episodeImageUrl
    ) {
        $this->actEpisodeId = $actEpisodeId;
        $this->actId = $actId;
        $this->title = $title;
        $this->theme = $theme;
        $this->description = $description;
        $this->episodeNumber = $episodeNumber;
        $this->episodeTitle = $episodeTitle;
        $this->episodeImageUrl = $episodeImageUrl;
    }

    // Getters
    public function getActEpisodeId(): int
    {
        return $this->actEpisodeId;
    }

    public function getActId(): int
    {
        return $this->actId;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getTheme(): string
    {
        return $this->theme;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getEpisodeNumber(): ?string
    {
        return $this->episodeNumber;
    }

    public function getEpisodeTitle(): ?string
    {
        return $this->episodeTitle;
    }

    public function getEpisodeImageUrl(): ?string
    {
        return $this->episodeImageUrl;
    }
}
