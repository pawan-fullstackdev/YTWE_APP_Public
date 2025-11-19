@extends('layouts.guest-yoga')

@section('content')
<div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row">
    <!-- Left Side - Forgot Password Form -->
    <div class="w-full md:w-1/2 p-8">
        <div class="text-center mb-8">
            <img src="https://yogatimewithprachi.com/wp-content/uploads/elementor/thumbs/YTWP-Logo-min-rb0jbqh3h209pmkh8jsuiijia0qxf6nhutedg08ti4.png" 
                 alt="Yoga Time Logo" 
                 class="mx-auto h-20 w-auto">
            <h2 class="mt-4 text-3xl font-bold text-gray-900">Forgot Password</h2>
            <p class="mt-1 text-sm text-gray-600">Enter your email to reset your password</p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-r-md">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-green-700">{{ session('status') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <div class="mb-6 text-sm text-gray-600 bg-blue-50 p-4 rounded-lg">
            <p>Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.</p>
        </div>

        <form class="space-y-6" action="{{ route('password.email') }}" method="POST">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <div class="relative">
                    <input id="email" 
                           name="email" 
                           type="email" 
                           required
                           autofocus
                           value="{{ old('email') }}"
                           class="appearance-none rounded-lg relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 focus:z-10 sm:text-sm transition duration-150 ease-in-out"
                           placeholder="Enter your email address">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                        </svg>
                    </div>
                </div>
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150 ease-in-out">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-red-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    Email Password Reset Link
                </button>
            </div>
        </form>
        
        <div class="mt-8 text-center">
            <a href="{{ route('login') }}" class="text-sm font-medium text-red-600 hover:text-red-500">
                Back to Sign In
            </a>
        </div>
    </div>
    
    <!-- Right Side - Image -->
    <div class="hidden md:block md:w-1/2 bg-cover bg-center" style="background-image: url('https://yogatimewithprachi.com/wp-content/uploads/2025/09/m2o94kfsycun9xlphgwq.webp')">
        <div class="h-full w-full bg-black bg-opacity-30 flex items-center justify-center p-8">
            <div class="text-white text-center">
                <h2 class="text-3xl font-bold mb-4">Find Your Balance</h2>
                <p class="text-lg">We'll help you get back to your yoga journey</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Add any necessary JavaScript here
</script>
@endpush

@endsection
