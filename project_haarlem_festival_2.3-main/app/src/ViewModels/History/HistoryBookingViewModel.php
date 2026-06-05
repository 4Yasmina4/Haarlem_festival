<?php
namespace App\ViewModels\History;

use App\Models\Tour;
use App\Models\Monument;

class HistoryBookingViewModel 
{
    private array $tours;
    private array $monuments;

    public function __construct(array $tours, array $monuments)
    {
        $this->tours = $tours;
        $this->monuments = $monuments;
    }

    // Getters
    public function getTours(): array
    {
        return $this->tours;
    }

    public function getMonuments(): array 
    {
        return $this->monuments;
    }

    // Formatted getters
    public function getFormattedRegularPrice(): string 
    {
        return '€' . number_format($this->tours[0]->getRegularPrice(), 2);
    }

    public function getFormattedFamilyPrice(): string 
    {
        return '€' . number_format($this->tours[0]->getFamilyPrice(), 2);
    }

    public function getGroupedTimeSlots(): array
    {
        $groupedTimeSlots = [];
        foreach ($this->tours as $tour)
        {
            $date = $tour->getTourDate()->format('l d F');
            $time = $tour->getTimeSlot()->getStartTime()->format('H:i');
            $groupedTimeSlots[$date][] = $time;
        }
        return $groupedTimeSlots;
    }

    public function getFormattedGroupedTimeSlots(): array 
    {
        $formattedTimeSlots = [];
        foreach ($this->getGroupedTimeSlots() as $date => $times)
        {
            $formattedTimeSlots[$date] = implode(' • ', array_unique($times));
        }
        
        return $formattedTimeSlots;
    }

    public function getStartMonument(): Monument 
    {
        return $this->monuments[0];
    }

    public function getBreakMonument(): Monument 
    {
        return $this->monuments[4];
    }
}