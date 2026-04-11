@extends('layouts.user')

@section('page-title', 'Start Your Journey')

@section('content')
<div class="space-y-10 pb-12">

    {{-- Hero Section: Connection & Action --}}
    <div class="bg-gradient-to-br from-rose-50 via-white to-rose-50 rounded-2xl shadow-sm border border-rose-100 overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
            {{-- Left: Personal Connection --}}
            <div class="p-8 md:p-12 flex flex-col justify-center">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-xs font-bold uppercase tracking-wider w-fit mb-6">
                    <i class="fas fa-heart"></i> Welcome to {{ config('app.name') }}
                </div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight mb-4">
                    Let's start your wellness journey today.
                </h1>
                <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                    Hi, I'm <span class="font-semibold text-gray-900">{{ $yogaConfig['instructor']['name'] }}</span>. 
                    {{ $yogaConfig['instructor']['bio'] }}
                </p>
                <p class="text-sm text-gray-500 italic mb-8 border-l-4 border-rose-200 pl-4">
                    "{{ $yogaConfig['instructor']['philosophy'] }}"
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <button type="button"
                            onclick="window.dispatchEvent(new CustomEvent('open-trial-modal'))"
                            class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-rose-600 hover:bg-rose-700 text-white text-lg font-semibold rounded-xl shadow-lg shadow-rose-200 transition transform hover:-translate-y-0.5">
                        <i class="fas fa-calendar-check"></i>
                        Book Free Trial Class
                    </button>
                    <a href="{{ route('user.subscription') }}" 
                       class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 font-semibold rounded-xl transition">
                        View All Plans
                    </a>
                </div>
                
                <div class="mt-8 flex items-center gap-6 text-sm text-gray-500">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-certificate text-rose-400"></i>
                        <span>{{ $yogaConfig['instructor']['title'] }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-users text-rose-400"></i>
                        <span>{{ $yogaConfig['instructor']['students'] }}</span>
                    </div>
                </div>
            </div>

            {{-- Right: Welcome Image --}}
            <div class="relative bg-rose-50 h-[300px] lg:h-auto overflow-hidden group">
                <img src="{{ asset('storage/founder_message_thumb.jpg') }}" 
                     alt="Wellness Journey" 
                     class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                {{-- Overlay Gradient for professional look --}}
                <div class="absolute inset-0 bg-gradient-to-r from-rose-50/20 to-transparent pointer-events-none"></div>
            </div>
        </div>
    </div>

    {{-- Social Proof Bar (Scrollable) --}}
    <div class="relative group">
        <div class="flex overflow-x-auto gap-6 pb-4 snap-x snap-mandatory hide-scrollbar" style="scrollbar-width: none; -ms-overflow-style: none;">
            @foreach($yogaConfig['testimonials'] as $testimonial)
                <div class="flex-shrink-0 w-80 md:w-96 snap-center bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex text-yellow-400 mb-3 text-sm">
                        @for($i = 0; $i < $testimonial['rating']; $i++)
                            <i class="fas fa-star"></i>
                        @endfor
                    </div>
                    <p class="text-gray-600 italic mb-4 text-sm line-clamp-3">"{{ $testimonial['text'] }}"</p>
                    <div class="flex items-center justify-between mt-auto">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center text-rose-600 font-bold text-xs">
                                {{ substr($testimonial['name'], 0, 1) }}
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900 text-sm">{{ $testimonial['name'] }}</div>
                                <div class="text-xs text-gray-500">{{ $testimonial['role'] }}</div>
                            </div>
                        </div>
                        @if(!empty($testimonial['profile_url']) && $testimonial['profile_url'] !== '#')
                            <a href="{{ $testimonial['profile_url'] }}" target="_blank" class="text-gray-400 hover:text-rose-600 transition">
                                <i class="fab fa-linkedin text-lg"></i>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        {{-- Fade effect on sides --}}
        <div class="absolute inset-y-0 right-0 w-12 bg-gradient-to-l from-gray-100 to-transparent pointer-events-none"></div>
    </div>

    {{-- Recent Recordings (New for Onboarding) --}}
    @if(isset($availableRecordings) && $availableRecordings->isNotEmpty())
    <div class="bg-white rounded-2xl shadow-sm border border-rose-100 overflow-hidden mb-10">
        <div class="px-6 py-4 border-b border-gray-100 bg-rose-50/50 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-rose-100 flex items-center justify-center text-rose-600 text-sm">
                        <i class="fas fa-video"></i>
                    </span>
                    Recent Class Recordings
                </h2>
                <p class="text-xs text-gray-500 mt-1 ml-10">Missed a live session? Catch up here. (Last 48 hours)</p>
            </div>
            <a href="{{ route('user.subscription') }}" class="text-xs font-bold text-rose-600 hover:text-rose-700 uppercase">Unlock Full Access</a>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($availableRecordings as $recording)
                <div class="flex flex-col bg-white border border-gray-100 rounded-xl hover:shadow-md transition group h-full">
                    <div class="p-4 flex-1">
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-rose-50 flex items-center justify-center group-hover:bg-rose-100 transition">
                                <i class="fas fa-play text-rose-500 text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-sm font-bold text-gray-900 line-clamp-2" title="{{ $recording->topic ?? optional($recording->meeting)->topic ?? 'Recording' }}">
                                    {{ $recording->topic ?? optional($recording->meeting)->topic ?? 'Recording' }}
                                </h3>
                                <div class="flex items-center gap-3 mt-2 text-xs text-gray-500">
                                    <span><i class="far fa-calendar mr-1"></i> {{ $recording->recorded_at ? \Carbon\Carbon::parse($recording->recorded_at)->setTimezone('Asia/Kolkata')->format('M d') : 'N/A' }}</span>
                                    <span><i class="far fa-clock mr-1"></i> {{ $recording->recorded_at ? \Carbon\Carbon::parse($recording->recorded_at)->setTimezone('Asia/Kolkata')->format('h:i A') : 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="px-4 py-3 bg-gray-50 border-t border-gray-100 rounded-b-xl flex justify-between items-center">
                        @if($recording->user_has_access)
                             <button type="button" 
                               onclick="openVideoModal('{{ $recording->play_url }}', '{{ addslashes($recording->topic ?? optional($recording->meeting)->topic ?? 'Recording') }}', '{{ optional($recording->meeting)->password ?? '' }}')"
                               class="text-xs font-bold text-green-600 hover:text-green-700 flex items-center gap-1">
                                <i class="fas fa-play-circle text-lg"></i> Watch Now
                            </button>
                        @else
                            <button type="button"
                                    onclick="showNoSessionsModal()"
                                    class="text-xs font-bold text-gray-400 hover:text-rose-600 flex items-center gap-1 transition">
                                <i class="fas fa-lock"></i> Unlock Recording
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Main Content Grid: 3 Columns --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        
        {{-- Col 1: Live Class Schedule --}}
        <div class="flex flex-col h-full">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-orange-100 flex items-center justify-center text-orange-600 text-sm">
                        <i class="fas fa-clock"></i>
                    </span>
                    Class Schedule
                </h2>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex-1">
                <div class="divide-y divide-gray-100">
                    @foreach($yogaConfig['schedule'] as $dayGroup => $classes)
                        <div class="p-5">
                            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">{{ $dayGroup }}</h3>
                            <div class="space-y-4">
                                @foreach($classes as $class)
                                    <div class="flex items-start gap-3 group">
                                        <div class="w-10 h-10 rounded-lg bg-gray-50 group-hover:bg-{{ str_replace('text-', '', $class['color']) }}/10 flex items-center justify-center transition-colors">
                                            <i class="{{ $class['icon'] }} {{ $class['color'] }} text-lg"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-900 text-sm">{{ $class['name'] }}</h4>
                                            <p class="text-gray-500 text-xs font-medium">{{ $class['time'] }} (IST)</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="bg-gray-50 px-5 py-3 border-t border-gray-100">
                    <p class="text-xs text-gray-500 flex items-center gap-2">
                        <i class="fas fa-info-circle"></i>
                        Live on Zoom
                    </p>
                </div>
            </div>
        </div>

        {{-- Col 2: Sample Class (Clean Video) --}}
        <div class="flex flex-col h-full">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center text-purple-600 text-sm">
                        <i class="fas fa-play-circle"></i>
                    </span>
                    Sample Class
                </h2>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex-1 flex flex-col">
                <div class="relative aspect-video bg-black w-full">
                    <video 
                        controls 
                        class="absolute inset-0 w-full h-full object-cover"
                        poster="{{ asset('storage/sample_class_thumb.jpg') }}">
                        <source src="{{ asset('storage/sample_class.mp4') }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>

                <div class="p-5 bg-white flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-rose-100 text-rose-700 text-[10px] font-bold uppercase rounded">Free Sample</span>
                        <span class="text-xs text-gray-500">60 Mins</span>
                    </div>
                    <h3 class="font-bold text-gray-900 text-base">Full Body Flow Session</h3>
                </div>
            </div>
        </div>

        {{-- Col 3: Instructor Profile (Compact Height) --}}
        <div class="flex flex-col h-full">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-rose-100 flex items-center justify-center text-rose-600 text-sm">
                        <i class="fas fa-user-circle"></i>
                    </span>
                    Your Instructor
                </h2>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex-1 flex flex-col p-5">
                {{-- Top: Header --}}
                <div class="flex gap-3 items-center mb-3">
                    <div class="flex-shrink-0">
                        <div onclick="openImageModal('{{ asset($yogaConfig['instructor']['profile_image_url']) }}')" class="block w-12 h-12 rounded-full cursor-pointer hover:scale-105 transition shadow-sm">
                            <img src="{{ asset($yogaConfig['instructor']['profile_image_url']) }}" alt="{{ $yogaConfig['instructor']['name'] }}" class="w-full h-full rounded-full object-cover">
                        </div>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-gray-900 leading-tight">{{ $yogaConfig['instructor']['name'] }}</h3>
                        <p class="text-[10px] text-rose-600 font-bold uppercase tracking-wider">{{ $yogaConfig['instructor']['title'] }}</p>
                    </div>
                </div>

                {{-- Bio (Continuous) --}}
                <div class="mb-4">
                    <p class="text-xs text-gray-500 leading-relaxed text-justify line-clamp-5">
                        {{ $yogaConfig['instructor']['detailed_bio'] }}
                    </p>
                </div>

                {{-- Stats (Rich Cards) --}}
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div class="bg-orange-50 rounded-xl p-3 text-center border border-orange-100">
                        <div class="text-orange-600 mb-1">
                            <i class="fas fa-star text-sm"></i>
                        </div>
                        <div class="text-xs font-bold text-orange-900 leading-tight">
                            {{ $yogaConfig['instructor']['experience'] }}
                        </div>
                        <div class="text-[10px] font-medium text-orange-700">
                            of Experience
                        </div>
                    </div>
                    <div class="bg-rose-50 rounded-xl p-3 text-center border border-rose-100">
                        <div class="text-rose-600 mb-1">
                            <i class="fas fa-users text-sm"></i>
                        </div>
                        <div class="text-xs font-bold text-rose-900 leading-tight">
                            5000+
                        </div>
                        <div class="text-[10px] font-medium text-rose-700">
                            Happy Students
                        </div>
                    </div>
                </div>

                {{-- Bottom: Actions --}}
                <div class="mt-auto space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <a href="{{ $yogaConfig['instructor']['contact']['whatsapp'] }}" target="_blank" class="flex-1 py-2 bg-green-50 text-green-600 rounded-lg text-[10px] font-bold hover:bg-green-100 transition flex items-center justify-center gap-1.5" title="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                            <span>Chat</span>
                        </a>
                        <a href="{{ $yogaConfig['instructor']['contact']['email'] }}" class="flex-1 py-2 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-bold hover:bg-blue-100 transition flex items-center justify-center gap-1.5" title="Email">
                            <i class="fas fa-envelope"></i>
                            <span>Email</span>
                        </a>
                        <a href="{{ $yogaConfig['instructor']['contact']['phone'] }}" class="flex-1 py-2 bg-purple-50 text-purple-600 rounded-lg text-[10px] font-bold hover:bg-purple-100 transition flex items-center justify-center gap-1.5" title="Call">
                            <i class="fas fa-phone"></i>
                            <span>Call</span>
                        </a>
                    </div>
                    
                    <a href="{{ route('user.subscription') }}" class="block w-full py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-center rounded-xl font-bold text-xs transition shadow-md shadow-rose-200 transform hover:-translate-y-0.5">
                        View Membership Plans
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- Win-Back / Final CTA --}}
    <div class="bg-gray-900 rounded-2xl shadow-lg overflow-hidden relative">
        <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-rose-500 rounded-full opacity-20 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-40 h-40 bg-blue-500 rounded-full opacity-20 blur-3xl"></div>
        
        <div class="relative p-8 md:p-10 flex flex-col md:flex-row items-center justify-between gap-6 text-center md:text-left">
            <div>
                <h2 class="text-2xl font-bold text-white mb-2">Ready to commit to your health?</h2>
                <p class="text-gray-400 max-w-xl">Join our community of dedicated practitioners and transform your mind and body with regular practice.</p>
            </div>
            <div class="flex-shrink-0">
                <a href="{{ route('user.subscription') }}" class="inline-flex items-center justify-center px-6 py-3 bg-white text-gray-900 font-bold rounded-xl hover:bg-gray-100 transition shadow-lg">
                    Get Full Access
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>

</div>

{{-- Reusing the existing No Sessions Modal logic --}}
<div id="noSessionsModal" class="hidden fixed inset-0 bg-gray-900/60 backdrop-blur-sm overflow-y-auto h-full w-full z-50 flex items-center justify-center">
    <div class="relative p-6 border w-full max-w-sm shadow-2xl rounded-2xl bg-white mx-4">
        <div class="text-center">
            <div class="w-16 h-16 bg-rose-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-lock text-rose-600 text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Unlock Full Access</h3>
            <p class="text-sm text-gray-600 mt-2 mb-6">
                Purchase a plan to access our complete library of past recordings and join live sessions.
            </p>
            <div class="space-y-3">
                <a href="{{ route('user.subscription') }}"
                   class="block w-full px-4 py-3 bg-rose-600 text-white rounded-xl hover:bg-rose-700 transition font-bold shadow-lg shadow-rose-200">
                    View Plans
                </a>
                <button type="button"
                        onclick="closeNoSessionsModal()"
                        class="block w-full px-4 py-3 bg-gray-50 text-gray-600 rounded-xl hover:bg-gray-100 transition font-semibold">
                    Maybe Later
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Video Modal (Admin Style) --}}
<div id="videoModal" class="hidden fixed inset-0 bg-black bg-opacity-75 overflow-y-auto h-full w-full z-[70] flex items-center justify-center">
    <div class="relative w-full max-w-6xl mx-auto p-6">
        <div class="bg-white rounded-lg shadow-2xl overflow-hidden">
            {{-- Simple Header - One Line --}}
            <div class="bg-red-50 border-b-2 border-red-200 px-6 py-3 flex items-center justify-between">
                <div class="flex items-center space-x-4 flex-1">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-video text-red-600"></i>
                        <span id="videoModalTitle" class="font-semibold text-gray-800">Recording</span>
                    </div>
                    
                    {{-- Password Display - Inline --}}
                    <div id="passwordSection" style="display: none;" class="flex items-center space-x-2 ml-4 pl-4 border-l-2 border-red-300">
                        <span class="text-sm text-gray-600">Passcode:</span>
                        <code id="passwordDisplay" class="bg-white border border-red-300 text-red-600 px-3 py-1 rounded font-mono text-sm font-bold"></code>
                        <button onclick="copyPassword()" class="text-red-600 hover:text-red-700 transition" title="Copy Password">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
                
                <button onclick="closeVideoModal()" class="text-gray-400 hover:text-gray-600 transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            {{-- Video Player --}}
            <div class="relative aspect-video bg-black">
                <iframe id="videoFrame" src="" class="w-full h-full border-0" allow="autoplay; fullscreen; microphone; camera" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>

