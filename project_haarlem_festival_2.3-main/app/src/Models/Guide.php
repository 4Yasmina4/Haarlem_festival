<?php
namespace App\Models;

class Guide
{
    private ?int $guideId;
    private string $guideName;

    public function __construct(?int $guideId, string $guideName)
    {
        $this->guideId = $guideId;
        $this->guideName = $guideName;
    }

    // Getters
    public function getGuideId(): ?int 
    {
        return $this->guideId;
    }

    public function getGuideName(): string 
    {
        return $this->guideName;
    }
}