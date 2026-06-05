<?php
namespace App\Controllers;

use App\Models\User;
use App\Enums\UserRole;
use App\Enums\AlphabeticalSortDirection;
use App\Controllers\BaseController;
use App\Services\User\IUserService;
use App\ViewModels\User\UserViewModelMapper;

class UserManagementController extends BaseController
{
    private IUserService $userService;
    private UserViewModelMapper $userViewModelMapper;
    
    public function __construct(IUserService $userService, UserViewModelMapper $userViewModelMapper)
    {
        $this->userService = $userService;
        $this->userViewModelMapper = $userViewModelMapper;
    }

    // Methode die alle gebruikers ophaalt (index)
    public function showAllUsers()
    {
        // Controleren of een gebruik een administrator is
        $this->redirectIfNotAdministrator();

        // Haal het gebruikersrolfilter op uit de GET-parameter
        $filterUserRole = $this->getFilterUserRoleFromGetRequest();

        // Haal de alfabetische sorteerrichting op uit de GET-parameter
        $alphabeticalSortDirection = $this->getAlphabeticalSortDirectionFromGetRequest();

        // Haal de zoekopdracht op uit de GET-parameter
        $userSearchQuery = $this->getUserSearchQueryFromGetRequest();

        // Alle gebruikers uit de database ophalen
        $users = $this->userService->getAllUsers($filterUserRole, $alphabeticalSortDirection, $userSearchQuery);

        // Zet de User-domeinmodellen om naar UserListViewModels voor gebruik in de view
        $userListViewModel = $this->userViewModelMapper->mapUsersToList($users);

        require __DIR__ . '/../Views/user/index.php';
    }

    // Methode die een formulier weergeeft voor het aanmaken van een nieuwe gebruiker
    public function showCreateForm()
    {
        // Controleren of een gebruik een administrator is
        $this->redirectIfNotAdministrator();

        // CSRF-token voorbereiden
        $this->ensureCsrfTokenExists();

        // Haal opgeslagen formuliergegevens op uit de sessie
        $savedFormData = $this->getFormDataFromSession();

        require __DIR__ . '/../Views/user/create.php';
    }

    // Methode om een ​​nieuwe gebruiker op te slaan
    public function createUser(): void
    {
        // Controleren of een gebruik een administrator is
        $this->redirectIfNotAdministrator();

        // CSRF-token valideren
        $this->validateCsrfToken();

        // Verplichte formuliervelden valideren
        $this->validateRequiredFormFields(['firstName', 'lastName', 'email', 'userName', 'password', 'address', 'phoneNumber', 'userRole'], "/admin/users/create");

        // Controleer of de ingevoerde wachtwoorden overeenkomen
        if ($_POST['password'] !== $_POST['confirmPassword'])
        {
            // Sla formuliergegevens op in de sessie om het formulier opnieuw in te vullen met ingevoerde data na een redirect
            $_SESSION['form_data'] = $_POST;

            // Toon een foutmelding en stuur de gebruiker door naar het aanmaakformulier.
            $this->redirectWithErrorMessage("Passwords do not match.", "/admin/users/create");
        }

        // Gebruiker aanmaken
        $this->userService->createUser($_POST['firstName'], $_POST['lastName'], $_POST['email'], $_POST['userName'], $_POST['password'], $_POST['address'], $_POST['phoneNumber'], $_POST['userRole'], isset($_POST['emailVerified']));

        // Toon een succesbericht en stuur de administrator door naar de gebruikerslijst.
        $this->redirectWithSuccessMessage("User has been successfully created!", "/admin/users");
    }

    // Methode om gebruikersgegevens te bekijken
    public function showUserDetails(int $userId): void
    {
        // Controleren of een gebruik een administrator is
        $this->redirectIfNotAdministrator();

        // Gebruiker ophalen uit de URL-parameters
        $user = $this->getUserFromUrlOrRedirect($userId);

        // Converteer het User-domeinmodel naar UserDetailsViewModel
        $userDetailsViewModel = $this->userViewModelMapper->mapUserModelToUserDetailsViewModel($user);

        require __DIR__ . '/../Views/user/details.php';
    }

