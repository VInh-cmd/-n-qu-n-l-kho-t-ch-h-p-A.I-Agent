<x-app-layout title="Tạo đề xuất mua hàng">
    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @include('warehouse.partials.alerts')

        <div class="bg-white shadow-sm rounded-lg border border-gray-200 p-6">
            <h1 class="text-xl font-bold text-gray-900 mb-6">Tạo đề xuất mua hàng mới</h1>

            <form method="POST" action="{{ route('warehouse.purchases.store') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nhà cung cấp đề xuất *</label>
                        <select name="supplier_id" required class="mt-1 w-full rounded-md border-gray-300 text-sm">
                            @foreach($suppliers as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Ngày đề xuất *</label>
                        <input type="date" name="purchase_date" value="{{ now()->toDateString() }}" required class="mt-1 w-full rounded-md border-gray-300 text-sm" />
                    </div>
                </div>

                <div>
                    <h2 class="text-sm font-semibold text-gray-900 mb-2">Vật tư cần mua</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 bg-gray-50 p-4 rounded-md border border-gray-200">
                        <div class="sm:col-span-2">
                            <label class="block text-xs text-gray-600">Chọn vật tư *</label>
                            <select name="items[0][product_id]" required class="mt-1 w-full rounded-md border-gray-300 text-sm">
                                @foreach($products as $p)
                                    <option value="{{ $p->id }}" @selected($selectedProductId == $p->id)>
                                        {{ $p->sku }} - {{ $p->name }} (Tồn: {{ $p->quantity }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600">Số lượng mua *</label>
                            <input type="number" name="items[0][quantity]" min="1" value="5" required class="mt-1 w-full rounded-md border-gray-300 text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600">Đơn giá dự kiến (VNĐ) *</label>
                            <input type="number" name="items[0][unit_price]" min="0" value="100000" required class="mt-1 w-full rounded-md border-gray-300 text-sm" />
                        </div>
                    </div>
                </div>

                <div>
                    <h2 class="text-sm font-semibold text-gray-900 mb-2">Báo giá tham khảo từ các nhà cung cấp (tùy chọn)</h2>
                    <div class="space-y-2">
                        @for($i = 0; $i < 2; $i++)
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <input type="text" name="quotations[{{ $i }}][vendor_name]" placeholder="Tên nhà cung cấp {{ $i + 1 }}..." class="rounded-md border-gray-300 text-sm" />
                                <input type="number" name="quotations[{{ $i }}][total_price]" min="0" placeholder="Tổng giá báo (VNĐ)..." class="rounded-md border-gray-300 text-sm" />
                            </div>
                        @endfor
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Ghi chú / Lý do mua hàng</label>
                    <textarea name="notes" rows="2" class="mt-1 w-full rounded-md border-gray-300 text-sm"></textarea>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('warehouse.purchases.index') }}" class="px-4 py-2 rounded-md border border-gray-300 text-sm text-gray-700">Hủy</a>
                    <button type="submit" class="px-4 py-2 rounded-md bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Lưu đề xuất nháp</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
