@if(auth()->user()->hasRole('warehouse', 'procurement', 'approver', 'admin'))
    <a href="{{ route('warehouse.products.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('warehouse.products.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100' }}">
        Kho vật tư
    </a>
    <a href="{{ route('warehouse.transactions.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('warehouse.transactions.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100' }}">
        Nhập / Xuất kho
    </a>
    <a href="{{ route('warehouse.checks.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('warehouse.checks.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100' }}">
        Kiểm kê kho
    </a>
    <a href="{{ route('warehouse.purchases.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('warehouse.purchases.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100' }}">
        Đề xuất mua hàng
    </a>
    <a href="{{ route('warehouse.master.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('warehouse.master.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100' }}">
        Danh mục & NCC
    </a>
@endif
