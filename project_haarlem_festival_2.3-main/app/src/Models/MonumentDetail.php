<?php
namespace App\Models;

use App\Models\Monument;

class MonumentDetail
{
    private ?int $monumentDetailId;
    private Monument $monument;
    private string $heroImageUrl;
    private string $introTitle;
    private string $introText;
    private string $detailImageUrl;
    private string $locationText;
    private string $openingHours;
    private string $accessibility;
    private string $entryInfo;
    private string $mapDescription;
    private string $mapImageUrl;
    
    public function __construct(?int $monumentDetailId, Monument $monument, string $heroImageUrl, string $introTitle, string $introText, string $detailImageUrl,
                                string $locationText, string $openingHours, string $accessibility, string $entryInfo, string $mapDescription, string $mapImageUrl)
    {
        $this->monumentDetailId = $monumentDetailId;
        $this->monument = $monument;
        $this->heroImageUrl = $heroImageUrl;
        $this->introTitle = $introTitle;
        $this->introText = $introText;
        $this->detailImageUrl = $detailImageUrl;
        $this->locationText = $locationText;
        $this->openingHours = $openingHours;
        $this->accessibility = $accessibility;
        $this->entryInfo = $entryInfo;
        $this->mapDescription = $mapDescription;
        $this->mapImageUrl = $mapImageUrl;
    }

    // Getters
    public function getMonumentDetailId(): ?int 
    {
        return $this->monumentDetailId;
    }

    public function getMonument(): Monument 
    {
        return $this->monument;
    }

    public function getHeroImageUrl(): string 
    {
        return $this->heroImageUrl;
    }

    public function getIntroTitle(): string 
    {
        return $this->introTitle;
    }

    public function getIntroText(): string 
    {
        return $this->introText;
    }

    public function getDetailImageUrl(): string 
    {
        return $this->detailImageUrl;
    }

    public function getLocationText(): string 
    {
        return $this->locationText;
    }

    public function getOpeningHours(): string 
    {
        return $this->openingHours;
    }

    public function getAccessibility(): string 
    {
        return $this->accessibility;
    }

    public function getEntryInfo(): string 
    {
        return $this->entryInfo;
    }

    public function getMapDescription(): string 
    {
        return $this->mapDescription;
    }

    public function getMapImageUrl(): string 
    {
        return $this->mapImageUrl;
    }
}