<?php
namespace App\Repositories\EventInformation;

use App\Models\EventInformation;

interface IEventInformationRepository
{
    public function getById(int $eventInformationId): ?EventInformation;
}