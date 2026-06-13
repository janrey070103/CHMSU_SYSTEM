<x-app-layout>
    <x-slot name="header">
        Notification Center
    </x-slot>

    <!-- Header Actions -->
    <div class="mb-8 flex justify-between items-end max-w-4xl mx-auto flex-col sm:flex-row gap-4 sm:gap-0">
        <div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight">Your Notifications</h1>
            <p class="text-sm text-gray-500 mt-1 font-medium">Stay updated on your requests and tasks.</p>
        </div>

        @if($notifications->whereNull('read_at')->count() > 0)
            <form action="{{ route('notifications.readAll') }}" method="POST">
                @csrf
                <button type="submit"
                    class="bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold py-2 px-4 rounded-lg transition-colors flex items-center gap-2 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Mark all as read
                </button>
            </form>
        @endif
    </div>

    <div
        class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden max-w-4xl mx-auto">
        <div class="divide-y divide-gray-100">
            @forelse($notifications as $notification)
                <div
                    class="p-6 flex items-start group hover:bg-blue-50/30 transition-colors {{ is_null($notification->read_at) ? 'bg-blue-50/50' : 'bg-white' }}">
                    <div class="flex-shrink-0 mt-1">
                        @if($notification->type === 'App\Notifications\TaskAssigned')
                            <div
                                class="h-10 w-10 rounded-xl bg-gradient-to-br {{ is_null($notification->read_at) ? 'from-blue-100 to-blue-50 text-blue-600' : 'from-gray-100 to-gray-50 text-gray-500' }} flex items-center justify-center shadow-sm border {{ is_null($notification->read_at) ? 'border-blue-200' : 'border-gray-200' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                    </path>
                                </svg>
                            </div>
                        @else
                            <div
                                class="h-10 w-10 rounded-xl bg-gradient-to-br {{ is_null($notification->read_at) ? 'from-green-100 to-green-50 text-green-600' : 'from-gray-100 to-gray-50 text-gray-500' }} flex items-center justify-center shadow-sm border {{ is_null($notification->read_at) ? 'border-green-200' : 'border-gray-200' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                                    </path>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="ml-5 flex-1 pt-1">
                        <div class="flex justify-between items-start gap-4">
                            <p
                                class="text-sm {{ is_null($notification->read_at) ? 'font-bold text-gray-900' : 'font-medium text-gray-600' }} leading-relaxed">
                                {{ $notification->data['message'] }}
                            </p>
                            <div class="flex flex-col items-end whitespace-nowrap gap-2">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400">
                                    {{ $notification->created_at->diffForHumans() }}
                                </span>
                                @if(is_null($notification->read_at) && empty($notification->data['link']))
                                    <form action="{{ route('notifications.read', $notification) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="text-[10px] font-bold text-gray-400 hover:text-blue-600 uppercase tracking-widest transition-colors flex items-center gap-1 opacity-0 group-hover:opacity-100">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Dismiss
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        @if(!empty($notification->data['link']))
                            <div class="mt-3 flex gap-3">
                                <form action="{{ route('notifications.read', $notification) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                        class="text-xs font-bold px-3 py-1.5 rounded-md bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white transition-colors inline-flex items-center gap-1.5 shadow-sm border border-blue-100 hover:border-blue-600">
                                        View Details
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                        </svg>
                                    </button>
                                </form>
                                @if(is_null($notification->read_at))
                                    <form action="{{ route('notifications.read', $notification) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                            class="text-xs font-bold px-3 py-1.5 rounded-md bg-transparent text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition-colors">
                                            Mark read
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>
                    @if(is_null($notification->read_at))
                        <div class="ml-4 flex-shrink-0 mt-2">
                            <span class="flex h-2.5 w-2.5 relative">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                                <span
                                    class="relative inline-flex rounded-full h-2.5 w-2.5 bg-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.6)]"></span>
                            </span>
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-16 flex flex-col items-center justify-center text-center bg-gray-50/50">
                    <div
                        class="h-20 w-20 bg-white rounded-full shadow-sm border border-gray-100 flex items-center justify-center mb-5">
                        <svg class="h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-black text-gray-800 mb-1">You're all caught up!</h3>
                    <p class="text-sm text-gray-500 font-medium">There are no new notifications in your inbox right now.</p>
                </div>
            @endforelse
        </div>

        @if($notifications->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</x-app-layout>