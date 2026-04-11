<form method="post" action="{{ route('profile.update') }}" class="space-y-6">
    @csrf
    @method('patch')

    <!-- Name Field -->
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
            Full Name <span class="text-red-500">*</span>
        </label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <input type="text" 
                   name="name" 
                   id="name" 
                   value="{{ config('app.demo_mode') ? 'Demo User ' . rand(100, 999) : old('name', $user->name) }}"
                   {{ config('app.demo_mode') ? 'disabled' : '' }}
                   required
                   autofocus
                   class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('name') border-red-300 @enderror {{ config('app.demo_mode') ? 'bg-gray-100' : '' }}"
                   placeholder="Enter your full name"
                   oninput="validateNameField(this)">
        </div>
        <p id="name-validation" class="hidden mt-1 text-sm text-red-600 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            Only alphabets, spaces, apostrophes, and hyphens are allowed.
        </p>
        @error('name')
            <p class="mt-1 text-sm text-red-600 flex items-center">
                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                {{ $message }}
            </p>
        @enderror
    </div>

    <!-- Email Field -->
    <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
            Email Address <span class="text-red-500">*</span>
            <span class="text-xs text-gray-500 font-normal">(Cannot be changed)</span>
        </label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <input type="email" 
                   name="email" 
                   id="email" 
                   value="{{ config('app.demo_mode') ? 'demo' . rand(100, 999) . '@example.com' : old('email', $user->email) }}"
                   readonly
                   disabled
                   class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('email') border-red-300 @enderror bg-gray-50"
                   placeholder="your.email@example.com">
        </div>
        @error('email')
            <p class="mt-1 text-sm text-red-600 flex items-center">
                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                {{ $message }}
            </p>
        @enderror

        <!-- Email Verification Status -->
        <div class="mt-3">
            @if ($user->hasVerifiedEmail())
                <div class="flex items-center p-3 bg-green-50 border border-green-200 rounded-lg">
                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-sm font-medium text-green-700">Email Verified ✓</span>
                </div>
            @else
                <div class="p-4 bg-yellow-50 border-l-4 border-yellow-400 rounded-lg">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3 flex-1">
                            <p class="text-sm font-medium text-yellow-800">
                                Your email address is not verified
                            </p>
                            <p class="text-xs text-yellow-700 mt-1">
                                Please verify your email to access all features
                            </p>
                            <form method="post" action="{{ route('profile.send-verification') }}" class="mt-3">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    Send Verification Email
                                </button>
                            </form>

@push('scripts')
<script>
(function() {
    const ALPHA_REGEX = /^[\p{L}\s'-]+$/u;
    const PHONE_REGEX = /^\+\d{1,3}\d{7,12}$/;

    function setValidationState(input, messageEl, isValid) {
        if (!messageEl) return;
        if (isValid || !input.value.trim()) {
            messageEl.classList.add('hidden');
            input.classList.remove('border-red-300', 'focus:border-red-500', 'focus:ring-red-500');
        } else {
            messageEl.classList.remove('hidden');
            input.classList.add('border-red-300', 'focus:border-red-500', 'focus:ring-red-500');
        }
    }

    window.validateNameField = function(input) {
        const messageEl = document.getElementById('name-validation');
        const isValid = ALPHA_REGEX.test(input.value.trim());
        setValidationState(input, messageEl, isValid);
    };

    window.validatePhoneField = function(input) {
        const messageEl = document.getElementById('phone-validation');
        if (!input.value.trim()) {
            setValidationState(input, messageEl, true);
            return;
        }
        const isValid = PHONE_REGEX.test(input.value.trim());
        setValidationState(input, messageEl, isValid);
    };

    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('name');
        const phoneInput = document.getElementById('phone');

        if (nameInput) {
            nameInput.addEventListener('blur', function() {
                validateNameField(nameInput);
            });
            validateNameField(nameInput);
        }

        if (phoneInput) {
            phoneInput.addEventListener('blur', function() {
                validatePhoneField(phoneInput);
            });
            validatePhoneField(phoneInput);
        }
    });
})();
</script>
@endpush
                            @if (session('status') === 'verification-link-sent')
                                <p class="mt-2 text-sm font-medium text-green-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Verification email sent! Check your inbox.
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Phone Number -->
    <div>
        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
            Phone Number <span class="text-red-500 text-xs">*</span>
        </label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
            </div>
            <input type="tel" 
                   name="phone" 
                   id="phone" 
                   value="{{ config('app.demo_mode') ? '+91-XXXXX-' . rand(10000, 99999) : old('phone', $user->phone ?? '') }}"
                   {{ config('app.demo_mode') ? 'disabled' : '' }}
                   required
                   class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors {{ config('app.demo_mode') ? 'bg-gray-100' : '' }}"
                   placeholder="+1 (555) 000-0000"
                   oninput="validatePhoneField(this)">
        </div>
        <p id="phone-validation" class="hidden mt-1 text-sm text-red-600 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            Enter a valid phone number with country code (e.g. +91XXXXXXXXXX).
        </p>
    </div>

    <!-- Bio/Description (Optional) -->
    <div>
        <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">
            Bio <span class="text-gray-400 text-xs">(Optional)</span>
        </label>
        <textarea name="bio" 
                  id="bio" 
                  rows="4"
                  class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none"
                  placeholder="Tell us a bit about yourself...">{{ old('bio', $user->bio ?? '') }}</textarea>
        <p class="mt-1 text-xs text-gray-500">Brief description for your profile. Maximum 500 characters.</p>
    </div>

    <!-- Action Buttons -->
    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
        <div class="text-sm text-gray-500">
            <span class="text-red-500">*</span> Required fields
        </div>
        <div class="flex items-center gap-3">
            <button type="button" 
                    onclick="window.location.reload()"
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                Cancel
            </button>
            <button type="submit"
                    class="px-6 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors shadow-sm">
                <span class="flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Save Changes
                </span>
            </button>
        </div>
    </div>

    @if (session('status') === 'profile-updated')
        <div class="p-4 bg-green-50 border-l-4 border-green-400 rounded-lg">
            <div class="flex items-center">
                <svg class="h-5 w-5 text-green-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <p class="text-sm font-medium text-green-800">Profile updated successfully!</p>
            </div>
        </div>
    @endif
</form>