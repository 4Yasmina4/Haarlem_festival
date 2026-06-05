<?php
namespace App\Models;

use DateTime;

class ProgramSlot
{
    private ?int $programSlotId;
    private int $eventId;
    private string $date;
    private string $startTime;
    private ?string $endTime;
    private string $description;
    private string $label;

    public function __construct(?int $programSlotId, int $eventId, string $date, string $startTime, ?string $endTime, string $description, string $label)
    {
        $this->programSlotId = $programSlotId;   
        $this->eventId = $eventId;   
        $this->date = $date;   
        $this->startTime = $startTime;   
        $this->endTime = $endTime;   
        $this->description = $description;   
        $this->label = $label;     
    }

    // Getters
    public function getProgramSlotId(): ?int 
    {
        return $this->programSlotId;
    }

    public function getEventId(): int 
    {
        return $this->eventId;
    }

    public function getDate(): string 
    {
        return $this->date;
    }  

    public function getStartTime(): string 
    {
        return $this->startTime;
    }  
           
    public function getEndTime(): ?string 
    {
        return $this->endTime;
    }

    public function getDescription(): string 
    {
        return $this->description;
    }

    public function getLabel(): string 
    {
        return $this->label;
    }

    public function getStartDateTime(): DateTime
    {
        return new DateTime($this->date . ' ' . $this->startTime );
    }

    public function getEndDateTime(): ?DateTime
    {
        if ($this->endTime === null)
        {
            return null;
        }
        
        return new DateTime($this->date . ' ' . $this->endTime );
    }
}