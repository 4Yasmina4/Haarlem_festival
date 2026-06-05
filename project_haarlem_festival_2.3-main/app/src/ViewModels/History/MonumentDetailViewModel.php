<?php
namespace App\ViewModels\History;

use App\Models\MonumentDetail;
use App\Models\Monument;

class MonumentDetailViewModel 
{
    private MonumentDetail $monumentDetail;

    public function __construct(MonumentDetail $monumentDetail)
    {
        $this->monumentDetail = $monumentDetail;
    }

    // Getters
    public function getMonumentDetail(): MonumentDetail
    {
        return $this->monumentDetail;
    }

    public function getMonument(): Monument 
    {
        return $this->monumentDetail->getMonument();
    }    

     public function getHeroImageUrl(): string 
    {
        return $this->monumentDetail->getHeroImageUrl();
    }

    public function getIntroTitle(): string 
    {
        return $this->monumentDetail->getIntroTitle();
    }

    public function getIntroText(): string 
    {
        return $this->monumentDetail->getIntroText();
    }

    public function getDetailImageUrl(): string 
    {
        return $this->monumentDetail->getDetailImageUrl();
    }

    public function getLocationText(): string 
    {
        return $this->monumentDetail->getLocationText();
    }

    public function getOpeningHours(): string 
    {
        return $this->monumentDetail->getOpeningHours();
    }

    public function getAccessibility(): string 
    {
        return $this->monumentDetail->getAccessibility();
    }

    public function getEntryInfo(): string 
    {
        return $this->monumentDetail->getEntryInfo();
    }

    public function getMapDescription(): string 
    {
        return $this->monumentDetail->getMapDescription();
    }

    public function getMapImageUrl(): string 
    {
        return $this->monumentDetail->getMapImageUrl();
    }
}