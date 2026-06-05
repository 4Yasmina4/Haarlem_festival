<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<div class="container mt-5 d-flex justify-content-center">
    <div class="col-5 w-75">
        <h1 class="mb-3 col d-flex justify-content-center">Register</h1>

        <?php if (!empty($error)): ?>
            <p class="alert alert-danger"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST" action="/register" class="mb-3" id="registerForm">
            <div class="containter-md p-3 m-3 bg-danger-subtle rounded-3">
            <label class="form-label">Email Address*</label>
            <input type="email" class="form-control" name="email" required>
            
            <div class="row">
                <div class="col" >
                    <label class="form-label " >Username*</label>
                    <input type="text" class="form-control" name="username" required>
                </div>

                <div class="col">
                    <label class="form-label">Password*</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
            </div>

            <div class="row">
                <div class="col" >
                    <label class="form-label">First Name</label>
                    <input type="text" class="form-control" name="first_name">
                </div>

                <div class="col">
                    <label class="form-label">Last Name</label>
                    <input type="text" class="form-control" name="last_name">
                </div>
            </div>

            <div class="row">
                <div class="col" >
                    <label class="form-label">Home Address</label>
                    <input type="text" class="form-control" name="address">
                </div>

                <div class="col">
                    <label class="form-label">Phone Number</label>
                    <input type="text" class="form-control" name="phoneNumber">
                </div>
            </div>

            <small>* = required</small>

            <hr>
            <div class="row justify-content-md ">
                <div class="col-md-auto ">
                    <label class="form-label">Captcha: solve the math:</label>
                </div>
                <div class="col-md-auto ">
                    <p id="question" class="fw-bold"></p>  
                </div>  
                <div class="col float-right">
                    <button type="button" class="btn btn-secondary mb-3 btn-sm" id="resetButton">Different math question</button>
                </div>
            </div>
            <input type="number" class="form-control mb-2" id="captchaInput" required>
            <p id="feedback"></p>
            <hr>

            <div class="row justify-content-md">
                <div class="col-md-auto">
                    <button type="submit" class="btn btn-dark mb-3 d-flex justify-content-center">Create Account</button>
                </div>
                <div class="col-md-auto">
                    <a class="btn btn-outline-dark" href="/login">Back to login</a>
                </div>
            </div>
            </div>
        </form>
    </div>
</div>

    
<style>
    .red { color: red; }
    .green { color: green; }
</style>

<script>
    let num1, num2;

    const form = document.getElementById("registerForm");
    const question = document.getElementById("question");
    const feedback = document.getElementById("feedback");
    const input = document.getElementById("captchaInput");
    const resetButton = document.getElementById("resetButton");

    function randomNum() {
        return Math.floor(Math.random() * 10 + 1);
    }

    function newQuestion() {
        num1 = randomNum();
        num2 = randomNum();
        question.textContent = `${num1} + ${num2} = ?`;
        input.value = "";
    }

    form.addEventListener("submit", function (e) {
    const answer = Number(input.value);

    if (answer !== num1 + num2) {
        e.preventDefault();
        feedback.textContent = "Incorrect answer";
        feedback.className = "red";
        newQuestion();
    } 
    });

    resetButton.addEventListener("click", newQuestion);

    newQuestion();

</script>