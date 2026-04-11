<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Yoga Studio') }} - Admin</title>

    <!-- ✅ Custom Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.ico') }}">
    <meta name="theme-color" content="#e53e3e">
    <meta name="application-name" content="{{ config('app.name') }}">
    
    <!-- Push Notifications -->
    <meta name="vapid-public-key" content="{{ config('webpush.vapid.public_key') }}">
    <script src="/js/push-notifications.js" defer></script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-red': '#DC2626',
                        'brand-red-dark': '#991B1B',
                    }
                }
            }
        }
    </script>
    
    <!-- Alpine.js for dropdown -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Figtree', sans-serif;
        }
        .sidebar-link {
            transition: all 0.3s ease;
        }
        .sidebar-link:hover {
            background-color: rgba(220, 38, 38, 0.9);
            padding-left: 1.5rem;
        }
        .sidebar-link.active {
            background-color: rgba(220, 38, 38, 0.9);
            border-left: 4px solid white;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 256px;
            background-color: #dc2626;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 40;
        }
        .menu-scroll {
            flex: 1;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #991b1b #dc2626;
        }
        .menu-scroll::-webkit-scrollbar {
            width: 6px;
        }
        .menu-scroll::-webkit-scrollbar-thumb {
            background-color: #991b1b;
            border-radius: 3px;
        }
        .main-content {
            margin-left: 256px;
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
        }
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
        }
        .sidebar-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 30;
        }
        .sidebar-backdrop.show {
            display: block;
        }
    </style>
</head>

<body class="font-sans antialiased bg-gray-100">
    @php
        $admin = Auth::user();
        $unreadNotificationsCount = $admin ? $admin->unreadNotifications()->count() : 0;
        $recentNotifications = $admin ? $admin->notifications()->latest()->limit(5)->get() : collect();
    @endphp
    
    <!-- Backdrop for mobile sidebar -->
    <div class="sidebar-backdrop" id="sidebar-backdrop"></div>
    
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
       <!-- ✅ Logo Section -->
<div class="p-4 border-b border-red-700 flex-shrink-0 min-h-[90px] flex items-center justify-between">
    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 hover:opacity-90 transition">
        <img src="{{ asset('storage/YTWE-Logo.png') }}" 
             alt="{{ config('app.name') }} Logo"
             class="h-12 w-auto object-contain flex-shrink-0">
        <h2 class="text-lg font-bold">{{ config('app.name') }}</h2>
    </a>
    
    <!-- Close button for mobile/tablet -->
    <button id="sidebar-close-btn" class="lg:hidden text-white hover:text-red-200 p-2">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
