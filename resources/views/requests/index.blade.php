<x-app-layout>
    <x-slot name="header">
        Service Requests
    </x-slot>

    <!-- Header Actions -->
    <div class="mb-8 flex justify-between items-end">
        <div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight">Request Directory</h1>
            <p class="text-sm text-gray-500 mt-1 font-medium">Manage and monitor all ICT service requests.</p>
        </div>
        @if(auth()->user()->isRequester() || auth()->user()->isAdmin())
            <a href="{{ route('requests.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-5 rounded-lg shadow-[0_4px_14px_rgba(37,99,235,0.39)] transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                    </path>
                </svg>
                New Request
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center gap-3 shadow-sm mb-6"
            role="alert">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="font-medium text-sm">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Data Table -->
    <div
        class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden transition-colors">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-white border-b border-gray-100">
                    <tr>
                        <th
                            class="px-6 py-4 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/50">
                            Ref Code</th>
                        <th
                            class="px-6 py-4 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/50">
                            Details</th>
                        <th
                            class="px-6 py-4 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/50">
                            Origin</th>
                        <th
                            class="px-6 py-4 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/50">
                            Status & Priority</th>
                        <th
                            class="px-6 py-4 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/50">
                            Submitted</th>
                        <th
                            class="px-6 py-4 text-right text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/50">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($requests as $request)
                        <tr class="hover:bg-blue-50/30 transition-colors group">
                            <!-- Ref Code -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                {{ $request->reference_code ?? 'N/A' }}
                            </td>

                            <!-- Title & Type -->
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-gray-900 group-hover:text-blue-700 transition-colors">
                                    {{ $request->title }}</div>
                                <div class="text-xs font-semibold text-gray-500 mt-0.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                        </path>
                                    </svg>
                                    {{ $request->type }}
                                </div>
                            </td>

                            <!-- Requester & Unit -->
                            <td class="px-6 py-4">
                                <div class="text-sm font-semibold text-gray-800">
                                    {{ $request->requester->name ?? 'Unknown' }}</div>
                                <div class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mt-0.5">
                                    {{ $request->unit->name ?? 'Unknown' }}</div>
                            </td>

                            <!-- Status & Priority -->
                            <td class="px-6 py-4 whitespace-nowrap space-y-2">
                                <div>
                                    <span
                                        class="px-2.5 py-1 inline-flex text-[10px] font-bold rounded-md uppercase tracking-wider bg-gray-100 text-gray-600 border border-gray-200 shadow-sm">
                                        {{ $request->status }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-1.5 min-w-[80px]">
                                    <div
                                        class="w-1.5 h-1.5 rounded-full {{ $request->priority === 'Urgent' ? 'bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.6)]' : ($request->priority === 'High' ? 'bg-orange-500 shadow-[0_0_8px_rgba(249,115,22,0.6)]' : 'bg-green-500 shadow-[0_0_8px_rgba(34,197,94,0.6)]') }}">
                                    </div>
                                    <span class="text-xs font-semibold text-gray-600">{{ $request->priority }}</span>
                                </div>
                            </td>

                            <!-- Dates -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-medium">
                                {{ $request->created_at->format('M d, Y') }}
                                <div class="text-[11px] font-bold text-gray-400 mt-0.5">
                                    {{ $request->created_at->format('h:i A') }}</div>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button onclick="openDrawer('request', {{ $request->id }})"
                                    class="text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-md transition-colors font-bold text-xs inline-flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                    Review
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="py-12 flex flex-col items-center justify-center bg-gray-50/30">
                                    <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                        </path>
                                    </svg>
                                    <p class="text-sm font-semibold text-gray-500">No requests found.</p>
                                    <p class="text-xs text-gray-400 mt-1">New submissions will appear here.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($requests->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                {{ $requests->links() }}
            </div>
        @endif
    </div>
</x-app-layout>