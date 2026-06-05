<?php
namespace App\Repositories\TourLanguage;

use App\Models\TourLanguage;

interface ITourLanguageRepository
{
    // Één specifieke taal ophalen voor de tour
    public function getTourLanguageByTourLanguageId(int $tourLanguageId): ?TourLanguage;
}