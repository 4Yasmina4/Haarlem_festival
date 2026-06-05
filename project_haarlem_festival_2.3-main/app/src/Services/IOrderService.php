<?php

namespace App\Services;

use App\Models\Order;

interface IOrderService{
    public function getAllOrders(): array;
    public function getOrderById(int $orderId): Order;
    public function exportOrderToCsv(int $orderId);
    public function exportOrdersToCsv(array $orders, array $selectedColumns): void;
    public function getOrdersByIds(array $orderIds): array;
}