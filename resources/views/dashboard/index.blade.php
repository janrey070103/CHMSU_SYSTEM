<x-app-layout>
    <x-slot name="header">
        Dashboard
    </x-slot>

    @php
        /**
         * @var int $pendingApprovals
         * @var int $activeTasks
         * @var int $overdueTasks
         * @var \App\Models\CalendarEvent|null $nextEvent
         * @var \Illuminate\Database\Eloquent\Collection|\App\Models\ServiceRequest[] $recentRequests
         * @var \Illuminate\Database\Eloquent\Collection|\App\Models\Task[] $myTasks
         * @var \Illuminate\Database\Eloquent\Collection|\App\Models\Task[] $unassignedTasks
         */
    @endphp

    @if(auth()->user()->isRequester())
        <!-- Department (Requester) Dashboard Layout -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div
                class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] p-6 border border-gray-100 flex flex-col items-center text-center transition-colors">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Total Requests</h3>
                <div class="text-3xl font-black text-blue-700">{{ $myTotalRequests ?? 0 }}</div>
            </div>
            <div
                class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] p-6 border border-gray-100 flex flex-col items-center text-center transition-colors">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Action Needed</h3>
                <div class="text-3xl font-black text-amber-600">{{ $myPendingRequests ?? 0 }}</div>
            </div>
            <div
                class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] p-6 border border-gray-100 flex flex-col items-center text-center transition-colors">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Currently Processing</h3>
                <div class="text-3xl font-black text-green-600">{{ $myProcessingRequests ?? 0 }}</div>
            </div>
            <div
                class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] p-6 border border-gray-100 flex flex-col items-center text-center transition-colors">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Closed / Resolved</h3>
                <div class="text-3xl font-black text-gray-700">{{ $myCompletedRequests ?? 0 }}</div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <div>
                    <h2 class="text-lg font-bold text-gray-800">My Recent Requests</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Track your department's most recently submitted tickets.</p>
                </div>
                <a href="{{ route('requests.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors flex items-center gap-2 inline-flex">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    New Request
                </a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($myRecentRequests as $req)
                    <div class="p-6 hover:bg-gray-50/50 transition-colors cursor-pointer group"
                        onclick="openDrawer('request', {{ $req->id }})">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h3 class="text-sm font-bold text-gray-900 group-hover:text-blue-700 transition-colors mb-1">
                                    {{ $req->title }}
                                </h3>
                                <div class="flex items-center text-xs text-gray-500 font-medium space-x-3">
                                    <span class="flex items-center">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Submitted {{ $req->created_at->diffForHumans() }}
                                    </span>
                                    <span class="flex items-center">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z">
                                            </path>
                                        </svg>
                                        {{ $req->type }}
                                    </span>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold uppercase tracking-widest
                                                                                                                                                                                                                        {{ $req->status === 'Submitted' ? 'bg-blue-100 text-blue-800' :
                    ($req->status === 'In Progress' ? 'bg-green-100 text-green-800' :
                        ($req->status === 'Closed' ? 'bg-gray-100 text-gray-600' : 'bg-amber-100 text-amber-800')) }}">
                                {{ $req->status }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="p-10 flex flex-col items-center justify-center text-center bg-gray-50/30">
                        <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                            </path>
                        </svg>
                        <h3 class="text-sm font-bold text-gray-700 mb-1">No requests yet</h3>
                        <p class="text-xs text-gray-500 max-w-sm">It looks like your department hasn't submitted any IT
                            assistance requests or tasks.</p>
                    </div>
                @endforelse
            </div>
            <div class="px-6 py-4 bg-gray-50/50 border-t border-gray-100 text-center">
                <a href="{{ route('requests.index') }}"
                    class="text-xs font-bold uppercase tracking-widest text-blue-600 hover:text-blue-800 transition-colors">View
                    All Requests &rarr;</a>
            </div>
        </div>

    @else

        <!-- Top Stats Row -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div
                class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] p-6 border border-gray-100 flex items-start justify-between transition-colors">
                <div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Pending Approvals</h3>
                    <div class="text-3xl font-black text-blue-700">{{ $pendingApprovals ?? 0 }}</div>
                    <p class="text-xs text-blue-600 mt-2 font-medium bg-blue-50 inline-block px-2 py-0.5 rounded">Awaiting
                        review</p>
                </div>
                <div class="p-3 bg-blue-50 rounded-lg text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <div
                class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] p-6 border border-gray-100 flex items-start justify-between transition-colors">
                <div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Active Tasks</h3>
                    <div class="text-3xl font-black text-green-600">{{ $activeTasks ?? 0 }}</div>
                    <p class="text-xs text-green-600 mt-2 font-medium bg-green-50 inline-block px-2 py-0.5 rounded">In
                        progress</p>
                </div>
                <div class="p-3 bg-green-50 rounded-lg text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                    </svg>
                </div>
            </div>
            <div
                class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] p-6 border border-gray-100 flex items-start justify-between transition-colors">
                <div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Overdue Tasks</h3>
                    <div class="text-3xl font-black text-red-600">{{ $overdueTasks ?? 0 }}</div>
                    <p class="text-xs text-red-600 mt-2 font-medium bg-red-50 inline-block px-2 py-0.5 rounded">Requires
                        action</p>
                </div>
                <div class="p-3 bg-red-50 rounded-lg text-red-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <div
                class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] p-6 border border-gray-100 flex items-start justify-between transition-colors">
                <div class="w-full">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Next Event</h3>
                    <div class="text-lg font-bold text-gray-800 truncate mb-1">
                        {{ optional($nextEvent)->title ?? 'None scheduled' }}
                    </div>
                    <div class="flex items-center text-xs text-gray-500 font-medium bg-gray-50 px-2 py-1 rounded">
                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                        {{ $nextEvent ? $nextEvent->start_time->format('M d, h:i A') : '--' }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Layout -->
        <div id="dashboard-grid" class="grid grid-cols-1 lg:grid-cols-3 gap-8" style="min-height: 0;">

            <!-- Left Column: Calendar (fills available height, no sticky) -->
            <div class="lg:col-span-2 flex flex-col" style="min-height: 0;">
                <div class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden transition-colors flex flex-col flex-1" style="min-height: 0;">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-white flex-shrink-0">
                    <h2 class="text-lg font-bold text-gray-800" id="calendar-month-label">Operational Calendar</h2>
                    <div class="flex space-x-2">
                        <button id="btn-today-month"
                            class="bg-white border border-gray-200 rounded-md px-3 py-1.5 text-xs font-semibold text-gray-600 hover:bg-gray-50 hover:text-blue-600 transition-colors focus:ring-2 focus:ring-blue-500/20 focus:outline-none">Today</button>
                        <button id="btn-prev-month"
                            class="bg-white border border-gray-200 rounded-md px-3 py-1.5 text-xs font-semibold text-gray-600 hover:bg-gray-50 hover:text-blue-600 transition-colors focus:ring-2 focus:ring-blue-500/20 focus:outline-none">&lt;</button>
                        <button id="btn-next-month"
                            class="bg-white border border-gray-200 rounded-md px-3 py-1.5 text-xs font-semibold text-gray-600 hover:bg-gray-50 hover:text-blue-600 transition-colors focus:ring-2 focus:ring-blue-500/20 focus:outline-none">&gt;</button>
                    </div>
                </div>

                <div class="flex-1 overflow-auto min-h-0 custom-scrollbar" id="calendar-container">
                    <div class="min-h-full min-w-[700px] flex flex-col border border-gray-200 border-t-0 bg-white">
                            <div class="grid grid-cols-7 gap-px border-b border-gray-200 bg-gray-200 flex-none sticky top-0 z-10">
                                <div
                                    class="bg-gray-50 py-2 text-center text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                    Sun</div>
                                <div
                                    class="bg-gray-50 py-2 text-center text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                    Mon</div>
                                <div
                                    class="bg-gray-50 py-2 text-center text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                    Tue</div>
                                <div
                                    class="bg-gray-50 py-2 text-center text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                    Wed</div>
                                <div
                                    class="bg-gray-50 py-2 text-center text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                    Thu</div>
                                <div
                                    class="bg-gray-50 py-2 text-center text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                    Fri</div>
                                <div
                                    class="bg-gray-50 py-2 text-center text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                    Sat</div>
                            </div>
                            <div id="calendar-grid" class="grid grid-cols-7 gap-px bg-gray-200 flex-1">
                                <!-- JS injected days -->
                            </div>
                    </div>
                </div>
            </div>
            </div>

            <!-- Right Column: Lists & Queues (independently scrollable) -->
            <div id="right-column" class="flex flex-col" style="min-height: 0;">
            <div class="space-y-8 flex-1 overflow-y-auto pr-1" style="min-height: 0; scrollbar-width: thin;">

                <!-- Recent Requests -->
                <div
                    class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden transition-colors">
                    <div class="px-6 py-4 border-b border-gray-100 bg-white flex justify-between items-center">
                        <h2 class="text-sm font-bold text-gray-800">Recent Requests</h2>
                        <a href="{{ route('requests.index') }}"
                            class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline">View All</a>
                    </div>
                    <div class="divide-y divide-gray-50">
                        @forelse($recentRequests as $req)
                                    <div class="p-4 hover:bg-blue-50/50 transition-colors cursor-pointer group"
                                        onclick="openDrawer('request', {{ $req->id }})">
                                        <div class="flex justify-between items-start mb-1.5">
                                            <span
                                                class="text-sm font-semibold text-gray-900 group-hover:text-blue-700 transition-colors truncate pr-2">{{ $req->title }}</span>
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider
                                                                                                       {{ $req->status === 'Submitted' ? 'bg-blue-100 text-blue-800' :
                            ($req->status === 'In Progress' ? 'bg-green-100 text-green-800' :
                                ($req->status === 'Approved' ? 'bg-emerald-100 text-emerald-800' :
                                    ($req->status === 'Needs Clarification' ? 'bg-amber-100 text-amber-800' :
                                        ($req->status === 'Closed' || $req->status === 'Completed' ? 'bg-gray-100 text-gray-600' :
                                            ($req->status === 'Rejected' ? 'bg-red-100 text-red-700' :
                                                ($req->status === 'Reopened' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-600')))))) }}">
                                                {{ $req->status }}
                                            </span>
                                        </div>
                                        <div class="flex items-center text-xs text-gray-500 font-medium truncate">
                                            <svg class="w-3.5 h-3.5 mr-1 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                                </path>
                                            </svg>
                                            {{ $req->unit->name }}
                                            <span class="mx-1.5 text-gray-300">•</span>
                                            {{ $req->type }}
                                        </div>
                                    </div>
                        @empty
                            <div class="p-8 flex flex-col items-center justify-center text-center">
                                <svg class="w-10 h-10 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                    </path>
                                </svg>
                                <span class="text-sm font-medium text-gray-500">No recent requests.</span>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Tasks Block -->
                <div
                    class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden transition-colors">
                    <div class="px-6 py-4 border-b border-gray-100 bg-white flex justify-between items-center">
                        <h2 class="text-sm font-bold text-gray-800">My Active Tasks</h2>
                        <a href="{{ route('tasks.index') }}"
                            class="text-xs font-semibold text-green-600 hover:text-green-700 hover:underline">View Tasks</a>
                    </div>
                    <div class="divide-y divide-gray-50">
                        @forelse($myTasks as $task)
                            <div class="p-4 hover:bg-green-50/50 transition-colors cursor-pointer group"
                                onclick="openDrawer('task', {{ $task->id }})">
                                <div class="flex justify-between items-start mb-1.5">
                                    <span
                                        class="text-sm font-semibold text-gray-900 group-hover:text-green-700 transition-colors truncate pr-2">{{ $task->title }}</span>
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-blue-800">
                                        {{ $task->status }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-center mt-2">
                                    <span class="text-[11px] font-semibold text-gray-500 uppercase tracking-wide">
                                        Priority: <span
                                            class="{{ $task->priority == 'Urgent' ? 'text-red-600 font-bold' : 'text-gray-700' }}">{{ $task->priority }}</span>
                                    </span>
                                    @if($task->due_datetime)
                                        <span class="text-xs font-medium text-gray-400 whitespace-nowrap flex items-center">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            {{ $task->due_datetime->diffForHumans() }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-8 flex flex-col items-center justify-center text-center">
                                <svg class="w-10 h-10 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                                    </path>
                                </svg>
                                <span class="text-sm font-medium text-gray-500">You have no assigned active tasks.</span>
                            </div>
                        @endforelse
                    </div>
                </div>

                @if(auth()->user()->isAdmin())
                    <!-- Admin: Unassigned Tasks Queue -->
                    <div
                        class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] border border-red-100 overflow-hidden relative transition-colors">
                        <div class="absolute top-0 left-0 w-1 h-full bg-red-500"></div>
                        <div class="px-6 py-4 border-b border-red-100 bg-red-50/50 flex justify-between items-center pl-7">
                            <h2 class="text-sm font-bold text-red-800 flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                    </path>
                                </svg>
                                Unassigned Tasks
                            </h2>
                        </div>
                        <div class="divide-y divide-red-50">
                            @forelse($unassignedTasks as $task)
                                <div class="p-4 hover:bg-red-50/50 transition-colors cursor-pointer group pl-7"
                                    onclick="openDrawer('task', {{ $task->id }})">
                                    <h4
                                        class="text-sm font-semibold text-gray-900 group-hover:text-red-700 transition-colors truncate">
                                        {{ $task->title }}
                                    </h4>
                                    <p class="text-[11px] font-bold text-red-500 uppercase tracking-wide mt-1">Needs assignment</p>
                                </div>
                            @empty
                                <div class="p-6 text-center pl-7">
                                    <span class="text-sm font-medium text-gray-400">Queue is clear!</span>
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endif

            </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const calendarItems = @json($calendarItems ?? []);
                const calendarGrid = document.getElementById('calendar-grid');
                const monthLabel = document.getElementById('calendar-month-label');

                let currentDate = new Date();

                function renderCalendar() {
                    const year = currentDate.getFullYear();
                    const month = currentDate.getMonth();

                    if (monthLabel) {
                        const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
                        monthLabel.textContent = `${monthNames[month]} ${year}`;
                    }

                    calendarGrid.innerHTML = '';

                    const firstDay = new Date(year, month, 1).getDay();
                    const daysInMonth = new Date(year, month + 1, 0).getDate();
                    const today = new Date();

                    // Keep grid always 35 cells (5 rows) or 42 (6 rows) depending on first day
                    const totalCells = firstDay + daysInMonth > 35 ? 42 : 35;

                    for (let i = 0; i < totalCells; i++) {
                        const dayCell = document.createElement('div');
                        dayCell.className = "min-w-0 bg-white min-h-0 p-2 flex flex-col transition-colors hover:bg-gray-50 overflow-y-auto custom-scrollbar pr-1 shadow-[inset_0_0_0_0.5px_rgba(0,0,0,0.05)]";

                        const dayNumber = i - firstDay + 1;

                        if (dayNumber > 0 && dayNumber <= daysInMonth) {
                            const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(dayNumber).padStart(2, '0')}`;

                            // IS TODAY?
                            const todayDate = today.getDate();
                            const todayMonth = today.getMonth();
                            const todayYear = today.getFullYear();
                            const isToday = dayNumber === todayDate && month === todayMonth && year === todayYear;

                            const daySpan = document.createElement('span');
                            daySpan.className = `inline-flex items-center justify-center w-6 h-6 text-xs font-semibold rounded-full mb-1 ${isToday ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-700'}`;
                            daySpan.textContent = dayNumber;
                            dayCell.appendChild(daySpan);

                            // Filter items for this date using start/end logic
                            const currentDayDateStr = dateStr;

                            const itemsForDay = calendarItems.filter(item => {
                                const eStartStr = item.start.substring(0, 10);
                                const eEndStr = item.end.substring(0, 10);
                                return currentDayDateStr >= eStartStr && currentDayDateStr <= eEndStr;
                            }).sort((a, b) => new Date(a.start) - new Date(b.start));

                            const maxVisible = 2;
                            const visibleEvents = itemsForDay.slice(0, maxVisible);
                            const hiddenEvents = itemsForDay.slice(maxVisible);

                            visibleEvents.forEach(item => {
                                const itemDiv = document.createElement('div');
                                const isTask = item.type === 'task';

                                const eStartStr = item.start.substring(0, 10);
                                const eEndStr = item.end.substring(0, 10);
                                const isStartDay = currentDayDateStr === eStartStr;
                                const isEndDay = currentDayDateStr === eEndStr;

                                // Color logic based on status
                                let colorClasses = '';
                                if (isTask) {
                                    const taskStatus = item.status || '';
                                    if (taskStatus === 'Completed') {
                                        colorClasses = 'bg-green-100/80 text-green-800 hover:bg-green-200';
                                    } else {
                                        colorClasses = 'bg-red-100/80 text-red-800 hover:bg-red-200';
                                    }
                                } else {
                                    const status = item.status || 'Scheduled';
                                    if (status === 'Ongoing' || status === 'Completed') {
                                        colorClasses = 'bg-green-100/80 text-green-800 hover:bg-green-200';
                                    } else if (status === 'Cancelled') {
                                        colorClasses = 'bg-red-100/80 text-red-800 hover:bg-red-200';
                                    } else {
                                        colorClasses = 'bg-blue-100/80 text-blue-800 hover:bg-blue-200';
                                    }
                                }

                                // Dynamic styling for spanning
                                let roundedClasses = 'rounded';
                                let marginClasses = 'mt-1 mx-0';
                                let textOpacityClasses = '';

                                if (eStartStr !== eEndStr) {
                                    if (isStartDay) {
                                        roundedClasses = 'rounded-l-md rounded-r-none';
                                        marginClasses = 'mt-1 mr-[-2px] z-10';
                                    } else if (isEndDay) {
                                        roundedClasses = 'rounded-r-md rounded-l-none';
                                        marginClasses = 'mt-1 ml-[-2px] z-10';
                                    } else {
                                        roundedClasses = 'rounded-none';
                                        marginClasses = 'mt-1 mx-[-2px] z-10'; // Pull horizontally to connect slightly less aggressively to avoid breaking flex box width
                                        textOpacityClasses = 'opacity-60'; // Fade text on middle days
                                    }
                                }

                                // Set base classes to mirror main calendar (but scaled for dashboard)
                                let baseClasses = 'flex items-center gap-1 text-[10px] px-2 py-1 truncate font-bold cursor-pointer transition-all shadow-sm border-y min-h-[24px] max-w-full overflow-hidden';
                                itemDiv.className = `${marginClasses} ${roundedClasses} ${baseClasses} ${colorClasses} ${textOpacityClasses}`;

                                // Add left/right borders for start/end
                                if (isStartDay) itemDiv.classList.add('border-l');
                                if (isEndDay) itemDiv.classList.add('border-r');

                                // Add SVG Icon (on all days for consistency)
                                const iconEl = document.createElement('div');
                                if (isTask) {
                                    iconEl.innerHTML = '<svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>';
                                } else {
                                    const status = item.status || 'Scheduled';
                                    iconEl.innerHTML = status === 'Scheduled'
                                        ? '<svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'
                                        : '<svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
                                }
                                if (!isStartDay) iconEl.classList.add('opacity-70');

                                // Create Text Span
                                const textEl = document.createElement('span');
                                textEl.textContent = item.title;
                                textEl.className = 'font-semibold text-[10px] truncate';

                                // If it's a middle/end day, fade it slightly but keep it consistent
                                if (!isStartDay) {
                                    textEl.classList.add('opacity-70');
                                }

                                itemDiv.appendChild(iconEl);
                                itemDiv.appendChild(textEl);
                                itemDiv.title = isTask ? `Task: ${item.title}` : `Event: ${item.title}`;

                                itemDiv.onclick = () => {
                                    if (typeof window.openDrawer === 'function') {
                                        window.openDrawer(isTask ? 'task' : 'calendar', item.id);
                                    }
                                };

                                // Sync hover state across spanning segments
                                itemDiv.setAttribute('data-event-id', item.id);
                                itemDiv.onmouseenter = () => {
                                    document.querySelectorAll(`[data-event-id="${item.id}"]`).forEach(el => {
                                        el.classList.add('scale-[1.02]', 'brightness-[0.95]', 'z-20');
                                    });
                                };
                                itemDiv.onmouseleave = () => {
                                    document.querySelectorAll(`[data-event-id="${item.id}"]`).forEach(el => {
                                        el.classList.remove('scale-[1.02]', 'brightness-[0.95]', 'z-20');
                                    });
                                };

                                dayCell.appendChild(itemDiv);
                            });

                            if (hiddenEvents.length > 0) {
                                const moreEl = document.createElement('div');
                                moreEl.className = 'text-[10px] font-bold text-gray-500 hover:text-blue-600 cursor-pointer text-center mt-1 transition-colors hover:bg-gray-100 rounded-md py-0.5';
                                moreEl.textContent = `+ ${hiddenEvents.length} more`;
                                // Using the midnight local timezone date
                                const [y, m, d] = dateStr.split('-');
                                moreEl.onclick = () => openDayAgendaModal(new Date(y, m - 1, d), itemsForDay);
                                dayCell.appendChild(moreEl);
                            }

                        } else {
                            dayCell.classList.add('bg-gray-50/50'); // empty cell styling
                        }

                        calendarGrid.appendChild(dayCell);
                    }

                    const finalRows = totalCells / 7;
                    calendarGrid.className = 'grid grid-cols-7 gap-px bg-gray-200 flex-1';
                    calendarGrid.style.gridTemplateRows = `repeat(${finalRows}, minmax(80px, 1fr))`;
                }

                renderCalendar();

                // Event Listeners for Buttons
                document.getElementById('btn-prev-month')?.addEventListener('click', () => {
                    currentDate.setMonth(currentDate.getMonth() - 1);
                    renderCalendar();
                });
                document.getElementById('btn-next-month')?.addEventListener('click', () => {
                    currentDate.setMonth(currentDate.getMonth() + 1);
                    renderCalendar();
                });
                document.getElementById('btn-today-month')?.addEventListener('click', () => {
                    currentDate = new Date();
                    renderCalendar();
                });

                // Size the dashboard grid to fill the main container's viewport
                // so the calendar stays in place and only the right column scrolls
                function sizeDashboardGrid() {
                    const grid = document.getElementById('dashboard-grid');
                    const mainEl = document.querySelector('main');
                    if (!grid || !mainEl || window.innerWidth < 1024) {
                        if (grid) grid.style.height = '';
                        return;
                    }
                    grid.style.height = mainEl.clientHeight + 'px';
                }
                sizeDashboardGrid();
                window.addEventListener('resize', sizeDashboardGrid);

            });

            function openDayAgendaModal(date, eventsForDay) {
                const options = { weekday: 'short', month: 'long', day: 'numeric', year: 'numeric' };
                document.getElementById('agendaModalTitle').textContent = `Agenda for ${date.toLocaleDateString('en-US', options)}`;

                const listContainer = document.getElementById('agendaModalList');
                listContainer.innerHTML = '';

                if (eventsForDay.length === 0) {
                    listContainer.innerHTML = '<p class="text-sm text-gray-500 text-center py-4">No events scheduled.</p>';
                } else {
                    eventsForDay.forEach(e => {
                        const isTask = e.type === 'task';
                        const itemDiv = document.createElement('div');

                        const bgClass = isTask ? 'bg-red-50 hover:bg-red-100 border-red-100' : (e.status === 'Scheduled' ? 'bg-blue-50 hover:bg-blue-100 border-blue-100' : 'bg-green-50 hover:bg-green-100 border-green-100');
                        const textClass = isTask ? 'text-red-800' : (e.status === 'Scheduled' ? 'text-blue-800' : 'text-green-800');
                        const iconPath = isTask
                            ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>'
                            : (e.status === 'Scheduled' ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>' : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>');

                        itemDiv.className = `p-3 rounded-lg border-l-4 border flex items-start gap-3 cursor-pointer transition-colors ${bgClass}`;
                        itemDiv.style.borderLeftColor = isTask ? '#ef4444' : (e.status === 'Scheduled' ? '#3b82f6' : '#22c55e');

                        itemDiv.onclick = () => {
                            closeDayAgendaModal();
                            if (typeof window.openDrawer === 'function') {
                                window.openDrawer(isTask ? 'task' : 'calendar', e.id);
                            }
                        };

                        const eStart = new Date(e.start.replace(/-/g, '/'));
                        const eEnd = new Date(e.end.replace(/-/g, '/'));
                        const isMulti = eStart.toDateString() !== eEnd.toDateString();

                        let timeStr = '';
                        if (isMulti) {
                            timeStr = `${eStart.toLocaleDateString([], { month: 'short', day: 'numeric' })} - ${eEnd.toLocaleDateString([], { month: 'short', day: 'numeric' })}`;
                        } else {
                            timeStr = `${eStart.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })} - ${eEnd.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}`;
                        }

                        itemDiv.innerHTML = `
                                                                                                    <div class="mt-0.5 ${textClass}">
                                                                                                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">${iconPath}</svg>
                                                                                                    </div>
                                                                                                    <div class="flex-1 min-w-0">
                                                                                                        <p class="text-sm font-bold text-gray-900 truncate">${e.title}</p>
                                                                                                        <p class="text-[11px] font-semibold text-gray-500 mt-0.5">${timeStr} &bull; ${e.venue || e.location || 'No venue'}</p>
                                                                                                    </div>
                                                                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-white shadow-sm border border-gray-100 ${textClass}">${e.status || (isTask ? 'Task' : 'Event')}</span>
                                                                                                `;
                        listContainer.appendChild(itemDiv);
                    });
                }

                document.getElementById('dayAgendaModal').classList.remove('hidden');
            }

            function closeDayAgendaModal() {
                document.getElementById('dayAgendaModal').classList.add('hidden');
            }
        </script>

        <!-- Day Agenda Modal -->
        <div id="dayAgendaModal" class="fixed inset-0 z-[100] hidden">
            <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" onclick="closeDayAgendaModal()">
            </div>
            <div class="flex items-center justify-center min-h-screen p-4 w-full">
                <div
                    class="bg-white rounded-2xl shadow-xl max-w-lg w-full transform transition-all overflow-hidden z-[101]">
                    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                        <h3 class="text-lg font-black text-gray-800" id="agendaModalTitle">Events on ...</h3>
                        <button onclick="closeDayAgendaModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="p-4 space-y-3 max-h-[60vh] overflow-y-auto custom-scrollbar" id="agendaModalList">
                        <!-- Javascript will inject list here -->
                    </div>
                </div>
            </div>
        </div>

    @endif
</x-app-layout>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 20px;
    }

    .custom-scrollbar:hover::-webkit-scrollbar-thumb {
        background-color: #94a3b8;
    }
</style>