<?php

namespace App\Controllers;

use App\Models\Order;
use App\Enums\UserRole;
use App\Services\IOrderService;
use App\Services\OrderService;

class OrderManagementController{
    private IOrderService $orderService;

    public function __construct()
    {
        $this->orderService = new OrderService();
    }
    
    public function showOrders(){
        if ($_SESSION['user_role'] === UserRole::Administrator->value){
            $orders = $this->orderService->getAllOrders();
            require __DIR__ . '/../Views/admin/orderManagement.php';
        }
        else{
            header('Location: /');
            exit;
        }
    }

    public function showOrderDetails(int $orderId){
        if ($_SESSION['user_role'] === UserRole::Administrator->value){
            $order = $this->orderService->getOrderById($orderId);
            require __DIR__ . '/../Views/admin/orderDetails.php';
        }
        else{
            header('Location: /');
            exit;
        }
    }

    public function exportOrderCsv(int $orderId)
    {
        if ($_SESSION['user_role'] !== UserRole::Administrator->value) {
            header('Location: /');
            exit;
        }

        $this->orderService->exportOrderToCsv($orderId);
    }

    public function exportMultipleOrdersCsv()
    {
        if ($_SESSION['user_role'] !== UserRole::Administrator->value) {
            header('Location: /');
            exit;
        }

        $orderIds = $_POST['orderIds'] ?? [];
        $columns = $_POST['columns'] ?? [];

        if (empty($orderIds) || empty($columns)) {
            header('Location: /admin/orders');
            exit;
        }

        $orders = $this->orderService->getOrdersByIds($orderIds);

        $this->orderService->exportOrdersToCsv($orders, $columns);
    }
}