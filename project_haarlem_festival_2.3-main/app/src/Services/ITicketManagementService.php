<?php

namespace App\Services;

use App\Models\Session;

interface ITicketManagementService{
    public function GetAllSessions(): array;
    public function createSession();
    public function editSession();
    public function deleteSession();
}