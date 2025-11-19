@extends('layouts.user')

@section('page-title', 'Watch Recording')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">
            {{ $meeting->topic }}
        </h1>
        <p class="text-sm text-gray-500 mb-4">
            Recording access active until
            <span class="font-semibold">
                {{ $access->access_expires_at->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}
            </span>
        </p>

        @if($recording->play_url)
            <div class="aspect-video bg-black rounded-lg overflow-hidden">
                <iframe
                    src="{{ $recording->play_url }}"
                    class="w-full h-full border-0"
                    allow="autoplay; fullscreen"
                    allowfullscreen>
                </iframe>
            </div>
            <p class="mt-3 text-xs text-gray-500">
                Downloading is disabled. You can only stream this recording.
            </p>
        @else
            <p class="text-red-600 text-sm">
                Recording playback URL is not available.
            </p>
        @endif
    </div>
</div>
@endsection
