<div class="position-relative stories-slider mb-5">
    <button class="slider-prev position-absolute top-50 start-0 translate-middle-y align-items-center justify-content-center ms-3">
        <i class="bi bi-arrow-left-short"></i>
    </button>

    <div class="container-xl">
        <h2 class="mb-4 mt-4">Discover our events</h2>

        <div class="card-slider">
            <?php foreach ($cards as $rowIndex => $row): ?>
                <div class="row g-4 mb-4 slider-row <?= $rowIndex === 0 ? 'active' : '' ?>">
                    <?php foreach ($row as $card): ?>
                        <div class="col-12 col-md-6 col-lg-4 d-flex">
                            <a href="/stories/detail?id=<?= $card['sessionId'] ?>" class="text-decoration-none w-100 h-100">
                                <div class="event-card act-card rounded overflow-hidden w-100">
                                    <div class="event-card-img">
                                        <?php if (!empty($card['image'])): ?>
                                            <img src="<?= htmlspecialchars($card['image']) ?>" alt="<?= htmlspecialchars($card['title']) ?>"
                                                class="w-100 h-100 object-fit-cover">
                                        <?php else: ?>
                                            <div class="w-100 h-100 bg-secondary"></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="event-card-body act-text d-flex flex-column p-4">
                                        <h5 class="act-title fw-bold text-center mx-auto">
                                            <?= htmlspecialchars($card['title']) ?>
                                        </h5>
                                        <p class="mt-1"><?= htmlspecialchars($card['description']) ?></p>
                                        <div class="btn read-more-btn d-flex justify-content-center align-items-center gap-2 text-center mx-auto mt-auto">
                                            Read more<i class="bi bi-arrow-right"></i>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <button class="slider-next position-absolute top-50 end-0 translate-middle-y align-items-center justify-content-center me-4">
            <i class="bi bi-arrow-right-short"></i>
        </button>
            
        <div class="d-flex justify-content-center gap-2 mt-3 mb-4">
            <span class="slider-dot active"></span>
            <span class="slider-dot"></span>
            <span class="slider-dot"></span>
        </div>
    </div>
</div>