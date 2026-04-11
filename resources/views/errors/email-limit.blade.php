@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-red-50 to-orange-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div class="text-center">
            <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-yellow-100">
                <svg class="h-10 w-10 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                Email Service Temporarily Unavailable
            </h2>
            <p class="mt-4 text-lg text-gray-600">
                {{ $message ?? 'Our email service has reached its daily limit. Please try again in a few hours.' }}
            </p>
        </div>
        
        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-yellow-500">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">What can you do?</h3>
            <ul class="text-gray-600 space-y-2">
                <li class="flex items-start">
                    <span class="text-yellow-500 mr-2">•</span>
                    Wait a few hours and try again
                </li>
                <li class="flex items-start">
                    <span class="text-yellow-500 mr-2">•</span>
                    Contact admin: <a href="mailto:admin@yogatimewithprachi.com" class="text-red-600 hover:underline">admin@yogatimewithprachi.com</a>
                </li>
                <li class="flex items-start">
                    <span class="text-yellow-500 mr-2">•</span>
                    WhatsApp: <a href="https://wa.me/917875757420" class="text-green-600 hover:underline">+91 7875757420</a>
                </li>
            </ul>
        </div>

        <div class="text-center">
            <a href="{{ url('/') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                <svg class="mr-2 -ml-1 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Go Back Home
            </a>
        </div>
    </div>
</div>
@endsection
