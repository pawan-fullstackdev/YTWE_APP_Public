@extends('layouts.user')

@section('page-title', 'Join Meeting')

@php
    $logoPath = 'storage/YTWE-Logo.png';
    $logoUrl = asset($logoPath);
@endphp

@section('content')
<div class="flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-xl shadow-lg border border-gray-100">
        <div class="text-center">
            <!-- Logo -->
            <div class="mx-auto flex justify-center mb-6">
                <img src="{{ $logoUrl }}" alt="{{ config('app.name') }}" class="h-20 w-auto object-contain">
            </div>

            <div class="mx-auto h-16 w-16 flex items-center justify-center rounded-full bg-red-50 mb-4">
                <i class="fas fa-exclamation-triangle text-3xl text-red-600"></i>
            </div>
            
            <h2 class="text-2xl font-bold text-gray-900">
                Access Denied
            </h2>
            
            <p class="mt-4 text-gray-600 leading-relaxed">
                {{ $message ?? 'You do not have permission to join this meeting.' }}
            </p>
            
            @if(isset($status) && $status === 402)
                <div class="mt-8">
                    <a href="{{ route('user.subscription') }}" 
                       class="inline-flex items-center justify-center w-full px-6 py-3 border border-transparent text-sm font-semibold rounded-lg text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 shadow-sm transition">
                        <i class="fas fa-crown mr-2"></i> View Subscription Plans
                    </a>
                    <p class="mt-3 text-xs text-gray-500">
                        An active subscription is required to join this session.
                    </p>
                </div>
            @endif
            
            <div class="mt-8 pt-6 border-t border-gray-100 space-y-4">
                <a href="{{ route('user.dashboard') }}" 
                   class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-red-600 transition">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Return to Dashboard
                </a>
                
                <p class="text-sm text-gray-400">
                    Need help? <a href="mailto:{{ config('mail.from.address') }}" class="text-red-600 hover:text-red-700 font-medium">Contact Support</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
