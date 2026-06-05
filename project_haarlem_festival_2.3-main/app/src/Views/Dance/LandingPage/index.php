<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Koulen&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Koulen&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>DANCE!</title>
</head>

<body data-bs-spy="scroll" data-bs-target="#dance-page-scroll" data-bs-offset="0" data-bs-smooth-scroll="true" tabindex="0" style="background: #1D3C50">
    <!-- Hero image -->
    <?php require __DIR__ . '/header.php'; ?>

    <!-- Tagline -->
    <?php require __DIR__ . '/tagline.php'; ?>

    <!-- Info bar -->
    <?php require __DIR__ . '/InfoCarousel.php'; ?>

    <!-- Schedule -->
    <div id="dance-page-item-1">
        <?php require __DIR__ . '/schedule.php'; ?>
    </div>

    <!-- All access pass -->
    <div id="dance-page-item-2">
        <?php require __DIR__ . '/AllAccess.php'; ?>
    </div>
</body>