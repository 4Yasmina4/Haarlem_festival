<?php
namespace App\ViewModels\History;

use App\Services\Monument\IMonumentService; 

class VenuesViewModel 
{
    private IMonumentService $monumentService;
    private array $monuments;

    public function __construct(IMonumentService $monumentService)
    {
        $this->monumentService = $monumentService;
        $this->monuments = $monumentService->getAllMonuments();
    }

    // Getters
    public function getVenues(): array 
    {
        $venues = [];
        
        // Monumenten omzetten naar een array-formaat
        foreach ($this->monuments as $monument)
        {
            $venues[] = [
                'monument_number' => $monument->getMonumentNumber(),
                'monument_name' => $monument->getMonumentName(),
                'monument_location' => $monument->getMonumentLocation() 
            ];
        }

        return $venues;
    }
}