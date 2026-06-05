<?php
if (!isset($loggedInUser)) {
    header('Location: /login');
    exit;
}
?>

<div class="p-4">
    <div class="d-flex justify-content-center"><h1>User Settings</h1></div>
    <?php if (!empty($error)): ?>
        <p class="alert alert-danger"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <div class="d-flex justify-content-center">
        <div class="containter-md p-3 m-3 bg-danger-subtle rounded-3">
        <form method="POST" action="/users/settings" class="mb-3" >
            <input type="hidden" name="userId" value="<?= $loggedInUser->getUserId()?>">

                <div class="row align-items-start">
                    <div class="col">
                        <label class="form-label">Username *</label>
                        <input type="text" class="form-control" name="username" required value="<?= $loggedInUser->getUsername() ?>">

                        <label class="form-label">Email *</label>
                        <input type="email" class="form-control" name="email" required value="<?= $loggedInUser->getEmail() ?>">

                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password">
                        <label class="form-label">Confirm password</label>
                        <input type="password" class="form-control" name="confirmPassword">
                    </div>
                    <div class="col">
                        <label class="form-label">Profile picture</label>
                        <input type="text" class="form-control" name="profilePictureUrl" id="profilePictureUrl" value="<?= $loggedInUser->getProfilePictureUrl() ?>">
                        <img id="preview" class="preview" src="<?= $loggedInUser->getProfilePictureUrl() ?>" alt="no profile picture">
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-dark mt-3">Save settings</button>
                    
                </div>
        </form>
        <form action="/logout" method="POST">
            <button type="submit" class="btn btn-outline-dark mt-3">Logout</button>
        </form>
    </div>
    </div>
</div>

<script src="/assets/js/profilePicture-preview.js" defer></script>
