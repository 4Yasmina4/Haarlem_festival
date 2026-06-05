<?php
namespace App\Repositories\Guide;

use App\Models\Guide;

interface IGuideRepository
{
    // Één specifieke gids ophalen
    public function getGuideByGuideId(int $guideId): ?Guide;
}