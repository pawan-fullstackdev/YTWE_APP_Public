@extends('layouts.user')

@section('page-title', 'Welcome')

@section('content')
<div class="space-y-6">

    <!-- Welcome Badge / Message -->
    <div class="bg-white rounded-lg shadow-md p-6 flex items-start">
        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-red-100 flex items-center justify-center mr-4">
            <i class="fas fa-spa text-red-600"></i>
        </div>
        <div>
            <h1 class="text-xl font-semibold text-gray-900">Welcome to Yoga Time With Prachi</h1>
            <p class="text-sm text-gray-600 mt-1">I am Prachi, your instructor. Start with a short introduction video and then choose how you would like to begin your practice.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Intro Section -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-6">
                <div class="aspect-video bg-black rounded-lg overflow-hidden">
                    {{-- Replace this iframe src with your real intro video URL (YouTube/Vimeo/etc.) --}}
                    <iframe
                        src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                        class="w-full h-full border-0"
                        allow="autoplay; encrypted-media; fullscreen"
                        allowfullscreen
                    ></iframe>
                </div>
            </div>
        </div>

        <!-- Start Your Journey (Quick Actions style) -->
        <div class="bg-white rounded-lg shadow-md p-6 flex flex-col">
            <h2 class="text-xl font-semibold text-gray-800 mb-2 flex items-center">
                <i class="fas fa-play-circle text-red-600 mr-2"></i>
                Start Your Journey
            </h2>
            <p class="text-gray-600 text-sm mb-4">Since you are new here and do not have a plan yet, you can start with these options:</p>

            <div class="space-y-3 flex-1">
                <!-- Request Trial -->
                <button type="button"
                        onclick="window.dispatchEvent(new CustomEvent('open-trial-modal'))"
                        class="w-full flex items-center px-4 py-4 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 transition min-h-[84px]">
                    <span class="flex-shrink-0 w-8 h-8 rounded-full bg-red-100 flex items-center justify-center mr-3">
                        <i class="fas fa-hand-holding-heart text-red-600"></i>
                    </span>
                    <div class="text-left">
                        <div class="text-sm font-semibold text-red-700">Request Trial</div>
                        <div class="text-xs text-red-500">Fill a short health form and request a trial session.</div>
                    </div>
                </button>

                <!-- View Recorded Session -->
                @if($latestRecording)
                    <a href="{{ route('user.trial-recording') }}"
                       class="w-full flex items-center px-4 py-4 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 transition min-h-[84px]">
                        <span class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                            <i class="fas fa-video text-blue-600"></i>
                        </span>
                        <div class="text-left">
                            <div class="text-sm font-semibold text-blue-700">View Recorded Session</div>
                            <div class="text-xs text-blue-500">Watch a sample recorded session with a 24-hour viewing window.</div>
                        </div>
                    </a>
                @else
                    <div class="w-full flex items-center px-4 py-4 rounded-lg border border-gray-200 bg-gray-50 min-h-[84px]">
                        <span class="flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center mr-3">
                            <i class="fas fa-video-slash text-gray-400"></i>
                        </span>
                        <div class="text-left">
                            <div class="text-sm font-semibold text-gray-700">Recorded Session Unavailable</div>
                            <div class="text-xs text-gray-500">We will add a sample recorded session soon.</div>
                        </div>
                    </div>
                @endif

                <!-- Buy Plan -->
                <a href="{{ route('user.plans.index') }}"
                   class="w-full flex items-center px-4 py-4 rounded-lg border border-green-200 bg-green-50 hover:bg-green-100 transition min-h-[84px]">
                    <span class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 flex items-center justify-center mr-3">
                        <i class="fas fa-shopping-bag text-green-600"></i>
                    </span>
                    <div class="text-left">
                        <div class="text-sm font-semibold text-green-700">Buy Plan</div>
                        <div class="text-xs text-green-500">Browse available plans and start regular sessions.</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
