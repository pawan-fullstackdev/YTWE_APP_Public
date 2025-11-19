@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.user')

@section('page-title', 'Profile Settings')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-lg shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold flex items-center">
                    <i class="fas fa-user-circle mr-3"></i>
                    Profile Settings
                </h1>
                <p class="mt-2 text-red-100">Manage your account information and preferences</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-cog text-6xl text-white opacity-20"></i>
            </div>
        </div>
    </div>

    <!-- Email Verification Warning -->
    @if(!auth()->user()->hasVerifiedEmail())
        <div class="bg-red-50 border-l-4 border-red-500 p-6 rounded-r-lg shadow-md">
            <div class="flex items-start">
                <i class="fas fa-lock text-red-600 text-2xl mr-4 mt-1"></i>
                <div>
                    <h3 class="font-bold text-red-900 text-lg">Profile Locked - Email Verification Required</h3>
                    <p class="text-red-800 mt-2">
                        You cannot update your profile information, upload photos, or change your password until you verify your email address.
                    </p>
                    <p class="text-red-700 mt-2 text-sm">
                        Check your inbox for the verification email we sent to <strong>{{ auth()->user()->email }}</strong>
                    </p>
                    <form method="POST" action="{{ route('verification.send') }}" class="mt-4">
                        @csrf
                        <button type="submit" class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium">
                            <i class="fas fa-envelope mr-2"></i> Resend Verification Email
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 {{ !auth()->user()->hasVerifiedEmail() ? 'opacity-50 pointer-events-none' : '' }}">
        <!-- Left Column - Profile Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Profile Information Card -->
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">Profile Information</h2>
                    <p class="text-sm text-gray-500">Update your account's profile information. (Email cannot be changed)</p>
                </div>
                <div class="p-6">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password Card -->
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">Update Password</h2>
                    <p class="text-sm text-gray-500">Ensure your account is using a long, random password to stay secure.</p>
                </div>
                <div class="p-6">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>

        <!-- Right Column - Profile Picture -->
        <div class="space-y-6">
            <!-- Profile Picture Card -->
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">Profile Picture</h2>
                </div>
                <div class="p-6 text-center">
                    <form id="profile-photo-form" action="{{ route('profile.photo') }}" method="POST" enctype="multipart/form-data" class="text-center">
                        @csrf
                        <div class="mx-auto h-32 w-32 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden mb-4">
                            @if(auth()->user()->profile_photo_path)
                                <img id="profile-photo-preview" src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" alt="Profile Photo" class="h-full w-full object-cover">
                            @else
                                <svg id="default-avatar" class="h-20 w-20 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.67 0 8.997 1.701 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            @endif
                        </div>
                        <div class="relative">
                            <label class="cursor-pointer">
                                <span class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                                    Change Photo
                                    <input type="file" name="photo" class="hidden" accept="image/*" onchange="previewImage(this)">
                                </span>
                            </label>
                            <div id="upload-spinner" class="hidden absolute inset-0 flex items-center justify-center">
                                <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </div>
                        </div>
                        <p class="mt-2 text-xs text-gray-500">JPG, GIF or PNG. Max size of 2MB</p>
                        @error('photo')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


@push('scripts')
<script>
// Make sure all functions are defined in the global scope
window.previewImage = function(input) {
    console.log('previewImage called');
    if (input.files && input.files[0]) {
        const file = input.files[0];
        console.log('File selected:', file.name, 'Size:', file.size, 'Type:', file.type);
        
        const reader = new FileReader();
        const spinner = document.getElementById('upload-spinner');
        const defaultAvatar = document.getElementById('default-avatar');
        
        // Show loading state
        if (spinner) {
            console.log('Showing spinner');
            spinner.classList.remove('hidden');
        }
        
        // Show preview immediately for better UX
        reader.onload = function(e) {
            console.log('FileReader loaded file successfully');
            let preview = document.getElementById('profile-photo-preview');
            if (!preview) {
                console.log('Creating new preview image element');
                preview = document.createElement('img');
                preview.id = 'profile-photo-preview';
                preview.className = 'h-full w-full object-cover';
                preview.alt = 'Profile Photo';
                const container = document.querySelector('.mx-auto.h-32.w-32');
                if (container) {
                    console.log('Appending preview to container');
                    container.prepend(preview);
                }
            }
            preview.src = e.target.result;
            if (defaultAvatar) defaultAvatar.classList.add('hidden');
            preview.classList.remove('hidden');
            
            // Start upload after preview is shown
            uploadPhoto(file, input);
        };
        
        reader.onerror = function(error) {
            console.error('FileReader error:', error);
            showStatusPopup('Error reading the file. Please try another image.', 'error');
            if (spinner) spinner.classList.add('hidden');
            input.value = '';
        };
        
        console.log('Starting to read file as data URL');
        reader.readAsDataURL(file);
    } else {
        console.error('No file selected or File API not supported');
        showStatusPopup('No file selected or your browser does not support file uploads.', 'error');
    }
};

