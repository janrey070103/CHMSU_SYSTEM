<div class="space-y-6">
    <!-- Header Info -->
    <div>
        <div class="flex justify-between items-start">
            <h3 class="text-xl font-bold text-gray-900">{{ $request->title }}</h3>
            <span
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                {{ $request->status }}
            </span>
        </div>
        <p class="text-sm text-gray-500 mt-1">Ref: {{ $request->reference_code }}</p>
    </div>

    <!-- Request Details -->
    <div class="bg-gray-50 rounded-lg p-4 space-y-3 border border-gray-100">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <span class="block text-xs font-semibold text-gray-500 uppercase">Requester</span>
                <span class="block text-sm text-gray-900">{{ $request->requester->name ?? 'N/A' }}</span>
            </div>
            <div>
                <span class="block text-xs font-semibold text-gray-500 uppercase">Unit/Office</span>
                <span class="block text-sm text-gray-900">{{ $request->unit->name ?? 'N/A' }}</span>
            </div>
            <div>
                <span class="block text-xs font-semibold text-gray-500 uppercase">Location</span>
                <span class="block text-sm text-gray-900">
                    {{ $request->location ? $request->location->building . ' - ' . $request->location->room : 'N/A' }}
                </span>
            </div>
            <div>
                <span class="block text-xs font-semibold text-gray-500 uppercase">Priority</span>
                <span
                    class="block text-sm text-gray-900 font-medium {{ $request->priority === 'Urgent' ? 'text-red-600' : '' }}">{{ $request->priority }}</span>
            </div>
        </div>
    </div>

    <!-- Description -->
    <div>
        <h4 class="text-sm font-semibold text-gray-900 mb-2">Description</h4>
        <div class="bg-white p-4 rounded-lg border border-gray-200 text-sm text-gray-700 whitespace-pre-wrap">
            {{ $request->description }}
        </div>
    </div>

    <!-- Tasks Associated -->
    @if($request->tasks->count() > 0)
        <div>
            <h4 class="text-sm font-semibold text-gray-900 mb-2">Associated Tasks</h4>
            <div class="space-y-2">
                @foreach($request->tasks as $task)
                    <div class="bg-white p-3 rounded border border-gray-200 flex justify-between items-center cursor-pointer hover:bg-gray-50"
                        onclick="openDrawer('task', {{ $task->id }})">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $task->title }}</p>
                            <p class="text-xs text-gray-500">Assignee: {{ $task->assignee->name ?? 'Unassigned' }}</p>
                        </div>
                        <span class="text-xs font-semibold px-2 py-1 rounded bg-gray-100">{{ $task->status }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Actions (Based on Role & Status) -->
    <div class="pt-6 border-t border-gray-200 space-y-3">
        @if(auth()->user()->isAdmin() && $request->status === 'Submitted')
            <form action="{{ route('requests.approve', $request) }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow transition text-center">
                    Approve Request (Create Task)
                </button>
            </form>
            <form action="{{ route('requests.reject', $request) }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full bg-red-100 hover:bg-red-200 text-red-700 font-bold py-2 px-4 rounded transition text-center mt-2">
                    Reject
                </button>
            </form>
        @endif
    </div>
</div>

<script>
    document.getElementById('drawer-title').innerText = 'Request Details';
</script>