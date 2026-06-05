<!-- Hero afbeelding -->
<section class="hero">
    <img src="<?= htmlspecialchars($monumentDetailViewModel->getHeroImageUrl()) ?>"
         class="hero-image"
         alt="<?= htmlspecialchars($monumentDetailViewModel->getMonument()->getMonumentName()) ?>">
</section>

<!-- Titel en breadcrumbs --> 
<section class="mt-4">
    <div class="title-wrapper">
        <!-- Rij 1: linker lijn met bredcrumbs eronder-->
        <div class="d-flex flex-column">
            <div class="title-line"></div>
            <nav class="breadcrumb-nav" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="/history-landingpage">A walk through history</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <?= htmlspecialchars($monumentDetailViewModel->getMonument()->getMonumentName()) ?>
                    </li>
                </ol>
            </nav>  
        </div>

        <!-- Titel -->
        <div class="text-yale-blue">
            <?= htmlspecialchars($monumentDetailViewModel->getMonument()->getMonumentName()) ?>
        </div>

        <!-- Rechterlijn -->
        <div class="title-line"></div>
    </div>
</section>

<!-- Introductie sectie-->
<section class="detail-intro-section-light mt-4">
    <h2 class="detail-intro-title"><?= htmlspecialchars($monumentDetailViewModel->getIntroTitle()) ?></h2>
    <p class="detail-intro-text"><?= htmlspecialchars($monumentDetailViewModel->getIntroText()) ?></p>
</section>

<!-- Locatie en prktische informatie sectie -->
<section class="detail-location-section-dark">
    <h2 class="detail-location-title">Location & Practical Info</h2>

    <!-- Linkerkant: afbeelding -->
    <div class="d-flex ps-5 pe-5 mt-4 align-items-end detail-location-content">
        <!-- Afbeelding -->
        <?php 
        $image = $monumentDetailViewModel->getDetailImageUrl();
        $alt = $monumentDetailViewModel->getMonument()->getMonumentName();
        $isLight = true;
        include __DIR__ . '/../components/history/monument-detail-card.php';
        ?>

        <!-- Rechterkant: locatie tekst en visitor information kaart -->
        <div class="d-flex flex-column align-items-start">
            <p class="detail-location-text"><?= htmlspecialchars($monumentDetailViewModel->getLocationText()) ?></p>
            <?php $isLight = true;
                  include __DIR__ . '/../components/history/visitor-information-card.php'; ?>
        </div>
    </div>
</section>

<!-- Ontdek de Proveniershof sectie -->
<section class="discover-section">
    <h2 class="discover-title">Discover the Proveniershof</h2>

    <div class="d-flex mt-5 mb-5 detail-history-content discover-cards-container justify-content-center">
        <!-- Kaart 1 -->
        <?php
        $image = '/assets/images/history/proveniershof/discover_history_image.jpg';
        $alt = 'History of Proveniershof';
        $cardTitle = 'History';
        $bulletPoints = [
            'Built in the 18th century',
            'Originally created to house single women',
            'Still inhabited today',
            "One of Haarlem's most peaceful hofjes"
        
        ];
        include __DIR__ . '/../components/history/discover-card.php';
        ?>

        <!-- Kaart 2 -->
        <?php
        $image = '/assets/images/history/proveniershof/discover_look_image.jpg';
        $alt = 'What to look for at the Proveniershof';
        $cardTitle = 'What to Look For';
        $bulletPoints = [
            'The quiet inner garden',
            'The old almshouse architecture',
            'The central lawn',
            'The iconic white‑framed windows'
        
        ];
        include __DIR__ . '/../components/history/discover-card.php';
        ?>
    </div>
</section>

<!-- Locatie map sectie -->
<section class="detail-map-section-light">
    <h2 class="detail-map-title-light">Location on the map</h2>
    <p class="detail-map-text"><?= htmlspecialchars($monumentDetailViewModel->getMapDescription()) ?></p>

    <!-- Kaart abeelding -->
    <?php
        $image = $monumentDetailViewModel->getMapImageUrl();
        $alt = 'Location of ' . $monumentDetailViewModel->getMonument()->getMonumentName();
        $hoverImage = $monumentDetailViewModel->getDetailImageUrl();
        $isLight = true;
        $showHover = true;
        include __DIR__ . '/../components/history/monument-map-card.php';
    ?>
</section>