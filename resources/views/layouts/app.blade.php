<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap"
        rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="font-sans antialiased text-gray-900 bg-[#f4f7f6] flex h-screen overflow-hidden transition-colors duration-200">

    <!-- Mobile Sidebar Backdrop -->
    <div id="mobile-sidebar-backdrop"
        class="fixed inset-0 z-40 bg-gray-900/50 backdrop-blur-sm hidden md:hidden transition-opacity duration-300 opacity-0"
        onclick="toggleMobileSidebar()"></div>

    @include('layouts.sidebar')

    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        <!-- Top Header (Mobile menu toggle + Title + Notification bell) -->
        <header
            class="bg-white shadow-[0_2px_10px_rgba(0,0,0,0.02)] border-b border-gray-100 flex-shrink-0 z-10 transition-colors">
            <div class="px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
                <div class="flex items-center">
                    <button id="mobile-menu-btn" onclick="toggleMobileSidebar()"
                        class="md:hidden text-gray-500 hover:text-blue-600 focus:outline-none transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    @isset($header)
                        <h2 class="ml-4 font-bold text-2xl text-gray-800 leading-tight tracking-tight">
                            {{ $header }}
                        </h2>
                    @endisset
                </div>

                <!-- Right Side Header (Notifications) -->
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <!-- Bell Button -->
                        <button id="notification-bell" onclick="toggleNotificationDropdown()"
                            class="relative p-2 text-gray-400 hover:text-blue-600 transition-colors rounded-full hover:bg-blue-50 focus:outline-none">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                                </path>
                            </svg>
                            <!-- Numbered Badge -->
                            @php $unreadCount = auth()->check() ? auth()->user()->notifications()->whereNull('read_at')->count() : 0; @endphp
                            <span id="notification-badge"
                                class="{{ $unreadCount > 0 ? '' : 'hidden' }} absolute bottom-0 right-0 inline-flex items-center justify-center h-4 min-w-[16px] px-1 text-[9px] font-bold text-white bg-red-500 rounded-full ring-2 ring-white shadow-sm">
                                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                            </span>
                        </button>

                        <!-- Notification Dropdown Panel -->
                        <div id="notification-dropdown"
                            class="hidden absolute right-0 mt-2 w-96 bg-white rounded-xl shadow-2xl border border-gray-100 z-50 overflow-hidden">
                            <!-- Header -->
                            <div
                                class="px-4 py-3 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
                                <h3 class="text-sm font-bold text-gray-800">Notifications</h3>
                                <span id="dropdown-unread-count"
                                    class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">
                                    {{ $unreadCount }} unread
                                </span>
                            </div>
                            <!-- Notification Items -->
                            <div id="notification-list" class="max-h-80 overflow-y-auto divide-y divide-gray-50">
                                <div class="p-6 text-center text-gray-400">
                                    <svg class="w-8 h-8 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                        </path>
                                    </svg>
                                    <p class="text-xs font-medium">Loading notifications...</p>
                                </div>
                            </div>
                            <!-- Footer -->
                            <div class="border-t border-gray-100 bg-gray-50/80">
                                <a href="{{ route('notifications.index') }}"
                                    class="block px-4 py-3 text-center text-xs font-bold text-blue-600 hover:text-blue-700 hover:bg-blue-50 transition-colors">
                                    View all notifications →
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-8 lg:p-10">
            <div class="max-w-7xl mx-auto">
                {{ $slot }}
            </div>
        </main>
    </div>

    <!-- Drawer Backdrop Overlay -->
    <div id="drawer-backdrop" class="fixed inset-0 z-40 bg-black/30 hidden transition-opacity duration-300"
        onclick="closeDrawer()"></div>

    <!-- Global Right-side Drawer (Hidden by default) -->
    <div id="global-drawer"
        class="fixed inset-y-0 right-0 z-50 w-full max-w-md bg-white shadow-2xl transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col">
        <!-- Drawer Header -->
        <div class="px-6 py-4 border-b flex justify-between items-center bg-gray-50">
            <h2 id="drawer-title" class="text-lg font-bold text-gray-800">Details</h2>
            <button onclick="closeDrawer()"
                class="text-gray-500 hover:text-gray-700 bg-white border border-gray-200 rounded p-1 transition-colors hover:bg-gray-100">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>
        <!-- Drawer Content (Loaded via fetch) -->
        <div id="drawer-content" class="flex-1 overflow-y-auto p-6 relative">
            <div class="flex justify-center items-center h-full text-gray-400">
                <p>Loading...</p>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- Base JS Logic for Drawer and Toasts -->
    <script>
        function openDrawer(type, id) {
            const drawer = document.getElementById('global-drawer');
            const backdrop = document.getElementById('drawer-backdrop');
            drawer.classList.remove('translate-x-full');
            backdrop.classList.remove('hidden');

            const content = document.getElementById('drawer-content');
            content.innerHTML = '<div class="flex justify-center items-center h-full text-gray-400"><p>Loading details...</p></div>';

            // Fetch details
            fetch(`/${type}s/${id}/partial`)
                .then(res => {
                    if (!res.ok) throw new Error(`HTTP ${res.status}`);
                    return res.text();
                })
                .then(html => {
                    content.innerHTML = html;
                })
                .catch(err => {
                    content.innerHTML = '<div class="flex flex-col items-center justify-center h-full text-center"><svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg><p class="text-sm font-semibold text-gray-500">Could not load details</p><p class="text-xs text-gray-400 mt-1">Please try again or refresh the page.</p></div>';
                });
        }

        function closeDrawer() {
            const drawer = document.getElementById('global-drawer');
            const backdrop = document.getElementById('drawer-backdrop');
            drawer.classList.add('translate-x-full');
            backdrop.classList.add('hidden');
        }

        function showToast(message, type = 'info') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');

            let bgColor = 'bg-white';
            let iconColor = 'text-blue-500';

            if (type === 'success') { iconColor = 'text-green-500'; }
            else if (type === 'error') { iconColor = 'text-red-500'; }

            toast.className = `max-w-xs bg-white rounded-lg shadow-lg pointer-events-auto border-l-4 border-blue-500 flex transform transition-all duration-300 translate-y-full opacity-0`;
            if (type === 'success') toast.classList.replace('border-blue-500', 'border-green-500');
            if (type === 'error') toast.classList.replace('border-blue-500', 'border-red-500');

            toast.innerHTML = `
                    <div class="p-4 flex items-start w-full">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 ${iconColor}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-3 w-0 flex-1 pt-0.5">
                            <p class="text-sm font-medium text-gray-900">${message}</p>
                        </div>
                        <div class="ml-4 flex-shrink-0 flex">
                            <button onclick="this.parentElement.parentElement.parentElement.remove()" class="bg-white rounded-md inline-flex text-gray-400 hover:text-gray-500 focus:outline-none">
                                <span class="sr-only">Close</span>
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                            </button>
                        </div>
                    </div>
                `;

            container.appendChild(toast);

            // Animate in
            setTimeout(() => {
                toast.classList.remove('translate-y-full', 'opacity-0');
            }, 10);

            // Auto remove after 5s
            setTimeout(() => {
                toast.classList.add('translate-y-full', 'opacity-0');
                setTimeout(() => toast.remove(), 300);
            }, 5000);
        }

        // ── Notification Dropdown Toggle ──
        function toggleNotificationDropdown() {
            const dropdown = document.getElementById('notification-dropdown');
            const isHidden = dropdown.classList.contains('hidden');
            dropdown.classList.toggle('hidden');
            if (isHidden) {
                loadDropdownNotifications();
            }
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function (e) {
            const dropdown = document.getElementById('notification-dropdown');
            const bell = document.getElementById('notification-bell');
            if (dropdown && bell && !dropdown.contains(e.target) && !bell.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });

        // ── Render notification items into the dropdown ──
        function getNotifIcon(type) {
            if (type.includes('approv')) return { icon: '✓', bg: 'bg-green-100', text: 'text-green-600' };
            if (type.includes('reject')) return { icon: '✕', bg: 'bg-red-100', text: 'text-red-600' };
            if (type.includes('complet')) return { icon: '✓', bg: 'bg-green-100', text: 'text-green-600' };
            if (type.includes('assign')) return { icon: '→', bg: 'bg-blue-100', text: 'text-blue-600' };
            if (type.includes('blocked') || type.includes('escalat')) return { icon: '!', bg: 'bg-amber-100', text: 'text-amber-600' };
            if (type.includes('clarif')) return { icon: '?', bg: 'bg-purple-100', text: 'text-purple-600' };
            return { icon: '●', bg: 'bg-gray-100', text: 'text-gray-600' };
        }

        function timeAgo(dateStr) {
            const now = new Date();
            const date = new Date(dateStr);
            const diffMs = now - date;
            const diffSec = Math.floor(diffMs / 1000);
            if (diffSec < 60) return 'Just now';
            const diffMin = Math.floor(diffSec / 60);
            if (diffMin < 60) return diffMin + 'm ago';
            const diffHr = Math.floor(diffMin / 60);
            if (diffHr < 24) return diffHr + 'h ago';
            const diffDay = Math.floor(diffHr / 24);
            return diffDay + 'd ago';
        }

        async function loadDropdownNotifications() {
            const list = document.getElementById('notification-list');
            try {
                const res = await fetch('/notifications/poll?since=2000-01-01T00:00:00Z', {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) return;
                const data = await res.json();

                if (data.notifications && data.notifications.length > 0) {
                    list.innerHTML = data.notifications.map(n => {
                        const ico = getNotifIcon(n.type);
                        return `
                            <a href="${n.link || '#'}" class="flex items-start gap-3 px-4 py-3 hover:bg-blue-50/40 transition-colors group">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full ${ico.bg} flex items-center justify-center ${ico.text} font-bold text-xs mt-0.5">
                                    ${ico.icon}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-gray-800 font-medium leading-snug line-clamp-2">${n.message}</p>
                                    <p class="text-[10px] text-gray-400 font-semibold mt-1 uppercase tracking-wide">${timeAgo(n.created_at)}</p>
                                </div>
                            </a>
                        `;
                    }).join('');
                } else {
                    list.innerHTML = `
                        <div class="p-8 text-center text-gray-400">
                            <svg class="w-10 h-10 mx-auto mb-2 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            <p class="text-xs font-semibold">No new notifications</p>
                            <p class="text-[10px] text-gray-300 mt-0.5">You're all caught up!</p>
                        </div>
                    `;
                }

                // Update counts
                updateBadgeCount(data.unread_count);
            } catch (e) {
                list.innerHTML = '<p class="p-4 text-xs text-red-500 text-center font-medium">Failed to load notifications.</p>';
            }
        }

        function updateBadgeCount(count) {
            const badge = document.getElementById('notification-badge');
            const dropdownCount = document.getElementById('dropdown-unread-count');
            if (badge) {
                if (count > 0) {
                    badge.classList.remove('hidden');
                    badge.textContent = count > 99 ? '99+' : count;
                } else {
                    badge.classList.add('hidden');
                }
            }
            if (dropdownCount) {
                dropdownCount.textContent = count + ' unread';
            }
        }

        // ── Real-time Notification Polling ──
        document.addEventListener('DOMContentLoaded', () => {
            let lastPollTime = new Date().toISOString();
            const POLL_INTERVAL = 10000;

            async function pollNotifications() {
                try {
                    const res = await fetch(`/notifications/poll?since=${encodeURIComponent(lastPollTime)}`, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!res.ok) return;
                    const data = await res.json();

                    // Show toast for each new notification
                    if (data.notifications && data.notifications.length > 0) {
                        data.notifications.forEach(n => {
                            const level = n.type.includes('reject') || n.type.includes('blocked') ? 'error'
                                : n.type.includes('approv') || n.type.includes('complet') ? 'success'
                                    : 'info';
                            showToast(n.message, level);
                        });
                        lastPollTime = data.notifications[data.notifications.length - 1].created_at;

                        // Refresh dropdown if it's open
                        const dropdown = document.getElementById('notification-dropdown');
                        if (dropdown && !dropdown.classList.contains('hidden')) {
                            loadDropdownNotifications();
                        }
                    }

                    // Always update the badge count
                    updateBadgeCount(data.unread_count);
                } catch (e) {
                    // Silently fail
                }
            }

            setInterval(pollNotifications, POLL_INTERVAL);
            setTimeout(pollNotifications, 2000);
        });

        // ── Mobile Sidebar Toggle ──
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('mobile-sidebar-backdrop');

            const isClosed = sidebar.classList.contains('-translate-x-full');

            if (isClosed) {
                // Open
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
                setTimeout(() => backdrop.classList.remove('opacity-0'), 10);
            } else {
                // Close
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('opacity-0');
                setTimeout(() => backdrop.classList.add('hidden'), 300);
            }
        }
    </script>
</body>

</html>