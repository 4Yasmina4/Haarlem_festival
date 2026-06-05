<div class="visitor-card-outer <?php if (isset($isLight) && $isLight): ?>visitor-card-outer-light<?php endif; ?>">
    <div class="visitor-card-inner <?php if (isset($isLight) && $isLight): ?>visitor-card-inner-light<?php endif; ?>">
        <h3 class="visitor-card-title">Visitor Information</h3>
        <hr class="visitor-card-line <?php if (isset($isLight) && $isLight): ?>visitor-card-line-light<?php endif; ?>">

        <p><strong>📍 Address:</strong></p>
        <p><?= htmlspecialchars($monumentDetailViewModel->getMonument()->getMonumentLocation()) ?></p>

        <p><strong>🕒 Opening hours:</strong>
        <p><?= htmlspecialchars($monumentDetailViewModel->getOpeningHours()) ?></p>

        <p><strong>♿ Accessibility:</strong></p>
        <p><?= htmlspecialchars($monumentDetailViewModel->getAccessibility()) ?></p>

        <p><strong>🎟️ Entry:</strong></p>
        <p><?= htmlspecialchars($monumentDetailViewModel->getEntryInfo()) ?></p>

        <hr class="visitor-card-line <?php if (isset($isLight) && $isLight): ?>visitor-card-line-light<?php endif; ?>">
    </div>
</div>