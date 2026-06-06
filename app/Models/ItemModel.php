<?php

namespace App\Models;

use CodeIgniter\Model;

class ItemModel extends Model
{
    protected $table            = 'items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['id', 'name', 'category_id', 'menu_id'];

    /**
     * Get items with category and size/price details.
     */
    public function getItemsWithDetails(): array
    {
        $items = $this->select('items.*, categories.name as category_name, menus.name as menu_name')
                      ->join('categories', 'categories.id = items.category_id')
                      ->join('menus', 'menus.id = items.menu_id')
                      ->findAll();

        $db = \Config\Database::connect();
        foreach ($items as &$item) {
            $variants = $db->table('item_variants')
                           ->where('item_id', $item['id'])
                           ->get()
                           ->getResultArray();
            $item['variants'] = $variants;
        }

        return $items;
    }
}
