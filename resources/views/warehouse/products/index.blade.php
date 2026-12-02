<x-app-layout title="Kho vật tư">
    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @include('warehouse.partials.alerts')

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Quản lý Kho vật tư</h1>
                <p class="text-sm text-gray-500">Theo dõi số lượng tồn kho và cảnh báo mức tồn tối thiểu.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('warehouse.products.index', ['low_stock' => 1]) }}" class="px-3 py-2 rounded-md text-sm font-medium border {{ request('low_stock') ? 'bg-amber-100 border-amber-300 text-amber-900' : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50' }}">
                    Sắp hết hàng ({{ $lowStockCount }})
                </a>
                <a href="{{ route('warehouse.products.create') }}" class="px-4 py-2 rounded-md text-sm font-medium bg-indigo-600 text-white hover:bg-indigo-700">
                    + Thêm vật tư
                </a>
            </div>
        </div>

        <form method="GET" class="mb-4 flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm theo mã SKU hoặc tên vật tư..." class="w-full sm:w-80 rounded-md border-gray-300 text-sm shadow-sm" />
            <button type="submit" class="px-4 py-2 rounded-md bg-gray-800 text-white text-sm font-medium hover:bg-gray-900">Tìm kiếm</button>
            @if(request()->hasAny(['search', 'low_stock']))
                <a href="{{ route('warehouse.products.index') }}" class="px-3 py-2 rounded-md border border-gray-300 text-sm text-gray-700 hover:bg-gray-50">Xóa lọc</a>
            @endif
        </form>

        <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">SKU</th>
                        <th class="px-4 py-3 text-left font-semibold">Tên vật tư</th>
                        <th class="px-4 py-3 text-left font-semibold">Danh mục</th>
                        <th class="px-4 py-3 text-right font-semibold">Đơn giá nhập</th>
                        <th class="px-4 py-3 text-right font-semibold">Tồn kho</th>
                        <th class="px-4 py-3 text-right font-semibold">Tối thiểu</th>
                        <th class="px-4 py-3 text-center font-semibold">Trạng thái</th>
                        <th class="px-4 py-3 text-right font-semibold">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($products as $product)
                        @php $isLow = $product->quantity <= $product->min_stock; @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-mono text-xs text-gray-700">{{ $product->sku }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $product->name }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $product->category?->name }}</td>
                            <td class="px-4 py-3 text-right text-gray-700">{{ number_format($product->purchase_price) }} đ</td>
                            <td class="px-4 py-3 text-right font-semibold {{ $isLow ? 'text-red-600' : 'text-gray-900' }}">
                                {{ $product->quantity }} {{ $product->unit?->symbol }}
                            </td>
                            <td class="px-4 py-3 text-right text-gray-500">{{ $product->min_stock }}</td>
                            <td class="px-4 py-3 text-center">
                                @if($isLow)
                                    <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-red-100 text-red-700">Sắp hết</span>
                                @else
                                    <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-green-100 text-green-700">Ổn định</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                @if($isLow)
                                    <a href="{{ route('warehouse.purchases.create', ['product_id' => $product->id]) }}" class="text-amber-600 hover:underline font-medium">Đề xuất mua</a>
                                @endif
                                <a href="{{ route('warehouse.products.edit', $product) }}" class="text-indigo-600 hover:underline">Sửa</a>
                                <form method="POST" action="{{ route('warehouse.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Xóa vật tư này?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-8 text-center text-gray-500">Chưa có vật tư nào trong kho.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $products->links() }}</div>
    </div>
</x-app-layout>
