<?php
namespace App\Services\TourLanguage;

use App\Repositories\TourLanguage\ITourLanguageRepository;
use App\Services\TourLanguage\ITourLanguageService;
use App\Models\TourLanguage;

class TourLanguageService implements ITourLanguageService
{
    private ITourLanguageRepository $tourLanguageRepository;

    public function __construct(ITourLanguageRepository $tourLanguageRepository) 
    {
        $this->tourLanguageRepository = $tourLanguageRepository;
    }

    // Één specifieke tour taal ophalen
    public function getTourLanguageByTourLanguageId(int $tourLanguageId): ?TourLanguage
    {
        return $this->tourLanguageRepository->getTourLanguageByTourLanguageId($tourLanguageId);
    }
}