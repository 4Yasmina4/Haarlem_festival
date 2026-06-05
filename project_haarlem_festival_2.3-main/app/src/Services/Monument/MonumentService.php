<?php
namespace App\Services\Monument;

use App\Repositories\Monument\IMonumentRepository;
use App\Models\Monument;

class MonumentService implements IMonumentService
{
    private IMonumentRepository $monumentRepository;

    public function __construct(IMonumentRepository $monumentRepository) 
    {
        $this->monumentRepository = $monumentRepository;
    }

    // Methode die alle monumenten ophaalt
    public function getAllMonuments(): array
    {
        return $this->monumentRepository->getAllMonuments();
    }

    // Methode die een monument ophaald op basis van de monumentId
    public function getMonumentByMonumentId(int $monumentId): ?Monument
    {
        return $this->monumentRepository->getMonumentByMonumentId($monumentId);
    }
}