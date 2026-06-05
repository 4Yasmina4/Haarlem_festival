<?php

namespace App\Models;

class Act
{
    private ?int $actId;
    private int $sessionId;
    private string $language;
    private string $ageCategory;

    public function __construct(?int $actId, int $sessionId, string $language, string $ageCategory)
    {
        $this->actId = $actId;
        $this->sessionId = $sessionId;
        $this->language = $language;
        $this->ageCategory = $ageCategory;
    }

    // Getters
    public function getActId(): ?int
    {
        return $this->actId;
    }

    public function getSessionId(): int
    {
        return $this->sessionId;
    }

    public function getLanguage(): string
    {
        return $this->language;
    }

    public function getAgeCategory(): string
    {
        return $this->ageCategory;
    }

    // Setters
    public function setLanguage(string $language): void
    {
        $this->language = $language;
    }

    public function setAgeCategory(string $ageCategory): void
    {
        $this->ageCategory = $ageCategory;
    }
}
