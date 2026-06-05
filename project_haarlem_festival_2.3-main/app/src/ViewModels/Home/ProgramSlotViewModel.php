<?php
namespace App\ViewModels\Home;

use App\Models\ProgramSlot;
use App\Models\Event;
use DateTime;

class ProgramSlotViewModel 
{
    private ProgramSlot $programSlot;
    private Event $event;
    private DateTime $startTime;
    private ?DateTime $endTime;


    public function __construct(ProgramSlot $programSlot, Event $event)
    {
        $this->programSlot = $programSlot;
        $this->event = $event;
        $this->startTime = $programSlot->getStartDateTime();
        $this->endTime = $programSlot->getEndDateTime();
    }

    // Getters
    public function getProgramSlot(): ProgramSlot
    {
        return $this->programSlot;
    }

    public function getEvent(): Event
    {
        return $this->event;
    }

    public function getLabel(): string
    {
        return $this->programSlot->getLabel();
    }

    public function getProgramSlotDescription(): string 
    {
        return $this->programSlot->getDescription();
    }


    // Formatted getters //
    public function getFormattedStartTime(): string 
    {
        return $this->startTime->format('H:i');
    }

    public function getFormattedEndTime(): string 
    {
        if ($this->endTime === null)
        {
            return '';
        }

        return $this->endTime->format('H:i');
    }

    public function getFormattedDay(): string 
    {
        return $this->startTime->format('l');
    }

    public function getFormattedDate(): string 
    {
        return $this->startTime->format('Y-m-d');
    }

    public function getFormattedTimeRange(): string 
    {
        if (!$this->endTime)
        {
            return $this->getFormattedStartTime();
        }

        return $this->getFormattedStartTime() . ' - ' . $this->getFormattedEndTime();
    }
}