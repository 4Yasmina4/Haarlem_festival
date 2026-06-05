<?php
namespace App\Services\PersonalProgram;

interface IPersonalProgramService
{
    public function getTicketsForUser(int $customerId): array;
}