<?php
namespace App\Services\TourLanguage;

use App\Models\TourLanguage;

interface ITourLanguageService
{
    // Één specifieke tour taal ophalen
    public function getTourLanguageByTourLanguageId(int $tourLanguageId): ?TourLanguage;
}