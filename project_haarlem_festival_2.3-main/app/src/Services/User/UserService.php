<?php
namespace App\Services\User;

use App\Models\User;
use App\Enums\UserRole;
use App\Enums\AlphabeticalSortDirection;
use App\Repositories\User\UserRepository;
use App\Services\User\IUserService;

use DateTimeImmutable;

class UserService implements IUserService
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository) 
    {
        $this->userRepository = $userRepository;
    }

    // Methode die alle gebruikers ophaalt
    public function getAllUsers(?UserRole $filterUserRole = null, AlphabeticalSortDirection $alphabeticalSortDirection = AlphabeticalSortDirection::ASC, string $searchQuery = ''): array
    {
        return $this->userRepository->getAllUsers($filterUserRole, $alphabeticalSortDirection, $searchQuery);
    }

    // Methode die één specifieke gebruiker ophaalt op basis van de userId
    public function getUserByUserId(int $userId): ?User
    {
        return $this->userRepository->getUserByUserId($userId);
    }

    // Methode die een gebruiker aanmaakt
    public function createUser(string $firstName, string $lastName, string $email, string $userName, string $password, string $address, string $phoneNumber, string $userRole, bool $emailVerified): void
    {
        // Wachtwoord hashen
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // String omzetten naar een UserRole-enum
        $parsedUserRoleEnum = $this->parseStringToUserRoleEnum($userRole);
        
        // Stel de registratiedatum in op de huidige datum en tijd
        $currentRegistrationDate = new DateTimeImmutable();

        // Stel de datum van de wachtwoordresettoken in op de huidige datum en tijd
        $currentPasswordResetTokenDate = new DateTimeImmutable();

        // Maak een nieuwe gebruiker aan met de opgegeven gegevens
        $user = new User(null, $parsedUserRoleEnum, $email, $userName, $hashedPassword, $firstName, $lastName, $address, $phoneNumber, $currentRegistrationDate, $emailVerified, '', '', $currentPasswordResetTokenDate);

        // Roep UserRepository aan om een ​​nieuwe gebruiker toe te voegen
        $this->userRepository->createUser($user);
    }

    // Methode die een gebruiker verwijderd
    public function deleteUser(int $userId): void 
    {
        $this->userRepository->deleteUser($userId);  
    }

    // Methode die de gegevens van een gebruiker wijzigd
    public function updateUser(int $userId, string $userRole, string $email, string $userName, string $password, string $firstName, string $lastName, string $address, string $phoneNumber, bool $emailVerified, string $profilePictureUrl ): void
    {
        // Haal de bestaande gebruiker op uit de database
        $existingUser = $this->userRepository->getUserByUserId($userId);

        // Als er een nieuw wachtwoord wordt opgegeven, hash het
        if (!empty($password))
        {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        } else {
            // Als er geen nieuw wachtwoord is opgegeven, behoud dan het bestaande wachtwoord
            $passwordHash = $existingUser->getPasswordHash();
        }

        // Bijgewerkte User-object bouwen
        $updatedUser = $this->buildUpdatedUserObject($existingUser, $userRole, $email, $userName, $passwordHash, $firstName, $lastName, $address, $phoneNumber, $emailVerified, $profilePictureUrl);

        // Roep de UserRepository aan om de gebruiker bij te werken
        $this->userRepository->updateUser($updatedUser);

        // Sessievariabelen bijwerken
        $_SESSION['username'] = $updatedUser->getUsername();
        $_SESSION['userProfilePicture'] = $updatedUser->getProfilePictureUrl();
    }

    // Helper Methoden //
    // String omzetten naar een UserRole enum
    private function parseStringToUserRoleEnum(string $userRole): UserRole 
    {
        return UserRole::from($userRole);
    }

    // Helper methode die een gewijzigde User-object bouwt
    private function buildUpdatedUserObject(User $existingUser, string $userRole, string $email, string $userName, string $passwordHash, 
                                            string $firstName, string $lastName, string $address, string $phoneNumber, bool $emailVerified, string $profilePictureUrl): User
    {
        // Stel de datum van de wachtwoordresettoken in op de huidige datum en tijd
        $currentPasswordResetTokenExpiration = new DateTimeImmutable();

        // Gewijzigde Usser-object teruggeven
        return new User($existingUser->getUserId(), $this->parseStringToUserRoleEnum($userRole), $email, $userName, $passwordHash, $firstName, $lastName, 
                        $address, $phoneNumber, $existingUser->getRegistrationDate(), $emailVerified, $profilePictureUrl, '', $currentPasswordResetTokenExpiration );
    }
}