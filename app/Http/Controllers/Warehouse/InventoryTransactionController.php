<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\InventoryTransaction;
use App\Models\Product;
use App\Services\Warehouse\InventoryService;
use Illuminate\Http\Request;
use InvalidArgumentException;

class InventoryTransactionController extends Controller
{
    public function __construct(protected InventoryService $inventoryService) {}

    public function index()
    {
        return view('warehouse.transactions.index', [
            'transactions' => InventoryTransaction::with(['product.unit', 'department', 'user'])->latest()->paginate(20),
            'products' => Product::where('is_active', true)->orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'type' => ['required', 'in:in,out'],
            'quantity' => ['required', 'integer', 'min:1'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->inventoryService->recordTransaction(
                productId: (int) $data['product_id'],
                type: $data['type'],
                quantity: (int) $data['quantity'],
                userId: $request->user()->id,
                departmentId: $data['department_id'] ? (int) $data['department_id'] : null,
                referenceType: 'manual',
                notes: $data['notes'] ?? null
            );

            return back()->with('success', 'Đã ghi nhận phiếu '.($data['type'] === 'in' ? 'nhập kho' : 'xuất kho').' thành công.');
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}
