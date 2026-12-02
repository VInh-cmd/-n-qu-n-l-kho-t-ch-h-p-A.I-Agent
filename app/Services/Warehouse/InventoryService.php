<?php

namespace App\Services\Warehouse;

use App\Models\InventoryTransaction;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InventoryService
{
    /**
     * Thực hiện nhập kho (in) hoặc xuất kho nội bộ (out) và ghi nhận lịch sử biến động.
     */
    public function recordTransaction(
        int $productId,
        string $type,
        int $quantity,
        int $userId,
        ?int $departmentId = null,
        ?string $referenceType = 'manual',
        ?int $referenceId = null,
        ?string $notes = null
    ): InventoryTransaction {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Số lượng nhập/xuất phải lớn hơn 0.');
        }

        if (! in_array($type, ['in', 'out'], true)) {
            throw new InvalidArgumentException('Loại giao dịch kho không hợp lệ.');
        }

        return DB::transaction(function () use (
            $productId,
            $type,
            $quantity,
            $userId,
            $departmentId,
            $referenceType,
            $referenceId,
            $notes
        ) {
            $product = Product::where('id', $productId)->lockForUpdate()->firstOrFail();

            if ($type === 'out') {
                if ($product->quantity < $quantity) {
                    throw new InvalidArgumentException("Tồn kho của [{$product->name}] không đủ (còn {$product->quantity}).");
                }
                $product->decrement('quantity', $quantity);
            } else {
                $product->increment('quantity', $quantity);
            }

            return InventoryTransaction::create([
                'product_id' => $product->id,
                'type' => $type,
                'quantity' => $quantity,
                'department_id' => $departmentId,
                'user_id' => $userId,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'notes' => $notes,
            ]);
        });
    }
}
