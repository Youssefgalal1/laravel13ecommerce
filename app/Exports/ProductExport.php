<?php

namespace App\Exports;

use App\Models\Product;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductExport implements FromCollection,WithHeadings,WithMapping
{
    public function collection(): Collection
    {
        return Product::with('brand','category')->get();
    }

    public function headings() : array{
    return [    
        'ID',
        'name',
        'SKU',
        'Brand',
        'category',
        'regular price',
        'sale price',
        'stock status',
        'status'
    ];
    }

    public function map($product) : array{
        return[
            $product->id,
            $product->name,
            $product->SKU,
            $product->brand->name,
            $product->category->name,
            $product->regular_price,
            $product->sale_price,
            $product->stock_status,
            $product->status
        ];
    }
}
