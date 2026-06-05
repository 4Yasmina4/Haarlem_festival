<!-- Event locaties lijst -->
<div class="event-locations-list-content">

    <!-- Jazz event locaties -->
    <div class="locations-map-section active" data-event-type="jazz">
        <div class="d-flex gap-4">
            <!-- Kaart afbeelding -->
            <img src="<?= htmlspecialchars($events['jazzEvent']->getEventLocationMapUrl()) ?>" alt="Jazz locaties kaart" class="locations-map">

            <!-- Locatie lijst (recherkant van kaart afbeelding) -->
            <ul class="event-locations-list">
                <?php foreach ($eventLocations['jazzEventLocations'] as $index => $eventLocation): ?>
                <li class="event-locations-list-item">
                    <span class="event-locations-list-number"><?= $index + 1 ?></span>
                    <div>
                        <p class="event-locations-list-name fw-bold"><?= htmlspecialchars($eventLocation->getEventLocationName()) ?></p>
                        <p class="event-locations-list-address"><?= htmlspecialchars($eventLocation->getEventAddress()) ?></p>
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <!-- Dance event locaties -->
    <div class="locations-map-section" data-event-type="dance">
        <div class="d-flex gap-4">
            <!-- Kaart afbeelding -->
            <img src="<?= htmlspecialchars($events['danceEvent']->getEventLocationMapUrl()) ?>" alt="DANCE! locaties kaart" class="locations-map">

            <!-- Locatie lijst (recherkant van kaart afbeelding) -->
            <ul class="event-locations-list">
                <?php foreach ($eventLocations['danceEventLocations'] as $index => $eventLocation): ?>
                <li class="event-locations-list-item">
                    <span class="event-locations-list-number"><?= $index + 1 ?></span>
                    <div>
                        <p class="event-locations-list-name fw-bold"><?= htmlspecialchars($eventLocation->getEventLocationName()) ?></p>
                        <p class="event-locations-list-address"><?= htmlspecialchars($eventLocation->getEventAddress()) ?></p>
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <!-- History event locaties -->
    <div class="locations-map-section" data-event-type="history">
        <div class="d-flex gap-4">
            <!-- Kaart afbeelding -->
            <img src="<?= htmlspecialchars($events['historyEvent']->getEventLocationMapUrl()) ?>" alt="History event locaties kaart" class="locations-map">

            <!-- Locatie lijst (recherkant van kaart afbeelding) -->
            <ul class="event-locations-list">
                <?php foreach ($eventLocations['historyEventLocations'] as $index => $eventLocation): ?>
                <li class="event-locations-list-item">
                    <span class="event-locations-list-number"><?= $index + 1 ?></span>
                    <div>
                        <p class="event-locations-list-name fw-bold"><?= htmlspecialchars($eventLocation->getEventLocationName()) ?></p>
                        <p class="event-locations-list-address"><?= htmlspecialchars($eventLocation->getEventAddress()) ?></p>
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <!-- Stories event locaties -->
    <div class="locations-map-section" data-event-type="stories">
        <div class="d-flex gap-4">
            <!-- Kaart afbeelding -->
            <img src="<?= htmlspecialchars($events['storiesEvent']->getEventLocationMapUrl()) ?>" alt="Stories event locaties kaart" class="locations-map">

            <!-- Locatie lijst (recherkant van kaart afbeelding) -->
            <ul class="event-locations-list">
                <?php foreach ($eventLocations['storiesEventLocations'] as $index => $eventLocation): ?>
                <li class="event-locations-list-item">
                    <span class="event-locations-list-number"><?= $index + 1 ?></span>
                    <div>
                        <p class="event-locations-list-name fw-bold"><?= htmlspecialchars($eventLocation->getEventLocationName()) ?></p>
                        <p class="event-locations-list-address"><?= htmlspecialchars($eventLocation->getEventAddress()) ?></p>
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>