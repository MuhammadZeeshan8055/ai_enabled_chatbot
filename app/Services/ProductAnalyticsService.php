<?php

namespace App\Services;

use App\Models\Products;

// Simple product database helpers for the chatbot tools
class ProductAnalyticsService
{
    // tool: count_products
    public function count()
    {
        $total = Products::count();

        return [
            'total_products' => $total,
        ];
    }

    // tool: total_stock
    public function totalStock()
    {
        $total = Products::sum('stock');

        return [
            'total_stock' => (int) $total,
        ];
    }

    // tool: list_products
    public function listProducts()
    {
        $products = Products::orderBy('name')->get(['name', 'price', 'stock']);

        $list = [];

        foreach ($products as $product) {
            $list[] = [
                'name' => $product->name,
                'price' => (float) $product->price,
                'stock' => (int) $product->stock,
            ];
        }

        return [
            'products' => $list,
            'count' => count($list),
        ];
    }

    // tool: cheapest_product
    public function cheapest()
    {
        $product = Products::orderBy('price', 'asc')->first();

        if (! $product) {
            return [
                'found' => false,
            ];
        }

        return [
            'found' => true,
            'name' => $product->name,
            'price' => (float) $product->price,
            'stock' => (int) $product->stock,
        ];
    }

    // tool: expensive_product
    public function expensive()
    {
        $product = Products::orderBy('price', 'desc')->first();

        if (! $product) {
            return [
                'found' => false,
            ];
        }

        return [
            'found' => true,
            'name' => $product->name,
            'price' => (float) $product->price,
            'stock' => (int) $product->stock,
        ];
    }

    public function OutOfStock(){
        $products = Products::where('stock', 0)->pluck('name');
        
        return response()->json([
        'count' => $products->count(),
        'products' => $products
    ]);
    }

    // tool: product_detail
    public function findByName($name)
    {
        $product = Products::where('name', 'like', '%'.$name.'%')->first();

        if (! $product) {
            return [
                'found' => false,
                'searched' => $name,
            ];
        }

        return [
            'found' => true,
            'name' => $product->name,
            'price' => (float) $product->price,
            'stock' => (int) $product->stock,
            'description' => $product->description,
        ];
    }
}
