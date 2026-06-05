<?php
// Dit viewmodel toont de gebruikersgegevens
namespace App\ViewModels\User;

use DateTimeImmutable;

class UserDetailsViewModel
{
    private ?int $userId;
    private string $firstName;
    private string $lastName;
    private string $email;
    private string $userName;
    private string $phoneNumber;
    private string $address;
    private string $userRole;
    private bool $emailVerified;
    private DateTimeImmutable $registrationDate;

    public function __construct(?int $userId, string $firstName, string $lastName, string $email, string $userName, 
                                string $phoneNumber, string $address, string $userRole, bool $emailVerified, DateTimeImmutable $registrationDate)
    {
        $this->userId = $userId;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->email = $email;
        $this->userName = $userName;
        $this->phoneNumber = $phoneNumber;
        $this->address = $address;
        $this->userRole = $userRole;
        $this->emailVerified = $emailVerified;
        $this->registrationDate = $registrationDate;
    }

    // Getters
    public function getUserId(): ?int 
    {
        return $this->userId;
    }

    public function getFirstName(): string 
    {
        return $this->firstName;
    }

    public function getLastName(): string 
    {
        return $this->lastName;
    }

    public function getEmail(): string 
    {
        return $this->email;
    }

    public function getUserName(): string 
    {
        return $this->userName;
    }

    public function getPhoneNumber(): string 
    {
        return $this->phoneNumber;
    }

    public function getAddress(): string 
    {
        return $this->address;
    }

    public function getUserRole(): string 
    {
        return $this->userRole;
    }

    public function isEmailVerified(): bool 
    {
        return $this->emailVerified;
    }

    public function getEmailIsVerifiedLabel(): string 
    {
        if ($this->emailVerified)
        {
            return 'Yes';
        } else {
            return 'No';
        }
    }

    public function getRegistrationDate(): string
    {
        return $this->registrationDate->format('d-m-Y');
    }

}