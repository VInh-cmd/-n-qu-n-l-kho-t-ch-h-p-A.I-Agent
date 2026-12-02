<x-app-layout title="{{ $product->exists ? 'Cập nhật vật tư' : 'Thêm vật tư' }}">
    <div class="py-6 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        @include('warehouse.partials.alerts')

        <div class="bg-white shadow-sm rounded-lg border border-gray-200 p-6">
            <h1 class="text-xl font-bold text-gray-900 mb-6">{{ $product->exists ? 'Cập nhật vật tư' : 'Thêm vật tư mới' }}</h1>

            <form method="POST" action="{{ $product->exists ? route('warehouse.products.update', $product) : route('warehouse.products.store') }}" class="space-y-4">
                @csrf
                @if($product->exists) @method('PUT') @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Mã SKU (để trống sẽ tự sinh)</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="mt-1 w-full rounded-md border-gray-300 text-sm" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tên vật tư *</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="mt-1 w-full rounded-md border-gray-300 text-sm" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Danh mục *</label>
                        <select name="category_id" required class="mt-1 w-full rounded-md border-gray-300 text-sm">
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Đơn vị tính *</label>
                        <select name="unit_id" required class="mt-1 w-full rounded-md border-gray-300 text-sm">
                            @foreach($units as $u)
                                <option value="{{ $u->id }}" @selected(old('unit_id', $product->unit_id) == $u->id)>{{ $u->name }} ({{ $u->symbol }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Đơn giá nhập (VNĐ) *</label>
                        <input type="number" name="purchase_price" min="0" value="{{ old('purchase_price', (int) $product->purchase_price) }}" required class="mt-1 w-full rounded-md border-gray-300 text-sm" />
                    </div>
                    @if(!$product->exists)
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tồn kho ban đầu *</label>
                            <input type="number" name="quantity" min="0" value="{{ old('quantity', 0) }}" required class="mt-1 w-full rounded-md border-gray-300 text-sm" />
                        </div>
                    @endif
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Định mức tồn tối thiểu *</label>
                        <input type="number" name="min_stock" min="0" value="{{ old('min_stock', $product->min_stock ?? 2) }}" required class="mt-1 w-full rounded-md border-gray-300 text-sm" />
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Mô tả</label>
                    <textarea name="description" rows="2" class="mt-1 w-full rounded-md border-gray-300 text-sm">{{ old('description', $product->description) }}</textarea>
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true)) class="rounded border-gray-300 text-indigo-600" />
                    Đang sử dụng
                </label>

                <div class="flex justify-end gap-2 pt-4">
                    <a href="{{ route('warehouse.products.index') }}" class="px-4 py-2 rounded-md border border-gray-300 text-sm text-gray-700">Hủy</a>
                    <button type="submit" class="px-4 py-2 rounded-md bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Lưu thông tin</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
