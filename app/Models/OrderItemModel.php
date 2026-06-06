<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table            = 'order_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['order_id', 'item_id', 'size', 'price', 'qty', 'total'];

    /**
     * Get order items with item name detail.
     */
    public function getItemsByOrderId(int $orderId): array
    {
        return $this->select('order_items.*, items.name as item_name')
                    ->join('items', 'items.id = order_items.item_id')
                    ->where('order_id', $orderId)
                    ->findAll();
    }
}
