<?php
namespace App\Controllers\Api;

use App\Enums\AlphabeticalSortDirection;
use App\Services\User\IUserService;
use App\Controllers\BaseController;

class UserApiController extends BaseController
{
    private IUserService $userService;

    public function __construct(IUserService $userService)
    {
        $this->userService = $userService;
    }

    // API-eindpunt dat gebruikers als JSON retourneert op basis van een zoekopdracht
    public function searchUsers(): void 
    {
        // Controleren of gebruiker een administrator is
        $this->redirectIfNotAdministrator();

        // Controleer of er een zoekopdracht in de URL staat
        if(!empty($_GET['search']))
        {
            // Sla de zoekopdracht uit de URL op
            $searchQuery = $_GET['search'];
        } else {
            // Als er geen zoekopdracht is, retourneer dan standaard een lege tekenreeks.
            $searchQuery = '';
        }

        // Haal alle gebruikers op basis van de zoekopdracht op
        $users = $this->userService->getAllUsers(null, AlphabeticalSortDirection::ASC, $searchQuery);

        // Stel de response-header in op JSON
        header('Content-Type: application/json');

        // Zet elke gebruiker om naar een array met volledige naam en e-mailadres en retourneer deze als JSON
        echo json_encode(array_map(fn($user) => [
            'fullName' => $user->getFirstName() . ' '. $user->getLastName(),
            'email' => $user->getEmail()
        ], $users));

        // Voorkom dat het script verder wordt uitgevoerd
        exit;
    }
}