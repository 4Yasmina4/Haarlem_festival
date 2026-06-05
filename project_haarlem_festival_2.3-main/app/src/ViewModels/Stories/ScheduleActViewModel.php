<?php

namespace App\ViewModels\Stories;

class ScheduleActViewModel
{
    private int $sessionId;
    public string $title;
    public string $location;
    public string $day;
    public string $startTime;
    public string $endTime;
    public float $price;
    public string $language;
    public string $ageCategory;
    public int $rowspan;
    public string $offsetClass;

    public function __construct(
        int $sessionId,
        string $title,
        string $location,
        string $day,
        string $startTime,
        string $endTime,
        float $price,
        string $language,
        string $ageCategory,
        int $rowspan = 1,
        string $offsetClass = ''
    ) {
        $this->sessionId   = $sessionId;
        $this->title       = $title;
        $this->location    = $location;
        $this->day         = $day;
        $this->startTime   = $startTime;
        $this->endTime     = $endTime;
        $this->price       = $price;
        $this->language    = $language;
        $this->ageCategory = $ageCategory;
        $this->rowspan     = $rowspan;
        $this->offsetClass = $offsetClass;
    }
    
    public function getSessionId(): int
    {
        return $this->sessionId;
    }
}