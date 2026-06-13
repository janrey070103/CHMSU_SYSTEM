<x-app-layout>
    <x-slot name="header">
        Submit New Request
    </x-slot>

    <div class="max-w-3xl mx-auto py-8">
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Request Details</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Please provide detailed information to help us assist
                    you faster.</p>
            </div>

            <form action="{{ route('requests.store') }}" method="POST" class="p-6">
                @csrf

                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">

                    <div class="sm:col-span-4">
                        <label for="title" class="block text-sm font-medium text-gray-700">Request Title</label>
                        <div class="mt-1">
                            <input type="text" name="title" id="title" required value="{{ old('title') }}"
                                class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                        </div>
                        @error('title') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="type" class="block text-sm font-medium text-gray-700">Type of Service</label>
                        <div class="mt-1">
                            <select id="type" name="type" required
                                class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                <option value="">Select a type...</option>
                                <option value="Technical Issue" {{ old('type') == 'Technical Issue' ? 'selected' : '' }}>
                                    Technical Issue (Repair/Troubleshoot)</option>
                                <option value="Installation" {{ old('type') == 'Installation' ? 'selected' : '' }}>
                                    Software/Hardware Installation</option>
                                <option value="Network/Connectivity" {{ old('type') == 'Network/Connectivity' ? 'selected' : '' }}>Network / WiFi Issue</option>
                                <option value="Laboratory Maintenance" {{ old('type') == 'Laboratory Maintenance' ? 'selected' : '' }}>Laboratory Maintenance</option>
                                <option value="Event Assistance" {{ old('type') == 'Event Assistance' ? 'selected' : '' }}>ICT Event Assistance</option>
                            </select>
                        </div>
                        @error('type') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="unit_id" class="block text-sm font-medium text-gray-700">Requesting
                            Unit/Office</label>
                        <div class="mt-1">
                            @if($user->isRequester() && $user->unit_id)
                                {{-- Requester: locked to their assigned unit --}}
                                <input type="hidden" name="unit_id" value="{{ $user->unit_id }}">
                                <input type="text" disabled value="{{ $user->unit->name ?? 'Unassigned' }}"
                                    class="bg-gray-100 text-gray-700 shadow-sm block w-full sm:text-sm border-gray-300 rounded-md cursor-not-allowed">
                                <p class="mt-1 text-xs text-gray-500">Your unit is automatically assigned based on your
                                    account.</p>
                            @else
                                <select id="unit_id" name="unit_id" required
                                    class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                    <option value="">Select your unit...</option>
                                    @foreach($units as $unit)
                                        <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                                            {{ $unit->name }}
                                        </option>
                                    @endforeach
                                </select>
                            @endif
                        </div>
                        @error('unit_id') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="location_id" class="block text-sm font-medium text-gray-700">Exact Location</label>
                        <div class="mt-1">
                            <select id="location_id" name="location_id" required
                                class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                <option value="">Select room/building...</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ old('location_id') == $loc->id ? 'selected' : '' }}>
                                        {{ $loc->campus }} - {{ $loc->building }} ({{ $loc->room }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('location_id') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-6">
                        <label for="description" class="block text-sm font-medium text-gray-700">Detailed
                            Description</label>
                        <div class="mt-1">
                            <textarea id="description" name="description" rows="4" required
                                class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">{{ old('description') }}</textarea>
                        </div>
                        <p class="mt-2 text-sm text-gray-500">Describe the issue or assistance needed in detail.</p>
                        @error('description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="preferred_datetime" class="block text-sm font-medium text-gray-700">Preferred
                            Date/Time (Optional)</label>
                        <div class="mt-1">
                            <input type="datetime-local" name="preferred_datetime" id="preferred_datetime"
                                value="{{ old('preferred_datetime') }}"
                                class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                        </div>
                        @error('preferred_datetime') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="priority" class="block text-sm font-medium text-gray-700">Urgency Level <span
                                class="text-red-500">*</span></label>
                        <div class="mt-1">
                            <select id="priority" name="priority" required
                                class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                <option value="Low" {{ old('priority') == 'Low' ? 'selected' : '' }}>Low (Routine)
                                </option>
                                <option value="Medium" {{ old('priority', 'Medium') == 'Medium' ? 'selected' : '' }}>
                                    Medium (Standard)</option>
                                <option value="High" {{ old('priority') == 'High' ? 'selected' : '' }}>High (Operations
                                    Impacted)</option>
                                <option value="Urgent" {{ old('priority') == 'Urgent' ? 'selected' : '' }}>Urgent
                                    (Critical / Down)</option>
                            </select>
                        </div>
                        @error('priority') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="pt-5 mt-6 border-t border-gray-200 flex justify-end space-x-3">
                    <a href="{{ route('requests.index') }}"
                        class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>