{{-- Image Modal --}}
<div id="imageModal" class="fixed inset-0 z-[60] hidden flex items-center justify-center bg-black/90 backdrop-blur-sm transition-opacity duration-300" onclick="closeImageModal()">
    <div class="relative max-w-4xl max-h-[90vh] p-2">
        <button class="absolute -top-10 right-0 text-white text-3xl hover:text-gray-300 transition" onclick="closeImageModal()">&times;</button>
        <img id="modalImage" src="" class="max-w-full max-h-[85vh] rounded-lg shadow-2xl transform scale-95 transition-transform duration-300" onclick="event.stopPropagation()">
    </div>
</div>

<script>
function showNoSessionsModal() {
    document.getElementById('noSessionsModal').classList.remove('hidden');
}

function closeNoSessionsModal() {
    document.getElementById('noSessionsModal').classList.add('hidden');
}

// Image Modal Functions
function openImageModal(src) {
    const modal = document.getElementById('imageModal');
    const img = document.getElementById('modalImage');
    img.src = src;
    modal.classList.remove('hidden');
}

function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
}

// --- Video Modal Functions (Admin Style) ---
let currentPassword = '';

function openVideoModal(url, title, password = '') {
    currentPassword = password;
    
    // Set title
    document.getElementById('videoModalTitle').textContent = title;
    
    // Handle password - ALWAYS SHOW if exists
    if (password && password.trim() !== '') {
        // Try to append password to URL
        const separator = url.includes('?') ? '&' : '?';
        const urlWithPassword = `${url}${separator}pwd=${encodeURIComponent(password)}`;
        document.getElementById('videoFrame').src = urlWithPassword;
        
        // ALWAYS Show password section
        document.getElementById('passwordDisplay').textContent = password;
        document.getElementById('passwordSection').style.display = 'flex';
    } else {
        document.getElementById('videoFrame').src = url;
        document.getElementById('passwordSection').style.display = 'none';
    }
    
    // Show modal
    document.getElementById('videoModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeVideoModal() {
    document.getElementById('videoModal').classList.add('hidden');
    document.getElementById('videoFrame').src = '';
    document.getElementById('passwordSection').style.display = 'none';
    document.body.style.overflow = 'auto';
    currentPassword = '';
}

function copyPassword() {
    const password = currentPassword;
    if (password) {
        navigator.clipboard.writeText(password).then(() => {
            // Show success feedback
            const btn = event.target.closest('button');
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check text-green-600"></i>';
            
            setTimeout(() => {
                btn.innerHTML = originalHTML;
            }, 2000);
        });
    }
}

// Close modal when clicking outside
window.onclick = function(event) {
    const noSessionsModal = document.getElementById('noSessionsModal');
    const videoModal = document.getElementById('videoModal');
    
    if (event.target == noSessionsModal) {
        closeNoSessionsModal();
    }
    if (event.target == videoModal) {
        closeVideoModal();
    }
}

// Close on Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeVideoModal();
        closeNoSessionsModal();
        closeImageModal();
    }
});
</script>

@endsection

