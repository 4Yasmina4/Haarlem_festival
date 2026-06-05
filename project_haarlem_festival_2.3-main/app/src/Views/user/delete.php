<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete user</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2 class="text-danger fw-semibold mt-4">Delete user</h2>

        <?php if ($isSelfDelete): ?>
            <div class="alert alert-danger">
                You cannot delete your own account.
            </div>
        <?php else: ?>
            <!-- Waarschuwing -->
            <div class="alert alert-danger"> 
                Are you sure you want to delete this user? This action cannot be undone.
            </div>
        <?php endif; ?>

        <!-- Kaart met gegevens van de geselecteerde gebruiker -->
        <div class="card mb-3">
            <div class="card-body">
                <dl class="row mb-0">
                    <!-- Voornaam -->
                    <dt class="col-sm-3 fw-bold text-danger">First name</dt>
                    <dd class="col-sm-9"><?= htmlspecialchars($userDetailsViewModel->getFirstName()) ?></dd>

                    <!-- Achternaam -->
                    <dt class="col-sm-3 fw-bold text-danger"> Last name </dt>
                    <dd class="col-sm-9"><?= htmlspecialchars($userDetailsViewModel->getLastName()) ?></dd>

                    <!-- Gebruikersnaam -->
                    <dt class="col-sm-3 fw-bold text-danger"> Username </dt>
                    <dd class="col-sm-9"><?= htmlspecialchars($userDetailsViewModel->getUserName()) ?></dd>

                    <!-- Email -->
                    <dt class="col-sm-3 fw-bold text-danger"> Email </dt>
                    <dd class="col-sm-9"><?= htmlspecialchars($userDetailsViewModel->getEmail()) ?></dd>

                    <!-- Telefoonnnummer -->
                    <dt class="col-sm-3 fw-bold text-danger"> Phone number </dt>
                    <dd class="col-sm-9"><?= htmlspecialchars($userDetailsViewModel->getPhoneNumber()) ?></dd>

                    <!-- Adres -->
                    <dt class="col-sm-3 fw-bold text-danger"> Address </dt>
                    <dd class="col-sm-9"><?= htmlspecialchars($userDetailsViewModel->getAddress()) ?></dd>

                    <!-- Gebruikersrol -->
                    <dt class="col-sm-3 fw-bold text-danger"> User role </dt>
                    <dd class="col-sm-9"><?= htmlspecialchars($userDetailsViewModel->getUserRole()) ?></dd>

                    <!-- Registratiedatum -->
                    <dt class="col-sm-3 fw-bold text-danger"> Registration date </dt>
                    <dd class="col-sm-9"><?= htmlspecialchars($userDetailsViewModel->getRegistrationDate()) ?></dd>
                </dl>
            </div>
        </div>

        <form method="POST" action="/admin/users/<?= $userDetailsViewModel->getUserId() ?>/delete">
            <!-- Bescherming tegen misleidende URL-formulieren (CSRF-token) -->
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            <!-- De gegevens worden opgehaald en aangepast op basis van de userId -->
            <input type="hidden" name="userId" value="<?= $userDetailsViewModel->getUserId() ?>">

            <div class="mb-3 mt-5 d-flex flex-column flex-md-row justify-content-between gap-2">
                <!-- Annuleerknop: op grote schermen aan de linkerkant, op kleine schermen onder de knop 'Yes, delete' -->
                <a href="/admin/users" class="btn btn-secondary d-flex align-items-center justify-content-center gap-1 order-2 order-md-1">
                    <i class="bi bi-arrow-left me-1"></i> Cancel
                </a>
                
                <!-- Verwijderknop: op grote schermen aan de rechterkant, op kleine schermen boven de 'Cancel'-knop -->
                <button type="submit" class="btn btn-danger order-1 order-md-2 d-flex align-items-center justify-content-center" <?= $isSelfDelete ? 'disabled' : '' ?>>
                    <i class="bi bi-trash me-1"></i>Yes, delete
                </button>
            </div>
        </form>
    </div>

    <!-- Call Bootstrap JavaScript link -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>