</div>


        <!-- ✅ Scrollable Menu Section -->
        <div class="flex-1 overflow-y-auto menu-scroll pb-24">
            <nav class="p-4 space-y-2">
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <!-- Notifications -->
                <a href="{{ route('admin.notifications.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5 text-gray-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span>Notifications</span>
                    <span data-notification-badge="admin" class="ml-auto inline-flex items-center justify-center px-2 py-0.5 text-xs font-semibold bg-white text-red-600 rounded-full {{ $unreadNotificationsCount > 0 ? '' : 'hidden' }}">
                        {{ $unreadNotificationsCount > 9 ? '9+' : $unreadNotificationsCount }}
                    </span>
                </a>

                <div class="pt-4 pb-2">
                    <p class="px-4 text-xs font-semibold text-red-300 uppercase tracking-wider">Management</p>
                </div>

                <!-- Zoom Meetings + Recordings submenu -->
                <div class="group">
                    <a href="{{ route('admin.zoom-meetings.index') }}" 
                       class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.zoom-meetings.*') ? 'active' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        <span>Zoom Meetings</span>
                    </a>

                    <!-- Recordings submenu (under Zoom Meetings) -->
                    <div class="mt-1 pl-10 border-l border-red-500/40 {{ request()->routeIs('admin.zoom-recordings.*') ? '' : 'hidden group-hover:block' }}">
                        <a href="{{ route('admin.zoom-recordings.index') }}" 
                           class="flex items-center space-x-2 py-1 text-sm text-red-50 hover:text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v16h16V4H4zm8 3a5 5 0 100 10 5 5 0 000-10z"/>
                            </svg>
                            <span class="{{ request()->routeIs('admin.zoom-recordings.*') ? 'font-semibold' : '' }}">Recordings</span>
                        </a>
                    </div>
                </div>

                <a href="{{ route('admin.payments.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.598 1M12 8V6m0 12v-2m8-4a8 8 0 11-16 0 8 8 0 0116 0z"/>
                    </svg>
                    <span>Payments</span>
                </a>

                <a href="{{ route('admin.reports.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6a2 2 0 012-2h8m-6 8h6M5 17h.01M5 13h.01M5 9h.01M9 5h12"/>
                    </svg>
                    <span>Reports</span>
                </a>

                <a href="{{ route('admin.subscriptions.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.subscriptions.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 7h18M3 12h18M3 17h18M7 7v10m5-10v10m5-10v10"/>
                    </svg>
                    <span>Subscriptions</span>
                </a>

                <a href="{{ route('admin.users.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-4a4 4 0 00-4 4v2h5M9 10a4 4 0 118 0 4 4 0 01-8 0z"/></svg>
                    <span>Users</span>
                </a>

                <a href="{{ route('admin.plans.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.plans.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/></svg>
                    <span>Plans</span>
                </a>

                <a href="{{ route('admin.attendance.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.attendance.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    <span>Attendance</span>
                </a>

                <div class="pt-4 pb-2">
                    <p class="px-4 text-xs font-semibold text-red-300 uppercase tracking-wider">Settings</p>
                </div>

                <a href="{{ route('profile.edit') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Profile</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg w-full text-left">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </nav>
        </div>

        <!-- ✅ Fixed Bottom User Info -->
        <div class="p-4 bg-red-700 border-t border-red-800">
            @php
                $user = Auth::user();
                $photoPath = $user->profile_photo_path ? 'storage/' . ltrim($user->profile_photo_path, '/') : null;
                $photoUrl = $photoPath && file_exists(public_path($photoPath)) ? asset($photoPath) : null;
            @endphp
            <a href="{{ url('/profile') }}" class="flex items-center space-x-3 hover:opacity-90 transition">
                @if($photoUrl)
                    <img src="{{ $photoUrl }}" alt="{{ $user->name }}" class="h-10 w-10 rounded-full object-cover border-2 border-white">
                @else
                    <div class="h-10 w-10 rounded-full bg-red-500 flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <p class="text-sm font-semibold">{{ $user->name }}</p>
                    <p class="text-xs text-red-200 capitalize">{{ $user->role }}</p>
                </div>
            </a>
        </div>
    </aside>

    <!-- ✅ Main Content -->
    <div class="main-content flex flex-col min-h-screen">
        <!-- Top Navbar -->
        <header class="bg-white shadow-sm sticky top-0 z-30">
            <div class="flex items-center justify-between px-6 py-4">
                <!-- Mobile menu button -->
                <button id="mobile-menu-button" class="lg:hidden text-gray-600 hover:text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <p class="text-sm text-gray-600">{{ now()->format('l, F j, Y') }}</p>

                <div class="flex items-center space-x-4">
                    <!-- Notifications Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="relative text-gray-700 hover:text-gray-900 focus:outline-none">
                            <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <span data-notification-badge="admin" class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold text-white bg-red-600 rounded-full {{ $unreadNotificationsCount > 0 ? '' : 'hidden' }}">
                                {{ $unreadNotificationsCount > 9 ? '9+' : $unreadNotificationsCount }}
                            </span>
                        </button>
                        
                        <!-- Dropdown -->
                        <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                            <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                                <h3 class="text-sm font-semibold text-gray-900">Notifications</h3>
                                @if($unreadNotificationsCount > 0)
                                    <form action="{{ route('admin.notifications.mark-all-read') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-xs text-red-600 hover:text-red-700 font-medium">Mark all as read</button>
                                    </form>
                                @endif
                            </div>
                            <div class="max-h-96 overflow-y-auto" data-notification-list="admin">
                                @forelse($recentNotifications as $notification)
                                    <a href="{{ route('admin.notifications.index') }}" class="block px-4 py-3 hover:bg-gray-50 border-b border-gray-100">
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0">
                                                <div class="w-10 h-10 rounded-full {{ $notification->read_at ? 'bg-gray-100' : 'bg-red-100' }} flex items-center justify-center">
                                                    <i class="fas {{ $notification->data['icon'] ?? 'fa-bell' }} {{ $notification->read_at ? 'text-gray-600' : 'text-red-600' }} text-base"></i>
                                                </div>
                                            </div>
                                            <div class="ml-3 flex-1">
                                                <div class="flex items-center space-x-2">
                                                    <p class="text-sm font-medium text-gray-900">{{ $notification->data['title'] ?? 'Notification' }}</p>
                                                    @if(!$notification->read_at)
                                                        <span class="px-1.5 py-0.5 bg-red-600 text-white text-[10px] font-semibold rounded-full">NEW</span>
                                                    @endif
                                                </div>
                                                <p class="text-xs text-gray-500 mt-1">{{ $notification->data['message'] ?? 'No additional details' }}</p>
                                                <p class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <div class="px-4 py-6 text-center text-sm text-gray-500">
                                        No notifications yet.
                                    </div>
                                @endforelse
                            </div>
                            <div class="p-3 border-t border-gray-200 text-center">
                                <a href="{{ route('admin.notifications.index') }}" class="text-sm text-red-600 hover:text-red-700 font-medium">View all notifications</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- User Profile Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-2 hover:bg-gray-50 rounded-lg px-3 py-2 transition">
                            @php
                                $user = Auth::user();
                                $photoPath = $user->profile_photo_path ? 'storage/' . ltrim($user->profile_photo_path, '/') : null;
                                $photoUrl = $photoPath && file_exists(public_path($photoPath)) ? asset($photoPath) : null;
                            @endphp
                            @if($photoUrl)
                                <img src="{{ $photoUrl }}" alt="{{ $user->name }}" class="h-9 w-9 rounded-full object-cover border-2 border-red-500">
                            @else
                                <div class="h-9 w-9 rounded-full bg-red-500 flex items-center justify-center text-white font-bold text-sm">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="text-left">
                                <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</p>
                            </div>
                            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-50">
                            <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 transition">
                                <i class="fas fa-user-circle mr-3 w-5"></i>
                                My Profile
                            </a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                                    <i class="fas fa-sign-out-alt mr-3 w-5"></i>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 bg-gray-100 p-6">
            @yield('content')
        </main>
    </div>

    <!-- Mobile Menu Toggle Script -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const sidebarBackdrop = document.getElementById('sidebar-backdrop');
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const sidebarCloseBtn = document.getElementById('sidebar-close-btn');
        
        function toggleSidebar() {
            sidebar.classList.toggle('show');
            sidebarBackdrop.classList.toggle('show');
        }
        
        if (mobileMenuButton) {
            mobileMenuButton.addEventListener('click', toggleSidebar);
        }
        
        if (sidebarBackdrop) {
            sidebarBackdrop.addEventListener('click', toggleSidebar);
        }
        
        if (sidebarCloseBtn) {
            sidebarCloseBtn.addEventListener('click', toggleSidebar);
        }


        const adminNotificationSummaryUrl = "{{ route('admin.notifications.summary') }}";
        const adminNotificationBadges = document.querySelectorAll('[data-notification-badge="admin"]');
        const adminNotificationList = document.querySelector('[data-notification-list="admin"]');

        async function refreshAdminNotifications() {
            if (!adminNotificationSummaryUrl || !adminNotificationList) {
                return;
            }

            try {
                const response = await fetch(adminNotificationSummaryUrl, {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin'
                });

                if (!response.ok) {
                    return;
                }

                const data = await response.json();
                const unread = data.unread_count ?? 0;

                adminNotificationBadges.forEach((badge) => {
                    if (!badge) {
                        return;
                    }

                    if (unread > 0) {
                        badge.textContent = unread > 9 ? '9+' : unread;
                        badge.classList.remove('hidden');
                    } else {
                        badge.classList.add('hidden');
                    }
                });

                if (Array.isArray(data.latest)) {
                    if (data.latest.length === 0) {
                        adminNotificationList.innerHTML = `
                            <div class="px-4 py-6 text-center text-sm text-gray-500">
                                No notifications yet.
                            </div>
                        `;
                    } else {
                        adminNotificationList.innerHTML = data.latest.map((notification) => `
                            <a href="{{ route('admin.notifications.index') }}" class="block px-4 py-3 hover:bg-gray-50 border-b border-gray-100">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 rounded-full ${notification.read_at ? 'bg-gray-100' : 'bg-red-100'} flex items-center justify-center">
                                            <i class="fas ${notification.icon ?? 'fa-bell'} ${notification.read_at ? 'text-gray-600' : 'text-red-600'} text-base"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3 flex-1">
                                        <div class="flex items-center space-x-2">
                                            <p class="text-sm font-medium text-gray-900">${notification.title ?? 'Notification'}</p>
                                            ${!notification.read_at ? '<span class="px-1.5 py-0.5 bg-red-600 text-white text-[10px] font-semibold rounded-full">NEW</span>' : ''}
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1">${notification.body ?? 'No additional details'}</p>
                                        <p class="text-xs text-gray-400 mt-1">${notification.created_human ?? ''}</p>
                                    </div>
                                </div>
                            </a>
                        `).join('');
                    }
                }
            } catch (error) {
                console.error('Failed to refresh admin notifications', error);
            }
        }

        refreshAdminNotifications();
        setInterval(refreshAdminNotifications, 60000);
    </script>

    @stack('modals')
    @stack('scripts')
