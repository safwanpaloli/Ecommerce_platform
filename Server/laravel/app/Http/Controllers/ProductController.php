<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function addProduct(Request $request)
    {
        $validated = $request->validate([
        'product.name' => 'required|string|max:255',
        'product.description' => 'nullable|string|max:1000',
        'product.price' => 'required|numeric|min:0',
        'product.quantity' => 'required|integer|min:0',
    ]);

        $attribute = Collect($request->input('product'));
        Product::updateOrCreate([
            'id' => $attribute->get('id')
        ], [
            'id' => $attribute->get('id'),
            'name' => $attribute->get('name'),
            'description' => $attribute->get('description'),
            'price' => $attribute->get('price'),
            'quantity' => $attribute->get('quantity')
        ]);

        return response()->json(['message' => 'Product added successfully'], 201);
    }

    public function deleteProduct($id)
    {
        Product::destroy($id);
        return response()->json(['message' => 'Product deleted successfully'], 200);
    }

    public function getProducts()
    {
        return Product::all();
    }

    public function getProduct($id)
    {
        return Product::find($id);
    }
}
