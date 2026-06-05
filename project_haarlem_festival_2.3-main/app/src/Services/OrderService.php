<?php

namespace App\Services;

use App\Repositories\Order\IOrderRepository;
use App\Repositories\Order\OrderRepository;
use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\Ticket\TicketRepository;
use App\Models\Order;

class OrderService implements IOrderService
{
    private IOrderRepository $orderRepository;
    private ITicketRepository $ticketRepository;

    public function __construct()
    {
        $this->orderRepository = new OrderRepository();
        $this->ticketRepository = new TicketRepository();
    }

    public function getAllOrders(): array
    {
        return $this->orderRepository->getAll();
    }

    public function getOrderById(int $orderId): Order
    {
        $order = $this->orderRepository->getOrderById($orderId);
        $order->setTickets($this->ticketRepository->getTicketsByOrderId($orderId));
        return $order;
    }

    public function getOrdersByIds(array $orderIds): array{
        $orders = $this->orderRepository->getOrdersByIds($orderIds);
        foreach($orders as $order){
            $order->setTickets($this->ticketRepository->getTicketsByOrderId($order->GetOrderId()));
        }
        return $orders;
    }

    public function exportOrderToCsv(int $orderId)
    {
        $order = $this->getOrderById($orderId);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="order_' . $orderId . '_' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');

        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

      
        fputcsv($output, ['Order Information'], ',', '"', '\\');
        fputcsv($output, ['Order ID', $order->getOrderId()], ',', '"', '\\');
        fputcsv($output, ['Total Price', number_format($order->getTotalPrice(), 2)], ',', '"', '\\');
        fputcsv($output, ['Order Date', $order->getOrderDate()->format('Y-m-d H:i')], ',', '"', '\\');
        fputcsv($output, ['Payment Status', $order->getPaymentStatus()->value], ',', '"', '\\');
        fputcsv($output, ['Payment Method', $order->getPaymentMethod()->value], ',', '"', '\\');
        fputcsv($output, ['Payment Deadline', $order->getPaymentDeadline()->format('Y-m-d H:i')], ',', '"', '\\');
        fputcsv($output, ['Payment Date', $order->getPaymentDate() ? $order->getPaymentDate()->format('Y-m-d H:i') : ''], ',', '"', '\\');
        fputcsv($output, ['Invoice Number', $order->getInvoiceNumber()], ',', '"', '\\');
        fputcsv($output, ['Invoice Date', $order->getInvoiceDate()->format('Y-m-d H:i')], ',', '"', '\\');
        fputcsv($output, ['User ID', $order->getUserId()], ',', '"', '\\');
        fputcsv($output, ['Number of Tickets', count($order->getTickets())], ',', '"', '\\');

        fputcsv($output, [], ',', '"', '\\'); 


        fputcsv($output, ['Tickets'], ',', '"', '\\');

        fputcsv($output, [
            'Ticket ID',
            'Ticket Type',
            'QR Code',
            'Price',
            'Ticket Status',
            'Scanned At',
            'Capacity',
            'Order ID',
            'Customer ID',
            'Session ID'
        ], ',', '"', '\\');

        foreach ($order->getTickets() as $ticket) {
            fputcsv($output, [
                $ticket->getTicketId(),
                $ticket->getTicketType()->value,
                $ticket->getQrCode(),
                number_format($ticket->getPrice(), 2),
                $ticket->getTicketStatus()->value,
                $ticket->getScannedAt() ? $ticket->getScannedAt()->format('Y-m-d H:i') : '',
                $ticket->getCapacity(),
                $ticket->getOrderId(),
                $ticket->getCustomerId(),
                $ticket->getSessionId()
            ], ',', '"', '\\');
        }

        fclose($output);
        exit;
    }

    public function exportOrdersToCsv(array $orders, array $selectedColumns): void
    {
        if (ob_get_length()) {
            ob_clean();
        }

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="orders_export_' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');

        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        $columnLabels = [
            'orderId' => 'Order ID',
            'totalPrice' => 'Total Price',
            'orderDate' => 'Order Date',
            'paymentStatus' => 'Payment Status',
            'paymentMethod' => 'Payment Method',
            'userName' => 'User Name',
            'ticketCount' => 'Number of Tickets'
        ];

        $header = [];
        foreach ($selectedColumns as $col) {
            if (isset($columnLabels[$col])) {
                $header[] = $columnLabels[$col];
            }
        }
        fputcsv($output, $header, ',', '"', '\\');

        foreach ($orders as $order) {

            $row = [];
            foreach ($selectedColumns as $col) {
                switch ($col) {
                    case 'orderId':
                        $row[] = $order->getOrderId();
                        break;
                    case 'totalPrice':
                        $row[] = number_format($order->getTotalPrice(), 2);
                        break;
                    case 'orderDate':
                        $row[] = $order->getOrderDate()->format('Y-m-d H:i');
                        break;
                    case 'paymentStatus':
                        $row[] = $order->getPaymentStatus()->value;
                        break;
                    case 'paymentMethod':
                        $row[] = $order->getPaymentMethod()->value;
                        break;
                    case 'userName':
                        $row[] = $order->getUserName();
                        break;
                    case 'ticketCount':
                        $row[] = count($order->getTickets());
                        break;
                }
            }
            fputcsv($output, $row, ',', '"', '\\');
        }
        fclose($output);
        exit;
    }
}