<x-app-layout title="Tạo phiếu kiểm kê kho">
    <div class="py-6 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        @include('warehouse.partials.alerts')

        <div class="bg-white shadow-sm rounded-lg border border-gray-200 p-6">
            <h1 class="text-xl font-bold text-gray-900 mb-6">Tạo phiếu kiểm kê kho mới</h1>

            <form method="POST" action="{{ route('warehouse.checks.store') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Ngày kiểm kê *</label>
                        <input type="date" name="check_date" value="{{ now()->toDateString() }}" required class="mt-1 w-full rounded-md border-gray-300 text-sm" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Ghi chú đợt kiểm kê</label>
                        <input type="text" name="notes" placeholder="Ví dụ: Kiểm kê định kỳ cuối tháng..." class="mt-1 w-full rounded-md border-gray-300 text-sm" />
                    </div>
                </div>

                <div class="overflow-x-auto border border-gray-200 rounded-md">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left">SKU</th>
                                <th class="px-4 py-2 text-left">Tên vật tư</th>
                                <th class="px-4 py-2 text-right">Tồn trên máy</th>
                                <th class="px-4 py-2 text-right">Thực tế đếm được *</th>
                                <th class="px-4 py-2 text-left">Ghi chú</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($products as $idx => $p)
                                <tr>
                                    <td class="px-4 py-2 font-mono text-xs">{{ $p->sku }}</td>
                                    <td class="px-4 py-2 font-medium text-gray-900">
                                        {{ $p->name }}
                                        <input type="hidden" name="lines[{{ $idx }}][product_id]" value="{{ $p->id }}" />
                                    </td>
                                    <td class="px-4 py-2 text-right text-gray-600">{{ $p->quantity }} {{ $p->unit?->symbol }}</td>
                                    <td class="px-4 py-2 text-right">
                                        <input type="number" name="lines[{{ $idx }}][counted_qty]" min="0" value="{{ $p->quantity }}" required class="w-24 text-right rounded-md border-gray-300 text-sm" />
                                    </td>
                                    <td class="px-4 py-2">
                                        <input type="text" name="lines[{{ $idx }}][notes]" placeholder="Lý do lệch..." class="w-full rounded-md border-gray-300 text-sm" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('warehouse.checks.index') }}" class="px-4 py-2 rounded-md border border-gray-300 text-sm text-gray-700">Hủy</a>
                    <button type="submit" class="px-4 py-2 rounded-md bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Lưu phiếu kiểm kê</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
