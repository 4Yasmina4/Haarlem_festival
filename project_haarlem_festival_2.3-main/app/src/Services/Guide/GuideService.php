<?php
namespace App\Services\Guide;

use App\Repositories\Guide\IGuideRepository;
use App\Services\Guide\IGuideService;
use App\Models\Guide;

class GuideService implements IGuideService
{
    private IGuideRepository $guideRepository;

    public function __construct(IGuideRepository $guideRepository) 
    {
        $this->guideRepository = $guideRepository;
    }

    // Één specifieke gids ophalen
    public function getGuideByGuideId(int $guideId): ?Guide
    {
        return $this->guideRepository->getGuideByGuideId($guideId);
    }
}