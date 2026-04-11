@extends('layouts.user')

@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    
    {{-- Welcome Banner --}}
    <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-lg shadow-lg p-6 text-white relative overflow-hidden mb-6">
        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold">Welcome back, {{ Auth::user()->name }}! 🙏</h1>
                <p class="mt-2 text-red-100">
                    @if($activeSubscription)
                        Ready for your next yoga session?
                    @else
                        We miss seeing you on the mat!
                    @endif
                </p>
            </div>
            <div class="flex items-center gap-3">
                 <a href="{{ route('user.subscription') }}" class="px-4 py-2 bg-white/10 hover:bg-white/20 border border-white/30 text-white rounded-lg text-sm font-semibold transition backdrop-blur-sm">
                    <i class="fas fa-crown mr-2"></i> My Plan
                </a>
                <a href="https://wa.me/917875757420" target="_blank" class="px-4 py-2 bg-white text-red-600 hover:bg-red-50 rounded-lg text-sm font-bold shadow-sm transition">
                    <i class="fab fa-whatsapp mr-2"></i> Write to Us
                </a>
            </div>
        </div>
        {{-- Decorative Icon --}}
        <div class="absolute right-0 bottom-0 opacity-10 transform translate-x-1/4 translate-y-1/4">
            <i class="fas fa-om text-9xl text-white"></i>
        </div>
    </div>

    {{-- Stats Row --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        {{-- Streak (New) --}}
        <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-purple-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wide">Current Streak</p>
                    <div class="mt-2 flex items-baseline gap-1">
                        <span class="text-2xl font-bold text-gray-900">{{ Auth::user()->current_streak ?? 0 }}</span>
                        <span class="text-sm text-gray-400">days</span>
                    </div>
                </div>
                <div class="p-2 bg-purple-50 rounded-lg">
                    <i class="fas fa-fire text-purple-500"></i>
                </div>
            </div>
        </div>
        {{-- Sessions Left --}}
        <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-red-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wide">Sessions Left</p>
                    <div class="mt-2 flex items-baseline gap-1">
                        <span class="text-2xl font-bold text-gray-900">
                            {{ $activeSubscription ? $activeSubscription->remaining_sessions : 0 }}
                        </span>
                        @if($activeSubscription)
                         <span class="text-sm text-gray-400">
                             / {{ $activeSubscription->remaining_sessions + ($activeSubscription->sessions_used ?? 0) }}
                         </span>
                        @else
                         <span class="text-xs text-gray-400">-</span>
                        @endif
                    </div>
                </div>
                <div class="p-2 bg-red-50 rounded-lg">
                    <i class="fas fa-ticket-alt text-red-500"></i>
                </div>
            </div>
        </div>

        {{-- Sessions Attended This Month --}}
        <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-orange-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wide">Sessions Attended This Month</p>
                    <div class="mt-2 flex items-baseline gap-1">
                        <span class="text-2xl font-bold text-gray-900">{{ $stats['this_month_attended'] ?? 0 }}</span>
                        <span class="text-sm text-gray-400">sessions</span>
                    </div>
                </div>
                <div class="p-2 bg-orange-50 rounded-lg">
                    <i class="fas fa-calendar-check text-orange-500"></i>
                </div>
            </div>
        </div>

        {{-- Attendance Rate --}}
        <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-green-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wide">Attendance Rate</p>
                    <div class="mt-2">
                        <span class="text-2xl font-bold text-gray-900">{{ $stats['attendance_rate'] }}%</span>
                    </div>
                </div>
                <div class="p-2 bg-green-50 rounded-lg">
                    <i class="fas fa-chart-line text-green-500"></i>
                </div>
            </div>
        </div>

        {{-- Valid Until --}}
        <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-blue-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wide">Valid Until</p>
                    <div class="mt-2">
                        <span class="text-lg font-bold text-gray-900">
                            {{ $activeSubscription ? \Carbon\Carbon::parse($activeSubscription->valid_until)->timezone('Asia/Kolkata')->format('d M \'y') : '-' }}
                        </span>
                    </div>
                </div>
                <div class="p-2 bg-blue-50 rounded-lg">
                    <i class="far fa-calendar-alt text-blue-500"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Left Column (Main Content) --}}
        <div class="lg:col-span-2 space-y-6">
            
            @unless(config('app.demo_mode'))
            {{-- Upcoming Sessions --}}
            <div class="bg-white rounded-lg shadow-sm border-t-4 border-red-500">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="far fa-calendar-check text-red-500"></i> Upcoming Sessions
                    </h3>
                    <a href="{{ route('user.meetings.index') }}" class="text-xs font-bold text-red-500 hover:text-red-700 uppercase">View All</a>
                </div>
                <div class="p-6">
                    @forelse($upcomingMeetings as $meeting)
                        <div class="flex items-start space-x-4 p-4 hover:bg-gray-50 rounded-lg transition mb-3 border border-gray-100">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 rounded-lg bg-red-100 flex items-center justify-center">
                                    <i class="fas fa-spa text-red-600"></i>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ $meeting->topic ?? 'Yoga Session' }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    <i class="far fa-calendar mr-1"></i>
                                    {{ optional($meeting->start_time)->timezone('Asia/Kolkata')->format('M d, Y') ?? 'N/A' }} at {{ optional($meeting->start_time)->timezone('Asia/Kolkata')->format('h:i A') ?? 'N/A' }}
                                </p>
                            </div>
                            {{-- Logic: Show if (Start - 15min) <= Now < End --}}
                            @php
                                $startTime = $meeting->start_time;
                                $endTime = $startTime->copy()->addMinutes($meeting->duration);
                                $windowStart = $startTime->copy()->subMinutes(15);
                                $showJoinButton = $windowStart->lte(now()) && $endTime->gt(now());
                            @endphp

                            @if($showJoinButton)
                                @php
                                    $joinUrl = $meeting->join_url;
                                    // Append password if it exists and is not already in the URL
                                    if (!empty($meeting->password) && !str_contains($joinUrl, 'pwd=')) {
                                        $joinUrl .= (str_contains($joinUrl, '?') ? '&' : '?') . 'pwd=' . $meeting->password;
                                    }
                                    
                                    // Button Text Logic
                                    $btnText = 'Join';
                                    if ($startTime->isPast()) {
                                        $btnText = 'Join (In Progress)';
                                    }
                                @endphp
                                <a href="{{ $joinUrl }}" target="_blank" 
                                   class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition">
                                    {{ $btnText }}
                                </a>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-10">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                                <i class="far fa-calendar-times text-gray-400 text-2xl"></i>
                            </div>
                            <p class="text-gray-500 font-medium">No upcoming sessions scheduled</p>
                            <a href="{{ route('user.meetings.index') }}" class="text-red-500 text-sm font-medium mt-2 inline-block hover:underline">Check Schedule</a>
                        </div>
                    @endforelse
                </div>
            </div>
            @endunless

            @unless(config('app.demo_mode'))
            {{-- Recent Recordings (Preserved Logic) --}}
            <div class="bg-white rounded-lg shadow-sm border-t-4 border-red-500">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-video text-red-500"></i> Recent Recordings
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">Last 48 hours only • Costs 1 session</p>
                </div>
                <div class="p-6">
                    @forelse($availableRecordings as $recording)
                        <div class="flex items-center justify-between p-4 mb-3 border border-gray-100 rounded-lg hover:shadow-sm transition bg-white">
                            <div class="flex-1">
                                <div class="flex items-start gap-3">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-red-50 flex items-center justify-center">
                                        <i class="fas fa-play text-red-500 text-sm"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-sm font-bold text-gray-900 truncate">{{ $recording->topic ?? optional($recording->meeting)->topic ?? 'Recording' }}</h3>
                                        <div class="flex items-center gap-3 mt-1 text-xs text-gray-500">
                                            <span><i class="far fa-calendar mr-1"></i> {{ optional($recording->recorded_at)->timezone('Asia/Kolkata')->format('M d') ?? 'N/A' }}</span>
                                            <span><i class="far fa-clock mr-1"></i> {{ optional($recording->recorded_at)->timezone('Asia/Kolkata')->format('h:i A') ?? 'N/A' }}</span>
                                        </div>
                                        @if($recording->user_has_access && $recording->access_expires_at)
                                            <div class="mt-2">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-green-100 text-green-700 uppercase tracking-wide">
                                                    Access Granted
                                                </span>
                                                <span class="text-xs text-gray-400 ml-2">Expires {{ $recording->access_expires_at->diffForHumans() }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="ml-4">
                                @if($recording->user_has_access)
                                    <button type="button" 
                                       onclick="openVideoModal('{{ $recording->play_url }}', '{{ addslashes($recording->topic ?? $recording->meeting->topic) }}', '{{ $recording->meeting->password ?? '' }}')"
                                       class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-bold rounded shadow-sm transition flex items-center gap-2">
                                        <i class="fas fa-play"></i> Watch
                                    </button>
                                @else
                                    @if($activeSubscription && $activeSubscription->remaining_sessions > 0)
                                        <button type="button"
                                                onclick="requestRecordingAccess({{ $recording->id }}, {{ $recording->meeting->id }})"
                                                class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-bold rounded shadow-sm transition flex items-center gap-2">
                                            <i class="fas fa-lock"></i> Access
                                        </button>
                                    @else
                                        <button type="button" disabled class="px-4 py-2 bg-gray-100 text-gray-400 text-sm font-bold rounded cursor-not-allowed">
                                            <i class="fas fa-lock"></i> Access
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <p class="text-gray-500 text-sm">No recordings available from the last 24 hours.</p>
                        </div>
                    @endforelse
                </div>
            </div>
            @endunless

        </div>

        {{-- Right Column (Sidebar) --}}
        <div class="space-y-6">
            
            {{-- Class Schedule --}}
            <div class="bg-white rounded-lg shadow-sm border-t-4 border-orange-500">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-clock text-orange-500"></i> Class Schedule
                    </h3>
                </div>
                <div class="p-6 space-y-3">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-600">Mon, Wed, Fri</span>
                        <span class="font-bold text-gray-900">6:00 AM & 6:00 PM</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-600">Tue, Thu</span>
                        <span class="font-bold text-gray-900">6:00 AM & 9:00 AM</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-600">Sat, Sun</span>
                        <span class="font-bold text-gray-900">7:00 AM</span>
                    </div>
                </div>
            </div>

            {{-- A Serene Yoga Center --}}
            <div class="bg-white rounded-lg shadow-sm border-t-4 border-purple-500 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                    <i class="fas fa-om text-purple-500"></i>
                    <span class="text-lg font-semibold text-purple-800">Experience Serenity</span>
                </div>
                <div class="p-0 relative group">
                    <img src="{{ asset('storage/founder_message_thumb.jpg') }}" 
                         alt="Serene Yoga Center" 
                         class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-black/80 via-black/40 to-transparent text-white opacity-0 group-hover:opacity-100 transition-opacity">
                         <p class="text-xs font-medium">Join us for a journey within</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

{{-- Confirmation Modal for Recording Access --}}
<div id="accessConfirmModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full">
                <i class="fas fa-video text-red-600 text-xl"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 text-center mt-4">Request Recording Access</h3>
            <div class="mt-4 px-4 py-3 bg-yellow-50 border-l-4 border-yellow-400 rounded">
                <p class="text-sm text-yellow-800">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    This will deduct <strong>1 session</strong> from your active plan.
                </p>
            </div>
            <p class="text-sm text-gray-600 text-center mt-4">
                You will have <strong>24 hours</strong> to watch this recording after access is granted.
            </p>
            <div class="flex gap-3 mt-6">
                <button type="button"
                        onclick="closeAccessModal()"
                        class="flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium">
                    Cancel
                </button>
                <button type="button"
                        onclick="confirmAccessRequest()"
                        class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium">
                    Confirm & Access
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Video Modal (Admin Style) --}}
<div id="videoModal" class="hidden fixed inset-0 bg-black bg-opacity-75 overflow-y-auto h-full w-full z-50 flex items-center justify-center">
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

