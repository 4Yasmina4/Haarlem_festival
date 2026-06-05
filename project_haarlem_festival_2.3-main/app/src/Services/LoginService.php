<?php

namespace App\Services;

use App\Models\User;
use App\Enums\UserRole;
use App\Repositories\User\UserRepository;
use App\Repositories\User\IUserRepository;
use App\Services\ShoppingCart\IShoppingCartService;
use App\Services\ShoppingCart\ShoppingCartService;
use App\Repositories\Ticket\TicketRepository;
use App\Services\MailService;
use DateTimeImmutable;
use PHPMailer\PHPMailer\PHPMailer;

class LoginService implements ILoginService
{
    private IUserRepository $userRepository;
    private MailService $mailService;
    private IShoppingCartService $shoppingCartService;

    public function __construct()
    {
        $this->userRepository = new UserRepository();
        $this->mailService = new MailService();
        $this->shoppingCartService = new ShoppingCartService(new TicketRepository());
    }

    public function register(array $data): ?string
    {
        if ($this->userRepository->findByEmail($data['email'])) {
            return "Email already registered.";
        }

        $user = new User(
            null,
            UserRole::Customer,
            $data['email'],
            trim($data['username']),
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['first_name'] ?? '',
            $data['last_name'] ?? '',
            $data['address'] ?? '',
            $data['phoneNumber'] ?? '',
            new DateTimeImmutable('now'),
            false, // emailVerified
            '', // profilePictureUrl
            '', // passwordResetToken
            new DateTimeImmutable('now') // passwordResetExpiration 
        );

        $userId = $this->userRepository->createUser($user);
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_role'] = $user->getUserRole();
        $_SESSION['username'] = $user->getUsername();

        return null;
    }

    public function login(string $email, string $password): bool
    {
        $user = $this->userRepository->findByEmail($email);

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user->getPasswordHash())) {
            return false;
        }

        $_SESSION['user_id'] = $user->getUserId();
        $_SESSION['user_role'] = $user->getUserRole()->value;
        $_SESSION['username'] = $user->getUsername();
        $_SESSION['userProfilePicture'] = $user->getProfilePictureUrl();

        return true;
    }

    public function forgotPassword(string $email): ?string
    {
        $user = $this->userRepository->findByEmail($email);
        if (!$user) {
            return "Email not found";
        }

        $token = $this->createResetToken($user->getUserId());
        $link = "http://localhost/resetPassword?token=" . urlencode($token);

        if ($this->mailService->sendMail(
            $user->getEmail(),
            'Password recovery',
            "
                <h1 style=\"margin-bottom: 10px;\">Password Recovery</h1>
                <p style=\"margin-bottom: 10px;\">Click the link below to reset your password:</p>
                <p><a href=\"{$link}\" 
                    style=\"display: inline-block;
                    padding: 12px 24px;
                    font-size: 16px;
                    color: #FFFFFF;
                    background-color: #1E90FF;
                    text-decoration: none;
                    border-radius: 4px;\"
                >Reset password</a></p>
                <p style=\"color: #1E90FF; margin-top: 10px;\">If you did not request this, ignore this email.</p>
            ",
            true
        )){
            //If mail sent
            return 'Mail sent';
        }
        //If mail didn't send
        return 'Error occurred while sending mail';
    }

    public function resetPassword(string $userId, string $password): ?string
    {
        $user = $this->userRepository->getUserByUserId($userId);
        if (!$user) {
            return "User not found";
        }

        try {
            $user->setPasswordHash(password_hash($password, PASSWORD_DEFAULT));
            $this->userRepository->updateUser($user);
        }
        catch (\Exception $e) {
            return "Error occurred while resetting password";
        }
        return null;
    }

    public function createResetToken(string $userId): string{
        $expires = time() + 60 * 60;
        $secret = getenv('APP_SECRET');
        $payload = $userId . '|' . $expires;
        $signature = hash_hmac('sha256', $payload, $secret);

        return base64_encode($payload . '|' . $signature);
    }

    public function validateResetToken(string $token): ?int{
        $secret = getenv('APP_SECRET');

        $decoded = base64_decode($token);
        if(!$decoded){
            return null; //If nothing decoded return null
        }

        [$userId, $expires, $signature] = explode('|', $decoded); //Separate variables from decoded token

        if ($expires < time()) {
            return null; //If token expired (1 hour until expired) then return null
        }

        $payload = $userId . '|' . $expires;
        $expected = hash_hmac('sha256', $payload, $secret);

        if (!hash_equals($signature, $expected)) {
            return null; //If retrieved signature does not match expected signature then return null
        }

        return (int)$userId;
    }


    public function logout(): void
    {
        $this->shoppingCartService->clearShoppingCart();
        unset($_SESSION['user_id']);
        unset($_SESSION['user_role']);
        unset($_SESSION['username']);
        unset($_SESSION['userProfilePicture']);
    }
}