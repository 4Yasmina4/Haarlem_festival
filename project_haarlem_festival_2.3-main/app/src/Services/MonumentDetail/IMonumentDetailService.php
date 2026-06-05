<?php
namespace App\Services\MonumentDetail;

use App\Models\MonumentDetail;

interface IMonumentDetailService{
   // Methode die één specifieke monumentdetail ophaald op basis van de monumentId
    public function getMonumentDetailByMonumentId(int $monumentId): ?MonumentDetail;
}