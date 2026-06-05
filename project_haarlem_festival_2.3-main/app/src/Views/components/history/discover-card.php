<div class="discover-card">
    <!-- Afbeelding -->
    <img src="<?= htmlspecialchars($image) ?>"
         class="discover-card-img"
         alt="<?= htmlspecialchars($alt) ?>">
    
    <!-- Titel -->
    <h3 class="discover-card-title"><?= htmlspecialchars($cardTitle) ?></h3>

    <!-- Lijst bullet points --> 
    <ul class="discover-card-list">
        <?php foreach ($bulletPoints as $bulletPoint): ?>
            <li><?= htmlspecialchars($bulletPoint) ?></li>
        <?php endforeach; ?>
    </ul>
</div>