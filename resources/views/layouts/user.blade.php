<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Yoga Studio') }} - User Dashboard</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        [x-cloak] { display: none !important; }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Figtree', sans-serif;
            background-color: #f1f5f9;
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
            border-left: 4px solid #ffffff;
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
            min-height: 100vh;
            transition: margin-left 0.3s ease;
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
    </style>
    
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-100">
    @php
        $user = auth()->user();
        $notice = \App\Support\SubscriptionNoticeBuilder::buildFor($user);
        $hasActiveSubscription = $notice['has_active_subscription'];
        $subscriptionHeadline = $notice['headline'];
        $subscriptionMessage = $notice['message'];
        $syntheticNotifications = $notice['notifications'];
        $activeSubscription = $notice['active_subscription'];
        $latestSubscription = $notice['latest_subscription'];
        $notificationBadgeCount = $user->unreadNotifications->count() + $syntheticNotifications->count();
        $unreadCount = $user->unreadNotifications->count();
        $isFirstTimeUser = $latestSubscription === null; // no subscription history at all
        $topUpSubscription = $notice['top_up_subscription'];
        $latestCustomTopUpRequest = $notice['latest_custom_top_up_request'];
        $canRequestTopUp = $notice['can_request_top_up'];
    @endphp

    <div class="relative min-h-screen" x-data="{ sidebarOpen: false }">
        <!-- Sidebar -->
        <aside class="sidebar" :class="{ 'show': sidebarOpen }" id="sidebar">
            
            <!-- Logo -->
            <div class="p-4 border-b border-red-700 flex-shrink-0 min-h-[90px] flex items-center justify-between">
                <a href="{{ route('user.dashboard') }}" class="flex items-center space-x-3 hover:opacity-90 transition w-full">
                    @php
                        $logoPath = 'storage/YTWE-Logo.png';
                    @endphp
                    @if (file_exists(public_path($logoPath)))
                        <img src="{{ asset($logoPath) }}" alt="{{ config('app.name') }} Logo"
                             class="h-12 w-auto object-contain flex-shrink-0">
                    @else
                        <img src="https://yogatimewithprachi.com/wp-content/uploads/elementor/thumbs/YTWP-Logo-min-rb0jbqh3h209pmkh8jsuiijia0qxf6nhutedg08ti4.png"
                             alt="{{ config('app.name') }} Logo"
                             class="h-12 w-auto object-contain flex-shrink-0">
                    @endif

                    <div class="flex flex-col items-start leading-tight text-white">
                        <h2 class="text-lg font-bold">{{ config('app.name') }}</h2>
                    </div>
                </a>
                <!-- Mobile Close Button -->
                <button @click="sidebarOpen = false" class="lg:hidden text-white hover:text-red-200 focus:outline-none ml-2">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <!-- Navigation -->
            <div class="flex-1 overflow-y-auto menu-scroll pb-24">
                <nav class="p-4 space-y-2">
                    <a href="{{ route('user.dashboard') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home w-5"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('user.meetings.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('user.meetings.*') ? 'active' : '' }}">
                        <i class="fas fa-spa w-5"></i>
                        <span>Upcoming Sessions</span>
                    </a>

                    <a href="{{ route('user.attendance.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('user.attendance.*') ? 'active' : '' }}">
                        <i class="fas fa-check-circle w-5"></i>
                        <span>My Attendance</span>
                    </a>

                    <a href="{{ route('user.subscription') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('user.subscription') ? 'active' : '' }}">
                        <i class="fas fa-credit-card w-5"></i>
                        <span>My Subscription</span>
                    </a>

                    <a href="{{ route('user.payments.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('user.payments.*') ? 'active' : '' }}">
                        <i class="fas fa-receipt w-5"></i>
                        <span>Payment History</span>
                    </a>

                    <a href="{{ route('user.plans.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('user.plans.*') ? 'active' : '' }}">
                        <i class="fas fa-shopping-bag w-5"></i>
                        <span>Available Plans</span>
                    </a>

                    <div class="pt-4 pb-2">
                        <p class="px-4 text-xs font-semibold text-red-200 uppercase tracking-wider">Account</p>
                    </div>

                    <a href="{{ route('profile.edit') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <i class="fas fa-user w-5"></i>
                        <span>My Profile</span>
                    </a>

                    <a href="{{ route('user.notifications') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('user.notifications') ? 'active' : '' }}">
                        <i class="fas fa-bell w-5"></i>
                        <span>Notifications</span>
                        <span data-notification-badge="user" class="ml-auto inline-flex items-center justify-center px-2 py-0.5 text-xs font-semibold bg-white text-red-600 rounded-full {{ $unreadCount > 0 ? '' : 'hidden' }}">
                            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                        </span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="pt-2">
                        @csrf
                        <button type="submit" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg w-full text-left text-white hover:bg-red-500">
                            <i class="fas fa-sign-out-alt w-5"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </nav>
            </div>

            <div class="p-4 bg-red-700 border-t border-red-800">
                @php
                    $photoPath = $user->profile_photo_path ? 'storage/' . ltrim($user->profile_photo_path, '/') : null;
                    $photoUrl = $photoPath && file_exists(public_path($photoPath)) ? asset($photoPath) : null;
                @endphp
                <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 hover:opacity-90 transition">
                    @if($photoUrl)
                        <img src="{{ $photoUrl }}" alt="{{ $user->name }}" class="h-10 w-10 rounded-full object-cover border-2 border-white">
                    @else
                        <div class="h-10 w-10 rounded-full bg-red-500 flex items-center justify-center text-white font-bold">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <p class="text-sm font-semibold">{{ $user->name }}</p>
                        <p class="text-xs text-red-200">Student</p>
                    </div>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="main-content flex flex-col min-h-screen">
            <header class="bg-white shadow-sm sticky top-0 z-30">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center space-x-3">
                        <button id="mobile-menu-button" @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-gray-600 hover:text-gray-900 focus:outline-none">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <h2 class="text-xl font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                    </div>

                    <div class="flex items-center space-x-4">
                        <div class="hidden md:block text-sm text-gray-500">
                            {{ now()->format('l, F j, Y') }}
                        </div>

                        @if($isFirstTimeUser)
                            <div class="hidden lg:flex items-center space-x-2 mr-2">
                                <button type="button"
                                        onclick="window.dispatchEvent(new CustomEvent('open-trial-modal'))"
                                        class="px-3 py-1.5 text-xs font-semibold rounded-full bg-red-50 text-red-700 border border-red-200 hover:bg-red-100">
                                    Request Trial
                                </button>
                                <button type="button"
                                        onclick="window.dispatchEvent(new CustomEvent('open-trial-modal'))"
                                        class="px-3 py-1.5 text-xs font-semibold rounded-full bg-blue-50 text-blue-700 border border-blue-200 hover:bg-blue-100">
                                    View Recorded Session
                                </button>
                                <a href="{{ route('user.plans.index') }}"
                                   class="px-3 py-1.5 text-xs font-semibold rounded-full bg-green-50 text-green-700 border border-green-200 hover:bg-green-100">
                                    Buy Plan
                                </a>
                            </div>
                        @endif

                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="relative text-gray-600 hover:text-red-600 focus:outline-none">
                                <i class="fas fa-bell text-xl"></i>
                                <span data-notification-badge="user" class="absolute -top-1 -right-1 inline-flex items-center justify-center px-2 py-0.5 text-xs font-semibold bg-red-600 text-white rounded-full {{ $notificationBadgeCount > 0 ? '' : 'hidden' }}">
                                    {{ $notificationBadgeCount > 9 ? '9+' : $notificationBadgeCount }}
                                </span>
                            </button>

                            <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 overflow-hidden z-50">
                                <div class="p-4 bg-gradient-to-r from-red-50 to-white border-b">
                                    <h3 class="font-semibold text-gray-800">Notifications</h3>
                                </div>
                                <div class="max-h-96 overflow-y-auto">
                                    @foreach($syntheticNotifications as $synthetic)
                                        <div class="p-4 border-b bg-red-50">
                                            <p class="text-sm font-semibold text-red-900 flex items-center">
                                                <i class="fas {{ $synthetic['icon'] }} mr-2"></i>{{ $synthetic['title'] }}
                                            </p>
                                            <p class="text-xs text-red-800 mt-1">{{ $synthetic['message'] }}</p>
                                            @if(!empty($synthetic['cta_link']))
                                                <a href="{{ $synthetic['cta_link'] }}" class="inline-flex items-center mt-3 px-3 py-1 text-xs font-semibold text-white bg-red-600 rounded-lg hover:bg-red-700 transition">
                                                    <i class="fas fa-arrow-right mr-1"></i>{{ $synthetic['cta_text'] }}
                                                </a>
                                            @endif
                                        </div>
                                    @endforeach

                                    <div data-notification-list="user">
                                        @forelse($user->notifications->take(5) as $notification)
                                            <a href="#" class="block p-4 hover:bg-gray-50 border-b transition">
                                                <p class="text-sm text-gray-800 font-medium">{{ $notification->data['title'] ?? 'Notification' }}</p>
                                                <p class="text-xs text-gray-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                            </a>
                                        @empty
                                            @if($syntheticNotifications->isEmpty())
                                                <div class="p-8 text-center text-gray-500">
                                                    <i class="fas fa-bell-slash text-3xl mb-2"></i>
                                                    <p>No notifications</p>
                                                </div>
                                            @endif
                                        @endforelse
                                    </div>
                                </div>
                                <a href="{{ route('user.notifications') }}" class="block p-3 text-center text-red-600 hover:bg-red-50 font-medium text-sm">
                                    View All Notifications
                                </a>
                            </div>
                        </div>

                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-3 hover:bg-gray-50 rounded-lg px-3 py-2 transition focus:outline-none">
                                <div class="h-10 w-10 rounded-full bg-red-100 flex items-center justify-center overflow-hidden">
                                    @if($user->profile_photo_path)
                                        <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-red-600 font-bold text-lg">{{ substr($user->name, 0, 1) }}</span>
                                    @endif
                                </div>
                                <div class="text-left hidden md:block">
                                    <p class="text-sm font-semibold text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-500">Student</p>
                                </div>
                                <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                            </button>

                            <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-50">
                                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 transition">
                                    <i class="fas fa-user w-5 mr-3"></i> My Profile
                                </a>
                                <a href="{{ route('user.subscription') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 transition">
                                    <i class="fas fa-credit-card w-5 mr-3"></i> Subscription
                                </a>
                                <div class="border-t border-gray-100 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                                        <i class="fas fa-sign-out-alt w-5 mr-3"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 bg-gray-100 p-6 overflow-y-auto">
                <div class="space-y-6">
                    <!-- Onboarding Banner -->
                    @php
                        $shouldShowBanner = !$hasActiveSubscription || $notice['is_out_of_sessions'] || ($notice['banner_variant'] === 'expiring-soon');
                        $bannerIcon = match($notice['banner_variant']) {
                            'welcome' => 'fa-hands-praying',
                            'out-of-sessions' => 'fa-layer-group',
                            'expired' => 'fa-hourglass-end',
                            'expiring-soon' => 'fa-calendar-exclamation',
                            default => 'fa-exclamation-circle',
                        };
                        $bannerGradient = match($notice['banner_variant']) {
                            'welcome' => 'from-red-500 to-red-600',
                            'out-of-sessions' => 'from-orange-500 to-red-600',
                            'expired' => 'from-red-700 to-red-800',
                            'expiring-soon' => 'from-yellow-500 to-orange-600',
                            default => 'from-red-600 to-red-700',
                        };
                    @endphp

                    @if($shouldShowBanner)
                        <div class="rounded-lg shadow-lg overflow-hidden border border-red-200">
                            <div class="bg-gradient-to-r {{ $bannerGradient }} px-6 py-5 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-white bg-opacity-20">
                                            <i class="fas {{ $bannerIcon }} text-white text-xl"></i>
                                        </span>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-semibold tracking-wide uppercase">{{ $subscriptionHeadline }}</h3>
                                        <p class="mt-1 text-sm text-red-100 leading-relaxed">{{ $subscriptionMessage }}</p>
                                    </div>
                                </div>
                                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                    @foreach(['primary_cta', 'secondary_cta'] as $ctaKey)
                                        @php
                                            $cta = $notice[$ctaKey] ?? null;
                                            if (!$cta) {
                                                continue;
                                            }

                                            $attributesArray = [];

                                            switch ($cta['action'] ?? 'navigate') {
                                                case 'open_trial_modal':
                                                    $attributesArray = ['href' => '#', 'data-trigger-trial-modal' => 'true'];
                                                    break;
                                                case 'open_topup_modal':
                                                    $attributesArray = ['href' => '#', 'data-trigger-topup-modal' => 'true'];
                                                    break;
                                                case 'open_extension_modal':
                                                    $attributesArray = ['href' => '#', 'data-trigger-extension-modal' => 'true'];
                                                    break;
                                                case 'renew_last_plan':
                                                    $attributesArray = ['href' => '#', 'data-trigger-renew-last-plan' => 'true'];
                                                    if (!empty($cta['payload']['plan-id'])) {
                                                        $attributesArray['data-plan-id'] = $cta['payload']['plan-id'];
                                                    }
                                                    if (!empty($cta['payload']['activation-mode'])) {
                                                        $attributesArray['data-activation-mode'] = $cta['payload']['activation-mode'];
                                                    }
                                                    break;
                                                case 'navigate':
                                                default:
                                                    $attributesArray = ['href' => $cta['link'] ?? '#'];
                                                    break;
                                            }

                                            if (($cta['action'] ?? 'navigate') !== 'navigate' && !empty($cta['fallback_link'])) {
                                                $attributesArray['data-fallback-link'] = $cta['fallback_link'];
                                            }

                                            $classes = $ctaKey === 'primary_cta'
                                                ? 'inline-flex items-center justify-center px-5 py-2.5 bg-white text-red-700 font-semibold rounded-lg shadow hover:bg-red-50 transition'
                                                : 'inline-flex items-center justify-center px-5 py-2.5 border border-white/60 text-white rounded-lg hover:bg-white/10 transition';

                                            $attributesArray['class'] = $classes;

                                            $attrParts = [];
                                            foreach ($attributesArray as $key => $value) {
                                                if (is_bool($value)) {
                                                    if ($value) {
                                                        $attrParts[] = $key;
                                                    }
                                                    continue;
                                                }

                                                if ($value === null) {
                                                    continue;
                                                }

                                                $attrParts[] = $key . '="' . e($value) . '"';
                                            }

                                            $attrString = $attrParts ? ' ' . implode(' ', $attrParts) : '';
                                            $icon = $cta['icon'] ?? 'fa-arrow-right';
                                        @endphp

                                        <a{!! $attrString !!}>
                                            <i class="fas {{ $icon }} mr-2"></i>
                                            {{ $cta['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-4 rounded-r-lg shadow-sm animate-fade-in">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <p class="font-medium">{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Error Message -->
                    @if(session('error'))
                        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 rounded-r-lg shadow-sm animate-fade-in">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                                <p class="font-medium">{{ session('error') }}</p>
                            </div>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Trial Request Modal -->
    <div x-data="{ open: false }"
         x-init="
            window.addEventListener('open-trial-modal', () => {
                open = true;
                const freeRadio = document.querySelector('input[name=\'trial_type\'][value=\'free\']');
                if (freeRadio) freeRadio.checked = true;
            });
            window.addEventListener('open-paid-trial-modal', () => {
                open = true;
                const paidRadio = document.querySelector('input[name=\'trial_type\'][value=\'paid\']');
                if (paidRadio) paidRadio.checked = true;
            });
         "
         x-show="open" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6">
        
        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" 
             x-show="open" 
             x-transition.opacity
             @click="open = false"></div>

        {{-- Modal Content --}}
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg border border-gray-100 overflow-hidden transform transition-all"
             x-show="open"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
            
            {{-- Header --}}
            <div class="bg-gradient-to-r from-rose-50 to-white px-6 py-5 border-b border-rose-100 flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                        <i class="fas fa-leaf text-rose-500"></i>
                        Start Your Trial
                    </h3>
                    <p class="text-xs text-rose-600 font-medium mt-1">One-time setup for your wellness journey</p>
                </div>
                <button type="button" @click="open = false" class="w-8 h-8 rounded-full bg-white text-gray-400 hover:text-gray-600 hover:bg-gray-50 flex items-center justify-center transition shadow-sm border border-gray-100">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="p-6 max-h-[70vh] overflow-y-auto custom-scrollbar">
                <form method="POST" action="{{ route('user.trial.request') }}" class="space-y-5">
                    @csrf
                    
                    {{-- Trial Type Selection --}}
                    <div class="space-y-3">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Choose Your Plan</label>
                        <div class="grid grid-cols-1 gap-3">
                            <label class="relative flex items-start p-4 border-2 rounded-xl cursor-pointer hover:bg-rose-50/50 transition group has-[:checked]:border-rose-500 has-[:checked]:bg-rose-50">
                                <input type="radio" name="trial_type" value="free" class="peer sr-only" checked>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="font-bold text-gray-900 peer-checked:text-rose-700">Free Trial Class</span>
                                    </div>
                                    <p class="text-xs text-gray-500 leading-relaxed">Experience one live session completely free. No credit card required.</p>
                                </div>
                                <div class="w-5 h-5 rounded-full border-2 border-gray-300 ml-4 peer-checked:border-rose-500 peer-checked:bg-rose-500 flex items-center justify-center transition-colors">
                                    <div class="w-2 h-2 bg-white rounded-full opacity-0 peer-checked:opacity-100"></div>
                                </div>
                            </label>

                            <label class="relative flex items-start p-4 border-2 rounded-xl cursor-pointer hover:bg-rose-50/50 transition group has-[:checked]:border-rose-500 has-[:checked]:bg-rose-50">
                                <input type="radio" name="trial_type" value="paid" class="peer sr-only">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="font-bold text-gray-900 peer-checked:text-rose-700">3-Session Mini Pack</span>
                                        <span class="px-2 py-1 bg-green-100 text-green-700 text-[10px] font-bold uppercase rounded-full">Popular</span>
                                        <span class="font-bold text-gray-900">₹149</span>
                                    </div>
                                    <p class="text-xs text-gray-500 leading-relaxed">Get a full week of practice (3 sessions) to really feel the benefits.</p>
                                </div>
                                <div class="w-5 h-5 rounded-full border-2 border-gray-300 ml-4 peer-checked:border-rose-500 peer-checked:bg-rose-500 flex items-center justify-center transition-colors">
                                    <div class="w-2 h-2 bg-white rounded-full opacity-0 peer-checked:opacity-100"></div>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- Personal Details --}}
                    <div class="space-y-4">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider pt-2">About You</label>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="text-xs font-semibold text-gray-700">Profession <span class="text-rose-500">*</span></label>
                                <select name="profession" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition" required>
                                    <option value="">Select Profession</option>
                                    <option value="House maker">House maker</option>
                                    <option value="Corporate Job">Corporate Job</option>
                                    <option value="Self Employed">Self Employed</option>
                                    <option value="Government Service">Government Service</option>
                                    <option value="Student">Student</option>
                                    <option value="Social Service">Social Service</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>
                            <div class="space-y-1">
                                <label class="text-xs font-semibold text-gray-700">Yoga Experience <span class="text-rose-500">*</span></label>
                                <select name="yoga_level" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition" required>
                                    <option value="">Select Level</option>
                                    <option value="Beginner (Never practiced and not aware of any basic postures)">Beginner</option>
                                    <option value="Beginner - Intermediate (Have some experience of Yoga Practice)">Beginner - Intermediate</option>
                                    <option value="Intermediate (Have been regularly practicing and aware of basic postures)">Intermediate</option>
                                    <option value="Advance (Highly skilled and master of Asanas)">Advance</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="text-xs font-semibold text-gray-700">City <span class="text-rose-500">*</span></label>
                            <input type="text" name="city" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition" placeholder="Enter your city" required>
                        </div>

                        <div class="space-y-1">
                            <label class="text-xs font-semibold text-gray-700">Medical Conditions <span class="text-rose-500">*</span></label>
                            <textarea name="medical_conditions" rows="2" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition" placeholder="Any injuries, BP, back pain? (Type 'None' if applicable)" required></textarea>
                        </div>

                        <div class="space-y-1">
                            <label class="text-xs font-semibold text-gray-700">Primary Goal <span class="text-rose-500">*</span></label>
                            <select name="reason" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition" required>
                                <option value="">Select Goal</option>
                                <option value="Active lifestyle">Active lifestyle</option>
                                <option value="Weight loss">Weight loss</option>
                                <option value="Body flexibility and strength">Flexibility & Strength</option>
                                <option value="Managing medical conditions">Managing Medical Conditions</option>
                                <option value="Mental health">Mental Health (Stress/Anxiety)</option>
                                <option value="All of the above">All of the above</option>
                                <option value="Other">Other</option>
                            </select>
                            <input type="text" name="reason_other" class="mt-2 w-full px-4 py-2 text-xs border border-gray-200 rounded-lg bg-white focus:border-rose-500 focus:outline-none" placeholder="If Other, please specify">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="text-xs font-semibold text-gray-700">Nutrition Interest <span class="text-rose-500">*</span></label>
                                <select name="nutrition_interest" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition" required>
                                    <option value="">Select Option</option>
                                    <option value="Yes, I'm interested. Please share more details.">Yes, interested</option>
                                    <option value="Not right now, but I'd like to know in the future.">Maybe later</option>
                                    <option value="No, I'm not interested in diet assistance at the moment.">No, thanks</option>
                                </select>
                            </div>
                            <div class="space-y-1">
                                <label class="text-xs font-semibold text-gray-700">How did you find us? <span class="text-rose-500">*</span></label>
                                <select name="referral_source" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition" required>
                                    <option value="">Select Source</option>
                                    <option value="Instagram">Instagram</option>
                                    <option value="Facebook">Facebook</option>
                                    <option value="Google">Google</option>
                                    <option value="Reference from Family/ Friend/ Others">Friend/Family</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-2 pt-2">
                            <label class="text-xs font-semibold text-gray-700">Industry Association <span class="text-rose-500">*</span></label>
                            <div class="space-y-2">
                                <label class="flex items-center space-x-3 p-2 rounded hover:bg-gray-50 cursor-pointer">
                                    <input type="radio" name="fitness_association" value="I am currently working in the nutrition/ health and fitness industry." class="text-rose-600 focus:ring-rose-500" required>
                                    <span class="text-xs text-gray-600">I work in Health/Fitness industry</span>
                                </label>
                                <label class="flex items-center space-x-3 p-2 rounded hover:bg-gray-50 cursor-pointer">
                                    <input type="radio" name="fitness_association" value="I am not currently working in the nutrition/ health and fitness industry." class="text-rose-600 focus:ring-rose-500">
                                    <span class="text-xs text-gray-600">I do not work in this industry</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Footer Actions --}}
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                        <button type="button" @click="open = false" class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:text-gray-800 hover:bg-gray-50 rounded-lg transition">Cancel</button>
                        <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-rose-600 rounded-lg hover:bg-rose-700 shadow-lg shadow-rose-200 flex items-center transition transform hover:-translate-y-0.5">
                            <span>Submit Request</span>
                            <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Overlay for mobile -->
    <div class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden" x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak></div>

    @if(isset($extensionEligibleSubscription) && $extensionEligibleSubscription && isset($canRequestExtension) && $canRequestExtension)
        @php
            $extensionPlan = optional($extensionEligibleSubscription->plan);
        @endphp
        <div id="validityExtensionModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60 p-4">
            <div class="bg-white rounded-xl shadow-2xl max-w-3xl w-full overflow-hidden">
                <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-4 flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-calendar-plus"></i>
                            Extend Plan Validity
                        </h3>
                        <p class="text-sm text-orange-100 mt-1">Extend your plan validity to keep using your remaining sessions.</p>
                    </div>
                    <div class="text-right text-xs text-orange-100">
                        <div><span class="font-semibold">Plan:</span> {{ $extensionPlan->name ?? '—' }}</div>
                        <div><span class="font-semibold">Remaining sessions:</span> {{ $extensionEligibleSubscription->remaining_sessions ?? 0 }}</div>
                        <div><span class="font-semibold">Expires:</span> {{ optional($extensionEligibleSubscription->valid_until)->format('d M Y') ?? 'No expiry' }}</div>
                    </div>
                </div>

                <div class="px-6 py-6 space-y-6">
                    @include('user.plans.partials.validity-extension-form', [
                        'latestExtensionRequest' => $latestExtensionRequest ?? null,
                    ])
                </div>

                <div class="px-6 py-4 bg-gray-50 border-t flex justify-end">
                    <button type="button" class="px-4 py-2 text-sm font-semibold text-gray-600 hover:text-gray-800" data-close-extension-modal>Cancel</button>
                </div>
            </div>
        </div>
    @endif


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const routes = {
                createOrder: "{{ route('user.subscription.order') }}",
                verifyOrder: "{{ route('user.subscription.verify') }}",
                failure: "{{ route('user.subscription.failure') }}",
            };

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const showToast = (message, type = 'error') => {
                const containerId = 'dashboard-toast-container';
                let container = document.getElementById(containerId);
                if (!container) {
                    container = document.createElement('div');
                    container.id = containerId;
                    container.className = 'fixed top-4 right-4 z-50 space-y-3 max-w-sm';
                    document.body.appendChild(container);
                }

                const alert = document.createElement('div');
                alert.className = `rounded-lg px-4 py-3 shadow-lg text-sm font-medium flex items-start space-x-2 ${type === 'success' ? 'bg-green-600 text-white' : 'bg-red-600 text-white'}`;
                alert.innerHTML = `<span class="mt-0.5"><i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'}"></i></span><span>${message}</span>`;

                container.appendChild(alert);

                setTimeout(() => {
                    alert.classList.add('opacity-0', 'transition');
                    setTimeout(() => alert.remove(), 300);
                }, 3500);
            };

            const ensureRazorpay = () => new Promise((resolve, reject) => {
                if (typeof Razorpay !== 'undefined') {
                    resolve();
                    return;
                }

                const existing = document.querySelector('script[src="https://checkout.razorpay.com/v1/checkout.js"]');
                if (existing) {
                    existing.addEventListener('load', () => resolve());
                    existing.addEventListener('error', () => reject(new Error('Unable to load Razorpay checkout.')));
                    return;
                }

                const script = document.createElement('script');
                script.src = 'https://checkout.razorpay.com/v1/checkout.js';
                script.async = true;
                script.onload = () => resolve();
                script.onerror = () => reject(new Error('Unable to load Razorpay checkout.'));
                document.head.appendChild(script);
            });

            const quickCheckout = {
                async start(button, planId, activationMode = 'start_now', fallbackLink = null) {
                    if (!csrfToken) {
                        if (fallbackLink) {
                            window.location.href = fallbackLink;
                        }
                        return;
                    }

                    const originalHtml = button.innerHTML;
                    button.disabled = true;
                    button.innerHTML = '<span class="flex items-center"><i class="fas fa-spinner fa-spin mr-2"></i>Processing...</span>';

                    try {
                        await ensureRazorpay();
                        const orderPayload = await this.createOrder(planId, activationMode);
                        await this.openCheckout(orderPayload);
                    } catch (error) {
                        console.error(error);
                        showToast(error.message || 'Unable to start renewal. Please try again.');
                        if (fallbackLink) {
                            window.location.href = fallbackLink;
                        }
                    } finally {
                        button.disabled = false;
                        button.innerHTML = originalHtml;
                    }
                },

                async createOrder(planId, activationMode) {
                    const response = await fetch(routes.createOrder, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ plan_id: planId, activation_mode: activationMode }),
                    });

                    if (!response.ok) {
                        const error = await response.json().catch(() => ({ message: 'Failed to create order.' }));
                        throw new Error(error.message || 'Failed to create order.');
                    }

                    return response.json();
                },

                async openCheckout(payload) {
                    const orderInfo = payload?.order || {};

                    return new Promise((resolve, reject) => {
                        if (typeof Razorpay === 'undefined') {
                            reject(new Error('Razorpay script failed to load.'));
                            return;
                        }

                        const options = {
                            key: payload.razorpay.key,
                            amount: payload.order.amount,
                            currency: payload.order.currency,
                            name: payload.razorpay.name,
                            order_id: payload.order.razorpay_order_id,
                            notes: payload.order.notes || {},
                            prefill: payload.razorpay.prefill || {},
                            theme: { color: '#dc2626' },
                            handler: async (response) => {
                                try {
                                    await this.verifyPayment(response);
                                    showToast('Payment successful! Redirecting...', 'success');
                                    setTimeout(() => window.location.reload(), 1200);
                                    resolve();
                                } catch (error) {
                                    await this.logFailure(orderInfo, {
                                        code: 'verification_failed',
                                        description: error.message,
                                        metadata: {
                                            order_id: response?.razorpay_order_id,
                                            payment_id: response?.razorpay_payment_id,
                                            payment_method: response?.method || null,
                                        },
                                    });
                                    reject(error);
                                }
                            },
                            modal: {
                                ondismiss: () => resolve(),
                            },
                        };

                        const rzp = new Razorpay(options);

                        rzp.on('payment.failed', async (failureResponse) => {
                            const error = failureResponse?.error || {};
                            await this.logFailure(orderInfo, error);

                            const message = error?.description || error?.reason || 'Payment failed on Razorpay. Please try again or contact support.';
                            showToast(message);
                        });

                        rzp.open();
                    });
                },

                async verifyPayment(response) {
                    const verifyResponse = await fetch(routes.verifyOrder, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_signature: response.razorpay_signature,
                        }),
                    });

                    if (!verifyResponse.ok) {
                        const error = await verifyResponse.json().catch(() => ({ message: 'Verification failed.' }));
                        throw new Error(error.message || 'Verification failed.');
                    }

                    return verifyResponse.json();
                },

                async logFailure(order, error) {
                    if (!order?.razorpay_order_id && !error?.metadata?.order_id) {
                        return;
                    }

                    const payload = {
                        razorpay_order_id: error?.metadata?.order_id || order?.razorpay_order_id,
                        razorpay_payment_id: error?.metadata?.payment_id || null,
                        error_code: error?.code || error?.reason || null,
                        error_description: error?.description || error?.reason || null,
                        payment_method: error?.metadata?.payment_method || error?.metadata?.payment_mode || null,
                        amount: order?.amount ?? null,
                        currency: order?.currency ?? 'INR',
                    };

                    try {
                        await fetch(routes.failure, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify(payload),
                        });
                    } catch (loggingError) {
                        console.error('Failed to log payment failure', loggingError);
                    }
                },
            };

            const openExtensionModalDirect = () => {
                const modal = document.getElementById('validityExtensionModal');
                if (!modal) {
                    return false;
                }

                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');

                return true;
            };

            (function setupExtensionModal() {
                const modal = document.getElementById('validityExtensionModal');
                if (!modal) {
                    return;
                }

                const openModal = () => {
                    modal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                };

                const closeModal = () => {
                    modal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                };

                window.openValidityExtensionModal = openModal;
                window.closeValidityExtensionModal = closeModal;

                const openButtons = document.querySelectorAll('[data-open-extension-modal]');
                openButtons.forEach((button) => {
                    button.addEventListener('click', (event) => {
                        event.preventDefault();
                        openModal();
                    });
                });

                const closeButtons = modal.querySelectorAll('[data-close-extension-modal]');
                closeButtons.forEach((button) => {
                    button.addEventListener('click', (event) => {
                        event.preventDefault();
                        closeModal();
                    });
                });

                window.addEventListener('open-extension-modal', openModal);

                modal.addEventListener('click', (event) => {
                    if (event.target === modal) {
                        closeModal();
                    }
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                        closeModal();
                    }
                });
            })();

            function handleTrialTrigger(trigger) {
                const fallbackLink = trigger.getAttribute('data-fallback-link');
                window.dispatchEvent(new CustomEvent('open-trial-modal'));

                const trialRadio = document.querySelector('input[name="trial_type"]');
                if (!trialRadio && fallbackLink) {
                    window.location.href = fallbackLink;
                }
            }

            function handleExtensionTrigger(trigger) {
                const fallbackLink = trigger.getAttribute('data-fallback-link');
                const getModal = () => document.getElementById('validityExtensionModal');
                const isModalOpen = () => {
                    const modal = getModal();
                    return modal && !modal.classList.contains('hidden');
                };

                if (typeof window.openValidityExtensionModal === 'function') {
                    window.openValidityExtensionModal();
                    if (isModalOpen()) {
                        return;
                    }
                }

                window.dispatchEvent(new CustomEvent('open-extension-modal'));
                if (isModalOpen()) {
                    return;
                }

                const openedDirect = openExtensionModalDirect();
                if (openedDirect || isModalOpen()) {
                    return;
                }

                const existingButton = document.querySelector('[data-open-extension-modal]');
                if (existingButton) {
                    existingButton.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true }));
                    if (isModalOpen()) {
                        return;
                    }
                }

                if (fallbackLink) {
                    window.location.href = fallbackLink;
                }
            }

            function handleRenewTrigger(trigger) {
                const planId = trigger.getAttribute('data-plan-id');
                const activationMode = trigger.getAttribute('data-activation-mode') || 'start_now';
                const fallbackLink = trigger.getAttribute('data-fallback-link');

                if (!planId) {
                    if (fallbackLink) {
                        window.location.href = fallbackLink;
                    }
                    return;
                }

                quickCheckout.start(trigger, planId, activationMode, fallbackLink);
            }

            document.addEventListener('click', (event) => {
                const trialTrigger = event.target.closest('[data-trigger-trial-modal]');
                if (trialTrigger) {
                    event.preventDefault();
                    handleTrialTrigger(trialTrigger);
                    return;
                }

                const extensionTrigger = event.target.closest('[data-trigger-extension-modal]');
                if (extensionTrigger) {
                    event.preventDefault();
                    handleExtensionTrigger(extensionTrigger);
                    return;
                }

                const renewTrigger = event.target.closest('[data-trigger-renew-last-plan]');
                if (renewTrigger) {
                    event.preventDefault();
                    handleRenewTrigger(renewTrigger);
                }
            });
        });
    </script>

    <script>
        const notificationSummaryUrl = "{{ route('user.notifications.summary') }}";
        const userNotificationBadges = document.querySelectorAll('[data-notification-badge="user"]');
        const userNotificationList = document.querySelector('[data-notification-list="user"]');

        async function refreshUserNotifications() {
            if (!notificationSummaryUrl || !userNotificationList) {
                return;
            }

            try {
                const response = await fetch(notificationSummaryUrl, {
                    headers: {
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                });

                if (!response.ok) {
                    return;
                }

                const data = await response.json();
                const unread = data.unread_count ?? 0;

                userNotificationBadges.forEach((badge) => {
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
                        userNotificationList.innerHTML = `
                            <div class="p-8 text-center text-gray-500">
                                <i class="fas fa-bell-slash text-3xl mb-2"></i>
                                <p>No notifications</p>
                            </div>
                        `;
                    } else {
                        userNotificationList.innerHTML = data.latest.map((notification) => `
                            <a href="#" class="block p-4 hover:bg-gray-50 border-b transition">
                                <p class="text-sm text-gray-800 font-medium">${notification.title ?? 'Notification'}</p>
                                <p class="text-xs text-gray-500 mt-1">${notification.created_human ?? ''}</p>
                            </a>
                        `).join('');
                    }
                }
            } catch (error) {
                console.error('Failed to refresh notifications', error);
            }
        }

        refreshUserNotifications();
        setInterval(refreshUserNotifications, 60000);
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

    // Listen for user-specific notifications
    Echo.private(`App.Models.User.{{ auth()->id() }}`)
        .notification((notification) => {
            // Update badge count
            const badge = document.querySelector('[data-notification-badge="user"]');
            if (badge) {
                let count = parseInt(badge.textContent) || 0;
                count = count + 1;
                badge.textContent = count > 9 ? '9+' : count;
                badge.classList.remove('hidden');
            }

            // Prepend to notification list
            const list = document.querySelector('[data-notification-list="user"]');
            if (list) {
                const item = document.createElement('a');
                item.href = '#';
                item.className = 'block p-4 hover:bg-gray-50 border-b transition';
                item.innerHTML = `<p class="text-sm text-gray-800 font-medium">${notification.title ?? 'Notification'}</p>
                                 <p class="text-xs text-gray-500 mt-1">${notification.body ?? ''}</p>`;
                list.prepend(item);
            }
        });
</script>
</body>
</html>
