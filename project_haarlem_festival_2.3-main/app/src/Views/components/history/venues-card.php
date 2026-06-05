<div class="venues-card">
    <h3 class="venues-title fw-semibold">Venues & Addresses</h3>

    <ul class="venues-list">
            <?php foreach ($venues as $venue): ?>
                <li class="venue-item">
                    <div class="venue-number"><?= $venue['monument_number'] ?></div>
                    
                    <div class="venue-info">
                        <div class="venue-name"><?= htmlspecialchars($venue['monument_name']) ?></div>
                        <div class="venue-location"><?= htmlspecialchars($venue['monument_location']) ?></div>
                    </div>
                </li>
            <?php endforeach; ?>
    </ul>
</div>