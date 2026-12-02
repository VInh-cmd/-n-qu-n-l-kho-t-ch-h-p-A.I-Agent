<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Models\InventoryCheck;
use App\Models\Product;
use App\Services\Warehouse\InventoryCheckService;
use Illuminate\Http\Request;
use InvalidArgumentException;

class InventoryCheckController extends Controller
{
    public function __construct(protected InventoryCheckService $checkService) {}

    public function index()
    {
        $checks = InventoryCheck::with(['user', 'lines'])->latest()->paginate(15);

        return view('warehouse.checks.index', compact('checks'));
    }

    public function create()
    {
        $products = Product::with('unit')->where('is_active', true)->orderBy('name')->get();

        return view('warehouse.checks.create', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'check_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.product_id' => ['required', 'exists:products,id'],
            'lines.*.counted_qty' => ['required', 'integer', 'min:0'],
            'lines.*.notes' => ['nullable', 'string', 'max:255'],
        ]);

        $check = $this->checkService->createCheck($data, $request->user()->id);

        return redirect()->route('warehouse.checks.show', $check)->with('success', 'Đã tạo phiếu kiểm kê nháp.');
    }

    public function show(InventoryCheck $check)
    {
        $check->load(['user', 'lines.product.unit']);

        return view('warehouse.checks.show', compact('check'));
    }

    public function complete(InventoryCheck $check, Request $request)
    {
        try {
            $this->checkService->completeCheck($check, $request->user()->id);

            return back()->with('success', 'Đã cân bằng tồn kho theo số liệu kiểm kê.');
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
