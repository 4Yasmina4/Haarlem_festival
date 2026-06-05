<?php

namespace App\Repositories\JazzActDetail;

use App\Models\Session;
use App\Models\JazzActDetail;

interface IJazzActDetailRepository{
    public function getBySessionId(int $sessionId): ?JazzActDetail;
}