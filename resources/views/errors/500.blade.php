@extends('layouts.guest-yoga')

@section('title', 'Server Error')

@section('content')

<div class="w-full max-w-2xl bg-white rounded-2xl shadow-2xl overflow-hidden p-12">
    <div class="text-center">
        <!-- Logo -->
        <img src="{{ asset('storage/YTWP-Logo.webp') }}" alt="Logo" class="mx-auto h-24 w-auto mb-6">
        
        <!-- Error Code with Emoji -->
        <div class="text-8xl font-bold text-red-600 mb-4">500</div>
        
        <!-- Main Heading -->
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Bad Vibes Detected! 😵</h1>
        
        <!-- Gen Z Yoga-themed Message -->
        <div class="space-y-3 mb-8">
            <p class="text-lg text-gray-700">Our servers tried a headstand and fell over! 🧘‍♂️💥</p>
            <p class="text-md text-gray-600">We're sending good energy to fix this glitch ASAP.</p>
            <p class="text-sm text-gray-500 italic">Take a deep breath, hold for 4 seconds, and try refreshing the page. ✨</p>
        </div>

        <!-- Error Details (For Debugging) -->
        @if(config('app.debug') && isset($exception))
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-8 text-left overflow-x-auto">
                <h3 class="text-red-800 font-bold text-sm uppercase tracking-wide mb-2">Error Details:</h3>
                <code class="text-xs text-red-600 font-mono block whitespace-pre-wrap">{{ $exception->getMessage() }}</code>
            </div>
        @endif

        <!-- CTA Button -->
        <a href="{{ url()->current() }}" class="inline-block w-full max-w-md text-center bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-700 hover:to-rose-700 text-white font-semibold py-4 px-6 rounded-lg shadow-lg transform transition hover:scale-105 mb-8">
            🔄 Refresh & Realign
        </a>

        <!-- Secondary CTA -->
        <div class="mb-6">
            <a href="{{ route('dashboard') }}" class="text-rose-600 hover:text-rose-800 font-medium underline">
                Or return to Dashboard
            </a>
        </div>

        <!-- Contact Buttons -->
        <div class="border-t pt-6 mt-6">
            <p class="text-sm text-gray-600 mb-4">Still seeing this? Alert our gurus:</p>
            <div class="flex justify-center gap-3 flex-wrap">
                <a href="https://wa.me/918530744900" target="_blank" class="inline-flex items-center px-4 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg shadow transition transform hover:scale-105">
                    <svg class="h-5 w-5 mr-2" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    WhatsApp
                </a>
                <a href="mailto:admin@yogatimewithprachi.com" class="inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition transform hover:scale-105">
                    <svg class="h-5 w-5 mr-2" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                    Email
                </a>
                <a href="tel:+917620858260" class="inline-flex items-center px-4 py-2.5 bg-gray-700 hover:bg-gray-800 text-white rounded-lg shadow transition transform hover:scale-105">
                    <svg class="h-5 w-5 mr-2" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
                    Call
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
