<!-- Hero -->
<header class="header-hero d-flex align-items-center justify-content-center flex-nowrap py-4">
    <h1 class="text-white d-flex align-items-center gap-md-4 mb-0 text-nowrap">My Program</h1>
</header>

<section class="container my-5">
    <?php if (empty($groupedTickets)): ?>
        <i class="bi bi-ticket-perforated d-flex justify-content-center ticket-icon"></i>
        <p class="text-center">You don’t have any tickets in your personal program yet.</p>
    <?php else: ?>
        <?php foreach ($groupedTickets as $typeName => $cards): ?>
            <div class="d-flex flex-column gap-3 mb-5">
                <?php foreach ($cards as $card): ?>
                    <div class="card personal-program-card border p-3">
                        <div class="d-flex align-items-center gap-4">
                            <!-- Datum -->
                            <div class="text-center date-block p-3">
                                <div class="fs-2 lh-1"><?= htmlspecialchars($card->getDay()) ?></div>
                                <div class="text-uppercase card-text-medium"><?= htmlspecialchars($card->getMonth()) ?></div>
                            </div>

                            <!-- Afbeelding -->
                            <?php if ($card->getImageUrl()): ?>
                                <img src="<?= htmlspecialchars($card->getImageUrl()) ?>"
                                     alt="<?= htmlspecialchars($card->getEventName()) ?>"
                                     class="session-img rounded">
                            <?php else: ?>
                                <div class="session-img rounded bg-secondary"></div>
                            <?php endif; ?>

                            <!-- Informatie + badge/link -->
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <strong class="eventName"><?= htmlspecialchars($card->getEventName()) ?></strong>
                                    <span class="badge purchased-badge card-text-medium ms-3">Purchased</span>
                                </div>

                                <p class="mb-3 card-text-medium"><?= htmlspecialchars($card->getSessionName()) ?></p>
                                <p class="mb-1 d-flex align-items-center gap-1">
                                    <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($card->getLocation()) ?>
                                </p>

                                <div class="d-flex justify-content-between align-items-center">
                                    <p class="mb-0 d-flex align-items-center gap-1">
                                        <i class="bi bi-clock"></i>
                                        <?= htmlspecialchars($card->getStartTime()) ?> - <?= htmlspecialchars($card->getEndTime()) ?>
                                    </p>
                                    <a href="<?= htmlspecialchars($card->getMoreInfoUrl()) ?>" class="more-info-link card-text-medium">More info</a>
                                </div>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>