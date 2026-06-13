<aside id="sidebar"
    class="bg-white shadow-[4px_0_24px_rgba(0,0,0,0.02)] flex-shrink-0 border-r border-gray-100 fixed inset-y-0 left-0 z-50 w-64 transform -translate-x-full md:relative md:translate-x-0 transition-transform duration-300 ease-in-out">
    <div class="h-full flex flex-col">
        <!-- Logo -->
        <div class="h-24 flex flex-col items-center justify-center border-b border-gray-100 bg-white">
            <div class="flex items-center gap-3">
                <div
                    class="w-12 h-12 bg-white rounded-full overflow-hidden shadow-sm flex items-center justify-center flex-shrink-0">
                    <img src="{{ asset('images/logo.png') }}" alt="CHMSU Logo"
                        class="w-full h-full object-cover mix-blend-multiply">
                </div>
                <div class="flex flex-col items-start leading-none">
                    <a href="{{ route('dashboard') }}" class="text-2xl font-black text-blue-700 tracking-tight">CHMSU
                        <span class="text-green-600">ICT</span></a>
                    <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-widest mt-1">Service
                        Platform</span>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                    </path>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('requests.index') }}"
                class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('requests.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                Requests
            </a>

            @if(!auth()->user()->isRequester())
                <a href="{{ route('tasks.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('tasks.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                        </path>
                    </svg>
                    Tasks
                </a>

                <a href="{{ route('calendar.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('calendar.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    Calendar
                </a>

                <a href="{{ route('reports.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('reports.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                    Reports
                </a>
            @endif

            @if(auth()->user()->isAdmin())
                <div class="pt-6 pb-2">
                    <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                        Administration</p>
                </div>
                <a href="{{ route('admin.users.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                    System Accounts
                </a>
                <a href="{{ route('admin.units.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('admin.units.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                    Unit Directory
                </a>
                <a href="{{ route('admin.locations.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('admin.locations.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Locations
                </a>
            @endif
        </nav>

        <!-- User Profile -->
        <div class="p-4 border-t border-gray-100 bg-gray-50/50">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <x-user-avatar :user="auth()->user()"
                        class="h-9 w-9 rounded-md object-cover shadow-sm bg-white border border-gray-100"
                        fallbackClass="bg-blue-600 border border-blue-600 text-white font-bold" />
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-700">{{ auth()->user()->name }}</p>
                    <p class="text-xs font-medium text-gray-500 group-hover:text-gray-700">
                        {{ auth()->user()->role->name ?? 'User' }}
                    </p>
                </div>
            </div>
            <div class="mt-4 space-y-1">
                <a href="{{ route('profile.edit') }}"
                    class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-white hover:text-blue-600 rounded-md transition-colors font-semibold">
                    Settings
                </a>
                <form method="POST" action="{{ route('logout') }}"
                    onsubmit="const b = this.querySelector('button'); b.innerHTML = 'Logging out...'; b.classList.add('opacity-50', 'pointer-events-none');">
                    @csrf
                    <button type="submit"
                        class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-md transition-colors font-semibold">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>