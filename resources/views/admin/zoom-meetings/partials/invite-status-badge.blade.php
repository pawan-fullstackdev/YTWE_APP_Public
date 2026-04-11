@php
    // Calculate status dynamically based on registrants
    $totalRegistrants = $meeting->registrants()->count();
    $invitedCount = $meeting->registrants()->whereNotNull('invitation_sent_at')->count();
    $failedCount = $meeting->registrants()->where('status', 'failed')->count();
    
    $status = 'pending';
    if ($totalRegistrants > 0) {
        if ($invitedCount == $totalRegistrants) {
            $status = 'completed';
        } elseif ($invitedCount > 0) {
            $status = 'processing'; // or partial
        }
    }
    
    // Fallback to model status if set
    if (isset($meeting->invite_status) && $meeting->invite_status === 'failed') {
        $status = 'failed';
    }

    $badge = match($status) {
        'completed' => ['bg' => 'bg-green-100 text-green-800', 'icon' => '✅', 'text' => 'Sent'],
        'processing' => ['bg' => 'bg-orange-100 text-orange-800', 'icon' => '<i class="fas fa-spinner fa-spin"></i>', 'text' => 'Sending...'],
        'failed' => ['bg' => 'bg-red-100 text-red-800', 'icon' => '❌', 'text' => 'Failed'],
        default => ['bg' => 'bg-gray-100 text-gray-800', 'icon' => '⏳', 'text' => 'Pending'],
    };
@endphp

<div class="flex items-center space-x-1">
    <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $badge['bg'] }}">
        {!! $badge['icon'] !!} {{ $badge['text'] }}
    </span>
    <span class="text-xs text-gray-500">({{ $invitedCount }}/{{ $totalRegistrants }})</span>
</div>