window.uploadPhoto = function(file, input) {
    console.log('uploadPhoto called');
    const spinner = document.getElementById('upload-spinner');
    const defaultAvatar = document.getElementById('default-avatar');
    const formData = new FormData();
    
    // Show spinner and disable the file input
    if (spinner) spinner.classList.remove('hidden');
    const fileInput = document.querySelector('input[type="file"]');
    if (fileInput) fileInput.disabled = true;
    
    // Clear any previous error messages
    const errorElements = document.querySelectorAll('.text-red-500');
    errorElements.forEach(el => el.remove());
    
    // Add CSRF token and file to form data
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    formData.append('photo', file);
    
    // Show a loading message
    showStatusPopup('Uploading your photo...', 'info');
    
    fetch('{{ route("profile.photo") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        credentials: 'same-origin'
    })
    .then(handleResponse)
    .then(handleSuccess)
    .catch(error => {
        console.error('Upload error:', error);
        handleError(error);
        // Reset the file input on error
        if (input) input.value = '';
        // Show default avatar if upload fails
        const preview = document.getElementById('profile-photo-preview');
        if (preview) preview.remove();
        if (defaultAvatar) defaultAvatar.classList.remove('hidden');
    })
    .finally(() => {
        // Hide spinner and re-enable file input
        if (spinner) spinner.classList.add('hidden');
        if (fileInput) fileInput.disabled = false;
    });
};

window.handleResponse = function(response) {
    if (!response.ok) {
        return response.json().then(err => { 
            throw new Error(err.message || 'Failed to upload photo'); 
        });
    }
    return response.json();
};

window.handleSuccess = function(data) {
    console.log('Upload successful:', data);
    showStatusPopup('Profile photo updated successfully!', 'success');
    
    // Update the profile photo preview with cache-busting
    const preview = document.getElementById('profile-photo-preview');
    const defaultAvatar = document.getElementById('default-avatar');
    
    if (data.photo_url) {
        if (preview) {
            // Add cache-busting parameter
            preview.src = data.photo_url + '?t=' + new Date().getTime();
        } else {
            const newPreview = document.createElement('img');
            newPreview.id = 'profile-photo-preview';
            newPreview.className = 'h-full w-full object-cover';
            newPreview.alt = 'Profile Photo';
            newPreview.src = data.photo_url + '?t=' + new Date().getTime();
            const container = document.querySelector('.mx-auto.h-32.w-32');
            if (container) {
                if (defaultAvatar) defaultAvatar.classList.add('hidden');
                container.prepend(newPreview);
            }
        }
        
        // Ensure the preview is visible
        if (defaultAvatar) defaultAvatar.classList.add('hidden');
        if (preview) preview.classList.remove('hidden');
    }
};

window.handleError = function(error) {
    console.error('Error:', error);
    const errorMessage = error.message || 'An error occurred while updating your profile photo.';
    showStatusPopup(errorMessage, 'error');
};

window.showStatusPopup = function(message, type = 'success') {
    console.log('Showing status:', type, message);
    // Remove any existing status popups
    const existingPopup = document.getElementById('status-popup');
    if (existingPopup) {
        existingPopup.remove();
    }
    
    // Create status popup element
    const popup = document.createElement('div');
    popup.id = 'status-popup';
    popup.className = `fixed bottom-4 right-4 px-6 py-4 rounded-lg shadow-lg text-white ${
        type === 'success' ? 'bg-green-500' : 
        type === 'error' ? 'bg-red-500' : 
        type === 'info' ? 'bg-blue-500' : 'bg-gray-500'
    }`;
    popup.textContent = message;
    
    // Add to document
    document.body.appendChild(popup);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (popup && popup.parentNode) {
            popup.classList.add('opacity-0', 'transition-opacity', 'duration-500');
            setTimeout(() => {
                if (popup && popup.parentNode) {
                    popup.remove();
                }
            }, 500);
        }
    }, 5000);
};

// Initialize event listeners when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('Profile photo script initialized');
    
    // Set up file input change event
    const fileInput = document.querySelector('input[type="file"][name="photo"]');
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            window.previewImage(this);
        });
    }
});
</script>
@endpush

@endsection
