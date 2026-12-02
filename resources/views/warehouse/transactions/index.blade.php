<x-app-layout title="Nhập / Xuất kho">
    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        @include('warehouse.partials.alerts')

        <h1 class="text-2xl font-bold text-gray-900">Nhập / Xuất kho nội bộ</h1>

        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
            <h2 class="font-semibold text-gray-900 mb-4">Tạo phiếu nhập / xuất kho</h2>
            <form method="POST" action="{{ route('warehouse.transactions.store') }}" class="grid grid-cols-1 sm:grid-cols-5 gap-3 items-end">
                @csrf
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-gray-700">Vật tư *</label>
                    <select name="product_id" required class="mt-1 w-full rounded-md border-gray-300 text-sm">
                        @foreach($products as $p)
                            <option value="{{ $p->id }}">{{ $p->sku }} - {{ $p->name }} (Tồn: {{ $p->quantity }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700">Loại phiếu *</label>
                    <select name="type" required class="mt-1 w-full rounded-md border-gray-300 text-sm">
                        <option value="out">Xuất kho nội bộ (-)</option>
                        <option value="in">Nhập kho bổ sung (+)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700">Số lượng *</label>
                    <input type="number" name="quantity" min="1" value="1" required class="mt-1 w-full rounded-md border-gray-300 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700">Phòng ban nhận</label>
                    <select name="department_id" class="mt-1 w-full rounded-md border-gray-300 text-sm">
                        <option value="">-- Không chọn --</option>
                        @foreach($departments as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-4">
                    <input type="text" name="notes" placeholder="Lý do nhập / xuất (ví dụ: Cấp laptop cho nhân viên mới)..." class="w-full rounded-md border-gray-300 text-sm" />
                </div>
                <div>
                    <button type="submit" class="w-full py-2 px-4 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">Xác nhận</button>
                </div>
            </form>
        </div>

        <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Thời gian</th>
                        <th class="px-4 py-3 text-left font-semibold">Vật tư</th>
                        <th class="px-4 py-3 text-center font-semibold">Loại</th>
                        <th class="px-4 py-3 text-right font-semibold">Số lượng</th>
                        <th class="px-4 py-3 text-left font-semibold">Phòng ban</th>
                        <th class="px-4 py-3 text-left font-semibold">Người thực hiện</th>
                        <th class="px-4 py-3 text-left font-semibold">Ghi chú</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($transactions as $tx)
                        <tr>
                            <td class="px-4 py-3 text-gray-500 text-xs">{{ $tx->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $tx->product?->name }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-0.5 text-xs font-medium rounded-full {{ $tx->type === 'in' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $tx->type === 'in' ? 'Nhập kho' : 'Xuất kho' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-semibold">{{ $tx->quantity }} {{ $tx->product?->unit?->symbol }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $tx->department?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $tx->user?->name }}</td>
                            <td class="px-4 py-3 text-gray-500">{{ $tx->notes }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">Chưa có lịch sử giao dịch kho.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $transactions->links() }}</div>
    </div>
</x-app-layout>
