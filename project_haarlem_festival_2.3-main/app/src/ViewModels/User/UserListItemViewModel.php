<?php
namespace App\ViewModels\User;

/**
 * Class UserListItemViewModel
 * Deze ViewModel vertegenwoordigt één gebruiker in de gebruikerslijst
 */

class UserListItemViewModel
{
    private ?int $userId;
    private string $fullName;
    private string $email;
    private string $userName;
    private string $userRole;
    private string $phoneNumber;
    private bool $emailVerified;
    private string $registrationDate;

    public function __construct(?int $userId, string $fullName, string $email, string $userName, string $userRole, string $phoneNumber, bool $emailVerified, string $registrationDate)
    {
        $this->userId = $userId;
        $this->fullName = $fullName;
        $this->email = $email;
        $this->userName = $userName;
        $this->userRole = $userRole;
        $this->phoneNumber = $phoneNumber;
        $this->emailVerified = $emailVerified;
        $this->registrationDate = $registrationDate;
    }

    // Getters
    public function getUserId(): ?int 
    {
        return $this->userId;
    }

    public function getFullName(): string 
    {
        return $this->fullName;
    }

    public function getEmail(): string 
    {
        return $this->email;
    }

    public function getUserName(): string 
    {
        return $this->userName;
    }

    public function getUserRole(): string 
    {
        return $this->userRole;
    }

    public function getPhoneNumber(): string 
    {
        return $this->phoneNumber;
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
        return $this->registrationDate;
    }
}