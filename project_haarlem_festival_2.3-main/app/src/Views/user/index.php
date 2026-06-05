<?php 
    use App\Enums\UserRole;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User management</title>

    <!-- Link naar Bootstrap & Bootstrap iconen -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <!-- Toon meldingen via alerts.php -->
    <?php require __DIR__ . '/../partials/alerts.php'; ?>

    <div class="container mt-4">
        <!-- Rij 1: titel (links) + zoekbalk (midden) + uitlogknop (rechts) -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-2 mt-5 gap-2">
            <!-- Titel -->
            <h1 class="text-primary fw-semibold mb-0">User management</h1>

            <!-- Zoekbalk -->
            <form method="GET" action="/admin/users" class="d-flex gap-2 flex-grow-1 mx-md-3">
                <!-- Houd actieve filters actief tijdens het zoeken -->
                <input type="hidden" name="filterUserRole" value="<?= htmlspecialchars($_GET['filterUserRole'] ?? '') ?>">
                <input type="hidden" name="alphabeticalSortDirection" value="<?= htmlspecialchars($_GET['alphabeticalSortDirection'] ?? '') ?>">

                <input type="text" name="search" class="form-control shadow-sm" placeholder="Search by name or email..."
                       value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" list="userSuggestions">
                
                <!-- Suggestielijst wordt dynamisch gevuld via userSearch.js -->
                <datalist id="userSuggestions"></datalist>
                
                <button type="submit" class="btn btn-primary shadow-sm">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            <!-- Rechts: Uitlogknop -->
            <form method="POST" action="/logout" class="flex-shrink-0 d-grid d-md-block">
                <button type="submit" class="btn btn-danger shadow-sm w-100 w-md-auto d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>

        <!-- Rij 2: Terug naar gebruikerslijst-knop (links) + filters & gebruiker aanmaken-knop (rechts)-->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-2 mt-5 gap-2">
            <!-- Back to admin panel knop -->
            <a href="/admin" class="btn btn-secondary shadow-sm d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-arrow-left"></i> Back to admin panel
            </a>

            <!-- Filter + sorteren + knop voor het aanmaken van een gebruiker -->
            <div class="d-flex flex-column flex-md-row gap-2 align-items-md-center">
                <!-- Filteren op gebruikersrol -->
                <form method="GET" action="/admin/users" class="w-100 w-md-auto">
                    <select class="form-select border-primary shadow-sm" id="filterUserRole" name="filterUserRole" onchange="this.form.submit()">
                        <option value="">All roles</option>
                        <?php foreach (UserRole::cases() as $userRole): ?>
                            <option value="<?= $userRole->value ?>" <?= ($_GET['filterUserRole'] ?? '') === $userRole->value ? 'selected' : '' ?>>
                                <?= $userRole->value ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>

                <!-- Sorteren op achternaam -->
                <form method="GET" action="/admin/users" class="w-100 w-md-auto">
                    <!-- Behoud het filter voor de actieve gebruikersrol bij het wijzigen van de sorteerrichting -->
                    <input type="hidden" name="filterUserRole" value="<?= htmlspecialchars($_GET['filterUserRole'] ?? '') ?>">
                    <select class="form-select border-secondary shadow-sm" id="alphabeticalSortDirection" name="alphabeticalSortDirection" onchange="this.form.submit()">
                        <!-- ASC (A-Z) -->
                        <option value="ASC" <?= ($_GET['alphabeticalSortDirection'] ?? 'ASC') === 'ASC' ? 'selected' : '' ?>>
                            Last Name (A-Z)
                        </option>

                        <!-- DESC (Z-A) -->
                        <option value="DESC" <?= ($_GET['alphabeticalSortDirection'] ?? '') === 'DESC' ? 'selected' : '' ?>>
                            Last Name (Z-A)
                        </option>
                    </select>
                </form>

                <!-- Knop 'Create user' -->
                <a href="/admin/users/create" class="btn btn-success w-100 w-md-auto shadow-sm d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-person-plus"></i> Create user
                </a> 
            </div>
        </div>
        
        <!-- Melding als er geen gebruikers worden gevonden voor een specifieke gebruikersrol of zoekopdracht -->
        <?php if (!$userListViewModel->listHasUsers()): ?>
            <div class="alert alert-info">
                <?php if (!empty($_GET['search'])): ?>
                    No users found for "<?= htmlspecialchars($_GET['search']) ?>".
                <?php else: ?>
                    No users found for this role.
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Kaarten voor kleine schermen -->
        <div class="d-md-none">
            <?php foreach ($userListViewModel->getUsers() as $user): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title text-primary"><?= htmlspecialchars($user->getFullName()) ?></h5>
                    <p class="card-text"><strong>Email:</strong> <?= htmlspecialchars($user->getEmail()) ?></p>
                    <p class="card-text"><strong>Username:</strong> <?= htmlspecialchars($user->getUserName()) ?></p>
                    <p class="card-text"><strong>Role:</strong> <?= htmlspecialchars($user->getUserRole()) ?></p>
                    <p class="card-text"><strong>Phone number:</strong> <?= htmlspecialchars($user->getPhoneNumber()) ?></p>
                    <p class="card-text"><strong>Email verified:</strong> <?= htmlspecialchars($user->getEmailIsVerifiedLabel()) ?></p>
                    <p class="card-text"><strong>Registration date:</strong> <?= htmlspecialchars($user->getRegistrationDate()) ?></p>
                    <!-- Actieknoppen (details, bewerken en verwijderen)-->
                    <div class="d-grid gap-2 mt-2">
                        <a href="/admin/users/<?= $user->getUserId() ?>" class="btn btn-secondary btn-sm">
                            <i class="bi bi-eye me-1"></i> Details
                        </a>

                        <a href="/admin/users/<?= $user->getUserId() ?>/edit" class="btn btn-primary btn-sm">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>

                        <a href="/admin/users/<?= $user->getUserId() ?>/delete" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash me-1"></i> Delete
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Tabel voor grote schermen -->
        <div class="d-none d-md-block shadow-sm rounded mt-3">
            <table class="table table-striped table-bordered">
                <thead class="table-light">
                    <th class="text-white fw-semibold bg-primary">ID</th>
                    <th class="text-white fw-semibold bg-primary">Name</th>
                    <th class="text-white fw-semibold bg-primary">Email</th>
                    <th class="text-white fw-semibold bg-primary">Username</th>
                    <th class="text-white fw-semibold bg-primary">Role</th>
                    <th class="text-white fw-semibold bg-primary">Phone number</th>
                    <th class="text-white fw-semibold bg-primary">Email verified</th>
                    <th class="text-white fw-semibold bg-primary">Registration date</th>
                    <th class="text-white fw-semibold bg-primary">Actions</th>
                </thead>

                <tbody>
                    <?php foreach ($userListViewModel->getUsers() as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user->getUserId()) ?></td>
                        <td><?= htmlspecialchars($user->getFullName()) ?></td>
                        <td><?= htmlspecialchars($user->getEmail()) ?></td>
                        <td><?= htmlspecialchars($user->getUserName()) ?></td>
                        <td><?= htmlspecialchars($user->getUserRole()) ?></td>
                        <td><?= htmlspecialchars($user->getPhoneNumber()) ?></td>
                        <td><?= htmlspecialchars($user->getEmailIsVerifiedLabel()) ?></td>
                        <td><?= htmlspecialchars($user->getRegistrationDate()) ?></td>
                        <!-- Details-, update- en verwijderknoppen -->
                        <td class="d-flex flex-column gap-2">
                            <a href="/admin/users/<?= $user->getUserId() ?>" class="btn btn-secondary btn-sm">
                                <i class="bi bi-eye me-1"></i> Details
                            </a>

                            <a href="/admin/users/<?= $user->getUserId() ?>/edit" class="btn btn-primary btn-sm">
                                <i class="bi bi-pencil me-1"></i> Edit
                            </a>

                            <a href="/admin/users/<?= $user->getUserId() ?>/delete" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash me-1"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap javascript link + toast script aanroepen -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/toasts.js"></script>
    <script src="/assets/js/userSearch.js"></script>

</body>
</html>