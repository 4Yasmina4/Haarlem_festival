<?php
namespace App\Services\User;

use App\Models\User;
use App\Enums\UserRole;
use App\Enums\AlphabeticalSortDirection;

interface IUserService{
    // Methode die alle gebruikers ophaalt
    public function getAllUsers(?UserRole $filterUserRole = null, AlphabeticalSortDirection $alphabeticalSortDirection = AlphabeticalSortDirection::ASC, string $searchQuery = ''): array;
    // Methode die één specifieke gebruiker ophaalt op basis van de userId
    public function getUserByUserId(int $userId): ?User;
    // Methode die een gebruiker aanmaakt
    public function createUser(string $firstName, string $lastName, string $email, string $userName, string $password, string $address, string $phoneNumber, string $userRole, bool $emailVerified): void;
    // Methode die een gebruiker verwijderd op basis van de userId
    public function deleteUser(int $userId): void;
    // Methode die de gegevens van een gebruiker wijzigd op basis van de userId
    public function updateUser(int $userId, string $userRole, string $email, string $userName, string $password, string $firstName, string $lastName, string $address, string $phoneNumber, bool $emailVerified, string $profilePictureUrl ): void;
}