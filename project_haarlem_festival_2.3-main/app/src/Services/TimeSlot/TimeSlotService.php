<?php
namespace App\Services\TimeSlot;

use App\Repositories\TimeSlot\ITimeSlotRepository;
use App\Services\TimeSlot\ITimeSlotService;
use App\Models\TimeSlot;

class TimeSlotService implements ITimeSlotService
{
    private ITimeSlotRepository $timeSlotRepository;

    public function __construct(ITimeSlotRepository $timeSlotRepository) 
    {
        $this->timeSlotRepository = $timeSlotRepository;
    }

    // Één specifieke tijdslot ophalen
    public function getTimeSlotByTimeSlotId(int $timeSlotId): ?TimeSlot
    {
        return $this->timeSlotRepository->getTimeSlotByTimeSlotId($timeSlotId);
    }
}