<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Not Registered - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .card-shadow {
            box-shadow: 0 10px 40px -10px rgba(0, 0, 0, 0.12), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        .card-shadow:hover {
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.18), 0 10px 20px -5px rgba(0, 0, 0, 0.08);
            transform: translateY(-4px);
        }
        .btn-primary {
            background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
            transition: all 0.2s ease;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px -10px rgba(220, 38, 38, 0.5);
        }
        .btn-secondary { transition: all 0.2s ease; }
        .btn-secondary:hover { transform: translateY(-1px); }
        .light-gradient {
            background: linear-gradient(180deg, #fef2f2 0%, #fff7ed 50%, #ffffff 100%);
        }
    </style>
</head>
<body class="light-gradient min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl card-shadow p-10 md:p-16 w-full max-w-2xl">
        <!-- Logo - BIGGER -->
        <div class="text-center mb-10">
            <img src="{{ asset('storage/YTWE-Logo.png') }}" alt="{{ config('app.name') }}" class="h-28 md:h-32 mx-auto">
        </div>
        
        <!-- Icon - SMALLER -->
        <div class="flex justify-center mb-8">
            <div class="h-14 w-14 flex items-center justify-center rounded-full bg-gradient-to-br from-rose-50 to-red-100 border-2 border-red-200">
                <svg class="h-7 w-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
            </div>
        </div>
        
        <!-- Content -->
        <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 text-center mb-4">
            Not Registered
        </h1>
        
        <p class="text-gray-500 text-center text-lg mb-6 max-w-lg mx-auto">
            {{ $message ?? 'You are not registered for this class.' }}
        </p>
        
        <!-- Meeting Info -->
        @if(isset($meeting))
        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 mb-6 max-w-lg mx-auto">
            <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold mb-2">Class Details</p>
            <p class="font-bold text-slate-900 text-lg">{{ $meeting->topic }}</p>
            @if($meeting->start_time)
            <p class="text-slate-600 mt-2 flex items-center gap-2">
                <span>📅</span>
                {{ $meeting->start_time->format('l, F j, Y \a\t h:i A') }}
            </p>
            @endif
        </div>
        @endif
        
        <!-- Info Box -->
        <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border border-amber-200 rounded-2xl p-5 mb-8 max-w-lg mx-auto">
            <p class="text-gray-700 text-center">
                💡 <span class="font-semibold">Tip:</span> If you have an active subscription, you should be automatically registered for upcoming classes.
            </p>
        </div>
        
        <!-- Buttons -->
        @php
            $dashboardRoute = auth()->user() && auth()->user()->role === 'admin' 
                ? '/admin/dashboard' 
                : '/user/dashboard';
        @endphp
        
        <div class="space-y-4 max-w-md mx-auto">
            <a href="/user/subscription" 
               class="w-full flex items-center justify-center gap-2 px-8 py-4 btn-primary text-white font-bold text-lg rounded-2xl">
                Check My Subscription
            </a>
            
            <a href="{{ $dashboardRoute }}" 
               class="w-full flex items-center justify-center gap-2 px-8 py-4 border-2 border-rose-200 text-rose-600 font-bold text-lg rounded-2xl btn-secondary hover:bg-rose-50">
                ← Back to Dashboard
            </a>
        </div>
        
        <!-- Support Links -->
        <div class="mt-10 text-center">
            <p class="text-gray-400 mb-4">Need help? Reach out to us:</p>
            <div class="flex flex-wrap justify-center gap-3">
                <a href="https://wa.me/919501900857" target="_blank" 
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-500 text-white text-sm font-semibold rounded-full shadow-md hover:bg-emerald-600 hover:shadow-lg transition-all">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    WhatsApp
                </a>
                <a href="mailto:{{ config('mail.from.address') }}" 
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-700 text-white text-sm font-semibold rounded-full shadow-md hover:bg-slate-800 hover:shadow-lg transition-all">
                    <span>✉️</span> Email
                </a>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="mt-12 pt-8 border-t border-gray-100 text-center">
            <p class="text-sm text-gray-400">© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
