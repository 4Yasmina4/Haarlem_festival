<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Forgot Password</title>
</head>

<div class="p-4">
    <div class="d-flex justify-content-center"><h1>Forgot password</h1></div>
    <?php if (!empty($error)): ?>
        <p class="alert alert-danger"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <div class="d-flex justify-content-center">


        <form method="POST" action="/forgotPassword" class="mb-3" >

            <div class="containter-md p-3 m-3 bg-danger-subtle rounded-3">
                <div class="row align-items-start">
                    <div class="col">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-dark mt-3">Send mail</button>
                    <a class="btn btn-outline-dark mt-3" href="/login">Back to login</a>
                </div>
            </div>
        </form>
    </div>
</div>
