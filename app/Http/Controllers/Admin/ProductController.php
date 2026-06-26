<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $relations = ['category', 'brand', 'images'];

        if (method_exists(Product::class, 'supplier')) {
            $relations[] = 'supplier';
        }

        $productsQuery = Product::with($relations);

        if ($request->filled('keyword')) {
            $keyword = trim($request->keyword);

            $productsQuery->where(function ($query) use ($keyword) {
                $query->where('code', 'like', '%' . $keyword . '%')
                    ->orWhere('name', 'like', '%' . $keyword . '%');
            });
        }

        if ($request->filled('category_id')) {
            $productsQuery->where('category_id', $request->category_id);
        }

        if (
            $request->filled('supplier_id')
            && Schema::hasColumn('products', 'supplier_id')
        ) {
            $productsQuery->where('supplier_id', $request->supplier_id);
        }

        if (
            $request->filled('location')
            && Schema::hasColumn('products', 'location')
        ) {
            $productsQuery->where('location', $request->location);
        }

        if (
            $request->filled('product_type')
            && Schema::hasColumn('products', 'product_type')
        ) {
            $productsQuery->where('product_type', $request->product_type);
        }

        if ($request->filled('stock_status')) {
            if ($request->stock_status === 'in_stock') {
                $productsQuery->where('stock_quantity', '>', 0);
            }

            if ($request->stock_status === 'out_stock') {
                $productsQuery->where('stock_quantity', '<=', 0);
            }
        }

        if (
            $request->filled('has_warranty')
            && Schema::hasColumn('products', 'has_warranty')
        ) {
            $productsQuery->where('has_warranty', $request->has_warranty === '1');
        }

        if (
            $request->filled('is_direct_sale')
            && Schema::hasColumn('products', 'is_direct_sale')
        ) {
            $productsQuery->where('is_direct_sale', $request->is_direct_sale === '1');
        }

        if (
            $request->filled('is_channel_linked')
            && Schema::hasColumn('products', 'is_channel_linked')
        ) {
            $productsQuery->where('is_channel_linked', $request->is_channel_linked === '1');
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $productsQuery->where('status', true);
            }

            if ($request->status === 'inactive') {
                $productsQuery->where('status', false);
            }
        }

        if ($request->filled('created_from')) {
            $productsQuery->whereDate('created_at', '>=', $request->created_from);
        }

        if ($request->filled('created_to')) {
            $productsQuery->whereDate('created_at', '<=', $request->created_to);
        }

        $products = $productsQuery
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json([
                'success' => true,
                'total' => $products->total(),
                'stock_total' => $products->getCollection()->sum('stock_quantity'),
                'products' => $products->getCollection()
                    ->map(fn ($product) => $this->formatProduct($product))
                    ->values(),
                'pagination' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'next_page_url' => $products->nextPageUrl(),
                    'prev_page_url' => $products->previousPageUrl(),
                ],
            ]);
        }

        return view('admin.products.index', compact('products'));
    }

    public function export(): StreamedResponse
    {
        $fileName = 'danh-sach-san-pham-' . now()->format('Y-m-d-H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');

            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'Mã hàng',
                'Tên hàng',
                'Danh mục',
                'Thương hiệu',
                'Mô tả',
                'Thuộc tính',
                'Giá nhập',
                'Giá bán',
                'Tồn kho',
                'Đơn vị',
                'Trạng thái',
                'Ngày tạo',
            ]);

            $products = Product::with(['category', 'brand', 'images'])
                ->latest()
                ->get();

            foreach ($products as $product) {
                fputcsv($handle, [
                    $product->code ?? '',
                    $product->name ?? '',
                    $product->category->name ?? 'Chưa phân nhóm',
                    $product->brand?->name ?? 'Chưa có',
                    strip_tags((string) ($product->description ?? '')),
                    json_encode($product->product_attributes ?? [], JSON_UNESCAPED_UNICODE),
                    $product->import_price ?? 0,
                    $product->selling_price ?? 0,
                    $product->stock_quantity ?? 0,
                    $product->unit ?? 'cái',
                    ($product->status ?? true) ? 'Đang bán' : 'Ngừng bán',
                    optional($product->created_at)->format('d/m/Y H:i'),
                ]);
            }

            fclose($handle);
        }, $fileName, $headers);
    }

    public function import(Request $request)
    {
        $request->validate([
            'import_file' => ['required', 'file', 'mimes:csv,txt'],
        ], [
            'import_file.required' => 'Vui lòng chọn file CSV để import.',
            'import_file.file' => 'File import không hợp lệ.',
            'import_file.mimes' => 'Chỉ hỗ trợ file .csv hoặc .txt.',
        ]);

        $file = $request->file('import_file');
        $handle = fopen($file->getRealPath(), 'r');

        if (!$handle) {
            return back()->withErrors([
                'import_file' => 'Không thể đọc file import.',
            ]);
        }

        $rowIndex = 0;
        $importedCount = 0;

        while (($row = fgetcsv($handle, 10000, ',')) !== false) {
            $rowIndex++;

            if ($rowIndex === 1 || empty(array_filter($row))) {
                continue;
            }

            $code = trim($row[0] ?? '');
            $name = trim($row[1] ?? '');
            $categoryName = trim($row[2] ?? '');
            $brandName = trim($row[3] ?? '');
            $description = trim($row[4] ?? '');
            $importPrice = $this->convertCsvNumber($row[5] ?? 0);
            $sellingPrice = $this->convertCsvNumber($row[6] ?? 0);
            $stockQuantity = (int) $this->convertCsvNumber($row[7] ?? 0);
            $unit = trim($row[8] ?? 'cái');
            $statusText = trim($row[9] ?? 'Đang bán');

            if ($name === '') {
                continue;
            }

            if ($code === '') {
                $code = 'LT-' . strtoupper(Str::random(6));
            }

            $categoryId = null;

            if ($categoryName !== '' && $categoryName !== 'Chưa phân nhóm') {
                $category = Category::firstOrCreate(
                    ['name' => $categoryName],
                    [
                        'slug' => Str::slug($categoryName) . '-' . strtolower(Str::random(4)),
                        'status' => true,
                    ]
                );

                $categoryId = $category->id;
            }

            $brandId = $this->resolveBrandId($brandName);

            Product::updateOrCreate(
                ['code' => $code],
                $this->onlyExistingProductColumns([
                    'category_id' => $categoryId,
                    'brand_id' => $brandId,
                    'name' => $name,
                    'description' => $description,
                    'import_price' => $importPrice,
                    'selling_price' => $sellingPrice,
                    'stock_quantity' => $stockQuantity,
                    'unit' => $unit !== '' ? $unit : 'cái',
                    'status' => $statusText !== 'Ngừng bán',
                ])
            );

            $importedCount++;
        }

        fclose($handle);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Import thành công ' . $importedCount . ' sản phẩm.');
    }

    private function convertCsvNumber($value): float
    {
        $value = trim((string) $value);

        if ($value === '') {
            return 0;
        }

        $value = str_replace(['.', ',', ' '], '', $value);

        return (float) $value;
    }

    public function create()
    {
        return redirect()->route('admin.products.index');
    }

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        if (empty($validated['code'])) {
            $validated['code'] = 'LT-' . strtoupper(Str::random(6));
        }

        $validated['brand_id'] = $this->resolveBrandIdFromRequest($request);
        $validated['import_price'] = $validated['import_price'] ?? 0;
        $validated['selling_price'] = $validated['selling_price'] ?? 0;
        $validated['stock_quantity'] = $validated['stock_quantity'] ?? 0;
        $validated['unit'] = $validated['unit'] ?? 'cái';
        $validated['status'] = $request->has('status');

        $validated['has_warranty'] = $request->boolean('has_warranty');
        $validated['is_direct_sale'] = $request->boolean('is_direct_sale');
        $validated['is_channel_linked'] = $request->boolean('is_channel_linked');
        $validated['product_type'] = $validated['product_type'] ?? 'product';

        $mainImage = $this->storeMainProductImage($request);
        $galleryImages = $this->storeProductGalleryImages($request);

        // Dùng cho chức năng Sao chép hàng hóa: copy lại đường dẫn ảnh cũ
        // nếu người dùng không upload ảnh mới.
        if (empty($mainImage) && $request->filled('copied_image')) {
            $mainImage = $request->input('copied_image');
        }

        if (empty($galleryImages) && $request->filled('copied_images')) {
            $decodedCopiedImages = json_decode($request->input('copied_images'), true);

            if (is_array($decodedCopiedImages)) {
                $galleryImages = array_values(array_filter($decodedCopiedImages));
            }
        }

        if (!empty($mainImage)) {
            $validated['image'] = $mainImage;
        }

        if (!empty($galleryImages)) {
            $validated['product_images'] = $galleryImages;
        }

        $validated['product_attributes'] = $this->parseAttributes($request);

        $product = Product::create($this->onlyExistingProductColumns($validated));

        if (!empty($galleryImages)) {
            $this->syncProductGalleryImages($product, $galleryImages);
        }

        $product->load(['category', 'brand', 'images']);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tạo hàng hóa thành công.',
                'product' => $this->formatProduct($product->fresh(['category', 'brand', 'images'])),
            ]);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Tạo hàng hóa thành công.');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'brand', 'images']);

        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return redirect()->route('admin.products.index');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $this->validateProduct($request, $product);

        if (empty($validated['code'])) {
            $validated['code'] = $product->code ?: 'LT-' . strtoupper(Str::random(6));
        }

        $validated['brand_id'] = $this->resolveBrandIdFromRequest($request);
        $validated['import_price'] = $validated['import_price'] ?? 0;
        $validated['selling_price'] = $validated['selling_price'] ?? 0;
        $validated['stock_quantity'] = $validated['stock_quantity'] ?? 0;
        $validated['unit'] = $validated['unit'] ?? 'cái';
        $validated['status'] = $request->has('status');

        $validated['has_warranty'] = $request->boolean('has_warranty');
        $validated['is_direct_sale'] = $request->boolean('is_direct_sale');
        $validated['is_channel_linked'] = $request->boolean('is_channel_linked');
        $validated['product_type'] = $validated['product_type'] ?? 'product';

        $validated['product_attributes'] = $this->parseAttributes($request);

        $mainImage = $this->storeMainProductImage($request);
        $galleryImages = $this->storeProductGalleryImages($request);

        if (!empty($mainImage)) {
            $this->deleteMainProductImage($product);
            $validated['image'] = $mainImage;
        }

        if (!empty($galleryImages)) {
            $this->deleteProductGalleryImages($product);
            $validated['product_images'] = $galleryImages;
        }

        $product->update($this->onlyExistingProductColumns($validated));

        if (!empty($galleryImages)) {
            $this->syncProductGalleryImages($product, $galleryImages);
        }

        $product->load(['category', 'brand', 'images']);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Cập nhật hàng hóa thành công.',
                'product' => $this->formatProduct($product->fresh(['category', 'brand', 'images'])),
            ]);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Cập nhật hàng hóa thành công.');
    }

   public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!is_array($ids) || empty($ids)) {
            return response()->json(['success' => false, 'message' => 'Chưa chọn hàng hóa nào.'], 422);
        }

        $products = Product::whereIn('id', $ids)->get();
        foreach ($products as $product) {
            $this->deleteProductImages($product);
            $product->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa ' . $products->count() . ' hàng hóa.',
        ]);
    }

    public function destroy(Product $product)
    {
        $this->deleteProductImages($product);

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Xóa hàng hóa thành công.');
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        $productId = $product?->id;

        return $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'brand' => ['nullable', 'string', 'max:255'],

            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'location' => ['nullable', 'string', 'max:255'],
            'product_type' => ['nullable', 'string', 'max:50'],
            'has_warranty' => ['nullable'],
            'is_direct_sale' => ['nullable'],
            'is_channel_linked' => ['nullable'],

            'code' => ['nullable', 'string', 'max:255', 'unique:products,code,' . $productId],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'import_price' => ['nullable', 'numeric', 'min:0'],
            'selling_price' => ['nullable', 'numeric', 'min:0'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'unit' => ['nullable', 'string', 'max:50'],

            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'attributes_json' => ['nullable', 'string'],
            'copied_image' => ['nullable', 'string'],
            'copied_images' => ['nullable', 'string'],
            'status' => ['nullable'],
        ]);
    }

    private function resolveBrandIdFromRequest(Request $request): ?int
    {
        if ($request->filled('brand_id')) {
            return (int) $request->brand_id;
        }

        return $this->resolveBrandId($request->input('brand'));
    }

    private function resolveBrandId(?string $brandName): ?int
    {
        $brandName = trim((string) $brandName);

        if ($brandName === '' || !class_exists(Brand::class) || !Schema::hasTable('brands')) {
            return null;
        }

        $brand = Brand::firstOrCreate(['name' => $brandName]);

        return $brand->id;
    }

    private function storeMainProductImage(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');

        if (!$file || !$file->isValid()) {
            return null;
        }

        return $file->store('products/main', 'public');
    }

    private function storeProductGalleryImages(Request $request): array
    {
        if (!$request->hasFile('images')) {
            return [];
        }

        $paths = [];

        foreach ($request->file('images') as $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }

            $paths[] = $file->store('products/gallery', 'public');
        }

        return $paths;
    }

    private function deleteMainProductImage(Product $product): void
    {
        if (!empty($product->image)) {
            Storage::disk('public')->delete($product->image);
        }
    }

    private function deleteProductGalleryImages(Product $product): void
    {
        $paths = [];

        if (!empty($product->product_images) && is_array($product->product_images)) {
            $paths = array_merge($paths, $product->product_images);
        }

        $galleryPaths = $product->images()->pluck('image_path')->toArray();

        if (!empty($galleryPaths)) {
            $paths = array_merge($paths, $galleryPaths);
        }

        foreach (array_unique(array_filter($paths)) as $path) {
            Storage::disk('public')->delete($path);
        }

        $product->images()->delete();
    }

    private function deleteProductImages(Product $product): void
    {
        $this->deleteMainProductImage($product);
        $this->deleteProductGalleryImages($product);
    }

    private function syncProductGalleryImages(Product $product, array $images): void
    {
        $product->images()->delete();

        foreach (array_values($images) as $index => $path) {
            if (empty($path)) {
                continue;
            }

            $product->images()->create([
                'image_path' => $path,
                'is_main' => false,
                'sort_order' => $index,
            ]);
        }
    }

    private function parseAttributes(Request $request): array
    {
        $json = $request->input('attributes_json');

        if ($json) {
            $decoded = json_decode($json, true);

            if (is_array($decoded)) {
                return array_values(array_filter($decoded, function ($item) {
                    return !empty($item['name']) || !empty($item['value']);
                }));
            }
        }

        return [];
    }

    private function onlyExistingProductColumns(array $data): array
    {
        $columns = Schema::getColumnListing('products');

        return collect($data)
            ->only($columns)
            ->toArray();
    }

    private function formatProduct(Product $product): array
    {
        $galleryImages = $product->relationLoaded('images')
            ? $product->images->pluck('image_path')->filter()->values()->toArray()
            : $product->images()->pluck('image_path')->filter()->values()->toArray();

        $images = !empty($galleryImages) ? $galleryImages : ($product->product_images ?? []);

        if ((!is_array($images) || empty($images)) && !empty($product->image)) {
            $images = [$product->image];
        }

        return [
            'id' => $product->id,
            'code' => $product->code ?? '---',
            'name' => $product->name,

            'category_id' => $product->category_id,
            'category_name' => $product->category?->name ?? 'Chưa phân nhóm',

            'brand_id' => $product->brand_id,
            'brand_name' => $product->brand?->name ?? 'Chưa có',

            'supplier_id' => $product->supplier_id ?? null,
            'supplier_name' => method_exists($product, 'supplier')
                ? ($product->supplier?->name ?? 'Chưa có')
                : 'Chưa có',

            'location' => $product->location ?? '',
            'product_type' => $product->product_type ?? 'product',
            'has_warranty' => (bool) ($product->has_warranty ?? false),
            'is_direct_sale' => (bool) ($product->is_direct_sale ?? true),
            'is_channel_linked' => (bool) ($product->is_channel_linked ?? false),

            'description' => $product->description ?? '',
            'product_attributes' => $product->product_attributes ?? [],

            'import_price' => (float) ($product->import_price ?? 0),
            'selling_price' => (float) ($product->selling_price ?? 0),
            'stock_quantity' => (int) ($product->stock_quantity ?? 0),
            'unit' => $product->unit ?? 'cái',

            'status' => (bool) $product->status,
            'created_at' => optional($product->created_at)->format('d/m/Y H:i'),

            'image' => $product->image ?? null,
            'image_paths' => collect($images)->values(),
            'image_url' => !empty($product->image) ? asset('storage/' . $product->image) : null,
            'image_urls' => collect($images)->map(fn ($path) => asset('storage/' . $path))->values(),

            'update_url' => route('admin.products.update', $product),
            'edit_url' => route('admin.products.edit', $product),
            'delete_url' => route('admin.products.destroy', $product),
        ];
    }
}