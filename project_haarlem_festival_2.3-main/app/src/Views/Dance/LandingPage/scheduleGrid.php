<div class="container-fluid position-relative" style="min-height:800px;">
    <!-- Header row -->
    <div class="row fw-bold border-bottom bg-light">
        <div class="col-1"></div>
        <?php foreach ($schedule['locations'] as $location): ?>
            <div class="col text-center py-2">
                <?= htmlspecialchars($location) ?>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Grid row -->
    <div class="row position-relative">

        <!-- Time column -->
        <div class="col-1 border-end">
            <?php for ($h = $schedule['startHour']; $h <= $schedule['endHour']; $h++): ?>
                <div style="height:120px;" class="text-end pe-2 border-bottom">
                    <?= sprintf('%02d:00', $h % 24) ?>
                </div>
            <?php endfor; ?>
        </div>

        <!-- Location columns -->
        <?php foreach ($schedule['sessionsByLocation'] as $location => $sessions): ?>

            <div
                class="col position-relative border-end"
                style="min-height:<?= ($schedule['endHour'] - $schedule['startHour'] + 1) * 120 ?>px;"
            >

                <?php
                usort($sessions, fn($a, $b) => $a->getStartTime() <=> $b->getStartTime());

                $groupedSessions = [];
                foreach ($sessions as $session) {
                    $start = clone $session->getStartTime();
                    $end = clone $session->getEndTime();
                    if ($end < $start) $end->modify('+1 day'); // handle after-midnight shows
                    $key = $start->format('H:i') . '-' . $end->format('H:i');
                    $groupedSessions[$key][] = $session;
                }
                ?>

                <?php foreach ($groupedSessions as $timeSlot => $sessionsGroup): ?>
                    <?php
                    $session = $sessionsGroup[0]; // for top & height
                    $top = minutesFromStart($session->getStartTime(), $schedule['startHour']) * $pxPerMinute;
                    $height = ($session->getEndTime()->getTimestamp() - $session->getStartTime()->getTimestamp()) / 60 * $pxPerMinute;
                    ?>
                    <div
                        class="position-absolute text-white p-2"
                        style="
                            top: <?= $top ?>px;
                            height: <?= $height ?>px;
                            left: 5%;
                            width: 90%;
                            background: #0B161E;
                            border-radius: 6px;
                            border: 1px solid #FFE299;
                            "
                    >
                        <?php foreach ($sessionsGroup as $s): ?>
                            <a href="/dance/session/<?= htmlspecialchars($s->getSessionId()) ?>" class="text-white text-decoration-none">
                                <strong><?= htmlspecialchars($s->getSessionName()) ?></strong>
                            </a><br>
                        <?php endforeach; ?>
                        <small>
                            <?= $session->getStartTime()->format('H:i') ?>
                            –
                            <?= $session->getEndTime()->format('H:i') ?>
                        </small>
                    </div>
                <?php endforeach; ?>

            </div>

        <?php endforeach; ?>

    </div>
</div>
