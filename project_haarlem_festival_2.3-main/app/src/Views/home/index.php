 <!-- Hero afbeelding -->
    <header class="header-hero d-flex align-items-center justify-content-center flex-nowrap py-4">
        <h1 class="text-white d-flex align-items-center gap-md-4 mb-0 text-nowrap">
            <span class="header-line"></span>
            Haarlem Festival
            <span class="header-line"></span>
        </h1>
    </header>

    <div class="hero-images position-relative">
        <img src="/assets/images/home/hero-image-1.png" alt="Haarlem Festival" class="w-100 img-fluid hero-image-1 active">
        <img src="/assets/images/home/hero-image-2.png" alt="Haarlem Festival" class="w-100 img-fluid hero-image-2 position-absolute top-0 start-0">
    </div>

<!-- Event kaarten -->
<?php include __DIR__ . '/../components/cards/cards-home.php'; ?>

<!-- Locaties -->
<section class="event-locations-section">
    <h2 class="mb-4 mt-4">Locations</h2>

    <?php include __DIR__ . '/../components/filters/eventlocation-home-filter.php'; ?>
    <?php include __DIR__ . '/../components/filters/eventlocation-list-home.php'; ?>
</section>

<!-- Agenda -->
<section class="event-agenda">
    <h2 class="mb-4 mt-4">Festival Agenda</h2>

    <?php include __DIR__ . '/../components/agenda/agenda-home.php'; ?>
</section>