<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Services\IPaymentService;
use App\Repositories\Order\IOrderRepository;
use App\Repositories\Order\OrderRepository;
use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\Ticket\TicketRepository;
use App\Repositories\User\IUserRepository;
use App\Repositories\User\UserRepository;
use App\Repositories\ISessionRepository;
use App\Repositories\SessionRepository;
use App\Services\IMailService;
use App\Services\MailService;
use App\Services\ShoppingCart\IShoppingCartService;
use App\Services\ShoppingCart\ShoppingCartService;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\User;
use App\Enums\PaymentStatus;
use DateTime;
use Stripe\Stripe;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\QROutputInterface;

class PaymentService implements IPaymentService
{
    private IOrderRepository $orderRepository;
    private ITicketRepository $ticketRepository;
    private IUserRepository $userRepository;
    private ISessionRepository $sessionRepository;
    private IMailService $mailService;
    private IShoppingCartService $shoppingCartService;

    public function __construct()
    {
        $this->orderRepository = new OrderRepository();
        \Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);
        $this->ticketRepository = new TicketRepository();
        $this->userRepository = new UserRepository();
        $this->sessionRepository = new SessionRepository();
        $this->mailService = new MailService();
        $this->shoppingCartService = new ShoppingCartService(new TicketRepository());
    }

    public function getOrderById($orderId)
    {
        $order = $this->orderRepository->getOrderById($orderId);
        $order->setTickets($this->ticketRepository->getTicketsAndSessionsByOrderId($orderId));
        return $order;
    }

    public function processPayment($orderId, $method)
    {
        $order = $this->orderRepository->getOrderById($orderId);
        if (!$order) {
            throw new \Exception('Order not found');
        }

        $amount = $order->getTotalPrice() * 100;

        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => [$method],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => 'Order #' . $orderId,
                    ],
                    'unit_amount' => $amount,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => 'http://localhost/payment/success?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => 'http://localhost/payment/'.$orderId,
            'client_reference_id' => (string)$orderId,
        ]);

        header("Location: " . $session->url);
        exit();
    }

    public function completePayment($orderId, $method)
    {
        $this->orderRepository->updateAfterPayment($orderId, PaymentStatus::Paid, PaymentMethod::from($method), date("Y-m-d H:i:s"));
        $order = $this->getOrderById($orderId);
        $this->sendConfirmationEmail($order);
        $this->shoppingCartService->clearShoppingCart();
    }

    private function sendConfirmationEmail(Order $order)
    {
        $user = $this->getUserByOrderId($order);
        $userEmail = $user->getEmail();
        $subject = "Your order #" . $order->getOrderId() . " is confirmed!";

        $body = "
            <h2>{$user->getFirstName()}, Thank you for your purchase!</h2>
            <p>Your order has been successfully processed.</p>

            <h3>Order Details</h3>
            <ul>
                <li><strong>Order ID:</strong> {$order->getOrderId()}</li>
                <li><strong>Total Price:</strong> €" . number_format($order->getTotalPrice(), 2) . "</li>
                <li><strong>Payment Method:</strong> {$order->getPaymentMethod()->value}</li>
                <li><strong>Payment Date:</strong> " . 
                    ($order->getPaymentDate() 
                        ? $order->getPaymentDate()->format('Y-m-d H:i') 
                        : 'N/A') . "
                </li>
            </ul>

            <h3>Your Tickets</h3>
            <p>Please present these QR codes at the entrance:</p>
        ";

        foreach ($order->getTickets() as $ticket) {
            $qrImage = $this->generateQrCode($ticket->getQrCode());
            $session = $this->sessionRepository->getById($ticket->getSessionId());

            $body .= "
                <div style='margin-bottom:20px;'>
                    <p><strong>Event:</strong> {$ticket->getTicketType()->value}</p>
                    <p><strong>Session:</strong> {$session->getSessionName()}</p>
                    <p><strong>Date & Time:</strong> " . $session->getStartTime()->format('Y-m-d H:i') . "</p>
                    <p><strong>Cutomer name:</strong> {$user->getFirstName()} {$user->getLastName()}</p>
                    <img src='{$qrImage}' alt='QR Code' />
                    <p>Price: &euro;" . number_format($ticket->getPrice(), 2) . "</p>
                </div>
            ";
        }

        $body .= "<p>We hope you enjoy the festival!</p>";

        $this->mailService->sendMail($userEmail, $subject, $body, true);
    }

    private function getUserByOrderId(Order $order): User
    {
        $userId = $this->orderRepository->getUserIdByOrderId($order->getOrderId());
        $user = $this->userRepository->getUserByUserId($userId);
        return $user;
    }

    private function generateQrCode(string $qrToken): string
    {
        $url = "http://localhost/tickets/scan/" . $qrToken;

        $options = new QROptions([
            'scale' => 5,
        ]);

        return (new QRCode($options))->render($url);
    }

    public function placeOrder(): int
    {
        $userId = $_SESSION['user_id'];
        $tickets = $this->shoppingCartService->getAllTickets();

        if (empty($tickets)) {
            throw new \Exception('Cart is empty');
        }

        $totalPrice = array_reduce($tickets, fn($sum, $ticket) => $sum + $ticket->getPrice(), 0.0);
        $order = new Order(
            null,
            $totalPrice,
            new DateTime(),
            PaymentStatus::Pending,
            PaymentMethod::ideal,
            null,
            null,
            '',
            null,
            $userId
        );
        $orderId = $this->orderRepository->createOrder($order);
        $this->ticketRepository->addTicketsToOrder($orderId, $tickets);

        return $orderId;
    }
}