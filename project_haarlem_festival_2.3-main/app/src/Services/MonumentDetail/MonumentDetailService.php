<?php
namespace App\Services\MonumentDetail;

use App\Repositories\MonumentDetail\IMonumentDetailRepository;
use App\Models\MonumentDetail;

class MonumentDetailService implements IMonumentDetailService
{
    private IMonumentDetailRepository $monumentDetailRepository;

    public function __construct(IMonumentDetailRepository $monumentDetailRepository) 
    {
        $this->monumentDetailRepository = $monumentDetailRepository;
    }

    // Methode die één specifieke monumentdetail ophaald op basis van de monumentId
    public function getMonumentDetailByMonumentId(int $monumentId): ?MonumentDetail
    {
        return $this->monumentDetailRepository->getMonumentDetailByMonumentId($monumentId);
    }
}