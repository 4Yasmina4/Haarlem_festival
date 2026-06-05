<?php
namespace App\Models;

use DateTime;

class TimeSlot
{
    private ?int $timeSlotId;
    private DateTime $startTime;
    private DateTime $endTime;

    public function __construct(?int $timeSlotId, DateTime $startTime, DateTime $endTime)
    {
        $this->timeSlotId = $timeSlotId;
        $this->startTime = $startTime;
        $this->endTime = $endTime;
    }

    // Getters
    public function getTimeSlotId(): ?int 
    {
        return $this->timeSlotId;
    }

    public function getStartTime(): DateTime 
    {
        return $this->startTime;
    }

    public function getEndTime(): DateTime 
    {
        return $this->endTime;
    }
}