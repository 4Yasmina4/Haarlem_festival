<?php
namespace App\Models;

class TourLanguage
{
    private ?int $tourLanguageId;
    private string $tourLanguageName;

    public function __construct(?int $tourLanguageId, string $tourLanguageName)
    {
        $this->tourLanguageId = $tourLanguageId;
        $this->tourLanguageName = $tourLanguageName;
    }

    // Getters
    public function getTourLanguageId(): ?int 
    {
        return $this->tourLanguageId;
    }

    public function getTourLanguageName(): string 
    {
        return $this->tourLanguageName;
    }
}