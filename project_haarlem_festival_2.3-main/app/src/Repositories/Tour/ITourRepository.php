<?php
namespace App\Repositories\Tour;

use App\Models\Tour;

use DateTime;

interface ITourRepository
{
    // Één specifieke tour ophalen
    public function getTourByTourId(int $tourId): ?Tour;
    // Tours ophalen op basis van de datum
    public function getToursByDate(DateTime $tourdate): array;
    // Alle tours ophalen van tussen 2 datums
    public function getToursByDateRange(DateTime $startDate, DateTime $endDate): array;
    // Tours ophalen op basis van tijdslot
    public function getToursByTimeSlot(int $timeSlot): array;
}