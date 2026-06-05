<?php

namespace App\Models;

use DateTime;
use App\Enums\PaymentStatus;
use App\Enums\PaymentMethod;

class Order
{
    private ?int $orderId;
    private float $totalPrice;
    private DateTime $orderDate;
    private PaymentStatus $paymentStatus;
    private ?PaymentMethod $paymentMethod;
    private ?DateTime $paymentDeadline;
    private ?DateTime $paymentDate;
    private string $invoiceNumber;
    private ?DateTime $invoiceDate;
    private int $userId;

    private array $tickets;
    private string $userName;

    public function __construct(
        ?int $orderId,
        float $totalPrice,
        DateTime $orderDate,
        PaymentStatus $paymentStatus,
        ?PaymentMethod $paymentMethod,
        ?DateTime $paymentDeadline,
        ?DateTime $paymentDate,
        string $invoiceNumber,
        ?DateTime $invoiceDate,
        int $userId
    ) {
        $this->orderId = $orderId;
        $this->totalPrice = $totalPrice;
        $this->orderDate = $orderDate;
        $this->paymentStatus = $paymentStatus;
        $this->paymentMethod = $paymentMethod;
        $this->paymentDeadline = $paymentDeadline;
        $this->paymentDate = $paymentDate;
        $this->invoiceNumber = $invoiceNumber;
        $this->invoiceDate = $invoiceDate;
        $this->userId = $userId;
    }

    public function getOrderId(): int { return $this->orderId; }
    public function getTotalPrice(): float { return $this->totalPrice; }
    public function getOrderDate(): DateTime { return $this->orderDate; }
    public function getPaymentStatus(): PaymentStatus { return $this->paymentStatus; }
    public function getPaymentMethod(): ?PaymentMethod { return $this->paymentMethod; }
    public function getPaymentDeadline(): ?DateTime { return $this->paymentDeadline; }
    public function getPaymentDate(): ?DateTime { return $this->paymentDate; }
    public function getInvoiceNumber(): ?string { return $this->invoiceNumber; }
    public function getInvoiceDate(): ?DateTime { return $this->invoiceDate; }
    public function getUserId(): int { return $this->userId; }
    public function getTickets(): array { return $this->tickets; }
    public function getUserName(): string { return $this->userName;}

    public function setTickets(array $tickets){$this->tickets = $tickets;}
    public function setUserName(string $userName){$this->userName = $userName;}

}