<script>
    // State variables
    let selectedRecordingId = null;
    let selectedMeetingId = null;
    let currentPassword = '';

    // --- Access Request Functions ---

    function requestRecordingAccess(recordingId, meetingId) {
        selectedRecordingId = recordingId;
        selectedMeetingId = meetingId;
        document.getElementById('accessConfirmModal').classList.remove('hidden');
    }

    function closeAccessModal() {
        document.getElementById('accessConfirmModal').classList.add('hidden');
        selectedRecordingId = null;
        selectedMeetingId = null;
    }

    function showNoSessionsModal() {
        document.getElementById('noSessionsModal').classList.remove('hidden');
    }

    function closeNoSessionsModal() {
        document.getElementById('noSessionsModal').classList.add('hidden');
    }

    function confirmAccessRequest() {
        if (!selectedRecordingId) return;

        // Show loading state
        const btn = document.querySelector('#accessConfirmModal button:last-child');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        btn.disabled = true;

        // Construct URL with placeholders and replace them
        let url = '{{ route("user.recordings.request-access", ["meeting" => ":meetingId", "recording" => ":recordingId"]) }}';
        url = url.replace(':meetingId', selectedMeetingId).replace(':recordingId', selectedRecordingId);

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                recording_id: selectedRecordingId,
                meeting_id: selectedMeetingId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            } else {
                alert(data.message || 'Failed to grant access');
                btn.innerHTML = originalText;
                btn.disabled = false;
                closeAccessModal();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
            btn.innerHTML = originalText;
            btn.disabled = false;
            closeAccessModal();
        });
    }

    // --- Video Modal Functions (Admin Style) ---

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

    // --- Event Listeners ---

    // Close on Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeVideoModal();
            closeAccessModal();
            closeNoSessionsModal();
        }
    });

    // Close on click outside
    window.onclick = function(event) {
        const accessModal = document.getElementById('accessConfirmModal');
        const noSessionsModal = document.getElementById('noSessionsModal');
        const videoModal = document.getElementById('videoModal');
        
        if (event.target == accessModal) closeAccessModal();
        if (event.target == noSessionsModal) closeNoSessionsModal();
        if (event.target == videoModal) closeVideoModal();
    }
</script>
@endsection
