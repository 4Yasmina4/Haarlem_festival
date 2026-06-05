<?php
namespace App\Repositories\MonumentDetail;

use App\Models\MonumentDetail;

interface IMonumentDetailRepository
{
    // Methode die één specifieke monumentdetail ophaald op basis van de monumentId
    public function getMonumentDetailByMonumentId(int $monumentId): ?MonumentDetail;
}