    // Methode die een formulier weergeeft voor het verwijderen van een gebruiker
    public function showDeletePage(int $userId): void
    {
        // Controleren of een gebruik een administrator is
        $this->redirectIfNotAdministrator();

        // CSRF-token voorbereiden
        $this->ensureCsrfTokenExists();

        // Gebruiker ophalen uit de URL-parameters
        $user = $this->getUserFromUrlOrRedirect($userId);

        // Converteer het User-domeinmodel naar UserDetailsViewModel
        $userDetailsViewModel = $this->userViewModelMapper->mapUserModelToUserDetailsViewModel($user);

        // Administrator kan zichzelf niet verwijderen
        $isSelfDelete = $user->getUserId() === (int)$_SESSION['user_id'];

        require __DIR__ . '/../Views/user/delete.php';
    }

    // Methode om een ​​gebruiker te verwijderen
    public function deleteUser(int $userId): void
    {
        // Controleren of een gebruik een administrator is
        $this->redirectIfNotAdministrator();

        // CSRF-token valideren
        $this->validateCsrfToken();

        // Gebruiker ophalen uit de URL-parameters
        $user = $this->getUserFromUrlOrRedirect($userId);

        // Controleren of de administrator zichzelf probeert te verwijderen
        if ($user->getUserId() === (int)$_SESSION['user_id'])
        {
            // Foutmelding tonen en administrator redirecten naar gebruikerslijst
            $this->redirectWithErrorMessage("You cannot delete your own account.", "/admin/users");
        }

        // Gebruiker verwijderen
        $this->userService->deleteUser($user->getUserId());

        // Toon een succesbericht en stuur de administrator door naar de gebruikerslijst
        $this->redirectWithSuccessMessage("{$user->getFirstName()} {$user->getLastName()} has been successfully deleted!", "/admin/users");
    }

    // Methode die een formulier weergeeft voor het bewerken van een bestaande gebruiker
    public function showEditForm(int $userId): void 
    {
        // Controleren of een gebruik een administrator is
        $this->redirectIfNotAdministrator();

        // CSRF-token voorbereiden
        $this->ensureCsrfTokenExists();

        // Gebruiker ophalen uit de URL-parameters
        $user = $this->getUserFromUrlOrRedirect($userId);

        // Converteer het User-domeinmodel naar UserDetailsViewModel
        $userDetailsViewModel = $this->userViewModelMapper->mapUserModelToUserDetailsViewModel($user);

        // Haal opgeslagen formuliergegevens uit de sessie op om het formulier opnieuw te vullen met ingevoerde data na een redirect
        $savedFormData = $this->getFormDataFromSession();

        require __DIR__ . '/../Views/user/edit.php';
    }

    // Methode om een ​​bestaande gebruiker te bewerken
    public function updateUser(int $userId):void
    {
        // Controleren of een gebruik een administrator is
        $this->redirectIfNotAdministrator();

        // CSRF-token valideren
        $this->validateCsrfToken();

        // Gebruiker ophalen uit de URL-parameters
        $user = $this->getUserFromUrlOrRedirect($userId);

        // Verplichte formuliervelden valideren
        $this->validateRequiredFormFields(['firstName', 'lastName', 'email', 'userName', 'address', 'phoneNumber', 'userRole'], "/admin/users/{$user->getUserId()}/edit");

        // Controleer of de ingevoerde wachtwoorden overeenkomen (alleen als er een nieuw wachtwoord is opgegeven)
        if (!empty($_POST['password']) && $_POST['password'] !== $_POST['confirmPassword'])
        {
            // Sla formuliergegevens op in de sessie om het formulier opnieuw te vullen met ingevoerde data na een redirect
            $_SESSION['form_data'] = $_POST;
            
            // Toon foutmelding en stuur door naar het bewerkingsformulier
            $this->redirectWithErrorMessage("Passwords do not match.", "/admin/users/{$user->getUserId()}/edit");
        }

        // Gebruiker wijzigen
        $this->userService->updateUser($user->getUserId(), $_POST['userRole'], $_POST['email'], $_POST['userName'],$_POST['password'], $_POST['firstName'], $_POST['lastName'], 
                                        $_POST['address'], $_POST['phoneNumber'], isset($_POST['emailVerified']), '');

        // Toon een succesbericht en stuur de administrator door naar de gebruikerslijst
        $this->redirectWithSuccessMessage("{$user->getFirstName()} {$user->getLastName()} has been successfully updated!", "/admin/users");
    }

