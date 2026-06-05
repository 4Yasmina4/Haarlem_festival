<?php

namespace App\Services;

use App\Models\Session;
use App\ViewModels\Jazz\JazzActViewModel;

interface IJazzService{
    public function GetSessionsByEventId(int $eventId): array;
    public function GetSessionById(int $sessionId): ?Session;
    public function addTicketToCart(int $sessionId): ?int;
    public function getJazzActViewModel($sessionId): JazzActViewModel;
}