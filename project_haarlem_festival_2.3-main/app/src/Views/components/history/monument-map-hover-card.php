<div class="monument-map-hover-card <?php if (isset($isLight) && $isLight): ?>monument-map-hover-card-light<?php endif; ?>">
    <img src="<?= htmlspecialchars($hoverImage) ?>"
         class="monument-map-hover-card-img"
         alt="<?= htmlspecialchars($monumentDetailViewModel->getMonument()->getMonumentName()) ?>">
    
    <strong><?= htmlspecialchars($monumentDetailViewModel->getMonument()->getMonumentName()) ?></strong>
    <p>📍 <?= htmlspecialchars($monumentDetailViewModel->getMonument()->getMonumentLocation()) ?></p>
</div>