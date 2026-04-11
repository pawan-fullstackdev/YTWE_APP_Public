@extends('layouts.guest-yoga')

@section('content')
<div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row">
    <!-- Left Side - OTP Form -->
    <div class="w-full md:w-1/2 p-8">
        <div class="text-center mb-8">
            <img src="{{ asset('storage/YTWE-Color-Logo.png') }}" 
                 alt="{{ config('app.name') }} Logo" 
                 class="mx-auto h-24 w-auto">
            <h2 class="mt-4 text-3xl font-bold text-gray-900">Verify Your Identity</h2>
            <p class="mt-1 text-sm text-gray-600">We've sent a 6-digit code to</p>
            <p class="mt-1 text-sm font-semibold text-red-600">{{ $email }}</p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-r-md">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-green-700">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-md">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-red-700">{{ $errors->first() }}</p>
                    </div>
                </div>
            </div>
        @endif

        <form class="space-y-6" action="{{ route('two-factor.verify') }}" method="POST" id="otp-form">
            @csrf
            
            <!-- OTP Input Boxes -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-3 text-center">Enter Verification Code</label>
                <div class="flex justify-center gap-2" id="otp-container">
                    <input type="text" maxlength="1" class="otp-input w-12 h-14 text-center text-2xl font-bold border-2 border-gray-300 rounded-lg focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all" data-index="0">
                    <input type="text" maxlength="1" class="otp-input w-12 h-14 text-center text-2xl font-bold border-2 border-gray-300 rounded-lg focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all" data-index="1">
                    <input type="text" maxlength="1" class="otp-input w-12 h-14 text-center text-2xl font-bold border-2 border-gray-300 rounded-lg focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all" data-index="2">
                    <span class="flex items-center text-gray-400 text-2xl">-</span>
                    <input type="text" maxlength="1" class="otp-input w-12 h-14 text-center text-2xl font-bold border-2 border-gray-300 rounded-lg focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all" data-index="3">
                    <input type="text" maxlength="1" class="otp-input w-12 h-14 text-center text-2xl font-bold border-2 border-gray-300 rounded-lg focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all" data-index="4">
                    <input type="text" maxlength="1" class="otp-input w-12 h-14 text-center text-2xl font-bold border-2 border-gray-300 rounded-lg focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all" data-index="5">
                </div>
                <input type="hidden" name="code" id="code-input">
                
                <!-- Timer -->
                <div class="mt-4 text-center">
                    <div class="inline-flex items-center px-4 py-2 bg-gray-100 rounded-full">
                        <svg class="w-4 h-4 text-gray-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="text-sm text-gray-600">Code expires in </span>
                        <span id="countdown" class="text-sm font-bold text-red-600 ml-1">10:00</span>
                    </div>
                </div>
            </div>

            <!-- Remember Device -->
            <div class="flex items-center justify-center">
                <input id="remember_device" 
                       name="remember_device" 
                       type="checkbox" 
                       value="1"
                       class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                <label for="remember_device" class="ml-2 block text-sm text-gray-900 cursor-pointer">
                    Remember this device for 30 days
                </label>
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit" id="verify-btn" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150 ease-in-out disabled:opacity-50 disabled:cursor-not-allowed">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-red-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    Verify & Continue
                </button>
            </div>
        </form>
        
        <!-- Resend & Logout -->
        <div class="mt-8 text-center space-y-3">
            <p class="text-sm text-gray-600">Didn't receive the code?</p>
            <form method="POST" action="{{ route('two-factor.resend') }}" class="inline">
                @csrf
                <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-500 transition">
                    <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Resend Code
                </button>
            </form>
            
            <div class="pt-2">
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-sm text-gray-500 hover:text-gray-700 transition">
                        <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 9 9 0 01-18 0z"></path>
                        </svg>
                        Back to Login
                    </button>
                </form>
            </div>

            <div class="mt-3 text-xs text-gray-500">
                Powered & Developed by 
                <a href="https://www.enginerds.in" target="_blank" class="text-red-600 font-semibold hover:text-red-800">
                    EngiNerds
                </a>
            </div>
        </div>
    </div>
    
    <!-- Right Side - Security Image -->
    <div class="hidden md:block md:w-1/2 bg-gradient-to-br from-red-600 to-red-800">
        <div class="h-full w-full flex items-center justify-center p-8">
            <div class="text-white text-center">
                <div class="mb-6">
                    <svg class="mx-auto w-24 h-24 text-white opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold mb-4">Secure Access</h2>
                <p class="text-lg opacity-90">Your account is protected with two-factor authentication</p>
                <div class="mt-8 flex justify-center space-x-4">
                    <div class="flex items-center text-sm opacity-80">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        Encrypted
                    </div>
                    <div class="flex items-center text-sm opacity-80">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        Time-limited
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .otp-input {
        caret-color: transparent;
    }
    .otp-input:focus {
        transform: scale(1.05);
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2);
    }
    .otp-input.filled {
        background-color: #fef2f2;
        border-color: #dc2626;
    }
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
    .shake {
        animation: shake 0.3s ease-in-out;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('.otp-input');
    const codeInput = document.getElementById('code-input');
    const form = document.getElementById('otp-form');
    const verifyBtn = document.getElementById('verify-btn');

    // Focus first input
    inputs[0].focus();

    // Handle input
    inputs.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            const value = e.target.value;
            
            // Only allow numbers
            if (!/^\d*$/.test(value)) {
                e.target.value = '';
                return;
            }

            // Add filled class
            if (value) {
                input.classList.add('filled');
            } else {
                input.classList.remove('filled');
            }

            // Move to next input
            if (value && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }

            // Update hidden input
            updateCodeInput();

            // Auto submit when all filled
            if (getCode().length === 6) {
                verifyBtn.focus();
            }
        });

        // Handle backspace
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !input.value && index > 0) {
                inputs[index - 1].focus();
                inputs[index - 1].value = '';
                inputs[index - 1].classList.remove('filled');
            }
        });

        // Handle paste
        input.addEventListener('paste', (e) => {
            e.preventDefault();
            const pastedData = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6);
            
            pastedData.split('').forEach((char, i) => {
                if (inputs[i]) {
                    inputs[i].value = char;
                    inputs[i].classList.add('filled');
                }
            });
            
            updateCodeInput();
            
            if (pastedData.length === 6) {
                verifyBtn.focus();
            } else if (inputs[pastedData.length]) {
                inputs[pastedData.length].focus();
            }
        });
    });

    function getCode() {
        return Array.from(inputs).map(i => i.value).join('');
    }

    function updateCodeInput() {
        codeInput.value = getCode();
    }

    // Form validation
    form.addEventListener('submit', (e) => {
        const code = getCode();
        if (code.length !== 6) {
            e.preventDefault();
            document.getElementById('otp-container').classList.add('shake');
            setTimeout(() => {
                document.getElementById('otp-container').classList.remove('shake');
            }, 300);
        }
    });

    // Countdown timer
    const expiresAt = new Date('{{ $expires_at->toIso8601String() }}');
    const countdownEl = document.getElementById('countdown');
    
    function updateCountdown() {
        const now = new Date();
        const diff = Math.max(0, expiresAt - now);
        const minutes = Math.floor(diff / 60000);
        const seconds = Math.floor((diff % 60000) / 1000);
        
        countdownEl.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
        
        if (diff <= 0) {
            countdownEl.textContent = 'Expired!';
            countdownEl.parentElement.classList.add('bg-red-100');
            verifyBtn.disabled = true;
        } else if (diff < 60000) {
            countdownEl.classList.add('animate-pulse');
        }
    }
    
    updateCountdown();
    setInterval(updateCountdown, 1000);
});
</script>
@endsection
