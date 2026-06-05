<div class="highlight-badge <?php if ($isMiddle): ?>highlight-badge-middle<?php endif; ?> ">
    <!-- Icoon en titel naast elkaar -->
    <div class="d-flex align-items-center gap-2 mb-2">
        <span class="highlight-badge-icon"><?= $icon ?></i>
        <strong><?= htmlspecialchars($title) ?></strong>
    </div>
    <p><?= htmlspecialchars($description) ?></p>
</div>