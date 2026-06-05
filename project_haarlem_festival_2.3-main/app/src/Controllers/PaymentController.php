<?php

namespace App\Controllers;

use App\Services\OrderService;
use App\Services\PaymentService;
use App\Services\IPaymentService;

class PaymentController
{
    private IPaymentService $paymentService;

    public function __construct()
    {
        $this->paymentService = new PaymentService();
    }

    public function checkout(){
        $orderId = $this->paymentService->placeOrder();
        $this->showCheckoutPage($orderId);
    }

    public function showCheckoutPage($orderId)
    {
        $order = $this->paymentService->getOrderById($orderId);

        $folder = 'payment';
        $view = __DIR__ . '/../Views/payment/checkout.php';
        include __DIR__ . '/../Views/partials/main.php';
    }

    public function processPayment()
    {
        $orderId = $_POST['orderId'];
        $method = $_POST['paymentMethod'];

        try{
            $this->paymentService->processPayment($orderId, $method);
        }catch (\Exception $exception){
            header("Location: /payment/error");
            exit;
        }
    }

    public function successPayment(): void
    {
        if (!isset($_GET['session_id'])) {
            http_response_code(400);
            exit('Missing session_id');
        }

        $sessionId = $_GET['session_id'];

        $session = \Stripe\Checkout\Session::retrieve($sessionId);
        $orderId = $session->client_reference_id;

        if ($session->payment_status !== 'paid') {
            header("Location: /payment/error");
            exit;
        }

        if ($session->mode !== 'payment') {
            header("Location: /payment/error");
            exit;
        }

        $this->paymentService->completePayment($orderId, $session->payment_method_types[0]);
        $order = $this->paymentService->getOrderById($orderId);

        if (!$order) {
            header("Location: /payment/error");
            exit;
        }

        
        $folder = 'payment';
        $view = __DIR__ . '/../views/payment/success.php';
        include __DIR__ . '/../Views/partials/main.php';
    }
}