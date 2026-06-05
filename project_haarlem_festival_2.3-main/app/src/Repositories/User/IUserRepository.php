<?php
namespace App\Repositories\User;

use App\Models\User;
use App\Enums\UserRole;
use App\Enums\AlphabeticalSortDirection;

interface IUserRepository
{
    public function findByEmail(string $email): ?User;
    // Methode die alle gebruikers ophaalt
    public function getAllUsers(?UserRole $filterUserRole = null, AlphabeticalSortDirection $alphabeticalSortDirection = AlphabeticalSortDirection::ASC, string $searchQuery = ''): array; 
    // Methode die één specifieke gebruiker ophaalt op basis van de userId
    public function getUserByUserId(int $userId): ?User;
    // Methode die een gebruiker aanmaakt
    public function createUser(User $user): int;
    // Methode die een gebruiker verwijderd op basis van de userId
    public function deleteUser(int $userId): void;
    // Methode die de gegevens van een gebruiker wijzigd op basis van de userId
    public function updateUser(User $user): void; 
}