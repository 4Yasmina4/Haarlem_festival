<form method="POST" action="/history-landingpage/booking/tickets/add">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token_' . $ticketType] ?>">
    <input type="hidden" name="ticketType" value="<?= htmlspecialchars($ticketType) ?>">
    <input type="hidden" name="quantity" value="0" class="ticket-quantity-input">

    <div class="ticket-row-labels">
        <span>Date</span>
        <span>Time</span>
        <span>Tour Language</span>
    </div>

    <div class="ticket-row">
        <!-- Ticket type naam --> 
        <div class="ticket-row-type-wrapper">
            <p class="ticket-row-type"><?= htmlspecialchars($ticketTypeName) ?></p>
            <p class="ticket-row-type-sub"><?= htmlspecialchars($ticketTypeSub) ?></p>
        </div>

        <!-- Datum dropdown --> 
        <div class="ticket-row-dropdown-wrapper">
            <div class="ticket-row-dropdown">
                <select name="date" class="ticket-row-select">
                    <option value="">Select a date</option>
                    <?php foreach ($historyTicketViewModel->getAvailableDates() as $dateValue => $dateLabel): ?>
                        <option value="<?= htmlspecialchars($dateValue) ?>">
                            <?= htmlspecialchars($dateLabel) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Tijd dropdown --> 
        <div class="ticket-row-dropdown-wrapper">
            <div class="ticket-row-dropdown">
                <select name="time" class="ticket-row-select">
                    <option value="">Select a time</option>
                    <?php foreach ($historyTicketViewModel->getAvailableTimes() as $availableTime): ?>
                        <option value="<?= htmlspecialchars($availableTime) ?>">
                            <?= htmlspecialchars($availableTime) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Taal dropdown --> 
        <div class="ticket-row-dropdown-wrapper">
            <div class="ticket-row-dropdown">
                <select name="language" class="ticket-row-select">
                    <option value="">Select language</option>
                    <?php foreach ($historyTicketViewModel->getAvailableLanguages() as $availableLanguage): ?>
                        <option value="<?= htmlspecialchars($availableLanguage) ?>">
                            <?= htmlspecialchars($availableLanguage) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Prijs -->
        <div class="ticket-row-price">
            <p class="ticket-row-price-value"data-price="<?= $ticketPriceValue ?>"><?= htmlspecialchars($ticketPrice) ?></p>
        </div>

        <!-- Aantal - + -->
        <div class="ticket-row-quantity">
            <button type="button" class="ticket-row-btn-minus" disabled>-</button>
            <div class="ticket-row-count">0</div>
            <button type="button" class="ticket-row-btn-plus" data-max="<?= htmlspecialchars($maxQuantity) ?>">+</button>
        </div>

        <!-- Ticket toevoegen aan winkelwagen knop -->
        <div class="ticket-row-add-ticket">
            <button type="submit" class="add-ticket-btn mt-4" disabled>Add to cart</button>
        </div>
    </div>
</form>