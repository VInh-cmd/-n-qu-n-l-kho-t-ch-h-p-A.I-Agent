<x-app-layout title="Kiểm kê kho">
    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @include('warehouse.partials.alerts')

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Kiểm kê & Cân bằng kho</h1>
                <p class="text-sm text-gray-500">Đối chiếu tồn kho phần mềm với số lượng kiểm đếm thực tế.</p>
            </div>
            <a href="{{ route('warehouse.checks.create') }}" class="px-4 py-2 rounded-md bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
                + Tạo phiếu kiểm kê
            </a>
        </div>

        <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Mã phiếu</th>
                        <th class="px-4 py-3 text-left font-semibold">Ngày kiểm kê</th>
                        <th class="px-4 py-3 text-left font-semibold">Người kiểm kê</th>
                        <th class="px-4 py-3 text-center font-semibold">Số mặt hàng</th>
                        <th class="px-4 py-3 text-center font-semibold">Trạng thái</th>
                        <th class="px-4 py-3 text-right font-semibold">Chi tiết</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($checks as $c)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-mono text-xs font-medium text-gray-900">{{ $c->check_code }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $c->check_date?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $c->user?->name }}</td>
                            <td class="px-4 py-3 text-center text-gray-600">{{ $c->lines->count() }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-0.5 text-xs font-medium rounded-full {{ $c->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $c->status === 'completed' ? 'Đã cân bằng' : 'Nháp' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('warehouse.checks.show', $c) }}" class="text-indigo-600 hover:underline font-medium">Xem</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Chưa có phiếu kiểm kê nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $checks->links() }}</div>
    </div>
</x-app-layout>
