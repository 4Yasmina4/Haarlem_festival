<?php
namespace App\Services\TimeSlot;

use App\Models\TimeSlot;

interface ITimeSlotService
{
    // Één specifieke tijdslot ophalen
    public function getTimeSlotByTimeSlotId(int $timeSlotId): ?TimeSlot;
}