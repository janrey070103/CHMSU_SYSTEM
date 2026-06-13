<x-app-layout>
    <x-slot name="header">
        Manage Locations
    </x-slot>

    <!-- Header Actions -->
    <div class="mb-8 flex justify-between items-end">
        <div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight">Location Directory</h1>
            <p class="text-sm text-gray-500 mt-1 font-medium">Manage campuses, buildings, and specific rooms.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b border-gray-100 pb-3 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Add New Location
                </h3>
                <form action="{{ route('admin.locations.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Campus</label>
                        <select name="campus" required
                            class="mt-1 block w-full rounded-md border-gray-200 bg-gray-50/50 shadow-sm focus:border-blue-500 focus:ring-blue-500 focus:bg-white transition-colors sm:text-sm px-3 py-2">
                            <option value="Alijis Campus">Alijis Campus</option>
                            <option value="Talisay Campus">Talisay Campus</option>
                            <option value="Binalbagan Campus">Binalbagan Campus</option>
                            <option value="Fortune Towne Campus">Fortune Towne Campus</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Building
                            Name</label>
                        <input type="text" name="building" required placeholder="e.g. Main Bldg"
                            class="mt-1 block w-full rounded-md border-gray-200 bg-gray-50/50 shadow-sm focus:border-blue-500 focus:ring-blue-500 focus:bg-white transition-colors sm:text-sm px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Room /
                            Specific Area</label>
                        <input type="text" name="room" required placeholder="e.g. IT Lab 1"
                            class="mt-1 block w-full rounded-md border-gray-200 bg-gray-50/50 shadow-sm focus:border-blue-500 focus:ring-blue-500 focus:bg-white transition-colors sm:text-sm px-3 py-2">
                    </div>
                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-4 rounded-lg shadow-[0_4px_14px_rgba(37,99,235,0.39)] transition-all mt-4">
                        Save Location
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2">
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
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center gap-3 shadow-sm mb-6"
                    role="alert">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="font-medium text-sm">{{ session('error') }}</p>
                </div>
            @endif

            <div
                class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                                    Campus Identity</th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                                    Structure & Room</th>
                                <th
                                    class="px-6 py-4 text-right text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($locations as $loc)
                                                    <tr class="hover:bg-blue-50/30 transition-colors group">
                                                        <td class="px-6 py-4 whitespace-nowrap">
                                                            <span class="px-3 py-1.5 inline-flex text-xs font-bold rounded-lg border shadow-sm
                                                                                    {{ $loc->campus === 'Alijis Campus' ? 'bg-blue-50 text-blue-700 border-blue-200' :
                                ($loc->campus === 'Talisay Campus' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' :
                                    ($loc->campus === 'Binalbagan Campus' ? 'bg-purple-50 text-purple-700 border-purple-200' :
                                        'bg-orange-50 text-orange-700 border-orange-200')) }}">
                                                                {{ $loc->campus }}
                                                            </span>
                                                        </td>
                                                        <td class="px-6 py-4">
                                                            <div
                                                                class="text-sm font-bold text-gray-900 group-hover:text-blue-700 transition-colors">
                                                                {{ $loc->building }}
                                                            </div>
                                                            <div
                                                                class="text-[11px] font-bold text-gray-400 mt-0.5 uppercase tracking-wide flex items-center gap-1">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                                </svg>
                                                                Room: <span class="text-gray-600">{{ $loc->room }}</span>
                                                            </div>
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                            <form action="{{ route('admin.locations.destroy', $loc) }}" method="POST"
                                                                onsubmit="return confirm('Delete this location permanently?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="text-red-500 hover:text-red-700 hover:bg-red-50 px-2.5 py-1.5 rounded-md transition-colors inline-flex items-center gap-1 font-bold text-[11px] uppercase tracking-wide">
                                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                                        viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                                        </path>
                                                                    </svg>
                                                                    Delete
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                            @empty
                                <tr>
                                    <td colspan="3">
                                        <div class="py-12 flex flex-col items-center justify-center bg-gray-50/30">
                                            <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                                </path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                            <p class="text-sm font-semibold text-gray-500">No locations found.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>