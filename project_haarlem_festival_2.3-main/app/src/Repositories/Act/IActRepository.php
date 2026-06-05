<?php

namespace App\Repositories\Act;

use App\Models\Act;

interface IActRepository
{
    public function getBySessionIds(array $sessionIds): array;
    public function getById(int $actId): ?Act;
}
