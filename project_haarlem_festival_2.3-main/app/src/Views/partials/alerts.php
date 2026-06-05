<!-- Toon foutmelding (alert-stijl) -->
<?php if (!empty($_SESSION['error'])): ?>
    <div class="container d-flex justify-content-center mt-1">
        <div class="alert alert-danger alert-message w-50 text-center">
            <?= htmlspecialchars($_SESSION['error']); ?>
        </div>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<!-- Toon een succesbericht (toast-stijl) -->
<?php if (!empty($_SESSION['success'])): ?>
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div class="toast bg-success text-white" role="alert">
            <div class="toast-body">
                <?= htmlspecialchars($_SESSION['success']); ?>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>