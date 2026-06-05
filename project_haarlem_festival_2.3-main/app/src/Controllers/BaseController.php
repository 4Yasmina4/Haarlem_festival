<?php
namespace App\Controllers;

use App\Enums\UserRole;

class BaseController
{
    // Gebruikersrollen controleren
    protected function redirectIfNotAssignedUserRole(UserRole $userRole): void
    {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== $userRole->value)
        {
            // Toon foutmelding en stuur door naar de inlogpagina
            $this->redirectWithErrorMessage("You do not have access.", "/login");
        }
    }

    // Controleren of gebruiker een administrator is
    protected function redirectIfNotAdministrator(): void
    {
        $this->redirectIfNotAssignedUserRole(UserRole::Administrator);
    }

    // Doorverwijzen bij een fout met een foutmelding
    protected function redirectWithErrorMessage(string $errorMessage, string $path): void
    {
        $_SESSION['error'] = $errorMessage;
        header("Location: $path");
        exit;
    }

    // Toon een succesbericht en stuur door naar een andere gebruiker
    protected function redirectWithSuccessMessage(string $successMessage, string $path): void
    {
        $_SESSION['success'] = $successMessage;
        header("Location: $path");
        exit;
    }

    // CSRF-token valideren //
    protected function validateCsrfToken(): void
    {
        // 1. Het formulier moet een CSRF-token bevatten.
        // 2. De sessie moet een CSRF-token bevatten.
        // 3. Beide tokens moeten exact overeenkomen.
        // 4. Als een van deze controles mislukt -> mogelijke CSRF-aanval -> onmiddellijke blokkering
        if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token'])
        {
            // Toon foutmelding en stuur door naar de homepage (/)
            $this->redirectWithErrorMessage("Invalid security token.", "/");
        }

        // Token onmiddellijk ongeldig maken
        unset($_SESSION['csrf_token']);

        // Nieuwe token voorbereiden voor de volgende request
        $this->regenerateCsrfToken();
    }

    // Controleren of CSRF-token al in gebruik is
    protected function ensureCsrfTokenExists(): void 
    {
        if (!isset($_SESSION['csrf_token']))
        {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    // Nieuw CSRF-token aanmaken en slaat deze op in de sessie
    protected function regenerateCsrfToken(): void 
    {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    // Verplichte formuliervelden valideren
    protected function validateRequiredFormFields(array $requiredFormFields, string $redirectPath): void 
    {
        foreach ($requiredFormFields as $formField)
        {
            // Als een verplicht formulierveld leeg is, toon dan een foutmelding en stuur de gebruiker door.
            if(empty($_POST[$formField]))
            {
                $this->redirectWithErrorMessage("Please fill in all required fields.", $redirectPath);
            }
        }
    }
}