<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\PaymentModel;
use CodeIgniter\API\ResponseTrait;

class Orders extends BaseController
{
    use ResponseTrait;

    /**
     * GET /api/orders
     * Lists all orders with payment details and full order details.
     */
    public function index()
    {
        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $paymentModel = new PaymentModel();

        // 1. Fetch all orders (ordered by date desc, then ID desc)
        $orders = $orderModel->orderBy('order_date', 'DESC')->orderBy('id', 'DESC')->findAll();

        if (empty($orders)) {
            return $this->respond([]);
        }

        // Extract all order IDs to perform batch loading (avoids N+1 query performance bottleneck)
        $orderIds = array_column($orders, 'id');

        // 2. Fetch all order items with item names in a single query
        $allItems = $orderItemModel->select('order_items.*, items.name as item_name')
                                   ->join('items', 'items.id = order_items.item_id')
                                   ->whereIn('order_id', $orderIds)
                                   ->findAll();

        // 3. Fetch all payments in a single query
        $allPayments = $paymentModel->whereIn('order_id', $orderIds)
                                    ->orderBy('payment_id', 'ASC')
                                    ->findAll();

        // Group items by order_id in memory (O(N) complexity)
        $itemsByOrder = [];
        foreach ($allItems as $item) {
            $itemsByOrder[$item['order_id']][] = [
                'id'         => (int)$item['id'],
                'item_id'    => (int)$item['item_id'],
                'item_name'  => $item['item_name'],
                'size'       => $item['size'],
                'price'      => (float)$item['price'],
                'qty'        => (int)$item['qty'],
                'total'      => (float)$item['total']
            ];
        }

        // Group payments by order_id in memory (O(N) complexity)
        $paymentsByOrder = [];
        foreach ($allPayments as $payment) {
            $paymentsByOrder[$payment['order_id']][] = [
                'id'           => (int)$payment['id'],
                'payment_id'   => (int)$payment['payment_id'],
                'payment_date' => $payment['payment_date'],
                'amount_due'   => (float)$payment['amount_due'],
                'tips'         => (float)$payment['tips'],
                'discount'     => (float)$payment['discount'],
                'total_paid'   => (float)$payment['total_paid'],
                'payment_type' => $payment['payment_type'],
                'status'       => $payment['status']
            ];
        }

        // Assemble the final response structured array
        $response = [];
        foreach ($orders as $order) {
            $orderId = (int)$order['id'];
            $response[] = [
                'order_id'   => $orderId,
                'order_date' => $order['order_date'],
                'status'     => $order['status'],
                'amount_due' => (float)$order['amount_due'],
                'items'      => isset($itemsByOrder[$orderId]) ? $itemsByOrder[$orderId] : [],
                'payments'   => isset($paymentsByOrder[$orderId]) ? $paymentsByOrder[$orderId] : []
            ];
        }

        // Return secure JSON response
        return $this->respond($response);
    }
}
