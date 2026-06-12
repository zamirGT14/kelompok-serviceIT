<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\ProductCategory;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;

class ProductsImport implements ToModel, WithHeadingRow
{
    /**
     * Parse each row and import/update products.
     */
    public function model(array $row)
    {
        // Skip empty SKU rows
        if (empty($row['sku'])) {
            return null;
        }

        $sku = trim($row['sku']);
        $name = trim($row['nama_produk'] ?? '');
        $categoryName = trim($row['kategori'] ?? 'Lain-lain');
        $costPrice = floatval($row['harga_modal'] ?? 0);
        $price = floatval($row['harga_jual'] ?? 0);
        $stock = intval($row['stok'] ?? 0);
        $stockMinThreshold = intval($row['batas_min_stok'] ?? 5);
        $weightGram = intval($row['berat_gram'] ?? 100);
        $description = trim($row['deskripsi'] ?? '');

        if (empty($name)) {
            return null;
        }

        // 1. Find or create the product category
        $category = ProductCategory::firstOrCreate(
            ['name' => $categoryName],
            ['slug' => Str::slug($categoryName), 'is_active' => true]
        );

        // 2. Perform Upsert based on SKU
        $product = Product::where('sku', $sku)->first();

        if ($product) {
            // Update existing product
            $product->update([
                'product_category_id' => $category->id,
                'name' => $name,
                'price' => $price,
                'cost_price' => $costPrice,
                'stock' => $stock,
                'stock_min_threshold' => $stockMinThreshold,
                'weight_gram' => $weightGram,
                'description' => $description,
            ]);
            // Return null so Laravel Excel doesn't attempt to INSERT a new record
            return null;
        }

        // Create a new product
        return new Product([
            'product_category_id' => $category->id,
            'sku' => $sku,
            'name' => $name,
            'slug' => Str::slug($name) . '-' . rand(100, 999),
            'description' => $description,
            'price' => $price,
            'cost_price' => $costPrice,
            'stock' => $stock,
            'stock_min_threshold' => $stockMinThreshold,
            'weight_gram' => $weightGram,
            'is_active' => true,
        ]);
    }
}
