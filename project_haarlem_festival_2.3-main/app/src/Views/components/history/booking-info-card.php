<div class="booking-info-card <?= htmlspecialchars($cardClass) ?>">
    <div class="booking-info-card-inner <?= htmlspecialchars($cardInnerClass) ?>">
        <!-- Titel -->    
        <h3 class="booking-info-card-title"><?= htmlspecialchars($cardTitle) ?></h3>
        <hr class="booking-info-card-line">

        <?php if (isset($bulletPoints)): ?>
            <ul class="booking-info-card-list">
                <?php foreach ($bulletPoints as $bulletPoint): ?>
                    <li><?= htmlspecialchars($bulletPoint) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php if (isset($textLines)): ?>
            <div class="booking-info-card-text">
                <?php foreach ($textLines as $key => $textLine): ?>
                    <p><?= ($textLine) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <hr class="booking-info-card-line">
    </div>
</div>