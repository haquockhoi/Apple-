<?php

namespace App\Exports;

use App\Models\Product;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return Product::with(['category', 'brand'])
            ->latest()
            ->get()
            ->map(function ($product) {
                return [
                    'code' => $product->code ?? $product->product_code ?? '',
                    'name' => $product->name ?? '',
                    'category' => $product->category->name ?? 'Chưa phân nhóm',
                    'brand' => $product->brand->name ?? 'Chưa có',
                    'purchase_price' => $product->purchase_price ?? $product->cost_price ?? 0,
                    'selling_price' => $product->selling_price ?? $product->price ?? 0,
                    'stock_quantity' => $product->stock_quantity ?? 0,
                    'status' => ($product->status ?? true) ? 'Đang bán' : 'Ngừng bán',
                    'created_at' => optional($product->created_at)->format('d/m/Y H:i'),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Mã hàng',
            'Tên hàng',
            'Danh mục',
            'Thương hiệu',
            'Giá vốn',
            'Giá bán',
            'Tồn kho',
            'Trạng thái',
            'Thời gian tạo',
        ];
    }
}