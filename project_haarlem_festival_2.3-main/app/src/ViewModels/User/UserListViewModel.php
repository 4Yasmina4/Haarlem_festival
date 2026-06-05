<?php
namespace App\ViewModels\User;

/**
 * Class UserListViewModel
 * Bevat een lijst met UserListItemViewModels (voor tabelweergave)
 */

class UserListViewModel
{
    /** @var UserListItemViewModel[] (Lijst van gebruikers in ViewModel-formulier) */
    private array $users;

    public function __construct(array $users)
    {
        $this->users = $users;
    }

    /**
     * Lijst met UserListItemViewModels ophalen
     * @return UserListItemViewModel[]
     */

    public function getUsers(): array
    {
        return $this->users;
    }

    /** 
     * Controleer of er gebruikers in de lijst van UserListItemViewModels staan.
     * @return bool
     */
    public function listHasUsers(): bool 
    {
        // Retourneert true als de lijst met UserListItemViewModels ten minste één gebruiker bevat.
        return count($this->users) > 0;
    }
}