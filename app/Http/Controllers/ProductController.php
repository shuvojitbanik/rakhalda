<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    private $products = [
    1 => [
        'id' => 1,
        'name' => 'Product 1',
        'description' => 'This is a cool product 1.',
        'price' => 29.99,
        'image' => 'product1.png',
    ],
    2 => [
        'id' => 2,
        'name' => 'Product 2',
        'description' => 'This is a cool product 2.',
        'price' => 49.99,
        'image' => 'product2.png',
    ],
    3 => [
        'id' => 3,
        'name' => 'Product 3',
        'description' => 'This is a cool product 3.',
        'price' => 39.99,
        'image' => 'product3.png',
    ],
];

    public function index()
    {
        $products = $this->products;
        return view('home', compact('products'));
    }

    public function show($id)
    {
        if (!isset($this->products[$id])) {
            abort(404);
        }
        $product = $this->products[$id];
        return view('product', compact('product'));
    }
}