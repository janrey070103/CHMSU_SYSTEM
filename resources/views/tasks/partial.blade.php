<div class="space-y-6">
    <!-- Header Info -->
    <div>
        <div class="flex justify-between items-start">
            <h3 class="text-xl font-bold text-gray-900">{{ $task->title }}</h3>
            <span
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                {{ $task->status }}
            </span>
        </div>
        @if($task->due_datetime)
            <p class="text-sm text-red-500 mt-1 font-medium">Due: {{ $task->due_datetime->format('M d, Y g:i A') }}</p>
        @endif
    </div>

    <!-- Related Request Details -->
    @if($task->serviceRequest)
        <div class="bg-blue-50 rounded-lg p-4 border border-blue-100 cursor-pointer hover:bg-blue-100 transition"
            onclick="openDrawer('request', {{ $task->serviceRequest->id }})">
            <h4 class="text-xs font-bold text-blue-800 uppercase mb-2">Related Service Request
                #{{ $task->serviceRequest->reference_code }}</h4>
            <div class="text-sm text-blue-900">
                <strong>{{ $task->serviceRequest->title }}</strong>
                <p class="mt-1">{{ Str::limit($task->serviceRequest->description, 100) }}</p>
                <p class="mt-2 text-xs text-blue-700">Location: {{ $task->serviceRequest->location->building ?? 'N/A' }} |
                    Requester: {{ $task->serviceRequest->requester->name ?? 'N/A' }}</p>
            </div>
        </div>
    @endif

    <!-- Task Details -->
    <div class="bg-gray-50 rounded-lg p-4 space-y-4 border border-gray-100">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <span class="block text-xs font-semibold text-gray-500 uppercase mb-1">Priority</span>
                <span
                    class="block text-sm text-gray-900 font-medium {{ $task->priority === 'Urgent' ? 'text-red-600' : '' }}">{{ $task->priority }}</span>
            </div>
            <div>
                <span class="block text-xs font-semibold text-gray-500 uppercase mb-1">Status</span>
                <span class="block text-sm text-gray-900 font-medium">{{ $task->status }}</span>
            </div>
        </div>

        <!-- Assignees Section -->
        <div>
            <span class="block text-xs font-semibold text-gray-500 uppercase mb-2">Assigned Team
                ({{ $task->assignees->count() }})</span>
            @if($task->assignees->count() > 0)
                <div class="space-y-2">
                    @foreach($task->assignees as $person)
                        <div class="flex items-center gap-2.5 bg-white rounded-lg px-3 py-2 border border-gray-100">
                            <x-user-avatar :user="$person" class="h-7 w-7 rounded-full flex-shrink-0"
                                fallbackClass="bg-blue-100 text-blue-700 text-[10px]" />
                            <div class="min-w-0 flex-1">
                                <span class="text-sm font-semibold text-gray-800 block truncate">{{ $person->name }}</span>
                                <span
                                    class="text-[10px] font-bold text-gray-400 uppercase tracking-wide">{{ $person->role->name ?? 'User' }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @elseif($task->assignee)
                <div class="flex items-center gap-2.5 bg-white rounded-lg px-3 py-2 border border-gray-100">
                    <x-user-avatar :user="$task->assignee" class="h-7 w-7 rounded-full flex-shrink-0"
                        fallbackClass="bg-blue-100 text-blue-700 text-[10px]" />
                    <span class="text-sm font-semibold text-gray-800">{{ $task->assignee->name }}</span>
                </div>
            @else
                <p class="text-sm text-red-500 font-medium">Unassigned</p>
            @endif
        </div>
    </div>

    <!-- Description -->
    <div>
        <h4 class="text-sm font-semibold text-gray-900 mb-2">Task Instructions</h4>
        <div class="bg-white p-4 rounded-lg border border-gray-200 text-sm text-gray-700 whitespace-pre-wrap">
            {{ $task->description }}
        </div>
    </div>

    <!-- Notes Log -->
    @if($task->notes)
        <div>
            <h4 class="text-sm font-semibold text-gray-900 mb-2">Progress Notes / Escalation</h4>
            <div
                class="bg-yellow-50 p-4 rounded-lg border border-yellow-200 text-sm text-yellow-800 whitespace-pre-wrap font-mono text-xs">
                {{ $task->notes }}
            </div>
        </div>
    @endif

    <!-- Actions (Based on Role & Status) -->
    <div class="pt-6 border-t border-gray-200 space-y-4">
        @php
            $isAssignedToTask = $task->assignees->contains('id', auth()->id()) || auth()->id() === $task->assignee_id;
            $canUpdate = auth()->user()->isAdmin() || (auth()->user()->isOJT() && $isAssignedToTask);
        @endphp

        @if($canUpdate && !in_array($task->status, ['Completed', 'Cancelled']))

            <form action="{{ route('tasks.progress', $task) }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">Update Status</label>
                    <select name="status"
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                        <option value="In Progress" {{ $task->status === 'In Progress' ? 'selected' : '' }}>In Progress
                        </option>
                        <option value="Completed" {{ $task->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                        <option value="Blocked/Needs Admin" {{ $task->status === 'Blocked/Needs Admin' ? 'selected' : '' }}>
                            Blocked / Needs Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Add Notes (Optional)</label>
                    <textarea name="notes" rows="2"
                        class="mt-1 shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                        placeholder="e.g. Parts replaced, testing successful..."></textarea>
                </div>
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow transition text-center">
                    Update Task
                </button>
            </form>

        @endif
    </div>
</div>

<script>
    document.getElementById('drawer-title').innerText = 'Task Details';
</script>