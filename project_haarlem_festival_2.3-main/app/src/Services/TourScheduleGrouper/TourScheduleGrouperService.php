<?php
namespace App\Services\TourScheduleGrouper;

class TourScheduleGrouperService implements ITourScheduleGrouperService
{
    // Tours groeperen op basis van datum, tijdslot en taal
    public function groupToursByDateTimeSlotLanguage(array $tours): array
    {
        $groupedTours = [];

        foreach ($tours as $tour)
        {
            $dateKey = $tour->getTourDate()->format('Y-m-d');
            $timeSlotKey = $tour->getTimeSlot()->getTimeSlotId();
            $languageKey = $tour->getTourLanguage()->getTourLanguageId();

            $groupedTours[$dateKey][$timeSlotKey][$languageKey][] = $tour;
        }

        return $groupedTours;
    }
}