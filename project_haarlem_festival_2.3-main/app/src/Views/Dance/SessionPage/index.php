<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Koulen&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title><?= htmlspecialchars($session->getSessionName()) ?></title>
</head>

<body style="background: #0B161E;">
<?php if (isset($session)): ?>

    <div class="container py-5">

        <!-- Back link -->
        <a href="/dance" class="text-white text-decoration-none d-inline-flex align-items-center gap-2 mb-4">
            <i class="bi bi-arrow-left-circle-fill fs-5"></i> Back to schedule
        </a>

        <!-- Artist name + description -->
        <div class="text-white mb-5">
            <h1 class="fw-bold mb-3" style="font-family: Koulen; font-size: 64px;">
                <?= htmlspecialchars($session->getSessionName()) ?>
            </h1>
            <p class="w-50" style="font-size: 1rem; line-height: 1.7;">
                <?= htmlspecialchars($session->getDescription() ?? '') ?>
            </p>

            <!-- All session times for this artist -->
            <?php if (!empty($otherDays)): ?>
                <div class="mt-3">
                    <?php
                    $allSessions = array_merge([$session], $otherDays);
                    usort($allSessions, fn($a, $b) => $a->getStartTime() <=> $b->getStartTime());
                    ?>
                    <?php foreach ($allSessions as $s): ?>
                        <p class="mb-1" style="color: #ccc;">
                            <?= $s->getStartTime()->format('l') ?>:
                            <?= $s->getStartTime()->format('H:i') ?>
                            <?= htmlspecialchars($s->getLocation()) ?>
                        </p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Get your tickets now -->
        <div class="p-4 mb-4" style="background: #1D3C50; border-radius: 12px;">
            <h2 class="text-white text-center mb-4" style="font-family: Koulen; font-size: 48px;">
                Get your tickets now
            </h2>

            <?php
            $allSessions = array_merge([$session], $otherDays ?? []);
            usort($allSessions, fn($a, $b) => $a->getStartTime() <=> $b->getStartTime());
            ?>

            <?php foreach ($allSessions as $s): ?>
                <div class="d-flex justify-content-between align-items-center py-3 border-bottom border-secondary">
                        <span class="text-white fs-5">
                            <?= $s->getStartTime()->format('l') ?>:
                            <?= $s->getStartTime()->format('H:i') ?>
                            <?= htmlspecialchars($s->getLocation()) ?>
                        </span>
                    <a href="/dance/addTicket/<?= $s->getSessionId() ?>"
                       class="btn text-white fw-semibold"
                       style="background: #367096; border-radius: 6px; min-width: 100px;">
                        € <?= number_format($s->getPrice(), 2) ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

    </div>

<?php else: ?>
    <p class="text-white text-center mt-5">No session found.</p>
<?php endif; ?>
</body>