@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Add Participants</h1>
            <p class="text-gray-600 mt-1">
                Meeting: <span class="font-semibold">{{ $zoomMeeting->topic }}</span> 
                ({{ $zoomMeeting->start_time->format('M d, h:i A') }})
            </p>
        </div>
        <a href="{{ route('admin.zoom-meetings.show', $zoomMeeting) }}" 
           class="text-gray-600 hover:text-gray-800 font-medium flex items-center transition">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Meeting
        </a>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-4 mb-6 rounded-r-lg shadow-sm" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 mb-6 rounded-r-lg shadow-sm" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <p class="font-medium">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
            <h2 class="text-xl font-semibold text-white">Invite Users</h2>
        </div>
        
        <form action="{{ route('admin.zoom-meetings.store-participant', $zoomMeeting) }}" method="POST" class="p-6 space-y-6">
            @csrf

            <!-- User Selection (Portal Users) -->
            <div x-data="{ 
                search: '', 
                selected: [],
                init() {
                    this.selected = []; // Start empty
                }
            }">
                <label class="block text-sm font-medium text-gray-700 mb-2">Select Registered Users</label>
                <p class="text-xs text-gray-500 mb-2">Search and select users with active subscriptions. Already invited users are hidden.</p>
                
                <!-- Search Box -->
                <div class="relative mb-3">
                    <input type="text" x-model="search" @keydown.enter.prevent placeholder="Search by name, email or plan..." 
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <!-- Selection Area -->
                <div class="border border-gray-200 rounded-lg max-h-60 overflow-y-auto bg-gray-50">
                    @forelse($users as $user)
                        <label class="flex items-center p-3 hover:bg-white border-b border-gray-100 last:border-0 transition cursor-pointer" 
                               x-show="!search || '{{ strtolower($user->name) }} {{ strtolower($user->email) }} {{ strtolower($user->subscription->plan->name ?? '') }}'.includes(search.toLowerCase())">
                            <input type="checkbox" name="user_ids[]" value="{{ $user->id }}" x-model="selected"
                                   class="h-5 w-5 text-blue-600 rounded border-gray-300 focus:ring-blue-500 transition mr-3">
                            <div class="flex-1">
                                <span class="font-medium text-gray-900 block">{{ $user->name }}</span>
                                <span class="text-sm text-gray-500 block">{{ $user->email }}</span>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    {{ $user->subscription->plan->name ?? 'No Plan' }}
                                </span>
                                <span class="text-xs text-gray-400 block mt-1" data-plan="{{ strtolower($user->subscription->plan->name ?? '') }}">
                                    Exp: {{ optional($user->subscription->valid_until)->format('M d, Y') ?? 'N/A' }}
                                </span>
                            </div>
                        </label>
                    @empty
                        <div class="p-4 text-center text-gray-500">
                            No eligible users found.
                        </div>
                    @endforelse
                </div>
                
                <div class="mt-2 text-sm text-gray-600" x-show="selected.length > 0">
                    <span x-text="selected.length" class="font-bold text-blue-600"></span> users selected
                </div>
            </div>

            <hr class="border-gray-200">

            <!-- New Quick Invite Section -->
            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Invite (Single User)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="guest_name" class="block text-sm font-medium text-gray-700">Name (Optional)</label>
                        <input type="text" name="guest_name" id="guest_name" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                               placeholder="e.g. John Doe">
                    </div>
                    <div>
                        <label for="guest_email" class="block text-sm font-medium text-gray-700">Email Address</label>
                        <input type="email" name="guest_email" id="guest_email" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                               placeholder="john@example.com">
                    </div>
                </div>
                <p class="text-xs text-gray-500 mt-2">If this email matches a registered user, they will be linked automatically.</p>
            </div>

            <hr class="border-gray-200">

            <!-- Manual Emails (Guest) -->
            <div>
                <label for="manual_emails" class="block text-sm font-medium text-gray-700">Bulk Guest Invites (Optional)</label>
                <p class="text-xs text-gray-500 mb-1">Enter multiple email addresses separated by commas.</p>
                <textarea name="manual_emails" id="manual_emails" rows="3" 
                          placeholder="guest1@example.com, guest2@example.com"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"></textarea>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end pt-4">
                <button type="submit" 
                        class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                    Send Invitations
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
