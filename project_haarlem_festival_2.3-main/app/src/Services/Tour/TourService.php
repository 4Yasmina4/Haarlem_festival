<?php
namespace App\Services\Tour;

use App\Repositories\Tour\ITourRepository;
use App\Services\Tour\ITourService;
use App\Models\Tour;

use DateTime;

class TourService implements ITourService
{
    private ITourRepository $tourRepository;

    public function __construct(ITourRepository $tourRepository) 
    {
        $this->tourRepository = $tourRepository;
    }

    // Één specifieke tour ophalen
    public function getTourByTourId(int $tourId): ?Tour
    {
        return $this->tourRepository->getTourByTourId($tourId);
    }

    // Tours ophalen op basis van de datum
    public function getToursByDate(DateTime $tourdate): array
    {
        return $this->tourRepository->getToursByDate($tourdate);
    }

    // Alle tours ophalen van tussen 2 datums
    public function getToursByDateRange(DateTime $startDate, DateTime $endDate): array 
    {
        return $this->tourRepository->getToursByDateRange($startDate, $endDate);
    }

    // Tours ophalen op basis van tijdslot
    public function getToursByTimeSlot(int $timeSlot): array
    {
        return $this->tourRepository->getToursByTimeSlot($timeSlot);
    }
}