<?php

namespace App\Services\Warehouse;

use App\Models\InventoryCheck;
use App\Models\InventoryCheckLine;
use App\Models\InventoryTransaction;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InventoryCheckService
{
    public function createCheck(array $data, int $userId): InventoryCheck
    {
        return DB::transaction(function () use ($data, $userId) {
            $check = InventoryCheck::create([
                'check_code' => 'KK-'.now()->format('Ymd-His'),
                'user_id' => $userId,
                'check_date' => $data['check_date'] ?? now()->toDateString(),
                'status' => 'draft',
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($data['lines'] as $line) {
                $product = Product::findOrFail($line['product_id']);
                $systemQty = (int) $product->quantity;
                $countedQty = (int) $line['counted_qty'];

                InventoryCheckLine::create([
                    'check_id' => $check->id,
                    'product_id' => $product->id,
                    'system_qty' => $systemQty,
                    'counted_qty' => $countedQty,
                    'difference' => $countedQty - $systemQty,
                    'notes' => $line['notes'] ?? null,
                ]);
            }

            return $check->refresh();
        });
    }

    /**
     * Cân bằng tồn kho theo số lượng đếm thực tế và ghi nhật ký điều chỉnh (adjust).
     */
    public function completeCheck(InventoryCheck $check, int $userId): void
    {
        if ($check->status === 'completed') {
            throw new InvalidArgumentException('Phiếu kiểm kê này đã được cân bằng trước đó.');
        }

        DB::transaction(function () use ($check, $userId) {
            foreach ($check->lines as $line) {
                $product = Product::where('id', $line->product_id)->lockForUpdate()->firstOrFail();
                $diff = $line->counted_qty - $product->quantity;

                if ($diff !== 0) {
                    $product->update(['quantity' => $line->counted_qty]);

                    InventoryTransaction::create([
                        'product_id' => $product->id,
                        'type' => 'adjust',
                        'quantity' => abs($diff),
                        'user_id' => $userId,
                        'reference_type' => 'inventory_check',
                        'reference_id' => $check->id,
                        'notes' => "Cân bằng kiểm kê {$check->check_code} (Chênh lệch: ".($diff > 0 ? "+{$diff}" : $diff).')',
                    ]);
                }
            }

            $check->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);
        });
    }
}
