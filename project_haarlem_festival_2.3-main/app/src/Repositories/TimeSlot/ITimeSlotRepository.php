<?php
namespace App\Repositories\TimeSlot;

use App\Models\TimeSlot;

interface ITimeSlotRepository
{
    // Één specifieke tijdslot ophalen
    public function getTimeSlotByTimeSlotId(int $timeSlotId): ?TimeSlot;
}