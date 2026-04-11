@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Zoom Session Recordings</h1>
                <p class="text-gray-600 mt-1">Manage and review Zoom cloud recordings</p>
            </div>
            <a href="{{ route('admin.zoom-meetings.index') }}" 
               class="text-red-600 hover:text-red-700 font-medium flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Back to Meetings</span>
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-4 mb-6 rounded-r-lg shadow-sm" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 mb-6 rounded-r-lg shadow-sm" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <p class="font-medium">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <!-- Recordings Table -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Meeting</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Schedule</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Recording Type</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @php $hasRows = false; @endphp
                    @foreach($meetings as $meeting)
                        @php $files = $recordingsByMeeting[$meeting->id] ?? []; @endphp
                        @foreach($files as $file)
                            @php $hasRows = true; @endphp
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-gray-900">{{ $meeting->topic }}</div>
                                    <div class="text-xs text-gray-500">ID: {{ $meeting->meeting_id }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ $meeting->start_time->format('M d, Y') }}</div>
                                    <div class="text-xs text-gray-500">{{ $meeting->start_time->format('h:i A') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ strtoupper($file['file_type'] ?? 'video') }}</div>
                                    @if(!empty($file['recording_start']))
                                        <div class="text-xs text-gray-500">
                                            {{ \Carbon\Carbon::parse($file['recording_start'])->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        @if(!empty($file['play_url']))
                                            @if(config('app.demo_mode'))
                                                <button type="button" onclick="alert('No API allowed on demo'); return false;" class="text-red-600 opacity-50 cursor-not-allowed" title="Watch Recording">
                                                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                     </svg>
                                                 </button>
                                            @else
                                                <button type="button" 
                                                   onclick="openAdminVideoModal('{{ $file['play_url'] }}', '{{ addslashes($meeting->topic) }}', '{{ $file['meeting_password'] ?? '' }}')"
                                                   class="text-red-600 hover:text-red-700 transition" title="Watch Recording">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                </button>
                                            @endif
                                        @endif
                                        @if(!empty($file['download_url']))
                                            @if(config('app.demo_mode'))
                                                <button type="button" onclick="alert('No API allowed on demo'); return false;" class="text-gray-700 opacity-50 cursor-not-allowed" title="Download from Zoom">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1M8 12l4 4m0 0l4-4m-4 4V4"/>
                                                    </svg>
                                                </button>
                                            @else
                                                <a href="{{ $file['download_url'] }}" target="_blank" 
                                                   class="text-gray-700 hover:text-gray-900 transition" title="Download from Zoom">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1M8 12l4 4m0 0l4-4m-4 4V4"/>
                                                    </svg>
                                                </a>
                                            @endif
                                        @endif
                                        @if(!empty($file['id']))
                                            @if(config('app.demo_mode'))
                                                <button type="button" onclick="alert('No API allowed on demo'); return false;" class="text-red-600 opacity-50 cursor-not-allowed" title="Delete Recording">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            @else
                                                <form action="{{ route('admin.zoom-recordings.destroy', ['zoomMeeting' => $meeting->id, 'recordingId' => $file['id']]) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this recording from Zoom? This action cannot be undone.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 transition" title="Delete Recording">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endforeach

                    @if(!$hasRows)
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No recordings found</h3>
                                <p class="mt-1 text-sm text-gray-500">Once meetings are recorded on Zoom cloud, they will appear here.</p>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($meetings->hasPages())
        <div class="mt-6">
            {{ $meetings->links() }}
        </div>
    @endif

    {{-- Video Modal --}}
    <div id="adminVideoModal" class="hidden fixed inset-0 bg-black bg-opacity-75 overflow-y-auto h-full w-full z-50 flex items-center justify-center">
        <div class="relative w-full max-w-6xl mx-auto p-6">
            <div class="bg-white rounded-lg shadow-2xl overflow-hidden">
                {{-- Simple Header - One Line --}}
                <div class="bg-red-50 border-b-2 border-red-200 px-6 py-3 flex items-center justify-between">
                    <div class="flex items-center space-x-4 flex-1">
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            <span id="adminVideoModalTitle" class="font-semibold text-gray-800">Recording</span>
                        </div>
                        
                        {{-- Password Display - Inline --}}
                        <div id="adminPasswordSection" style="display: none;" class="flex items-center space-x-2 ml-4 pl-4 border-l-2 border-red-300">
                            <span class="text-sm text-gray-600">Passcode:</span>
                            <code id="adminPasswordDisplay" class="bg-white border border-red-300 text-red-600 px-3 py-1 rounded font-mono text-sm font-bold"></code>
                            <button onclick="copyPassword()" class="text-red-600 hover:text-red-700 transition" title="Copy Password">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <button onclick="closeAdminVideoModal()" class="text-gray-400 hover:text-gray-600 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                {{-- Video Player --}}
                <div class="relative aspect-video bg-black">
                    <iframe id="adminVideoFrame" src="" class="w-full h-full border-0" allow="autoplay; fullscreen; microphone; camera" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>

    <script>
    let currentPassword = '';

    function openAdminVideoModal(url, title, password = '') {
        currentPassword = password;
        
        // Set title
        document.getElementById('adminVideoModalTitle').textContent = title;
        
        // Handle password - ALWAYS SHOW if exists
        if (password && password.trim() !== '') {
            // Try to append password to URL
            const separator = url.includes('?') ? '&' : '?';
            const urlWithPassword = `${url}${separator}pwd=${encodeURIComponent(password)}`;
            document.getElementById('adminVideoFrame').src = urlWithPassword;
            
            // ALWAYS Show password section
            document.getElementById('adminPasswordDisplay').textContent = password;
            document.getElementById('adminPasswordSection').style.display = 'flex';
        } else {
            document.getElementById('adminVideoFrame').src = url;
            document.getElementById('adminPasswordSection').style.display = 'none';
        }
        
        // Show modal
        document.getElementById('adminVideoModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        // Debug log
        console.log('Opening modal with password:', password);
    }

    function closeAdminVideoModal() {
        document.getElementById('adminVideoModal').classList.add('hidden');
        document.getElementById('adminVideoFrame').src = '';
        document.getElementById('adminPasswordSection').style.display = 'none';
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
                btn.innerHTML = '<svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';
                
                setTimeout(() => {
                    btn.innerHTML = originalHTML;
                }, 2000);
            });
        }
    }

    window.onclick = function(event) {
        const modal = document.getElementById('adminVideoModal');
        if (event.target == modal) {
            closeAdminVideoModal();
        }
    }

    // Close on Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeAdminVideoModal();
        }
    });
    </script>
</div>
@endsection
