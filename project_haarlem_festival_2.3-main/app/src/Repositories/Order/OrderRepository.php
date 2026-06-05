<?php

namespace App\Repositories\Order;

use App\Framework\Repository;
use App\Models\Order;
use App\Enums\PaymentStatus;
use App\Enums\PaymentMethod;
use DateTime;
use PDO;

class OrderRepository extends Repository implements IOrderRepository
{
   
    public function getOrderById(int $orderId): ?Order
    {
        $stmt = $this->connection->prepare("SELECT 
                o.*,
                u.username
            FROM Orders o
            JOIN User u ON o.userId = u.userId
            WHERE orderId = :orderId"
            );
        $stmt->execute(['orderId' => $orderId]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $order = $this->mapRowToOrder($row);
        $order->setUserName($row['username']);

        return $order;
    }

    public function getAll(): array
    {
        $stmt = $this->connection->query("SELECT 
                o.*,
                u.username
            FROM Orders o
            JOIN User u ON o.userId = u.userId");

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $orders = [];

        foreach ($rows as $row) {
            $order = $this->mapRowToOrder($row); 
            $order->setUserName($row['username']);

            $orders[] = $order;
        }

        return $orders;
    }

    // Method that retrieves all orders belonging to a specific user
    public function getOrdersByUserId(int $userId): array
    {
        // SQL query that retrieves all orders based on userId
        $stmt = $this->connection->prepare("SELECT * FROM `Orders` WHERE userId = :userId");

        // Execute the above SQL query and fill in ':userId' with the value of $userId
        $stmt->execute(['userId' => $userId]);

        // Get all rows as associative arrays
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Create array to store Order objects
        $orders = [];

        // Each database row is converted to an Order object and added to the list
        foreach ($rows as $row) {
            $orders[] = $this->mapRowToOrder($row);
        }

        // Return list of Order objects
        return $orders;
    }

    // Method that creates a new order and returns the generated order ID
    public function createOrder(Order $order): int
    {
        // SQL query that inserts a new order into the database
        $stmt = $this->connection->prepare("
            INSERT INTO `Orders` (totalPrice, orderDate, paymentStatus, paymentMethod, paymentDeadline, paymentDate, invoiceNumber, invoiceDate, userId)
            VALUES (:totalPrice, :orderDate, :paymentStatus, :paymentMethod, :paymentDeadline, :paymentDate, :invoiceNumber, :invoiceDate, :userId)
        ");

        // Execute the above SQL query and populate all placeholders with the order data
        $stmt->execute([
            'totalPrice'      => $order->getTotalPrice(),
            'orderDate'       => $order->getOrderDate()->format('Y-m-d H:i:s'),
            'paymentStatus'   => $order->getPaymentStatus()->value,
            'paymentMethod'   => $order->getPaymentMethod()->value ?? null,
            'paymentDeadline' => $order->getPaymentDeadline()?->format('Y-m-d H:i:s') ?? null,
            'paymentDate'     => $order->getPaymentDate()?->format('Y-m-d H:i:s') ?? null,
            'invoiceNumber'   => $order->getInvoiceNumber() ?? '',
            'invoiceDate'     => $order->getInvoiceDate()?->format('Y-m-d H:i:s') ?? null,
            'userId'          => $order->getUserId()
        ]);

        // Return the generated order ID
        return (int) $this->connection->lastInsertId();
    }

    // Method that updates the payment status of an existing order
    public function updateAfterPayment(int $orderId, PaymentStatus $status, PaymentMethod $method, string $paymentDate): void
    {
        // SQL query that updates the payment status based on orderId
        $stmt = $this->connection->prepare("UPDATE `Orders` SET paymentStatus = :status, paymentMethod = :method, paymentDate = :paymentDate WHERE orderId = :orderId");

        // Execute the above SQL query and populate the placeholders
        $stmt->execute([
            'status'  => $status->value,
            'orderId' => $orderId,
            'method'  => $method->value,
            'paymentDate' => $paymentDate
        ]);
    }

    // Helper method that creates an Order object from a retrieved database row
    private function mapRowToOrder(array $row): Order
    {
        return new Order(
            (int)$row['orderId'],
            (float)$row['totalPrice'],
            new DateTime($row['orderDate']),
            PaymentStatus::from($row['paymentStatus']),
            PaymentMethod::from($row['paymentMethod']),
            $row['paymentDeadline'] ? new DateTime($row['paymentDeadline']) : null,
            $row['paymentDate'] ? new DateTime($row['paymentDate']) : null,
            $row['invoiceNumber'] ?? '',
            $row['invoiceDate'] ? new DateTime($row['invoiceDate']) : null,
            (int)$row['userId']
        );
    }

    public function getUserIdByOrderId(int $orderId): ?int
    {
        $stmt = $this->connection->prepare("SELECT userId FROM `Orders` WHERE orderId = :orderId");
        $stmt->execute(['orderId' => $orderId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? (int)$row['userId'] : null;
    }

    public function getOrdersByIds(array $orderIds): array
    {
        if (empty($orderIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($orderIds), '?'));

        $sql = "
            SELECT 
                o.*,
                u.username
            FROM Orders o
            JOIN User u ON o.userId = u.userId
            WHERE o.orderId IN ($placeholders)
        ";

        $stmt = $this->connection->prepare($sql);
        $stmt->execute($orderIds);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $orders = [];

        foreach ($rows as $row) {
            $order = $this->mapRowToOrder($row);

            $order->setUserName($row['username']);

            $orders[] = $order;
        }

        return $orders;
    }
}