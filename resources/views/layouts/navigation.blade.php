<section class="py-4 bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-semibold text-gray-900">
                    <x-application-logo class="w-8 h-8 fill-current text-indigo-600" />
                    <span>Dynamic Approval</span>
                </a>

                <div class="hidden md:flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100' }}">
                        Dashboard
                    </a>
                    @includeIf('warehouse.partials.menu')
                    @includeIf('core.partials.menu')
                    @includeIf('hr.partials.menu')
                </div>
            </div>

            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-600">
                    {{ auth()->user()->name }} ({{ auth()->user()->role?->slug ?? 'user' }})
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50 rounded-md">
                        Đăng xuất
                    </button>
                </form>
            </div>
        </nav>
    </div>
</section>
