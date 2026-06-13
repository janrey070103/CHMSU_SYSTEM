<x-app-layout>
    <x-slot name="header">
        Operational Calendar
    </x-slot>

    <!-- Header Actions -->
    <div class="mb-8 flex justify-between items-end">
        <div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight">ICT Calendar</h1>
            <p class="text-sm text-gray-500 mt-1 font-medium">Track events, meetings, and upcoming
                deadlines.</p>
        </div>
        @if(auth()->user()->isAdmin())
            <button onclick="openAddModal()"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-5 rounded-lg shadow-[0_4px_14px_rgba(37,99,235,0.39)] transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                    </path>
                </svg>
                New Event
            </button>
        @endif
    </div>

    <div
        class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden flex flex-col min-h-[850px] transition-colors">
        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-white">
            <h2 class="text-2xl font-black text-blue-800" id="current-month-year">Month Year</h2>
            <div class="flex space-x-2 bg-gray-50/50 p-1 rounded-lg border border-gray-100">
                <button onclick="changeMonth(-1)"
                    class="bg-white border border-gray-200 shadow-sm text-gray-600 rounded-md px-4 py-1.5 text-xs font-bold hover:bg-gray-50 hover:text-blue-600 transition-colors focus:ring-2 focus:ring-blue-500/20 focus:outline-none flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                    Prev
                </button>
                <button onclick="goToToday()"
                    class="bg-white border border-gray-200 shadow-sm text-gray-600 rounded-md px-4 py-1.5 text-xs font-bold hover:bg-gray-50 hover:text-blue-600 transition-colors focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
                    Today
                </button>
                <button onclick="changeMonth(1)"
                    class="bg-white border border-gray-200 shadow-sm text-gray-600 rounded-md px-4 py-1.5 text-xs font-bold hover:bg-gray-50 hover:text-blue-600 transition-colors focus:ring-2 focus:ring-blue-500/20 focus:outline-none flex items-center gap-1">
                    Next
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div class="flex-1 flex flex-col overflow-hidden">
            <div class="overflow-x-auto h-full flex flex-col">
                <div class="min-w-[800px] flex-1 flex flex-col">
                    <!-- Days of week -->
                    <div class="grid grid-cols-7 border-b border-gray-100 bg-gray-50/80">
                        @foreach(['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day)
                            <div class="py-3 text-center text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                                {{ $day }}
                            </div>
                        @endforeach
                    </div>

                    <!-- Calendar Grid -->
                    <div id="calendar-grid"
                        class="flex-1 grid grid-cols-7 grid-rows-5 bg-gray-100 gap-px overflow-hidden">
                        <!-- JS will inject days here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Event Modal -->
    <div id="addEventModal" class="fixed inset-0 z-[100] hidden">
        <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" onclick="closeAddModal()"></div>
        <div class="fixed inset-0 overflow-y-auto z-[101]">
            <div class="flex items-start justify-center min-h-full p-4 py-8">
                <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full transform transition-all relative">
                    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                        <h3 class="text-lg font-black text-gray-800">Add New Event</h3>
                        <button onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <form action="{{ route('calendar.store') }}" method="POST" class="p-6 space-y-4 overflow-y-auto"
                        id="calendarForm">
                        @csrf
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Entity Type <span
                                    class="text-red-500">*</span></label>
                            <select name="type" id="entityType" required onchange="toggleFormFields()"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm font-semibold mb-1">
                                <option value="Event">Standard Event</option>
                                <option value="Task">Operational Task</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Title <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="title" required
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div id="startTimeContainer" class="col-span-1">
                                <label class="block text-sm font-bold text-gray-700 mb-1" id="startTimeLabel">Start Time
                                    <span class="text-red-500">*</span></label>
                                <input type="datetime-local" name="start_time" required id="startTimeField"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                            </div>
                            <div id="endTimeContainer" class="col-span-1">
                                <label class="block text-sm font-bold text-gray-700 mb-1">End Time <span
                                        class="text-red-500">*</span></label>
                                <div id="endTimeMultiWrapper">
                                    <input type="datetime-local" name="end_time" required id="endTimeField"
                                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                </div>
                                <div id="endTimeSingleWrapper" class="hidden">
                                    <input type="time" name="end_time_time" id="endTimeTimeField"
                                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                </div>
                            </div>
                        </div>
                        <div id="eventFields" class="space-y-4 pt-2">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Duration <span
                                            class="text-red-500">*</span></label>
                                    <select name="duration_type" id="durationType" onchange="toggleFormFields()"
                                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                        <option value="single">1-Day Event</option>
                                        <option value="multi">Long / Multi-Day Event</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Status <span
                                            class="text-red-500">*</span></label>
                                    <select name="status" id="statusField"
                                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                        <option value="Scheduled">Scheduled</option>
                                        <option value="Ongoing">Ongoing</option>
                                        <option value="Completed">Completed</option>
                                        <option value="Cancelled">Cancelled</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Venue / Location</label>
                                <input type="text" name="venue" id="venueField"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                    placeholder="e.g. Server Room Main">
                            </div>
                        </div>

                        <div id="taskFields" class="hidden space-y-4 border-t border-gray-100 pt-3 mt-3">
                            <div class="bg-blue-50 rounded-lg p-3 border border-blue-100 mb-2">
                                <p class="text-xs font-semibold text-blue-800">
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Task Details: Target Date overhead operates as the formal Task Deadline.
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Task Priority</label>
                                <select name="priority" id="priorityField" disabled
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                    <option value="Medium">Medium</option>
                                    <option value="High">High</option>
                                    <option value="Urgent">Urgent</option>
                                    <option value="Low">Low</option>
                                </select>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Department / Unit</label>
                                    <select name="unit_id" id="unitField" disabled
                                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                        <option value="">— Select Unit —</option>
                                        @if(isset($units))
                                            @foreach($units as $unit)
                                                <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Location</label>
                                    <select name="location_id" id="locationField" disabled
                                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                        <option value="">— Select Location —</option>
                                        @if(isset($locations))
                                            @foreach($locations as $loc)
                                                <option value="{{ $loc->id }}">{{ $loc->campus }} – {{ $loc->building }} –
                                                    {{ $loc->room }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Assignees (Optional)</label>
                                <div
                                    class="max-h-40 overflow-y-auto space-y-2 border border-gray-200 rounded-lg p-3 bg-gray-50/50">
                                    @if(isset($assignableUsers))
                                        @foreach($assignableUsers as $u)
                                            <label
                                                class="flex items-center space-x-3 cursor-pointer group p-1.5 hover:bg-white rounded-md transition-colors border border-transparent hover:border-gray-100 hover:shadow-sm">
                                                <input type="checkbox" name="assignee_ids[]" value="{{ $u->id }}"
                                                    class="form-checkbox h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 assignee-checkbox"
                                                    disabled>
                                                <div class="flex flex-col">
                                                    <span
                                                        class="text-sm font-bold text-gray-800 group-hover:text-blue-700 transition-colors">{{ $u->name }}</span>
                                                    <span
                                                        class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ $u->role->name }}</span>
                                                </div>
                                            </label>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Description</label>
                            <textarea name="description" rows="3"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"></textarea>
                        </div>
                        <div class="pt-4 flex justify-end gap-3">
                            <button type="button" onclick="closeAddModal()"
                                class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-bold text-gray-700 hover:bg-gray-50 transition-colors">Cancel</button>
                            <button type="submit" id="saveButton"
                                class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-bold shadow-md transition-colors">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- View Event Modal -->
    <div id="viewEventModal" class="fixed inset-0 z-[100] hidden">
        <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" onclick="closeViewModal()">
        </div>
        <div class="flex items-center justify-center min-h-screen p-4 w-full">
            <div
                class="bg-white rounded-2xl shadow-xl max-w-lg w-full transform transition-all overflow-hidden z-[101]">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                    <h3 class="text-lg font-black text-gray-800" id="viewEventTitle">Event Title</h3>
                    <button onclick="closeViewModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1">
                                Start Time</p>
                            <p class="text-sm font-medium text-gray-800" id="viewEventStart"></p>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1">
                                End Time</p>
                            <p class="text-sm font-medium text-gray-800" id="viewEventEnd"></p>
                        </div>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1">
                            Venue</p>
                        <p class="text-sm font-medium text-gray-800" id="viewEventVenue"></p>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1">
                            Status</p>
                        <span id="viewEventStatus"
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"></span>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1">
                            Description</p>
                        <div class="text-sm text-gray-700 bg-gray-50 p-3 rounded-lg border border-gray-100 whitespace-pre-wrap min-h-[4rem]"
                            id="viewEventDesc"></div>
                    </div>

                    @if(auth()->user()->isAdmin())
                        <div class="pt-4 mt-2 border-t border-gray-100 flex justify-end">
                            <form id="deleteEventForm" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this event?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-4 py-2 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white rounded-lg text-sm font-bold border border-red-200 hover:border-red-600 transition-colors flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                    Delete
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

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

    <script>
        const eventsData = @json($events ?? []);
        const grid = document.getElementById('calendar-grid');
        const headerTitle = document.getElementById('current-month-year');

        let currentDate = new Date();

        function renderCalendar() {
            grid.innerHTML = '';

            const month = currentDate.getMonth();
            const year = currentDate.getFullYear();

            headerTitle.innerText = currentDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });

            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();

            // Empty slots for previous month
            for (let i = 0; i < firstDay; i++) {
                const dayDiv = document.createElement('div');
                dayDiv.className = 'min-w-0 bg-gray-50/50 p-2 min-h-[100px] text-gray-400';
                grid.appendChild(dayDiv);
            }

            // Actual days
            for (let i = 1; i <= daysInMonth; i++) {
                const dayDiv = document.createElement('div');
                dayDiv.className = 'min-w-0 bg-white p-2 min-h-[100px] text-sm text-gray-700 hover:bg-blue-50/30 transition-colors relative group border-[0.5px] border-transparent hover:border-blue-100 flex flex-col';

                const today = new Date();
                const isToday = today.getDate() === i && today.getMonth() === month && today.getFullYear() === year;

                const dateWrap = document.createElement('div');
                dateWrap.className = 'flex justify-between items-center mb-1';

                dateWrap.innerHTML = `
                    <div class="w-7 h-7 flex items-center justify-center rounded-md ${isToday ? 'bg-blue-600 text-white font-bold shadow-sm' : 'font-semibold text-gray-600 group-hover:text-blue-700 transition-colors'}">${i}</div>
                `;
                dayDiv.appendChild(dateWrap);

                const currentDayDate = new Date(year, month, i);
                currentDayDate.setHours(0, 0, 0, 0);

                // Render events for this day
                const dayEvents = eventsData.filter(e => {
                    const eStart = new Date(e.start);
                    eStart.setHours(0, 0, 0, 0);

                    const eEnd = new Date(e.end);
                    eEnd.setHours(0, 0, 0, 0);

                    return currentDayDate >= eStart && currentDayDate <= eEnd;
                }).sort((a, b) => new Date(a.start) - new Date(b.start));

                const eventsContainer = document.createElement('div');
                eventsContainer.className = 'mt-1 space-y-1.5 flex-1 overflow-y-auto custom-scrollbar pr-1 pb-1';

                const maxVisible = 3;
                const visibleEvents = dayEvents.slice(0, maxVisible);
                const hiddenEvents = dayEvents.slice(maxVisible);

                visibleEvents.forEach(e => {
                    const evtEl = document.createElement('div');
                    const isTask = e.type === 'task';

                    const eStart = new Date(e.start); eStart.setHours(0, 0, 0, 0);
                    const eEnd = new Date(e.end); eEnd.setHours(0, 0, 0, 0);
                    const isStartDay = currentDayDate.getTime() === eStart.getTime();
                    const isEndDay = currentDayDate.getTime() === eEnd.getTime();
                    const isMultiDay = eStart.getTime() !== eEnd.getTime();

                    // Calculate spanning styles
                    let spanClasses = 'rounded-md mx-0';

                    if (isMultiDay) {
                        if (isStartDay) {
                            spanClasses = 'rounded-l-md rounded-r-none mr-[-8px] z-10';
                        } else if (isEndDay) {
                            spanClasses = 'rounded-r-md rounded-l-none ml-[-8px] z-10';
                        } else {
                            spanClasses = 'rounded-none mx-[-8px] z-0 opacity-90';
                        }
                    }

                    if (isTask) {
                        evtEl.className = `text-[10px] px-2 py-1 truncate font-bold cursor-pointer transition-all shadow-sm flex items-center gap-1 bg-red-50 text-red-700 border-y border-red-200/60 ${spanClasses} ${isStartDay ? 'border-l' : ''} ${isEndDay ? 'border-r' : ''}`;
                    } else {
                        const bgTextClasses = e.status === 'Scheduled' ? 'bg-blue-50 text-blue-700 border-blue-200/60' : 'bg-green-50 text-green-700 border-green-200/60';
                        evtEl.className = `text-[10px] px-2 py-1 truncate font-bold cursor-pointer transition-all shadow-sm flex items-center gap-1 border-y ${bgTextClasses} ${spanClasses} ${isStartDay ? 'border-l' : ''} ${isEndDay ? 'border-r' : ''}`;
                    }

                    const iconEl = document.createElement('div');
                    // Add SVG Icon (on all days for consistency)
                    if (isTask) {
                        iconEl.innerHTML = '<svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>';
                    } else {
                        iconEl.innerHTML = e.status === 'Scheduled'
                            ? '<svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'
                            : '<svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
                    }
                    if (!isStartDay) iconEl.classList.add('opacity-70');

                    const textEl = document.createElement('span');
                    textEl.textContent = e.title;
                    if (!isStartDay && isMultiDay) {
                        textEl.className = 'font-semibold text-[10px] opacity-70 truncate';
                    }

                    evtEl.onclick = () => openViewModal(e);

                    // Sync hover state across spanning segments
                    evtEl.setAttribute('data-event-id', e.id);
                    evtEl.onmouseenter = () => {
                        document.querySelectorAll(`[data-event-id="${e.id}"]`).forEach(el => {
                            el.classList.add('scale-[1.02]', 'brightness-[0.95]', 'z-20');
                        });
                    };
                    evtEl.onmouseleave = () => {
                        document.querySelectorAll(`[data-event-id="${e.id}"]`).forEach(el => {
                            el.classList.remove('scale-[1.02]', 'brightness-[0.95]', 'z-20');
                        });
                    };

                    evtEl.appendChild(iconEl);
                    evtEl.appendChild(textEl);
                    evtEl.title = isTask ? `Task: ${e.title}` : `${e.title} @ ${e.venue || 'No venue'}`;

                    eventsContainer.appendChild(evtEl);
                });

                if (hiddenEvents.length > 0) {
                    const moreEl = document.createElement('div');
                    moreEl.className = 'text-[10px] font-bold text-gray-500 hover:text-blue-600 cursor-pointer text-center mt-1 transition-colors hover:bg-gray-100 rounded-md py-0.5';
                    moreEl.textContent = `+ ${hiddenEvents.length} more`;
                    moreEl.onclick = () => openDayAgendaModal(currentDayDate, dayEvents);
                    eventsContainer.appendChild(moreEl);
                }

                dayDiv.appendChild(eventsContainer);
                grid.appendChild(dayDiv);
            }

            // Fill remainder
            const totalCells = grid.children.length;
            const remaining = Math.ceil(totalCells / 7) * 7 - totalCells;

            for (let i = 0; i < remaining; i++) {
                const dayDiv = document.createElement('div');
                dayDiv.className = 'min-w-0 bg-gray-50/50 p-2 min-h-[100px] text-gray-400';
                grid.appendChild(dayDiv);
            }

            // Adjust row class based on total rows needed
            const finalRows = Math.ceil((grid.children.length) / 7);
            grid.className = `flex-1 grid grid-cols-7 bg-gray-100 gap-px overflow-hidden`;
            grid.style.gridTemplateRows = `repeat(${finalRows}, minmax(0, 1fr))`;
        }

        function changeMonth(delta) {
            currentDate.setMonth(currentDate.getMonth() + delta);
            renderCalendar();
        }

        function goToToday() {
            currentDate = new Date();
            renderCalendar();
        }

        // Modal Toggles
        function openAddModal() {
            document.getElementById('addEventModal').classList.remove('hidden');

            // Reset the entire form to clear stale data
            document.getElementById('calendarForm').reset();

            // Explicitly uncheck all assignee checkboxes
            document.querySelectorAll('.assignee-checkbox').forEach(cb => cb.checked = false);

            // Default dates to current date in timezone string
            const now = new Date();
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(Math.ceil(now.getMinutes() / 15) * 15 % 60).padStart(2, '0');
            const dtString = `${year}-${month}-${day}T${hours}:${minutes}`;
            const tString = `${hours}:${minutes}`;

            document.querySelector('#addEventModal input[name="start_time"]').value = dtString;
            document.querySelector('#addEventModal input[name="end_time"]').value = dtString;
            document.querySelector('#addEventModal input[name="end_time_time"]').value = tString;

            // Reset to default Event
            document.getElementById('entityType').value = 'Event';
            document.getElementById('durationType').value = 'single';
            toggleFormFields();
        }

        function toggleFormFields() {
            const type = document.getElementById('entityType').value;
            const eventFields = document.getElementById('eventFields');
            const taskFields = document.getElementById('taskFields');

            // Event Specifics
            const venueField = document.getElementById('venueField');
            const statusField = document.getElementById('statusField');
            const durationType = document.getElementById('durationType');

            // Task Specifics
            const priorityField = document.getElementById('priorityField');
            const assigneeCheckboxes = document.querySelectorAll('.assignee-checkbox');
            const unitField = document.getElementById('unitField');
            const locationField = document.getElementById('locationField');

            // Time fields
            const endTimeContainer = document.getElementById('endTimeContainer');
            const endTimeMultiWrapper = document.getElementById('endTimeMultiWrapper');
            const endTimeSingleWrapper = document.getElementById('endTimeSingleWrapper');
            const endTimeField = document.getElementById('endTimeField');
            const endTimeTimeField = document.getElementById('endTimeTimeField');
            const startTimeLabel = document.getElementById('startTimeLabel');
            const startTimeContainer = document.getElementById('startTimeContainer');

            if (type === 'Task') {
                eventFields.classList.add('hidden');
                taskFields.classList.remove('hidden');

                venueField.disabled = true;
                statusField.disabled = true;
                statusField.removeAttribute('required');
                durationType.disabled = true;

                priorityField.disabled = false;
                assigneeCheckboxes.forEach(cb => cb.disabled = false);
                unitField.disabled = false;
                locationField.disabled = false;

                // Hide End Time entirely for Tasks
                endTimeContainer.classList.add('hidden');
                endTimeField.removeAttribute('required');
                endTimeField.disabled = true;
                endTimeTimeField.removeAttribute('required');
                endTimeTimeField.disabled = true;

                startTimeLabel.innerHTML = 'Target Date & Time <span class="text-red-500">*</span>';
                startTimeContainer.classList.remove('col-span-1');
                startTimeContainer.classList.add('col-span-2');
            } else {
                eventFields.classList.remove('hidden');
                taskFields.classList.add('hidden');

                venueField.disabled = false;
                statusField.disabled = false;
                statusField.setAttribute('required', 'required');
                durationType.disabled = false;

                priorityField.disabled = true;
                assigneeCheckboxes.forEach(cb => cb.disabled = true);
                unitField.disabled = true;
                locationField.disabled = true;

                // Always show End Time Container for Events
                endTimeContainer.classList.remove('hidden');

                if (durationType.value === 'single') {
                    // Show Time Picker only
                    endTimeMultiWrapper.classList.add('hidden');
                    endTimeField.removeAttribute('required');
                    endTimeField.disabled = true;

                    endTimeSingleWrapper.classList.remove('hidden');
                    endTimeTimeField.setAttribute('required', 'required');
                    endTimeTimeField.disabled = false;
                } else {
                    // Show full Datetime Picker
                    endTimeSingleWrapper.classList.add('hidden');
                    endTimeTimeField.removeAttribute('required');
                    endTimeTimeField.disabled = true;

                    endTimeMultiWrapper.classList.remove('hidden');
                    endTimeField.setAttribute('required', 'required');
                    endTimeField.disabled = false;
                }

                // Keep the layout balanced
                startTimeContainer.classList.remove('col-span-2');
                startTimeContainer.classList.add('col-span-1');

                startTimeLabel.innerHTML = 'Start Time <span class="text-red-500">*</span>';
            }
        }

        function closeAddModal() {
            document.getElementById('addEventModal').classList.add('hidden');
        }

        function openViewModal(event) {
            document.getElementById('viewEventTitle').textContent = event.title;

            // Format dates
            const start = new Date(event.start.replace(/-/g, '/')); // Fix Safari parse issue
            const end = new Date(event.end.replace(/-/g, '/'));
            const options = { weekday: 'short', month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit' };

            document.getElementById('viewEventStart').textContent = start.toLocaleString('en-US', options);
            document.getElementById('viewEventEnd').textContent = end.toLocaleString('en-US', options);

            document.getElementById('viewEventVenue').textContent = event.venue || 'No venue specified';
            document.getElementById('viewEventDesc').textContent = event.description || 'No description provided.';

            const statusBadge = document.getElementById('viewEventStatus');
            statusBadge.textContent = event.status;
            statusBadge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ' +
                (event.status === 'Scheduled' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800');

            // Setup delete form
            const deleteForm = document.getElementById('deleteEventForm');
            if (deleteForm) {
                deleteForm.action = `/calendar/${event.id}`;
            }

            document.getElementById('viewEventModal').classList.remove('hidden');
        }

        function closeViewModal() {
            document.getElementById('viewEventModal').classList.add('hidden');
        }

        function openDayAgendaModal(date, eventsForDay) {
            const options = { weekday: 'short', month: 'long', day: 'numeric', year: 'numeric' };
            document.getElementById('agendaModalTitle').textContent = `Agenda for ${date.toLocaleString('en-US', options)}`;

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
                        openViewModal(e);
                    };

                    // Format dates based on browser safe parsing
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

        document.addEventListener('DOMContentLoaded', renderCalendar);
    </script>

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

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</x-app-layout>