<section class="container-fluid mb-5" id="schedule">
<div class="schedule-color m-3 p-2 pb-4">
    <h3 class="mb-4 mt-4">Programme Schedule 2026</h3>

    <!-- Dag filter knoppen -->
    <div class="schedule-day-container">
        <?php foreach ($schedule['days'] as $dayKey): ?>
            <button type="button" 
                class="schedule-day-btn day-btn <?= $dayKey === $activeDay ? 'active' : '' ?>"
                data-day="<?= htmlspecialchars($dayKey) ?>" >
                <?= htmlspecialchars($dayKey) ?>
            </button>


        <?php endforeach; ?>
    </div>

    <!-- Schedule tabel -->
    <div class="schedule-wrapper mt-4">
        <table class="schedule-table w-100">
            <thead>
                <tr>
                    <th class="location-label"><i class="bi bi-geo-alt"></i> Location</th>

                    <?php foreach ($schedule['locations'] as $location): ?>
                        <th><?= htmlspecialchars($location) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php
                    $skipCells = []; // houdt bij welke cellen overgeslagen moeten worden door rowspan
                ?>

                <?php foreach ($schedule['timeSlots'] as $time): ?>
                    <tr>
                        <td class="schedule-time"><?= $time ?></td>
                        <?php foreach ($schedule['locations'] as $location): ?>
                            
                            <?php if (isset($skipCells[$location]) && $skipCells[$location] > 0): ?>
                                <?php $skipCells[$location]--; ?>
                            <?php else: ?>

                                <?php $session = $schedule['schedule'][$location][$time] ?? null; ?>

                                <td <?= $session && $session->rowspan > 1 ? 'rowspan="' . $session->rowspan . '"' : '' ?>>
                                    <?php if ($session): ?>
                                        
                                        <?php if ($session->rowspan > 1): ?>
                                            <?php $skipCells[$location] = $session->rowspan - 1; ?>
                                        <?php endif; ?>

                                        <div class="schedule-block <?= $session->offsetClass ?>">
                                            <strong><?= htmlspecialchars($session->title) ?></strong>
                                            <?php if ($session->price > 0): ?>
                                                <span>€ <?= number_format($session->price, 2, ',', '') ?></span>
                                            <?php endif; ?>
                                            <span>language: <?= htmlspecialchars($session->language) ?></span>
                                            <span>Age: <?= htmlspecialchars($session->ageCategory) ?></span>
                                            <a href="/stories/ticket?sessionId=<?= $session->getSessionId() ?>" class="schedule-ticket-btn">
                                                Buy Tickets
                                            </a>
                                        </div>

                                    <?php endif; ?>
                                </td>

                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</section>