<script src="https://js.pusher.com/8.0/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.11.2/dist/echo.iife.js"></script>
<script>
    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: '{{ config('broadcasting.connections.pusher.key') }}',
        cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
        forceTLS: true,
        encrypted: true,
    });

    // Listen for admin-specific notifications
    Echo.private(`App.Models.User.{{ auth()->id() }}`)
        .notification((notification) => {
            // Update badge count
            const badges = document.querySelectorAll('[data-notification-badge="admin"]');
            badges.forEach(badge => {
                if (badge) {
                    let count = parseInt(badge.textContent) || 0;
                    count = count + 1;
                    badge.textContent = count > 9 ? '9+' : count;
                    badge.classList.remove('hidden');
                }
            });

            // Prepend to notification list
            const list = document.querySelector('[data-notification-list="admin"]');
            if (list) {
                const item = document.createElement('a');
                item.href = '{{ route('admin.notifications.index') }}';
                item.className = 'block px-4 py-3 hover:bg-gray-50 border-b border-gray-100';
                item.innerHTML = `
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                                <i class="fas fa-bell text-red-600 text-base"></i>
                            </div>
                        </div>
                        <div class="ml-3 flex-1">
                            <div class="flex items-center space-x-2">
                                <p class="text-sm font-medium text-gray-900">${notification.title ?? 'Notification'}</p>
                                <span class="px-1.5 py-0.5 bg-red-600 text-white text-[10px] font-semibold rounded-full">NEW</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">${notification.body ?? ''}</p>
                            <p class="text-xs text-gray-400 mt-1">Just now</p>
                        </div>
                    </div>
                `;
                list.prepend(item);
            }
        });
</script>

{{-- Auto-request Push Notification Permission on Page Load --}}
<script>
    (function() {
        // Only run if push notifications are supported and not already asked
        if (!('Notification' in window) || !('serviceWorker' in navigator) || !('PushManager' in window)) {
            return;
        }
        
        // Check if we've already asked (use localStorage to track)
        const pushAsked = localStorage.getItem('push_notification_asked');
        
        // If not asked yet and permission is 'default' (not decided)
        if (!pushAsked && Notification.permission === 'default') {
            // Small delay to let page load properly
            setTimeout(async function() {
                try {
                    // Show a friendly prompt first
                    if (confirm('Would you like to receive notifications for class reminders and updates?')) {
                        const permission = await Notification.requestPermission();
                        
                        if (permission === 'granted' && window.PushNotifications) {
                            await PushNotifications.enable();
                            console.log('Push notifications enabled successfully!');
                        }
                    }
                    
                    // Mark as asked regardless of choice
                    localStorage.setItem('push_notification_asked', 'true');
                } catch (error) {
                    console.error('Push notification setup failed:', error);
                    localStorage.setItem('push_notification_asked', 'true');
                }
            }, 2000); // 2 second delay after page load
        }
    })();
</script>
</body>
</html>

