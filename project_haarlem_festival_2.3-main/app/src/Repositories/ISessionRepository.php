<?php

namespace App\Repositories;

use App\Models\Session;

interface ISessionRepository{
    public function GetByEventId(int $eventId): array;
    public function Edit(Session $session): bool;
    public function Create(Session $session): int;
    public function getById(int $id): ?Session;
    public function getAll(): array;
    public function delete(int $id): bool;
    public function getAllSessionsWithEventNames(): array;
    public function getSessionsByName(string $name): array;
    public function getSessionByDateTimeAndLanguage(string $date, string $time, string $language): ?Session;
}