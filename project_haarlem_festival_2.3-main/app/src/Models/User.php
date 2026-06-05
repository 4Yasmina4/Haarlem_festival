<?php
namespace App\Models;

use App\Enums\UserRole;
use DateTimeImmutable;

class User
{
    private ?int $userId;
    private UserRole $userRole;
    private string $email;
    private string $userName;
    private string $passwordHash;
    private string $firstName;
    private string $lastName;
    private string $address;
    private string $phoneNumber;
    private DateTimeImmutable $registrationDate;
    private bool $emailVerified;
    private string $profilePictureUrl;
    private string $passwordResetToken;
    private DateTimeImmutable $passwordResetExpiration;

    public function __construct(?int $userId, UserRole $userRole, string $email, string $userName, string $passwordHash, string $firstName, string $lastName, string $address, 
                                string $phoneNumber, DateTimeImmutable $registrationDate, bool $emailVerified, string $profilePictureUrl, string $passwordResetToken, DateTimeImmutable $passwordResetExpiration)
    {
        $this->userId = $userId;
        $this->userRole = $userRole;
        $this->email = $email;
        $this->userName = $userName;
        $this->passwordHash = $passwordHash;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->address = $address;
        $this->phoneNumber = $phoneNumber;
        $this->registrationDate = $registrationDate;
        $this->emailVerified = $emailVerified;
        $this->profilePictureUrl = $profilePictureUrl;
        $this->passwordResetToken = $passwordResetToken;
        $this->passwordResetExpiration = $passwordResetExpiration;
    }

    // Getters
    public function getUserId(): ?int 
    {
        return $this->userId;
    }

    public function getUserRole(): UserRole 
    {
        return $this->userRole;
    }

    public function getEmail(): string 
    {
        return $this->email;
    }

    public function getUserName(): string 
    {
        return $this->userName;
    }

    public function getPasswordHash(): string 
    {
        return $this->passwordHash;
    }

    public function getFirstName(): string 
    {
        return $this->firstName;
    }

    public function getLastName(): string 
    {
        return $this->lastName;
    }

    public function getAddress(): string 
    {
        return $this->address;
    }
    
    public function getPhoneNumber(): string 
    {
        return $this->phoneNumber;
    }

    public function getRegistrationDate(): DateTimeImmutable 
    {
        return $this->registrationDate;
    }

    public function getProfilePictureUrl(): string 
    {
        return $this->profilePictureUrl;
    }

    public function getPasswordResetToken(): string 
    {
        return $this->passwordResetToken;
    }

    public function getPasswordResetExpiration(): DateTimeImmutable 
    {
        return $this->passwordResetExpiration;
    }

    public function isEmailVerified(): bool 
    {
        return $this->emailVerified;
    }

    //Setters

    public function setPasswordHash(string $passwordHash): void{
        $this->passwordHash = $passwordHash;
    }
}