    public function showUserSettings() :void {
        //Als de gebruiker niet is ingelogd -> toon de inlogknop (button)
        //Als de gebruiker is ingelogd -> toon de gebruikersgegevens (form)
        $isUserLoggedIn = isset($_SESSION['user_id']);
        if (!$isUserLoggedIn) {
            header('Location: /login');
            exit;
        }

        $loggedInUser = $this->userService->getUserByUserId($_SESSION['user_id']);

        $folder = 'login';
        $view = __DIR__ . '/../Views/user/settings.php';
        include __DIR__ . '/../Views/partials/main.php';
    }

    public function saveUserSettings():void{
        //Valideer POST-variabelen
        $this->validateRequiredFormFields(['userId', 'username', 'email'], "/users/settings");

        $user = $this->userService->getUserByUserId($_POST['userId']);

        //Controleer of het wachtwoord en het bevestigingswachtwoord zijn ingesteld. Zo niet, stuur dan een foutmelding terug naar de instellingen
        if (isset($_POST['password']) && $_POST['password'] !== $_POST['confirmPassword']){
            $this->redirectWithErrorMessage("Passwords do not match.", "/users/settings");
        }

        //Gebruiker bijwerken met UserService
        $this->userService->updateUser($_POST['userId'], $user->getUserRole()->value, $_POST['email'], $_POST['username'], $_POST['password'], $user->getFirstName(), $user->getLastName(), $user->getAddress(), $user->getPhoneNumber(), $user->isEmailVerified(), $_POST['profilePictureUrl']);

        // Toon een succesbericht en stuur de administrator door naar de gebruikerslijst
        $this->redirectWithSuccessMessage("Changes saved!", "/users/settings");
    }


    // Helper methoden //
    private function getUserFromUrlOrRedirect(int $userId): User 
    {
        // Gebruiker ophalen via de UserService
        $user = $this->userService->getUserByUserId($userId);

        // Doorverwijzen als de gebruiker niet bestaat
        if (!$user)
        {
            $this->redirectWithErrorMessage("User not found.", "/admin/users");
        }

        // Bestaande gebruiker retourneren
        return $user;
    }

    // Hulpmethode die de filtergebruikersrol uit de GET-parameter haalt
    private function getFilterUserRoleFromGetRequest(): ?UserRole 
    {
        // Controleer of er een filtergebruikersrol in de URL voorkomt
        if(!empty($_GET['filterUserRole']))
        {
            // Zet string user rol waarde om naar een UserRole enum waarde en geef deze terug
            return UserRole::from($_GET['filterUserRole']);
        }

        // Als er geen filtergebruikersrol in de URL staat, retourneer dan null als waarde
        return null;
    }

    // Hulpmethode die de alfabetische sorteerrichting uit de GET-parameter haalt
    private function getAlphabeticalSortDirectionFromGetRequest(): AlphabeticalSortDirection 
    {
        // Controleer of de URL alfabetisch gesorteerd is
        if (!empty($_GET['alphabeticalSortDirection']))
        {
            // Zet de string ASC or DESC om naar een AlphabeticalSortDirection enum waarden en geef deze waarde terug
            return AlphabeticalSortDirection::from($_GET['alphabeticalSortDirection']);
        }

        // Als er geen alfabetische sorteerrichting in de URL is, retourneer dan standaard ASC (A-Z).
        return AlphabeticalSortDirection::ASC;
    }

    // Hulpmethode die de zoekopdracht uit de URL haalt
    private function getUserSearchQueryFromGetRequest(): string 
    {
        // Controleer of er een zoekopdracht in de URL staat
        if(!empty($_GET['search']))
        {
            // Retourneer de zoekopdracht uit de URL
            return $_GET['search'];
        }

        // Als er geen zoekopdracht in de URL staat, geef dan een lege string terug als standaardwaarde
        return '';
    }

    // Hulpmethode die opgeslagen formuliergegevens uit de sessie ophaalt en wist.
    private function getFormDataFromSession(): array 
    {
       // Controleer of er formuliergegevens in de sessie zijn opgeslagen
        if (isset($_SESSION['form_data']))
        {
            // Haal opgeslagen formuliergegevens op uit de sessie
            $savedFormData = $_SESSION['form_data'];

            // Wis de opgeslagen formuliergegevens uit de sessie
            unset($_SESSION['form_data']);
            return $savedFormData;
        }

        // Als er geen formuliergegevens zijn opgeslagen, retourneer dan standaard een lege array
        return [];
    }
}