<x-app-layout title="Dashboard">
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">
                    Dynamic Approval Platform — Xin chào, {{ auth()->user()->name }}!
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Vai trò hiện tại:
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                        {{ auth()->user()->role?->name ?? 'Chưa phân quyền' }}
                    </span>
                    @if(auth()->user()->department)
                        • Phòng ban: <span class="font-medium text-gray-800">{{ auth()->user()->department->name }}</span>
                    @endif
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h3 class="font-semibold text-gray-900">1. Kho & Mua hàng (DEV 1)</h3>
                    <p class="mt-1 text-sm text-gray-500">Quản lý vật tư, nhà cung cấp, nhập/xuất kho, báo giá và đề xuất mua hàng.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h3 class="font-semibold text-gray-900">2. Core, Workflow & AI (DEV 2)</h3>
                    <p class="mt-1 text-sm text-gray-500">Quản lý nhân viên, 8 vai trò, quy trình duyệt nhiều cấp và 6 AI Agents.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h3 class="font-semibold text-gray-900">3. Nhân sự & Báo cáo (DEV 3)</h3>
                    <p class="mt-1 text-sm text-gray-500">Xin nghỉ phép, Onboarding nhân viên mới, thống kê và nhật ký kiểm toán.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
