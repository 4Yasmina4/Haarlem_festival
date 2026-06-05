<?php

namespace App\Services\StoriesTicket;

interface IStoriesTicketService
{
    public function createStoriesTicket(int $sessionId, float $price, ?int $customerId): ?int;
}
