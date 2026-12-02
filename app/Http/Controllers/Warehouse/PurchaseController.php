<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Models\AiLog;
use App\Models\ApprovalRequest;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Services\AI\AIService;
use App\Services\Warehouse\PurchaseOrderService;
use Illuminate\Http\Request;
use InvalidArgumentException;

class PurchaseController extends Controller
{
    public function __construct(
        protected PurchaseOrderService $purchaseService,
        protected AIService $aiService
    ) {}

    public function index()
    {
        $purchases = Purchase::with(['supplier', 'creator', 'quotations'])->latest()->paginate(15);

        return view('warehouse.purchases.index', compact('purchases'));
    }

    public function create(Request $request)
    {
        return view('warehouse.purchases.create', [
            'suppliers' => Supplier::orderBy('name')->get(),
            'products' => Product::where('is_active', true)->orderBy('name')->get(),
            'selectedProductId' => $request->integer('product_id') ?: null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'purchase_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'integer', 'min:0'],
            'quotations' => ['nullable', 'array'],
            'quotations.*.vendor_name' => ['nullable', 'string', 'max:150'],
            'quotations.*.total_price' => ['nullable', 'integer', 'min:0'],
        ]);

        $purchase = $this->purchaseService->createProposal($data, $request->user()->id);

        // Gọi AI Agent (mock) phân tích báo giá & ngân sách ngay khi tạo đề xuất
        $this->aiService->analyze('ProcurementAgent', 'purchase', $purchase->id, [
            'total' => $purchase->total,
            'quotations_count' => $purchase->quotations()->count(),
        ]);

        return redirect()->route('warehouse.purchases.show', $purchase)->with('success', 'Đã tạo đề xuất mua hàng.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'creator', 'items.product.unit', 'quotations']);
        $approval = ApprovalRequest::with('histories.actor')
            ->where('reference_type', 'purchase')
            ->where('reference_id', $purchase->id)
            ->latest()
            ->first();
        $aiLogs = AiLog::where('reference_type', 'purchase')
            ->where('reference_id', $purchase->id)
            ->latest()
            ->get();

        return view('warehouse.purchases.show', compact('purchase', 'approval', 'aiLogs'));
    }

    public function submit(Purchase $purchase, Request $request)
    {
        try {
            $this->purchaseService->submitForApproval($purchase, $request->user()->id);

            return back()->with('success', 'Đã gửi đề xuất mua hàng vào luồng phê duyệt.');
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function receive(Purchase $purchase, Request $request)
    {
        try {
            $this->purchaseService->markAsReceived($purchase, $request->user()->id);

            return back()->with('success', 'Đã xác nhận nhận hàng và cộng tồn kho thành công.');
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
