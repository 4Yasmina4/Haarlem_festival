<div class="price-card">
    <!-- Titel -->
    <h4 class="price-card-title"><?= $title ?></h4>
    
    <!-- Lijst met bullet points informatie -->
    <ul class="price-card-information-list">
        <?php foreach ($items as $item): ?>
            <li><?= $item ?></li>
        <?php endforeach; ?>
    </ul>
</div>