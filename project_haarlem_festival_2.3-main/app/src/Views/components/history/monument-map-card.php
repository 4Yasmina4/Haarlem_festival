<div class="monument-map-card <?php if (isset($isLight) && $isLight): ?>monument-map-card-light<?php endif; ?>">
    <img src="<?= htmlspecialchars($image) ?>"
         class="monument-map-card-img"
         alt="<?= htmlspecialchars($alt) ?>">

    <!-- Hover kaart --> 
    <?php if (isset($showHover) && $showHover): ?>
        <?php include __DIR__ . '/monument-map-hover-card.php'; ?>
    <?php endif; ?>
</div>