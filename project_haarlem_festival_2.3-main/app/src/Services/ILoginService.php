<?php

namespace App\Services;

interface ILoginService{
    public function register(array $data): ?string;
    public function login(string $email, string $password): bool;
    public function forgotPassword(string $email): ?string;
    public function resetPassword(string $userId, string $password): ?string;
    public function validateResetToken(string $token): ?int;
    public function logout(): void;
}