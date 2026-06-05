<?php

namespace App\Services;

interface IPaymentService
{
    public function getOrderById($orderId);
    public function processPayment($orderId, $method);
    public function completePayment($orderId, $method);
    public function placeOrder(): int;
}