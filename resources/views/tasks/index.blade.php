<x-app-layout>
    <x-slot name="header">
        Task Management
    </x-slot>

    <!-- Header Actions -->
    <div class="mb-8 flex justify-between items-end">
        <div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight">Operational Tasks</h1>
            <p class="text-sm text-gray-500 mt-1 font-medium">Manage, assign, and track all ICT service tasks.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center gap-3 shadow-sm mb-6" role="alert">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <p class="font-medium text-sm">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Data Table -->
    <div class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] border border-gray-100 transition-colors">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-white border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/50">Related Request</th>
                        <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/50">Task Info</th>
                        <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/50">Assigned To</th>
                        <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/50">Priority & Status</th>
                        <th class="px-6 py-4 text-right text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/50">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($tasks as $task)
                        <tr class="hover:bg-blue-50/30 transition-colors group">
                            <!-- Related Request -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                {{ $task->serviceRequest->reference_code ?? 'N/A' }}
                            </td>
                            
                            <!-- Task Info -->
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-gray-900 group-hover:text-blue-700 transition-colors">{{ $task->title }}</div>
                                @if($task->due_datetime)
                                    <div class="text-[11px] font-bold text-red-500 uppercase tracking-wider mt-0.5 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        Due: {{ $task->due_datetime->format('M d, g:i A') }}
                                    </div>
                                @else
                                    <div class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mt-0.5">No Deadline</div>
                                @endif
                            </td>
                            
                            <!-- Assignees (Multi) -->
                            <td class="px-6 py-4">
                                @if($task->assignees->count() > 0)
                                    <div class="flex flex-col gap-1.5">
                                        {{-- Stacked avatars --}}
                                        <div class="flex -space-x-2">
                                            @foreach($task->assignees->take(4) as $person)
                                                <x-user-avatar :user="$person" class="h-7 w-7 rounded-full border-2 border-white shadow-sm ring-white ring-2" fallbackClass="bg-blue-100 text-blue-700 text-[10px]" title="{{ $person->name }}" />
                                            @endforeach
                                            @if($task->assignees->count() > 4)
                                                <div class="h-7 w-7 rounded-full bg-gray-200 border-2 border-white flex items-center justify-center text-gray-600 font-bold text-[10px] shadow-sm">
                                                    +{{ $task->assignees->count() - 4 }}
                                                </div>
                                            @endif
                                        </div>
                                        <span class="text-[11px] font-medium text-gray-500">
                                            {{ $task->assignees->pluck('name')->join(', ') }}
                                        </span>
                                    </div>
                                @elseif($task->assignee_id)
                                    {{-- Legacy single assignee fallback --}}
                                    <div class="flex items-center gap-2">
                                        <x-user-avatar :user="$task->assignee" class="h-7 w-7 rounded-full shadow-sm" fallbackClass="bg-blue-100 text-blue-700 text-xs" />
                                        <span class="text-sm font-semibold text-gray-800">{{ $task->assignee->name }}</span>
                                    </div>
                                @else
                                    <span class="text-sm font-semibold text-red-500 flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                        Unassigned
                                    </span>
                                @endif

                                @if(auth()->user()->isAdmin())
                                    {{-- Multi-assign dropdown --}}
                                    <div class="mt-2">
                                        @if(in_array($task->status, ['Completed', 'Cancelled']))
                                            <button type="button" disabled
                                                class="text-xs font-semibold text-gray-400 bg-gray-50 px-3 py-1.5 rounded-md inline-flex items-center gap-1 opacity-60 cursor-not-allowed">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                                                {{ $task->assignees->count() > 0 ? 'Reassign' : 'Assign' }}
                                            </button>
                                        @else
                                            <button type="button" onclick="toggleAssignDropdown(this, 'assign-dropdown-{{ $task->id }}')"
                                                class="text-xs font-semibold text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-md transition-colors inline-flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                                                {{ $task->assignees->count() > 0 ? 'Reassign' : 'Assign' }}
                                            </button>

                                            <div id="assign-dropdown-{{ $task->id }}" class="hidden fixed w-64 bg-white rounded-lg shadow-2xl border border-gray-200 z-[9999] overflow-hidden">
                                                <form action="{{ route('tasks.assign', $task) }}" method="POST">
                                                    @csrf
                                                    <div class="px-3 py-2 bg-gray-50 border-b border-gray-100">
                                                        <p class="text-[11px] font-bold text-gray-500 uppercase tracking-widest">Select Team Members</p>
                                                    </div>
                                                    <div class="max-h-48 overflow-y-auto divide-y divide-gray-50">
                                                        @foreach($assignableUsers as $person)
                                                            <label class="flex items-center gap-3 px-3 py-2.5 hover:bg-blue-50/50 cursor-pointer transition-colors">
                                                                <input type="checkbox" name="assignee_ids[]" value="{{ $person->id }}"
                                                                    {{ $task->assignees->contains('id', $person->id) ? 'checked' : '' }}
                                                                    class="rounded border-gray-300 bg-white text-blue-600 focus:ring-blue-500 h-4 w-4">
                                                                <div class="flex items-center gap-2 flex-1 min-w-0">
                                                                    <x-user-avatar :user="$person" class="h-6 w-6 rounded-full flex-shrink-0" fallbackClass="bg-blue-100 text-blue-700 text-[10px]" />
                                                                    <div class="min-w-0">
                                                                        <span class="text-sm font-medium text-gray-800 block truncate">{{ $person->name }}</span>
                                                                        <span class="text-[10px] font-semibold text-gray-400 uppercase">{{ $person->role->name ?? 'User' }}</span>
                                                                    </div>
                                                                </div>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                    <div class="px-3 py-2 bg-gray-50 border-t border-gray-100">
                                                        <button type="submit"
                                                            class="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2 px-3 rounded-md transition-colors shadow-sm">
                                                            Save Assignments
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            
                            <!-- Priority & Status -->
                            <td class="px-6 py-4 whitespace-nowrap space-y-2">
                                <div>
                                    <span class="px-2.5 py-1 inline-flex text-[10px] font-bold rounded-md uppercase tracking-wider 
                                            {{ $task->status === 'Completed' ? 'bg-green-100 text-green-700 border border-green-200' : ($task->status === 'Pending' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-blue-100 text-blue-800 border border-blue-200') }} shadow-sm">
                                        {{ $task->status }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-1.5 min-w-[80px]">
                                    <div class="w-1.5 h-1.5 rounded-full {{ $task->priority === 'Urgent' ? 'bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.6)]' : ($task->priority === 'High' ? 'bg-orange-500 shadow-[0_0_8px_rgba(249,115,22,0.6)]' : 'bg-green-500 shadow-[0_0_8px_rgba(34,197,94,0.6)]') }}"></div>
                                    <span class="text-xs font-semibold text-gray-600">{{ $task->priority }}</span>
                                </div>
                            </td>
                            
                            <!-- Actions -->
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button onclick="openDrawer('task', {{ $task->id }})"
                                    class="text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-md transition-colors font-bold text-xs inline-flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    View
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="py-12 flex flex-col items-center justify-center bg-gray-50/30">
                                    <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                    <p class="text-sm font-semibold text-gray-500">No tasks found.</p>
                                    <p class="text-xs text-gray-400 mt-1">Assignments will appear here.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($tasks->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
            {{ $tasks->links() }}
        </div>
        @endif
    </div>

<script>
    let activeDropdown = null;

    function toggleAssignDropdown(btn, dropdownId) {
        const dropdown = document.getElementById(dropdownId);

        // Close any previously open dropdown
        if (activeDropdown && activeDropdown !== dropdown) {
            activeDropdown.classList.add('hidden');
        }

        if (dropdown.classList.contains('hidden')) {
            // Position it relative to the button
            const rect = btn.getBoundingClientRect();
            dropdown.style.top = (rect.bottom + 4) + 'px';
            dropdown.style.left = rect.left + 'px';

            // Make sure it doesn't go off-screen to the right
            const dropdownWidth = 256; // w-64 = 16rem = 256px
            if (rect.left + dropdownWidth > window.innerWidth) {
                dropdown.style.left = (window.innerWidth - dropdownWidth - 16) + 'px';
            }

            dropdown.classList.remove('hidden');
            activeDropdown = dropdown;
        } else {
            dropdown.classList.add('hidden');
            activeDropdown = null;
        }
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (activeDropdown && !activeDropdown.contains(e.target) && !e.target.closest('[onclick*="toggleAssignDropdown"]')) {
            activeDropdown.classList.add('hidden');
            activeDropdown = null;
        }
    });
</script>
</x-app-layout>