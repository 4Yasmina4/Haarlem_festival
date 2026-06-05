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
<section class="detail-intro-section mt-4">
    <h2 class="detail-intro-title"><?= htmlspecialchars($monumentDetailViewModel->getIntroTitle()) ?></h2>
    <p class="detail-intro-text"><?= htmlspecialchars($monumentDetailViewModel->getIntroText()) ?></p>
</section>

<!-- Locatie en praktische informatie sectie -->
<section class="detail-location-section">
    <h2 class="detail-location-title">Location & Practical Info</h2>

    <!-- Linkerkant: afbeelding -->
    <div class="d-flex ps-5 pe-5 mt-4 align-items-end detail-location-content">
        <!-- Afbeelding -->
        <?php 
        $image = $monumentDetailViewModel->getDetailImageUrl();
        $alt = $monumentDetailViewModel->getMonument()->getMonumentName();
        $isLight = false;
        include __DIR__ . '/../components/history/monument-detail-card.php';
        ?>

        <!-- Rechterkant: locatie tekst en visitor information kaart -->
        <div class="d-flex flex-column align-items-start">
            <p class="detail-location-text"><?= htmlspecialchars($monumentDetailViewModel->getLocationText()) ?></p>
            <?php $isLight = false;
                  include __DIR__ . '/../components/history/visitor-information-card.php'; ?>
        </div>
    </div>
</section>

<!-- History en Heritage sectie -->
<section class="detail-history-section">
    <h2 class="detail-history-title">History & Heritage</h2>

    <!-- Tekst en afbeelding -->
    <div class="d-flex mt-4 gap-4 detail-history-content">
        <!-- Linkerkant: eerste tekst blok -->
        <div class="detail-history-text">
            <p>The origins of St. Bavo’s Church date back to the 13th century, when a smaller parish church stood on this site.
                The current Gothic structure was built between the 14th and 16th centuries, reflecting Haarlem’s prosperity during the Dutch Golden Age.
            </p>

            <!-- Linkerkant: tweede tekst blok -->
            <p>Standing proudly on Haarlem’s Grote Markt since the 14th century, the St. Bavo Church is a masterpiece of Gothic
                architecture. Its soaring wooden vaults, centuries‑old choir stalls, and the world‑famous Müller organ have
                inspired visitors for generations. More than a religious monument, the church has been the stage for history, music, and community life in Haarlem.
            </p>
        </div>

        <!-- Rechterkant: afbeelding -->
        <?php
        $image = '/assets/images/history/st-bavochurch/history_section_image.jpg';
        $alt = $monumentDetailViewModel->getMonument()->getMonumentName();
        include __DIR__ . '/../components/history/monument-detail-card.php';
        ?>
    </div>
    
    <!-- Highlights badges -->
    <h3 class="detail-highlights-title">Highlights</h3>
    <div class="d-flex mt-4 gap-4 detail-history-content">
        <!-- Badge 1 -->
        <?php
        $icon = '🏗️';
        $title = 'Construction';
        $description = 'Began in the late 14th century, completed in the 16th century.';
        $isMiddle = false;
        include __DIR__ . '/../components/history/highlight-badge.php';
        ?>

        <!-- Badge 2 -->
        <?php
        $icon = '🏛️';
        $title = 'Müller Organ';
        $description = 'Installed in 1738, later played by Mozart and Händel.';
        $isMiddle = true;
        include __DIR__ . '/../components/history/highlight-badge.php';
        ?>

        <!-- Badge 3 -->
        <?php
        $icon = '🔧';
        $title = 'Restorations';
        $description = 'Major restorations in the 19th and 20th centuries have preserved the church\'s grandeur.';
        $isMiddle = false;
        include __DIR__ . '/../components/history/highlight-badge.php';
        ?>
    </div>
</section>

<!-- Locatie map sectie -->
<section class="detail-map-section">
    <h2 class="detail-map-title">Location on the map</h2>
    <p class="detail-map-text"><?= htmlspecialchars($monumentDetailViewModel->getMapDescription()) ?></p>

    <!-- Kaart abeelding -->
    <?php
        $image = $monumentDetailViewModel->getMapImageUrl();
        $alt = 'Location of ' . $monumentDetailViewModel->getMonument()->getMonumentName();
        $hoverImage = $monumentDetailViewModel->getDetailImageUrl();
        $isLight = false;
        $showHover = true;
        include __DIR__ . '/../components/history/monument-map-card.php';
    ?>
</section>