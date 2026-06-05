<?php
$cards = [
    [
        "title" => "User Management",
        "text" => "Manage users and permissions.",
        "link" => "/admin/users",
        "icon" => "bi-people"
    ],
    [
        "title" => "Ticket Management",
        "text" => "View and manage tickets.",
        "link" => "/admin/session",
        "icon" => "bi-ticket-perforated"
    ],
    [
        "title" => "Order Management",
        "text" => "View and manage orders.",
        "link" => "/admin/orders",
        "icon" => "bi-cart"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
body{
    background:#f5f7fb;
}

.dashboard-card{
    transition: transform 0.2s, box-shadow 0.2s;
}

.dashboard-card:hover{
    transform: translateY(-5px);
    box-shadow:0 10px 20px rgba(0,0,0,0.1);
}

.card-icon{
    font-size:40px;
}
</style>

</head>
    <body>       

        <div class="container py-5">
            <div class="row align-items-center mb-4">
                <div class="col">
                    <h2 class="mb-0">Admin dashboard</h2>
                </div>
                <div class="col-auto">
                    <a href="/" class="btn btn-primary">
                        To Website <i class="bi bi-box-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="row g-4">
                <?php foreach($cards as $card): ?>
                <div class="col-6">
                    <a href="<?= $card['link'] ?>" class="text-decoration-none text-dark">
                        <div class="card dashboard-card h-100">
                            <div class="card-body text-center">
                                <div class="card-icon mb-3 text-primary">
                                    <i class="bi <?= $card['icon'] ?>"></i>
                                </div>

                                <h5 class="card-title">
                                    <?= $card['title'] ?>
                                </h5>

                                <p class="card-text text-muted">
                                    <?= $card['text'] ?>
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

    </body>
</html>