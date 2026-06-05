<div class="history-card-slider">
<!-- Monument kaarten rij 1 (monument 1-3) -->
<!-- Eerste rij van de slider, heeft 'active' dus deze is zichtbaar bij het laden -->
<div class="row g-4 mb-4 slider-row active">
    <!-- De eerste 3 monumenten ophalen uit de $monuments array (index 0 t/m 2)-->
    <!-- Begin bij positie 0, pak 3 items ($monuments, 0, 3)-->
    <?php foreach (array_slice($monuments, 0, 3) as $monument): ?>
    <!-- Elke kaart krijgt 1/3 van de breedte op medium schermen -->
    <div class="col-md-4 d-flex">
        <!-- Kaart container -->
        <div class="event-card monument-card rounded overflow-hidden w-100">
            <!-- Afbeelding van het monument uit de database -->
            <img src="<?= $monument->getMonumentImageUrl() ?>" class="w-100 img-fluid event-card-img" alt="<?= $monument->getMonumentName() ?>">

            <!-- Kaart inhoud -->
            <div class="event-card-body monument-card-text d-flex flex-column p-3">
                <!-- Nummer en naam van het monument in de wandelroute -->
                <h5 class="event-name ms-2">
                    <?= $monument->getMonumentNumber() ?>. <?= $monument->getMonumentName() ?> 
                </h5>

                <!-- Korte beschrijving van het monument -->
                <p class="ms-2"><?= $monument->getMonumentDescription() ?></p>

                <!-- Learn more knop linksonder -->
                <div class="mt-auto">
                    <a href="/history-landingpage/detailpage/<?= $monument->getMonumentId() ?>" class="btn monument-learn-more-btn">Learn more</a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Monument kaarten rij 2 (monument 4-6) -->
<div class="row g-4 mb-4 slider-row">
    <!-- De monumenten 4-6 ophalen uit de $monuments array (index 3 t/m 5) -->
    <!-- Begin bij positie 3, pak 3 items ($monuments, 3, 3)-->
    <?php foreach (array_slice($monuments, 3, 3) as $monument): ?>
    <!-- Elke kaart krijgt 1/3 van de breedte op medium schermen -->
    <div class="col-md-4 d-flex">
        <!-- Kaart container -->
        <div class="event-card monument-card rounded overflow-hidden w-100">
            <!-- Afbeelding van het monument uit de database -->
            <img src="<?= $monument->getMonumentImageUrl() ?>" class="w-100 img-fluid event-card-img" alt="<?= $monument->getMonumentName() ?>">

            <!-- Kaart inhoud -->
            <div class="event-card-body monument-card-text d-flex flex-column p-3">
                <!-- Nummer en naam van het monument in de wandelroute -->
                <h5 class="event-name ms-2">
                    <?= $monument->getMonumentNumber() ?>. <?= $monument->getMonumentName() ?> 
                </h5>

                <!-- Korte beschrijving van het monument -->
                <p class="ms-2"><?= $monument->getMonumentDescription() ?></p>

                <!-- Learn more knop linksonder -->
                <div class="mt-auto">
                    <a href="/history-landingpage/detailpage/<?= $monument->getMonumentId() ?>" class="btn monument-learn-more-btn">Learn more</a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Monument kaarten rij 3 (monument 7-9) -->
<div class="row g-4 mb-4 slider-row">
    <!-- De monumenten 7-9 ophalen uit de $monuments array (index 6 t/m 8) -->
    <!-- Begin bij positie 6, pak 3 items ($monuments, 6, 3)-->
    <?php foreach (array_slice($monuments, 6, 3) as $monument): ?>
    <!-- Elke kaart krijgt 1/3 van de breedte op medium schermen -->
    <div class="col-md-4 d-flex">
        <!-- Kaart container -->
        <div class="event-card monument-card rounded overflow-hidden w-100">
            <!-- Afbeelding van het monument uit de database -->
            <img src="<?= $monument->getMonumentImageUrl() ?>" class="w-100 img-fluid event-card-img" alt="<?= $monument->getMonumentName() ?>">

            <!-- Kaart inhoud -->
            <div class="event-card-body monument-card-text d-flex flex-column p-3">
                <!-- Nummer en naam van het monument in de wandelroute -->
                <h5 class="event-name ms-2">
                    <?= $monument->getMonumentNumber() ?>. <?= $monument->getMonumentName() ?> 
                </h5>

                <!-- Korte beschrijving van het monument -->
                <p class="ms-2"><?= $monument->getMonumentDescription() ?></p>

                <!-- Learn more knop linksonder -->
                <div class="mt-auto">
                    <a href="/history-landingpage/detailpage/<?= $monument->getMonumentId() ?>" class="btn monument-learn-more-btn">Learn more</a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
</div>