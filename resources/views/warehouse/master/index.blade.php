<x-app-layout title="Danh mục & Nhà cung cấp">
    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        @include('warehouse.partials.alerts')

        <h1 class="text-2xl font-bold text-gray-900">Danh mục gốc Kho & Nhà cung cấp</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Danh mục --}}
            <div class="bg-white p-5 rounded-lg border border-gray-200 shadow-sm">
                <h2 class="font-semibold text-gray-900 mb-3">Danh mục vật tư</h2>
                <form method="POST" action="{{ route('warehouse.categories.store') }}" class="flex gap-2 mb-4">
                    @csrf
                    <input type="text" name="name" placeholder="Tên danh mục..." required class="flex-1 rounded-md border-gray-300 text-sm" />
                    <button type="submit" class="px-3 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700">Thêm</button>
                </form>
                <ul class="divide-y divide-gray-200 text-sm">
                    @foreach($categories as $c)
                        <li class="py-2 flex justify-between items-center">
                            <span>{{ $c->name }}</span>
                            <form method="POST" action="{{ route('warehouse.categories.destroy', $c) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 text-xs hover:underline">Xóa</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Đơn vị tính --}}
            <div class="bg-white p-5 rounded-lg border border-gray-200 shadow-sm">
                <h2 class="font-semibold text-gray-900 mb-3">Đơn vị tính</h2>
                <form method="POST" action="{{ route('warehouse.units.store') }}" class="flex gap-2 mb-4">
                    @csrf
                    <input type="text" name="name" placeholder="Tên (Cái, Hộp)" required class="w-1/2 rounded-md border-gray-300 text-sm" />
                    <input type="text" name="symbol" placeholder="Ký hiệu" required class="w-1/3 rounded-md border-gray-300 text-sm" />
                    <button type="submit" class="px-3 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700">Thêm</button>
                </form>
                <ul class="divide-y divide-gray-200 text-sm">
                    @foreach($units as $u)
                        <li class="py-2 flex justify-between items-center">
                            <span>{{ $u->name }} ({{ $u->symbol }})</span>
                            <form method="POST" action="{{ route('warehouse.units.destroy', $u) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 text-xs hover:underline">Xóa</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Nhà cung cấp --}}
            <div class="bg-white p-5 rounded-lg border border-gray-200 shadow-sm">
                <h2 class="font-semibold text-gray-900 mb-3">Nhà cung cấp</h2>
                <form method="POST" action="{{ route('warehouse.suppliers.store') }}" class="space-y-2 mb-4">
                    @csrf
                    <input type="text" name="name" placeholder="Tên công ty NCC *" required class="w-full rounded-md border-gray-300 text-sm" />
                    <input type="text" name="contact_person" placeholder="Người liên hệ *" required class="w-full rounded-md border-gray-300 text-sm" />
                    <div class="flex gap-2">
                        <input type="text" name="phone" placeholder="SĐT" class="w-1/2 rounded-md border-gray-300 text-sm" />
                        <input type="email" name="email" placeholder="Email" class="w-1/2 rounded-md border-gray-300 text-sm" />
                    </div>
                    <button type="submit" class="w-full py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700">Thêm nhà cung cấp</button>
                </form>
                <ul class="divide-y divide-gray-200 text-sm">
                    @foreach($suppliers as $s)
                        <li class="py-2 flex justify-between items-start gap-2">
                            <div>
                                <div class="font-medium text-gray-900">{{ $s->name }}</div>
                                <div class="text-xs text-gray-500">{{ $s->contact_person }} • {{ $s->phone }}</div>
                            </div>
                            <form method="POST" action="{{ route('warehouse.suppliers.destroy', $s) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 text-xs hover:underline">Xóa</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
