<?php
namespace App\Models;

class Monument
{
    private ?int $monumentId;
    private int $monumentNumber;
    private string $monumentName;
    private string $monumentDescription;
    private string $monumentLocation;
    private string $monumentImageUrl;
    
    public function __construct(?int $monumentId, int $monumentNumber, string $monumentName, string $monumentDescription, string $monumentLocation, string $monumentImageUrl)
    {
        $this->monumentId = $monumentId;
        $this->monumentNumber = $monumentNumber;
        $this->monumentName = $monumentName;
        $this->monumentDescription = $monumentDescription;
        $this->monumentLocation = $monumentLocation;
        $this->monumentImageUrl = $monumentImageUrl;
    }

    // Getters
    public function getMonumentId(): ?int 
    {
        return $this->monumentId;
    }

    public function getMonumentNumber(): int 
    {
        return $this->monumentNumber;
    }

    public function getMonumentName(): string 
    {
        return $this->monumentName;
    }

    public function getMonumentDescription(): string 
    {
        return $this->monumentDescription;
    }

    public function getMonumentLocation(): string 
    {
        return $this->monumentLocation;
    }

    public function getMonumentImageUrl(): string 
    {
        return $this->monumentImageUrl;
    }
}