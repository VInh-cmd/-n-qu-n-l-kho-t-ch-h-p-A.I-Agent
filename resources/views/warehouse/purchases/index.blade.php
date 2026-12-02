<x-app-layout title="Đề xuất mua hàng">
    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @include('warehouse.partials.alerts')

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Đề xuất mua hàng & Nhập kho</h1>
                <p class="text-sm text-gray-500">Quản lý đề xuất mua sắm, báo giá nhà cung cấp và xác nhận nhập kho.</p>
            </div>
            <a href="{{ route('warehouse.purchases.create') }}" class="px-4 py-2 rounded-md bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
                + Tạo đề xuất mua
            </a>
        </div>

        <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Mã đề xuất</th>
                        <th class="px-4 py-3 text-left font-semibold">Nhà cung cấp chính</th>
                        <th class="px-4 py-3 text-left font-semibold">Ngày đề xuất</th>
                        <th class="px-4 py-3 text-right font-semibold">Tổng tiền</th>
                        <th class="px-4 py-3 text-center font-semibold">Số báo giá</th>
                        <th class="px-4 py-3 text-center font-semibold">Trạng thái</th>
                        <th class="px-4 py-3 text-right font-semibold">Chi tiết</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($purchases as $p)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-mono text-xs font-medium text-gray-900">{{ $p->invoice_number }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $p->supplier?->name }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $p->purchase_date?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-gray-900">{{ number_format($p->total) }} đ</td>
                            <td class="px-4 py-3 text-center text-gray-600">{{ $p->quotations->count() }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-0.5 text-xs font-medium rounded-full border {{ $p->status->color() }}">
                                    {{ $p->status->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('warehouse.purchases.show', $p) }}" class="text-indigo-600 hover:underline font-medium">Xem</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">Chưa có đề xuất mua hàng nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $purchases->links() }}</div>
    </div>
</x-app-layout>
