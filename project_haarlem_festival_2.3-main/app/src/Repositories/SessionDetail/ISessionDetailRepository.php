<?php

namespace App\Repositories\SessionDetail;

use App\Models\SessionDetail;

interface ISessionDetailRepository
{
    public function getBySessionId(int $sessionId): ?SessionDetail;
}
