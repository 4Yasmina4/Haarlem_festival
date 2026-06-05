<div class="event-card rounded overflow-hidden w-100">
    <!-- Event afbeelding -->
    <img src="<?= $image ?>" class="w-100 img-fluid event-card-img" alt="<?= $alt ?>">

    <div class="event-card-body d-flex flex-column p-3">
        <h5 class="event-title ms-2"><?= $title ?></h5>

        <p class="event-description ms-2"><?= $description ?></p>

        <!-- Explore knop -->
        <div class="mt-auto">
            <a href="<?= $link ?>" class="btn event-explore-more-btn">Explore</a>
        </div>
    </div>
</div>