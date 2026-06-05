<?php 
    use App\Enums\UserRole;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit user details</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    <!-- Toon meldingen via alerts.php -->
    <?php require __DIR__ . '/../partials/alerts.php'; ?>
    
    <div class="container mt-4">
        <h2 class="text-primary fw-semibold mt-4">Edit user details</h2>
        <form method="POST" action="/admin/users/<?= $userDetailsViewModel->getUserId() ?>/edit">
            <!-- Bescherming tegen misleidende URL-formulieren (CSRF-token) -->
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            <!-- De gegevens worden opgehaald en aangepast op basis van de userId -->
            <input type="hidden" name="userId" value="<?= $userDetailsViewModel->getUserId() ?>">

            <!-- Melding over verplichte velden -->
            <p class="text-muted fw-medium mb-3">
                Field marked with <i class="bi bi-asterisk text-danger small"></i> are required.
            </p>          

            <!-- Voornaam -->
            <div class="mb-3">
                <label for="firstName" class="form-label">First name <i class="bi bi-asterisk text-danger small"></i></label>
                <input type="text" class="form-control" id="firstName" name="firstName" value="<?= htmlspecialchars($savedFormData['firstName'] ?? $userDetailsViewModel->getFirstName()) ?>" required>
            </div>

            <!-- Achternaam -->
            <div class="mb-3">
                <label for="lastName" class="form-label">Last name <i class="bi bi-asterisk text-danger small"></i></label>
                <input type="text" class="form-control" id="lastName" name="lastName" value="<?= htmlspecialchars($savedFormData['lastName'] ?? $userDetailsViewModel->getLastName()) ?>" required>
            </div>

            <!-- Gebruikersnaam -->
            <div class="mb-3">
                <label for="userName" class="form-label">Username <i class="bi bi-asterisk text-danger small"></i></label>
                <input type="text" class="form-control" id="userName" name="userName" value="<?= htmlspecialchars($savedFormData['userName'] ?? $userDetailsViewModel->getUserName()) ?>" required>
            </div>

            <!-- Adres -->
            <div class="mb-3">
                <label for="address" class="form-label">Address <i class="bi bi-asterisk text-danger small"></i></label>
                <input type="text" class="form-control" id="address" name="address" value="<?= htmlspecialchars($savedFormData['address'] ?? $userDetailsViewModel->getAddress()) ?>" required>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email <i class="bi bi-asterisk text-danger small"></i></label>
                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($savedFormData['email'] ?? $userDetailsViewModel->getEmail()) ?>" required>
            </div>

            <!-- Wachtwoord -->
            <div class="mb-3">
                <label for="password" class="form-label">Password </label>
                <input type="password" class="form-control" id="password" name="password">
            </div>

            <!-- Bevestig wachtwoord -->
            <div class="mb-3">
                <label for="confirmPassword" class="form-label">Confirm password </label>
                <input type="password" class="form-control" id="confirmPassword" name="confirmPassword">
            </div>

            <!-- Telefoonnummer -->
            <div class="mb-3">
                <label for="phoneNumber" class="form-label">Phone number <i class="bi bi-asterisk text-danger small"></i></label>
                <input type="text" class="form-control" id="phoneNumber" name="phoneNumber" value="<?= htmlspecialchars($savedFormData['phoneNumber'] ?? $userDetailsViewModel->getPhoneNumber()) ?>" required>
            </div>

            <!-- Gebruikersrol -->
            <div class="mb-3">
                <label for="userRole" class="form-label">User role <i class="bi bi-asterisk text-danger small"></i></label>
                <select class="form-select" id="userRole" name="userRole" required>
                    <option value="" disabled>Select a user role</option>
                    <?php foreach (UserRole::cases() as $userRole): ?>
                        <option value="<?= $userRole->value ?>" <?= ($savedFormData['userRole'] ?? $userDetailsViewModel->getUserRole()) === $userRole->value ? 'selected' : '' ?>>
                            <?= $userRole->value ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Email geverifieerd -->
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="emailVerified" name="emailVerified" 
                    <?= isset($savedFormData['emailVerified']) ? 'checked' : ($userDetailsViewModel->isEmailVerified() ? 'checked' : '') ?>>
                <label class="form-check-label text-primary fw-semibold" for="emailVerified">Email verified</label>
            </div>

            <!-- Knoppen (Terug naar gebruikerslijst & wijzigingen opslaan) -->
            <!-- De knop 'Back to user list' verschijnt op kleinere schermen boven de knop 'Save changes' -->
            <div class="mb-3 mt-5 d-flex flex-column flex-md-row justify-content-between gap-2">
                <a href="/admin/users" class="btn btn-secondary d-flex align-items-center justify-content-center gap-1 order-2 order-md-1">
                    <i class="bi bi-arrow-left me-1"></i> Back to user list
                </a>
                <button type="submit" class="btn btn-success order-1 order-md-2 d-flex align-items-center justify-content-center">
                    <i class="bi bi-floppy me-1"></i> Save changes
                </button>
            </div>
        </form>
    </div>

    <!-- Bootstrap javascript link + toast script aanroepen -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/toasts.js"></script>

</body>
</html>