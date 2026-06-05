<?php

namespace App\Services\Stories;

interface IScheduleService
{
    // Bouwt het rooster met sessions en bijbehorende acts
    public function getSchedule(string $activeDay): array;
}
