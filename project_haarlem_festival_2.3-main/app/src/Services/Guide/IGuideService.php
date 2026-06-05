<?php
namespace App\Services\Guide;

use App\Models\Guide;

interface IGuideService
{
    // Één specifieke gids ophalen
    public function getGuideByGuideId(int $guideId): ?Guide;
}