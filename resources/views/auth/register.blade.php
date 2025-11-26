@extends('layouts.guest-yoga')

@section('content')
<div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row">
    <!-- Left Side - Registration Form -->
    <div class="w-full md:w-1/2 p-8">
        <div class="text-center mb-8">
            <img src="https://yogatimewithprachi.com/wp-content/uploads/elementor/thumbs/YTWP-Logo-min-rb0jbqh3h209pmkh8jsuiijia0qxf6nhutedg08ti4.png"
                 alt="Yoga Time Logo"
                 class="mx-auto h-20 w-auto">
            <h2 class="mt-4 text-3xl font-bold text-gray-900">Create your account</h2>
            <p class="mt-1 text-sm text-gray-600">Fill in the details below to request access.</p>
        </div>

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

        <form class="space-y-6" action="{{ route('register') }}" method="POST" novalidate>
            @csrf

            <div class="space-y-4">
                <!-- Name -->
                <div>
                    <label for="name" class="sr-only">Full name</label>
                    <div class="relative">
                        <input id="name"
                               name="name"
                               type="text"
                               autocomplete="name"
                               value="{{ old('name') }}"
                               required
                               autofocus
                               class="appearance-none rounded-lg relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 focus:z-10 sm:text-sm transition duration-150 ease-in-out @error('name') border-red-300 @enderror"
                               placeholder="Full name"
                               oninput="validateNameField(this)">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 12a4 4 0 100-8 4 4 0 000 8zm-7 6a7 7 0 1114 0H3z" />
                            </svg>
                        </div>
                    </div>
                    <p id="name-validation" class="hidden mt-2 text-sm text-red-600">Only letters, spaces, and dots are allowed.</p>
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="sr-only">Email address</label>
                    <div class="relative">
                        <input id="email"
                               name="email"
                               type="email"
                               autocomplete="email"
                               value="{{ old('email') }}"
                               required
                               class="appearance-none rounded-lg relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 focus:z-10 sm:text-sm transition duration-150 ease-in-out @error('email') border-red-300 @enderror"
                               placeholder="Email address"
                               oninput="validateEmailField(this)">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                            </svg>
                        </div>
                    </div>
                    <p id="email-validation" class="hidden mt-2 text-sm text-red-600">Enter a valid email address.</p>
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label for="phone" class="sr-only">Phone number</label>
                    <div class="relative">
                        <input id="phone"
                               name="phone"
                               type="tel"
                               autocomplete="tel"
                               value="{{ old('phone') }}"
                               required
                               class="appearance-none rounded-lg relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 focus:z-10 sm:text-sm transition duration-150 ease-in-out @error('phone') border-red-300 @enderror"
                               placeholder="+91XXXXXXXXXX"
                               oninput="validatePhoneField(this)">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M2 3a1 1 0 011-1h2a1 1 0 011 .883L6.25 6.5a1 1 0 01-.445.964l-1.5.9a11.04 11.04 0 005.332 5.332l.9-1.5a1 1 0 01.964-.445L17 12a1 1 0 01.883 1v2a1 1 0 01-1 1A15 15 0 012 4a1 1 0 010-1z" />
                            </svg>
                        </div>
                    </div>
                    <p id="phone-validation" class="hidden mt-2 text-sm text-red-600">Include country code (e.g. +91) followed by 7-12 digits.</p>
                    @error('phone')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="sr-only">Password</label>
                    <div class="relative">
                        <input id="password"
                               name="password"
                               type="password"
                               required
                               autocomplete="new-password"
                               class="appearance-none rounded-lg relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 focus:z-10 sm:text-sm transition duration-150 ease-in-out @error('password') border-red-300 @enderror"
                               placeholder="Password">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="sr-only">Confirm Password</label>
                    <div class="relative">
                        <input id="password_confirmation"
                               name="password_confirmation"
                               type="password"
                               required
                               autocomplete="new-password"
                               class="appearance-none rounded-lg relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 focus:z-10 sm:text-sm transition duration-150 ease-in-out"
                               placeholder="Confirm Password">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-3">
                <p class="text-sm text-gray-600">By registering, you agree to our Terms of Service and Privacy Policy.</p>
                <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150 ease-in-out">
                    Register
                </button>
            </div>
        </form>

        <div class="mt-8 text-center">
            <a href="{{ route('login') }}" class="text-sm font-medium text-red-600 hover:text-red-500">
                Already have an account? Sign in
            </a>

            <div class="mt-3 text-xs text-gray-500">
                Powered & Developed by
                <a href="https://www.enginerds.in" target="_blank" class="text-red-600 font-semibold hover:text-red-800">
                    EngiNerds
                </a>
            </div>
        </div>
    </div>

    <!-- Right Side - Image -->
    <div class="hidden md:block md:w-1/2 bg-cover bg-center" style="background-image: url('https://yogatimewithprachi.com/wp-content/uploads/2025/09/m2o94kfsycun9xlphgwq.webp')">
        <div class="h-full w-full bg-black bg-opacity-30 flex items-center justify-center p-8">
            <div class="text-white text-center">
                <h2 class="text-3xl font-bold mb-4">Welcome to Yoga Time</h2>
                <p class="text-lg">Find your inner peace and balance with our expert yoga sessions</p>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    const NAME_REGEX = /^[\p{L}\s.]+$/u;
    const PHONE_REGEX = /^\+\d{1,3}\d{7,12}$/;

    function toggleValidation(messageEl, isValid) {
        if (!messageEl) return;
        if (isValid) {
            messageEl.classList.add('hidden');
        } else {
            messageEl.classList.remove('hidden');
        }
    }

    window.validateNameField = function(input) {
        const messageEl = document.getElementById('name-validation');
        const isValid = NAME_REGEX.test((input.value || '').trim());
        toggleValidation(messageEl, !input.value || isValid);
        input.classList.toggle('border-red-300', input.value && !isValid);
    };

    window.validateEmailField = function(input) {
        const messageEl = document.getElementById('email-validation');
        const isValid = input.validity.valid;
        toggleValidation(messageEl, !input.value || isValid);
        input.classList.toggle('border-red-300', input.value && !isValid);
    };

    window.validatePhoneField = function(input) {
        const messageEl = document.getElementById('phone-validation');
        const isValid = PHONE_REGEX.test((input.value || '').trim());
        toggleValidation(messageEl, !input.value || isValid);
        input.classList.toggle('border-red-300', input.value && !isValid);
    };

    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');

        if (nameInput) {
            nameInput.addEventListener('blur', function() { validateNameField(nameInput); });
            validateNameField(nameInput);
        }

        if (emailInput) {
            emailInput.addEventListener('blur', function() { validateEmailField(emailInput); });
            validateEmailField(emailInput);
        }

        if (phoneInput) {
            phoneInput.addEventListener('blur', function() { validatePhoneField(phoneInput); });
            validatePhoneField(phoneInput);
        }
    });
})();
</script>

@endsection
