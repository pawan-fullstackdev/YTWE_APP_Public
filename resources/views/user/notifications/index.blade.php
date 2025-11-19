@extends('layouts.user')

@section('page-title', 'Notifications')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Notifications</h1>
            <p class="text-sm text-gray-500 mt-1">Stay updated with your plan reminders and class alerts.</p>
        </div>
        
        @if(auth()->user()->unreadNotifications->count() > 0)
            <form action="{{ route('user.notifications.mark-all-read') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm font-medium">
                    <i class="fas fa-check-double mr-1"></i> Mark All as Read
                </button>
            </form>
        @endif
    </div>

    @if(isset($subscriptionNotice) && !$subscriptionNotice['has_active_subscription'])
        <div class="rounded-lg shadow-lg overflow-hidden border border-red-200">
            <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 py-5 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-white bg-opacity-20">
                            <i class="fas fa-exclamation-circle text-white text-xl"></i>
                        </span>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold tracking-wide uppercase">
                            {{ $subscriptionNotice['headline'] ?? 'Manage your subscription' }}
                        </h3>
                        <p class="mt-1 text-sm text-red-100 leading-relaxed">
                            {{ $subscriptionNotice['message'] ?? 'Choose a plan to keep access to sessions and resources.' }}
                        </p>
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

    @if(isset($syntheticNotifications) && $syntheticNotifications->isNotEmpty())
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-red-50 to-white border-b">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-bell text-red-500 mr-2"></i> Subscription reminders
                </h2>
            </div>
            <div class="divide-y divide-gray-200">
                @foreach($syntheticNotifications as $synthetic)
                    <div class="p-6 bg-red-50">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center">
                                    <i class="fas {{ $synthetic['icon'] }} text-red-600 text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-red-900">{{ $synthetic['title'] }}</h3>
                                    <p class="text-sm text-red-800 mt-1">{{ $synthetic['message'] }}</p>
                                </div>
                            </div>
                            @if(!empty($synthetic['cta_link']))
                                <a href="{{ $synthetic['cta_link'] }}" class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-semibold">
                                    <i class="fas fa-shopping-bag mr-2"></i>{{ $synthetic['cta_text'] ?? 'Buy Now' }}
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Notifications List -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="divide-y divide-gray-200">
            @forelse($notifications as $notification)
                <div class="p-6 hover:bg-gray-50 transition {{ $notification->read_at ? 'bg-white' : 'bg-blue-50' }}">
                    <div class="flex items-start justify-between">
                        <div class="flex items-start space-x-4 flex-1">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 rounded-full {{ $notification->read_at ? 'bg-gray-100' : 'bg-blue-100' }} flex items-center justify-center">
                                    <i class="fas {{ $notification->data['icon'] ?? 'fa-bell' }} {{ $notification->read_at ? 'text-gray-600' : 'text-blue-600' }} text-lg"></i>
                                </div>
                            </div>
                            
                            <div class="flex-1">
                                <div class="flex items-center space-x-2">
                                    <h3 class="font-semibold text-gray-900">{{ $notification->data['title'] ?? 'Notification' }}</h3>
                                    @if(!$notification->read_at)
                                        <span class="px-2 py-1 bg-blue-600 text-white text-xs font-bold rounded-full">NEW</span>
                                    @endif
                                </div>
                                
                                <p class="text-sm text-gray-600 mt-1">{{ $notification->data['message'] ?? 'No message' }}</p>
                                
                                <p class="text-xs text-gray-400 mt-2">
                                    <i class="far fa-clock mr-1"></i>
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                        
                        @if(!$notification->read_at)
                            <form action="{{ route('user.notifications.mark-read', $notification->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1 text-sm text-blue-600 hover:text-blue-700 font-medium">
                                    Mark as Read
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-12 text-center">
                    <i class="fas fa-bell-slash text-gray-300 text-6xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Notifications</h3>
                    <p class="text-gray-500">You're all caught up!</p>
                </div>
            @endforelse
        </div>

        @if($notifications->hasPages())
            <div class="px-6 py-4 border-t">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
