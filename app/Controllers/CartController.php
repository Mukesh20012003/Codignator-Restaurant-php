<?php

namespace App\Controllers;

use App\Models\ItemModel;

class CartController extends BaseController
{
    /**
     * Renders the interactive cart / menu page.
     */
    public function index(): string
    {
        $itemModel = new ItemModel();
        
        // Get database connection to retrieve categories
        $db = \Config\Database::connect();
        $categories = $db->table('categories')
                         ->orderBy('id', 'ASC')
                         ->get()
                         ->getResultArray();
        
        // Get all items with details (including variants)
        $items = $itemModel->getItemsWithDetails();
        
        return view('cart', [
            'categories' => $categories,
            'items'      => $items
        ]);
    }
}
