<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // List catalog items with filters
        return response()->json(['message' => 'Admin Product list']);
    }

    public function show($id)
    {
        // View product details with images and stock log history
        return response()->json(['message' => "Admin Product detail for ID: {$id}"]);
    }

    public function store(Request $request)
    {
        // Create new spare part product
        return response()->json(['message' => 'Product created successfully']);
    }

    public function update(Request $request, $id)
    {
        // Update product price, SKU, details, or adjust stock
        return response()->json(['message' => "Product {$id} updated successfully"]);
    }

    public function destroy($id)
    {
        // Delete or deactivate product
        return response()->json(['message' => "Product {$id} deactivated"]);
    }
}
