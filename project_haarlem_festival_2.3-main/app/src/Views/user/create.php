<?php 
    use App\Enums\UserRole;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User </title>

    <!-- Link naar Bootstrap en Bootstrap-iconen -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <!-- Toon meldingen via alerts.php -->
    <?php require __DIR__ . '/../partials/alerts.php'; ?>
    
    <div class="container mt-4">
        <!-- Titel -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="text-primary fw-semibold">Create User</h1>
        </div>

        <!-- Gebruiker aanmaken formulier -->
        <form method="POST" action="/admin/users/create">
            <!-- CSRF-token voor beveiliging-->
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

            <!-- Melding over verplichte velden -->
            <p class="text-muted fw-medium mb-3">
                Field marked with <i class="bi bi-asterisk text-danger small"></i> are required.
            </p>

            <!-- Voornaam -->
            <div class="mb-3">
                <label for="firstName" class="form-label text-primary fw-semibold">First name <i class="bi bi-asterisk text-danger small"></i></label>
                <input type="text" class="form-control border-secondary" id="firstName" name="firstName" placeholder="Enter a first name"
                       value="<?= htmlspecialchars($savedFormData['firstName'] ?? '') ?>" required>
            </div>

            <!-- Achternaam -->
            <div class="mb-3">
                <label for="lastName" class="form-label text-primary fw-semibold">Last name <i class="bi bi-asterisk text-danger small"></i></label>
                <input type="text" class="form-control border-secondary" id="lastName" name="lastName" placeholder="Enter a last name" 
                       value="<?= htmlspecialchars($savedFormData['lastName'] ?? '') ?>" required>
            </div>

            <!-- Gebruikersnaam -->
            <div class="mb-3">
                <label for="userName" class="form-label text-primary fw-semibold">Username <i class="bi bi-asterisk text-danger small"></i></label>
                <input type="text" class="form-control border-secondary" id="userName" name="userName" placeholder="Enter a username" 
                       value="<?= htmlspecialchars($savedFormData['userName'] ?? '') ?>" required>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label text-primary fw-semibold">Email <i class="bi bi-asterisk text-danger small"></i></label>
                <input type="email" class="form-control border-secondary" id="email" name="email" placeholder="Enter an email address" 
                       value="<?= htmlspecialchars($savedFormData['email'] ?? '') ?>" required>
            </div>

            <!-- Wachtwoord -->
            <div class="mb-3">
                <label for="password" class="form-label text-primary fw-semibold">Password <i class="bi bi-asterisk text-danger small"></i></label>
                <input type="password" class="form-control border-secondary" id="password" name="password" placeholder="Enter a password" required>
            </div>

            <!-- Bevestig wachtwoord -->
            <div class="mb-3">
                <label for="confirmPassword" class="form-label text-primary fw-semibold">Confirm password <i class="bi bi-asterisk text-danger small"></i></label>
                <input type="password" class="form-control border-secondary" id="confirmPassword" name="confirmPassword" placeholder="Confirm the entered password" required>
            </div>

            <!-- Telefoonnummer -->
            <div class="mb-3">
                <label for="phoneNumber" class="form-label text-primary fw-semibold">Phone number <i class="bi bi-asterisk text-danger small"></i></label>
                <input type="text" class="form-control border-secondary" id="phoneNumber" name="phoneNumber" placeholder="Enter a phone number" 
                      value="<?= htmlspecialchars($savedFormData['phoneNumber'] ?? '') ?>" required>
            </div>

            <!-- Adres -->
            <div class="mb-3">
                <label for="address" class="form-label text-primary fw-semibold">Address <i class="bi bi-asterisk text-danger small"></i></label>
                <input type="text" class="form-control border-secondary" id="address" name="address" placeholder="Enter an address" 
                       value="<?= htmlspecialchars($savedFormData['address'] ?? '') ?>" required>
            </div>

            <!-- Gebruikersrol -->
            <div class="mb-3">
                <label for="userRole" class="form-label text-primary fw-semibold">User role <i class="bi bi-asterisk text-danger small"></i></label>
                <select class="form-select border-secondary" id="userRole" name="userRole" required>
                    <option value="" disabled selected>Select a user role</option>
                    <?php foreach (UserRole::cases() as $userRole): ?>
                        <option value="<?= $userRole->value ?>" <?= ($savedFormData['userRole'] ?? '') === $userRole->value ? 'selected' : '' ?>>
                            <?= $userRole->value ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Email geverifieerd -->
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="emailVerified" name="emailVerified" <?= isset($savedFormData['emailVerified']) ? 'checked' : '' ?>>
                <label class="form-check-label text-primary fw-semibold" for="emailVerified">Email verified</label>
            </div>

            <!-- Knoppen (Terug naar gebruikerslijst & Gebruiker aanmaken) -->
            <!-- De knop 'Back to user list' verschijnt op kleinere schermen boven de knop 'Create user' -->
            <div class="mb-3 mt-5 d-flex flex-column flex-md-row justify-content-between gap-2">
                <a href="/admin/users" class="btn btn-secondary d-flex align-items-center justify-content-center gap-1 order-2 order-md-1">
                    <i class="bi bi-arrow-left me-1"></i> Back to user list
                </a>
                <button type="submit" class="btn btn-success order-1 order-md-2 d-flex align-items-center justify-content-center">
                    <i class="bi bi-person-plus me-1"></i> Create user
                </button>
            </div>
        </form>
    </div>

    <!-- Bootstrap javascript link + toast script aanroepen  -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/toasts.js"></script>

</body>
</html>