<x-app-layout title="Chi tiết phiếu kiểm kê {{ $check->check_code }}">
    <div class="py-6 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        @include('warehouse.partials.alerts')

        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900">{{ $check->check_code }}</h1>
                <p class="text-sm text-gray-500">
                    Ngày: {{ $check->check_date?->format('d/m/Y') }} • Người lập: {{ $check->user?->name }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 text-xs font-medium rounded-full {{ $check->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                    {{ $check->status === 'completed' ? 'Đã cân bằng kho' : 'Nháp' }}
                </span>

                @if($check->status === 'draft')
                    <form method="POST" action="{{ route('warehouse.checks.complete', $check) }}" onsubmit="return confirm('Xác nhận cập nhật tồn kho theo số lượng thực tế?')">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-md bg-green-600 text-white text-sm font-medium hover:bg-green-700">
                            Cân bằng kho ngay
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">Vật tư</th>
                        <th class="px-4 py-2 text-right">Tồn máy</th>
                        <th class="px-4 py-2 text-right">Thực tế</th>
                        <th class="px-4 py-2 text-right">Chênh lệch</th>
                        <th class="px-4 py-2 text-left">Ghi chú</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($check->lines as $line)
                        <tr>
                            <td class="px-4 py-2 font-medium text-gray-900">{{ $line->product?->name }}</td>
                            <td class="px-4 py-2 text-right text-gray-600">{{ $line->system_qty }} {{ $line->product?->unit?->symbol }}</td>
                            <td class="px-4 py-2 text-right font-semibold">{{ $line->counted_qty }} {{ $line->product?->unit?->symbol }}</td>
                            <td class="px-4 py-2 text-right font-semibold {{ $line->difference === 0 ? 'text-gray-500' : ($line->difference > 0 ? 'text-green-600' : 'text-red-600') }}">
                                {{ $line->difference > 0 ? '+'.$line->difference : $line->difference }}
                            </td>
                            <td class="px-4 py-2 text-gray-500">{{ $line->notes }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
