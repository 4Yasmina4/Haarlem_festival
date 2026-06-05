<?php
namespace App\Repositories\Monument;

use App\Models\Monument;

interface IMonumentRepository
{
    // Methode die alle monumenten ophaalt
    public function getAllMonuments(): array;
    // Methode die een monument ophaald op basis van de monumentId
    public function getMonumentByMonumentId(int $monumentId): ?Monument;
}