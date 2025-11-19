<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Yoga Time') }} - User Dashboard</title>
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
    @endphp

    <div class="relative min-h-screen" x-data="{ sidebarOpen: false }">
        <!-- Sidebar -->
        <aside class="sidebar" :class="{ 'show': sidebarOpen }" id="sidebar">
            
            <!-- Logo -->
            <div class="p-6 border-b border-red-700 flex-shrink-0 min-h-[120px] flex items-center">
                <a href="{{ route('user.dashboard') }}" class="flex items-center space-x-3 hover:opacity-90 transition w-full">
                    @php
                        $logoPath = 'storage/YTWP-Logo.webp';
                    @endphp
                    @if (file_exists(public_path($logoPath)))
                        <img src="{{ asset($logoPath) }}" alt="Yoga Time With Prachi Logo"
                             class="h-24 w-auto object-contain flex-shrink-0">
                    @else
                        <img src="https://yogatimewithprachi.com/wp-content/uploads/elementor/thumbs/YTWP-Logo-min-rb0jbqh3h209pmkh8jsuiijia0qxf6nhutedg08ti4.png"
                             alt="Yoga Time With Prachi Logo"
                             class="h-24 w-auto object-contain flex-shrink-0">
                    @endif

                    <div class="flex flex-col items-start leading-tight text-white">
                        <h2 class="text-lg font-bold">Yoga Time</h2>
                        <p class="text-xs text-red-200">With Prachi</p>
                    </div>
                </a>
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
                                <a href="{{ route('user.trial-recording') }}"
                                   class="px-3 py-1.5 text-xs font-semibold rounded-full bg-blue-50 text-blue-700 border border-blue-200 hover:bg-blue-100">
                                    View Recorded Session
                                </a>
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
                    @if(!$hasActiveSubscription)
                        <div class="rounded-lg shadow-lg overflow-hidden border border-red-200">
                            <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 py-5 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-white bg-opacity-20">
                                            <i class="fas fa-exclamation-circle text-white text-xl"></i>
                                        </span>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-semibold tracking-wide uppercase">{{ $subscriptionHeadline }}</h3>
                                        <p class="mt-1 text-sm text-red-100 leading-relaxed">{{ $subscriptionMessage }}</p>
                                    </div>
                                </div>
                                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                    <a href="{{ route('user.plans.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 bg-white text-red-700 font-semibold rounded-lg shadow hover:bg-red-50 transition">
                                        <i class="fas fa-shopping-cart mr-2"></i>
                                        Buy / Renew Plan
                                    </a>
                                    <a href="{{ route('user.subscription') }}" class="inline-flex items-center justify-center px-5 py-2.5 border border-white/60 text-white rounded-lg hover:bg-white/10 transition">
                                        <i class="fas fa-calendar-plus mr-2"></i>
                                        Book a Trial Plan
                                    </a>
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
         class="fixed inset-0 z-50 flex items-center justify-center">
        <div class="absolute inset-0 bg-black bg-opacity-50" @click="open = false"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4 md:max-w-xl border border-gray-100">
            <div class="p-6">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-notes-medical text-red-600 mr-2"></i>
                        Trial Details Form
                    </h3>
                    <p class="mt-1 inline-flex items-center px-2.5 py-0.5 rounded-full bg-red-50 text-[11px] font-medium text-red-700 border border-red-100">
                        This form is required only once for your trial activation.
                    </p>
                </div>
                <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600 ml-4">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <p class="text-xs text-gray-600 mb-4">Please share a few basic details so we can understand your background and tailor your trial experience accordingly.</p>

            <form method="POST" action="{{ route('user.trial.request') }}" class="flex flex-col space-y-4">
                @csrf
                <div class="space-y-4 max-h-[60vh] overflow-y-auto pr-1">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Choose Trial Option</label>
                    <div class="grid grid-cols-1 gap-2 text-xs">
                        <label class="flex items-center space-x-2 p-2 border rounded-lg cursor-pointer hover:bg-gray-50">
                            <input type="radio" name="trial_type" value="free" class="text-red-600" checked>
                            <span>
                                <span class="font-semibold text-gray-800">Free Trial (1 Session, 7 Days)</span>
                                <span class="block text-gray-500">Best to quickly experience the class before choosing a plan.</span>
                            </span>
                        </label>
                        <label class="flex items-center space-x-2 p-2 border rounded-lg cursor-pointer hover:bg-gray-50">
                            <input type="radio" name="trial_type" value="paid" class="text-red-600">
                            <span>
                                <span class="font-semibold text-gray-800">3-Session Trial (7 Days) – ₹99</span>
                                <span class="block text-gray-500">Perfect if you want a slightly longer experience before a full plan.</span>
                            </span>
                        </label>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Profession<span class="text-red-500"> *</span></label>
                    <select name="profession" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent" required>
                        <option value="">Choose</option>
                        <option value="House maker">House maker</option>
                        <option value="Corporate Job">Corporate Job</option>
                        <option value="Self Employed">Self Employed</option>
                        <option value="Government Service">Government Service</option>
                        <option value="Student">Student</option>
                        <option value="Social Service">Social Service</option>
                        <option value="Others">Others</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Yoga level<span class="text-red-500"> *</span></label>
                    <select name="yoga_level" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent" required>
                        <option value="">Choose</option>
                        <option value="Beginner (Never practiced and not aware of any basic postures)">Beginner (Never practiced and not aware of any basic postures)</option>
                        <option value="Beginner - Intermediate (Have some experience of Yoga Practice)">Beginner - Intermediate (Have some experience of Yoga Practice)</option>
                        <option value="Intermediate (Have been regularly practicing and aware of basic postures)">Intermediate (Have been regularly practicing and aware of basic postures)</option>
                        <option value="Advance (Highly skilled and master of Asanas)">Advance (Highly skilled and master of Asanas)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Medical Conditions (If Any). Please mention in detail.<span class="text-red-500"> *</span></label>
                    <textarea name="medical_conditions" rows="2" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent" placeholder="E.g. BP, hypertension, back pain, none" required></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Why do you want to enroll for yoga classes?<span class="text-red-500"> *</span></label>
                    <select name="reason" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent" required>
                        <option value="">Choose</option>
                        <option value="Active lifestyle">Active lifestyle</option>
                        <option value="Weight loss">Weight loss</option>
                        <option value="Body flexibility and strength">Body flexibility and strength</option>
                        <option value="Managing medical conditions">Managing medical conditions (BP/ Hypertension/ Diabetes/ PCOD/ PCOS/ Body Pain)</option>
                        <option value="Mental health">Mental health (Stress/ depression etc.)</option>
                        <option value="All of the above">All of the above</option>
                        <option value="Other">Other (please specify below)</option>
                    </select>
                    <input type="text" name="reason_other" class="mt-2 w-full px-3 py-2 text-xs border border-gray-200 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent" placeholder="If Other, please specify (optional)">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Are you interested in diet assistance through Exclusive Nutrition Programs?<span class="text-red-500"> *</span></label>
                    <select name="nutrition_interest" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent" required>
                        <option value="">Choose</option>
                        <option value="Yes, I'm interested. Please share more details.">Yes, I'm interested. Please share more details.</option>
                        <option value="Not right now, but I'd like to know in the future.">Not right now, but I'd like to know in the future.</option>
                        <option value="No, I'm not interested in diet assistance at the moment.">No, I'm not interested in diet assistance at the moment.</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Please confirm your association with the health and fitness industry:<span class="text-red-500"> *</span></label>
                    <div class="space-y-1 text-xs text-gray-700">
                        <label class="flex items-center space-x-2">
                            <input type="radio" name="fitness_association" value="I am currently working in the nutrition/ health and fitness industry." class="text-red-600 focus:ring-red-500" required>
                            <span>I am currently working in the nutrition/ health and fitness industry.</span>
                        </label>
                        <label class="flex items-center space-x-2">
                            <input type="radio" name="fitness_association" value="I am not currently working in the nutrition/ health and fitness industry." class="text-red-600">
                            <span>I am not currently working in the nutrition/ health and fitness industry.</span>
                        </label>
                        <div class="flex items-start space-x-2 mt-1">
                            <input type="radio" name="fitness_association" value="Other" class="mt-1 text-red-600 focus:ring-red-500">
                            <div class="flex-1">
                                <span class="text-xs">Other:</span>
                                <input type="text" name="fitness_association_other" class="mt-1 w-full px-3 py-1.5 border border-gray-200 rounded-lg text-xs bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent" placeholder="Please specify">
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">How did you come to know about Yogatimewithprachi?<span class="text-red-500"> *</span></label>
                    <select name="referral_source" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent" required>
                        <option value="">Choose</option>
                        <option value="Instagram">Instagram</option>
                        <option value="Facebook">Facebook</option>
                        <option value="Google">Google</option>
                        <option value="Reference from Family/ Friend/ Others">Reference from Family/ Friend/ Others</option>
                    </select>
                </div>
                </div>

                <div class="flex items-center justify-end space-x-3 pt-3 border-t border-gray-100 mt-1">
                    <button type="button" @click="open = false" class="px-4 py-2 text-xs font-semibold text-gray-600 hover:text-gray-800">Cancel</button>
                    <button type="submit" class="px-6 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 shadow-sm flex items-center">
                        <i class="fas fa-paper-plane mr-2 text-xs"></i>
                        Submit Request
                    </button>
                </div>
            </form>
            </div>
        </div>
    </div>

    <!-- Overlay for mobile -->
    <div class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden" x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak></div>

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

    @stack('scripts')
</body>
</html>
