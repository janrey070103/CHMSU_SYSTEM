<div class="space-y-6 animate-fade-in-up">
    <!-- Header block -->
    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 flex justify-between items-start">
        <div>
            <h3 class="text-xl font-black text-gray-900 leading-tight mb-1">{{ $calendar->title }}</h3>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wide
                {{ $calendar->status === 'Scheduled' ? 'bg-blue-100 text-blue-800' :
    ($calendar->status === 'Ongoing' ? 'bg-green-100 text-green-800' :
        ($calendar->status === 'Completed' ? 'bg-gray-100 text-gray-800' : 'bg-red-100 text-red-800')) }}">
                {{ $calendar->status }}
            </span>
        </div>
        <div class="bg-white p-2 rounded-lg shadow-sm border border-gray-100">
            <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
        </div>
    </div>

    <!-- Details Grid -->
    <div class="grid grid-cols-2 gap-4">
        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
            <span class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Start</span>
            <span class="text-sm font-semibold text-gray-800">
                {{ $calendar->start_time->format('M d, Y h:i A') }}
            </span>
        </div>
        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
            <span class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">End</span>
            <span class="text-sm font-semibold text-gray-800">
                {{ $calendar->end_time ? $calendar->end_time->format('M d, Y h:i A') : 'N/A' }}
            </span>
        </div>
    </div>

    @if($calendar->venue)
        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center gap-3">
            <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </div>
            <div>
                <span class="block text-xs font-bold text-gray-400 uppercase tracking-widest">Venue</span>
                <span class="text-base font-semibold text-gray-800">{{ $calendar->venue }}</span>
            </div>
        </div>
    @endif

    <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
        <span
            class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 border-b border-gray-50 pb-2">Description</span>
        @if($calendar->description)
            <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $calendar->description }}</p>
        @else
            <p class="text-sm text-gray-400 italic">No additional details provided.</p>
        @endif
    </div>
</div>