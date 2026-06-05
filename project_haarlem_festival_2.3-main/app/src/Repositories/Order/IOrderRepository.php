<?php
namespace App\Repositories\Order;

use App\Models\Order;
use App\Enums\PaymentStatus;
use DateTime;
use App\Enums\PaymentMethod;

interface IOrderRepository
{
    public function getOrderById(int $orderId): ?Order;

    // Retrieve all orders (for admin export functionality)
    public function getAll(): array;

    // Retrieve all orders belonging to a specific user
    public function getOrdersByUserId(int $userId): array;

    // Create a new order and return the order ID
    public function createOrder(Order $order): int;
    
    // Update the payment status 
    public function updateAfterPayment(int $orderId, PaymentStatus $status, PaymentMethod $method, string $paymentDate): void;

    // Get user ID by order ID
    public function getUserIdByOrderId(int $orderId): ?int;

    public function getOrdersByIds(array $orderIds): array;
}