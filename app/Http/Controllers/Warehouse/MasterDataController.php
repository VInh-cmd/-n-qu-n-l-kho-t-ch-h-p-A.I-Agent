<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MasterDataController extends Controller
{
    public function index()
    {
        return view('warehouse.master.index', [
            'categories' => Category::latest()->get(),
            'units' => Unit::latest()->get(),
            'suppliers' => Supplier::latest()->get(),
        ]);
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        Category::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']).'-'.Str::random(4),
            'description' => $data['description'] ?? null,
        ]);

        return back()->with('success', 'Đã thêm danh mục mới.');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Không thể xóa danh mục đang có vật tư.');
        }
        $category->delete();

        return back()->with('success', 'Đã xóa danh mục.');
    }

    public function storeUnit(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:units,name'],
            'symbol' => ['required', 'string', 'max:10', 'unique:units,symbol'],
        ]);

        Unit::create($data);

        return back()->with('success', 'Đã thêm đơn vị tính mới.');
    }

    public function destroyUnit(Unit $unit)
    {
        if ($unit->products()->exists()) {
            return back()->with('error', 'Không thể xóa đơn vị tính đang được sử dụng.');
        }
        $unit->delete();

        return back()->with('success', 'Đã xóa đơn vị tính.');
    }

    public function storeSupplier(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
        ]);

        Supplier::create($data);

        return back()->with('success', 'Đã thêm nhà cung cấp mới.');
    }

    public function destroySupplier(Supplier $supplier)
    {
        if ($supplier->purchases()->exists()) {
            return back()->with('error', 'Không thể xóa nhà cung cấp đã có đơn mua hàng.');
        }
        $supplier->delete();

        return back()->with('success', 'Đã xóa nhà cung cấp.');
    }
}
