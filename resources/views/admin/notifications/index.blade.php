@extends('layouts.admin')

@section('page-title', 'Notifications')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Notifications</h1>

        @if(auth()->user()->unreadNotifications->count() > 0)
            <form action="{{ route('admin.notifications.mark-all-read') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm font-medium">
                    <i class="fas fa-check-double mr-1"></i> Mark All as Read
                </button>
            </form>
        @endif
    </div>

    <!-- Notifications List -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="divide-y divide-gray-200">
            @forelse($notifications as $notification)
                <div class="p-6 hover:bg-gray-50 transition {{ $notification->read_at ? 'bg-white' : 'bg-red-50' }}">
                    <div class="flex items-start justify-between">
                        <div class="flex items-start space-x-4 flex-1">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 rounded-full {{ $notification->read_at ? 'bg-gray-100' : 'bg-red-100' }} flex items-center justify-center">
                                    <i class="fas {{ $notification->data['icon'] ?? 'fa-bell' }} {{ $notification->read_at ? 'text-gray-600' : 'text-red-600' }} text-lg"></i>
                                </div>
                            </div>

                            <div class="flex-1">
                                <div class="flex items-center space-x-2">
                                    <h3 class="font-semibold text-gray-900">{{ $notification->data['title'] ?? 'Notification' }}</h3>
                                    @if(!$notification->read_at)
                                        <span class="px-2 py-1 bg-red-600 text-white text-xs font-bold rounded-full">NEW</span>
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
                            <form action="{{ route('admin.notifications.mark-read', $notification->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1 text-sm text-red-600 hover:text-red-700 font-medium">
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
