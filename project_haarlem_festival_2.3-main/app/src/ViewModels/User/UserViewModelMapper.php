<?php
namespace App\ViewModels\User;

use App\Models\User;
use App\ViewModels\User\UserDetailsViewModel;

/**
 * Class UserViewModelMapper
 * Verantwoordelijk voor het omzetten van gebruikersdomeinmodellen.
 * naar presentatiegerichte ViewModels
 */

class UserViewModelMapper
{
    /**
     * Zet een User-model naar een UserListItemViewModel.
     * @param User $user (Het domeinmodel dat gemapt moet worden)
     * @return UserListItemViewModel
    */

    public function mapUserToListItem(User $user): UserListItemViewModel
    {
        return new UserListItemViewModel(
            $user->getUserId(),
            $user->getFirstName() . ' ' . $user->getLastName(),
            $user->getEmail(),
            $user->getUserName(),
            $user->getUserRole()->value, // verwacht een string als waarde
            $user->getPhoneNumber(), 
            $user->isEmailVerified(),
            $user->getRegistrationDate()->format('d-m-Y')
        );
    }

    /**
     * @param User[] $users
     */

    public function mapUsersToList(array $users): UserListViewModel
    {
        // Maak een lege array aan waarin later alle UserListItemViewModels worden opgeslagen.
        $userItems = [];

        foreach ($users as $user)
        {
            // Roep Mapper aan om een ​​enkele gebruiker om te zetten naar een UserListItemViewModel.
            // Voeg dit ViewModel toe aan de $userItems-array.
            $userItems[] = $this->mapUserToListItem($user);
        }

        // Retourneer een lijst met UserListViewModels
        return new UserListViewModel($userItems);
    }

    /**
     * Zet één User-model naar een UserDetailsViewModel.
     * @param User $user (Het domeinmodel dat gemapt moet worden)
     * @return UserDetailsViewModel
     */
    public function mapUserModelToUserDetailsViewModel(User $user): UserDetailsViewModel
    {
        return new UserDetailsViewModel(
            $user->getUserId(),
            $user->getFirstName(),
            $user->getLastName(),
            $user->getEmail(),
            $user->getUserName(),
            $user->getPhoneNumber(),
            $user->getAddress(),
            $user->getUserRole()->value, // verwacht een string als waarde
            $user->isEmailVerified(),
            $user->getRegistrationDate()
        );
    }
}