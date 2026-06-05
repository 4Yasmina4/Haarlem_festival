<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View user details</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4 mb-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0 fw-semibold">View user details</h5>
            </div>
               
            <div class="card-body">
                <!-- Gebruikers ID -->
                <div class="row mb-3">
                    <div class="col-12 col-md-4 fw-bold text-primary">ID</div>
                    <div class="col-12 col-md-8"><?= htmlspecialchars($userDetailsViewModel->getuserId()) ?></div>
                </div>

                <!-- Voornaam -->
                <div class="row mb-3">
                    <div class="col-12 col-md-4 fw-bold text-primary">First name</div>
                    <div class="col-12 col-md-8"><?= htmlspecialchars($userDetailsViewModel->getFirstName()) ?></div>
                </div>

                <!-- Achternaam -->
                <div class="row mb-3">
                    <div class="col-12 col-md-4 fw-bold text-primary">Last name</div>
                    <div class="col-12 col-md-8"><?= htmlspecialchars($userDetailsViewModel->getLastName()) ?></div>
                </div>

                <!-- Email -->
                <div class="row mb-3">
                    <div class="col-12 col-md-4 fw-bold text-primary">Email</div>
                    <div class="col-12 col-md-8"><?= htmlspecialchars($userDetailsViewModel->getEmail()) ?></div>
                </div>

                <!-- Gebruikersnaam -->
                <div class="row mb-3">
                    <div class="col-12 col-md-4 fw-bold text-primary">Username</div>
                    <div class="col-12 col-md-8"><?= htmlspecialchars($userDetailsViewModel->getUserName()) ?></div>
                </div>

                <!-- Adres -->
                <div class="row mb-3">
                    <div class="col-12 col-md-4 fw-bold text-primary">Address</div>
                    <div class="col-12 col-md-8"><?= htmlspecialchars($userDetailsViewModel->getAddress()) ?></div>
                </div>
                
                <!-- Telefoonnummer -->
                <div class="row mb-3">
                    <div class="col-12 col-md-4 fw-bold text-primary">Phone number</div>
                    <div class="col-12 col-md-8"><?= htmlspecialchars($userDetailsViewModel->getPhoneNumber()) ?></div>
                </div>

                <!-- Email geverifieerd -->
                <div class="row mb-3">
                    <div class="col-12 col-md-4 fw-bold text-primary">Email verified</div>
                    <div class="col-12 col-md-8"><?= htmlspecialchars($userDetailsViewModel->getEmailIsVerifiedLabel()) ?></div>
                </div>

                <!-- Gebruikersrol -->
                <div class="row mb-3">
                    <div class="col-12 col-md-4 fw-bold text-primary">User role</div>
                    <div class="col-12 col-md-8"><?= htmlspecialchars($userDetailsViewModel->getUserRole()) ?></div>
                </div>    

                <!-- Registratiedatum -->
                <div class="row mb-3">
                    <div class="col-12 col-md-4 fw-bold text-primary">Registration date</div>
                    <div class="col-12 col-md-8"><?= htmlspecialchars($userDetailsViewModel->getRegistrationDate()) ?></div>
                </div> 
            </div>
        </div>

        <!-- Terug naar de gebruikersindexpagina -->
        <div class="d-flex justify-content-start mt-3">
            <a href="/admin/users" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to user list
            </a>
        </div>
    </div>

    <!-- Call Bootstrap JavaScript link -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>