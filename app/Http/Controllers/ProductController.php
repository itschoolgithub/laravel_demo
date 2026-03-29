<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index() {
        // отдаем все продукты
        echo 'Product Controller: index';
    }

    public function hello() {
        $products = Product::all();
        dump($products);
    }

    public function html() {
        return view('about', [
            'title' => 'Страница о нас',
            'text' => '<script>alert("123")</script><i>Привет, мир!</i>',
            'is_on' => true
        ]);
    }
}