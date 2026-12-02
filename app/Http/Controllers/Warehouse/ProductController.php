<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'unit']);

        if ($search = $request->string('search')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->boolean('low_stock')) {
            $query->whereColumn('quantity', '<=', 'min_stock');
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $lowStockCount = Product::whereColumn('quantity', '<=', 'min_stock')->count();

        return view('warehouse.products.index', compact('products', 'lowStockCount'));
    }

    public function create()
    {
        return view('warehouse.products.form', [
            'product' => new Product(['is_active' => true, 'min_stock' => 2, 'quantity' => 0]),
            'categories' => Category::orderBy('name')->get(),
            'units' => Unit::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'unit_id' => ['required', 'exists:units,id'],
            'sku' => ['nullable', 'string', 'max:50', 'unique:products,sku'],
            'name' => ['required', 'string', 'max:150'],
            'purchase_price' => ['required', 'integer', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $data['sku'] = $data['sku'] ?: 'PRD-'.strtoupper(Str::random(6));
        $data['selling_price'] = $data['purchase_price'];
        $data['is_active'] = $request->boolean('is_active', true);

        Product::create($data);

        return redirect()->route('warehouse.products.index')->with('success', 'Đã thêm vật tư vào kho.');
    }

    public function edit(Product $product)
    {
        return view('warehouse.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
            'units' => Unit::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'unit_id' => ['required', 'exists:units,id'],
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku,'.$product->id],
            'name' => ['required', 'string', 'max:150'],
            'purchase_price' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $data['selling_price'] = $data['purchase_price'];
        $data['is_active'] = $request->boolean('is_active');

        $product->update($data);

        return redirect()->route('warehouse.products.index')->with('success', 'Đã cập nhật thông tin vật tư.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('warehouse.products.index')->with('success', 'Đã xóa vật tư.');
    }
}
