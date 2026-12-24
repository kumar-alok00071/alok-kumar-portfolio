<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function __invoke(): View
    {
        $products = Product::query()
            ->where('published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('products.index', [
            'products' => $products,
        ]);
    }
}
