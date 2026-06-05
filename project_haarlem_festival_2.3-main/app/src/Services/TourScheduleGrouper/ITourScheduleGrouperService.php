<?php
namespace App\Services\TourScheduleGrouper;

interface ITourScheduleGrouperService
{
    // Tours groeperen op basis van datum, tijdslot en taal
    public function groupToursByDateTimeSlotLanguage(array $tours): array;
}