<?php

namespace App\Controllers;

use App\Services\LoginService;

class LoginController
{
    private LoginService $loginService;

    public function __construct() {
        $this->loginService = new LoginService();
    }

    public function showLogin(): void
    {
        $folder = 'login';
        $view = __DIR__ . '/../Views/Login/login.php';
        include __DIR__ . '/../Views/partials/main.php';
    }

    public function showRegister(): void
    {
        $folder = 'login';
        $view = __DIR__ . '/../Views/Login/register.php';
        include __DIR__ . '/../Views/partials/main.php';
    }

    public function showForgotPassword(): void{
        $folder = 'login';
        $view = __DIR__ . '/../Views/Login/forgotPassword.php';
        include __DIR__ . '/../Views/partials/main.php';
    }

    public function showResetPassword(): void{        
        $token = $_GET['token'] ?? '';

        $folder = 'login';
        $view = __DIR__ . '/../Views/Login/resetPassword.php';
        include __DIR__ . '/../Views/partials/main.php';
    }

    public function login(): void
    {
        $success = $this->loginService->login(
            $_POST['email'],
            $_POST['password']
        );

        
        $folder = 'login';
        if ($success) {
            unset($_SESSION['error']);
            header('Location: /');
            exit;
        }

        $error = "Invalid email or password.";
        $view = __DIR__ . '/../Views/Login/login.php';
        include __DIR__ . '/../Views/partials/main.php';
    }

    public function register(): void
    {
        $error = $this->loginService->register($_POST);

        if (!$error) {
            header('Location: /');            
            exit;
        }

        $view = __DIR__ . '/../Views/Login/register.php';
        include __DIR__ . '/../Views/partials/main.php';
    }

    public function forgotPassword(): void{
        $error = $this->loginService->forgotPassword($_POST['email']);

        if (!$error) {
            header('Location: /');
            exit;
        }

        $view = __DIR__ . '/../Views/Login/forgotPassword.php';
        include __DIR__ . '/../Views/partials/main.php';
    }

    public function resetPassword(): void{
        $token = $_POST["token"];
        $password = $_POST["password"];
        $confirmPassword = $_POST["confirmPassword"];

        if ($password != $confirmPassword) {
            $error = "Passwords do not match.";
            $view = __DIR__ . '/../Views/Login/resetPassword.php';
            include __DIR__ . '/../Views/partials/main.php';
            return;
        }

        $userId = $this->loginService->validateResetToken($token);
        if (!$userId) {
            $error = "Invalid or expired token.";
            $view = __DIR__ . '/../Views/Login/resetPassword.php';
            include __DIR__ . '/../Views/partials/main.php';
            return;
        }


        $error = $this->loginService->resetPassword($userId, $password);

        if (!$error) {
            header('Location: /login');
            exit;
        }

        $view = __DIR__ . '/../Views/Login/resetPassword.php';
        include __DIR__ . '/../Views/partials/main.php';
    }

    public function logout(): void{
        $this->loginService->logout();

        header('Location: /');
    }
}