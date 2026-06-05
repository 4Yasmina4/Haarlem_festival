<div class="d-flex align-items-center gap-3 mb-3">
    <!-- Stap 1 -->
    <div class="progress-step <?php if ($currentStep === 1): ?>active<?php endif; ?>">
        <div class="progress-step-circle">1</div>
        <span class="progress-step-label">Tickets</span>
    </div>

    <div class="progress-step-line"></div>

    <!-- Stap 2 -->
    <div class="progress-step <?php if ($currentStep === 2): ?>active<?php endif; ?>">
        <div class="progress-step-circle">2</div>
        <span class="progress-step-label">Payment</span>
    </div>

    <div class="progress-step-line"></div>

    <!-- Stap 3 -->
    <div class="progress-step <?php if ($currentStep === 3): ?>active<?php endif; ?>">
        <div class="progress-step-circle">3</div>
        <span class="progress-step-label">Confirmation</span>
    </div>
</div>