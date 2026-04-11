@if(in_array($meeting->invite_status ?? 'pending', ['partial', 'failed', 'pending']))
    @if(config('app.demo_mode'))
        <button type="button" 
            class="inline-flex items-center px-4 py-2 bg-orange-500 text-white text-sm font-medium rounded-md opacity-50 cursor-not-allowed"
            onclick="alert('No API allowed on demo'); return false;">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
            🔄 Retry Failed Invites
        </button>
    @else
        <form action="{{ route('admin.zoom-meetings.retry-invites', $meeting) }}" method="POST" class="inline">
            @csrf
            <button type="submit" 
                class="inline-flex items-center px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium rounded-md transition-colors duration-200"
                onclick="return confirm('This will retry invitations for all missing users. Continue?')">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                🔄 Retry Failed Invites
            </button>
        </form>
    @endif
@endif

@if($meeting->invite_status === 'processing')
<div class="inline-flex items-center px-4 py-2 bg-yellow-100 text-yellow-800 text-sm font-medium rounded-md">
    <svg class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
    </svg>
    Processing invitations...
</div>
@endif
