<?php
namespace App\ViewModels\PersonalProgram;

class PersonalProgramCardViewModel
{
    private string $eventName;
    private string $typeName;
    private string $sessionName;
    private string $location;
    private string $day;
    private string $month;
    private string $startTime;
    private string $endTime;
    private ?string $imageUrl;
    private ?string $moreInfoUrl;

    public function __construct(
        string $eventName,
        string $typeName,
        string $sessionName,
        string $location,
        string $day,
        string $month,
        string $startTime,
        string $endTime,
        ?string $imageUrl,
        ?string $moreInfoUrl
    ) {
        $this->eventName    = $eventName;
        $this->typeName     = $typeName;
        $this->sessionName  = $sessionName;
        $this->location     = $location;
        $this->day          = $day;
        $this->month        = $month;
        $this->startTime    = $startTime;
        $this->endTime      = $endTime;
        $this->imageUrl     = $imageUrl;
        $this->moreInfoUrl  = $moreInfoUrl;
    }

    public function getEventName(): string 
    {
         return $this->eventName; 
    }
    public function getTypeName(): string 
    { 
        return $this->typeName; 
    }
    public function getSessionName(): string 
    { 
        return $this->sessionName; 
    }
    public function getLocation(): string 
    { 
        return $this->location; 
    }
    public function getDay(): string 
    { 
        return $this->day; 
    }
    public function getMonth(): string 
    {
        return $this->month; 
    }
    public function getStartTime(): string 
    { 
        return $this->startTime; 
    }
    public function getEndTime(): string 
    { 
        return $this->endTime; 
    }
    public function getImageUrl(): ?string 
    { 
        return $this->imageUrl; 
    }
    public function getMoreInfoUrl(): ?string 
    { 
        return $this->moreInfoUrl; 
    }
}