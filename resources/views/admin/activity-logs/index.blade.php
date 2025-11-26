@extends('layouts.admin')

@section('title', 'Activity Logs')

@section('content')
@section('content')
<div class="space-y-6" x-data="activityLogs()">
    <!-- Header -->
    <div class="bg-gradient-to-r from-white to-rose-50 rounded-lg shadow-lg p-6 border border-rose-100">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold flex items-center text-gray-800">
                    <i class="fas fa-history mr-3 text-rose-600"></i>
                    Activity Logs
                </h1>
                <p class="mt-2 text-gray-600">Track and monitor all system activities</p>
            </div>
            <div class="flex space-x-3">
                <button onclick="window.print()" class="bg-white text-gray-700 hover:bg-gray-50 border border-gray-300 font-semibold py-2 px-4 rounded-lg shadow-sm transition duration-150 flex items-center">
                    <i class="fas fa-print mr-2"></i> Print
                </button>
                <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="bg-rose-600 text-white hover:bg-rose-700 font-semibold py-2 px-4 rounded-lg shadow-lg transition duration-150 flex items-center">
                    <i class="fas fa-download mr-2"></i> Export CSV
                </a>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">
            <i class="fas fa-filter text-rose-600 mr-2"></i>
            Filter Options
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input type="text" x-model="search" @input.debounce.500ms="fetchLogs()" placeholder="Search description..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">User</label>
                <input type="text" x-model="user" @input.debounce.500ms="fetchLogs()" placeholder="Email or Name" class="w-full rounded-md border-gray-300 shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Action Type</label>
                <select x-model="action" @change="fetchLogs()" class="w-full rounded-md border-gray-300 shadow-sm focus:border-rose-500 focus:ring focus:ring-rose-200">
                    <option value="">All Actions</option>
                    @foreach($categories as $category => $actions)
                        <optgroup label="{{ $category }}">
                            @foreach($actions as $action)
                                <option value="{{ $action }}">
                                    {{ $action }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <div class="w-full text-gray-500 text-sm italic text-center py-2">
                    <span x-show="loading">
                        <i class="fas fa-spinner fa-spin mr-2"></i> Updating...
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Logs Table Container -->
    <div id="logs-container" class="relative min-h-[200px]">
        <!-- Loading Overlay -->
        <div x-show="loading" class="absolute inset-0 bg-white bg-opacity-50 z-10 flex items-center justify-center">
            <div class="bg-white p-4 rounded-full shadow-xl">
                <i class="fas fa-circle-notch fa-spin text-rose-600 text-3xl"></i>
            </div>
        </div>
        
        <!-- Content -->
        @include('admin.activity-logs.partials.logs-list')
    </div>
</div>

<!-- Details Modal -->
<div id="detailsModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-2xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="bg-rose-600 text-white px-6 py-4 rounded-t-lg flex items-center justify-between">
            <h3 class="text-lg font-semibold">Activity Details</h3>
            <button onclick="closeDetailsModal()" class="text-white hover:text-gray-200">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="p-6" id="modalContent">
            <!-- Content loaded via JS -->
        </div>
    </div>
</div>

<!-- Alpine.js -->
<script src="//unpkg.com/alpinejs" defer></script>

<script>
function activityLogs() {
    return {
        search: @json(request('search', '')),
        user: @json(request('user', '')),
        action: @json(request('action', '')),
        loading: false,
        
        fetchLogs(url = null) {
            this.loading = true;
            
            let params = new URLSearchParams({
                search: this.search,
                user: this.user,
                action: this.action,
            });

            let fetchUrl = url ? url : '{{ route('admin.activity-logs.index') }}?' + params.toString();

            fetch(fetchUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newContent = doc.body.firstElementChild; 
                
                const container = document.getElementById('logs-container');
                
                // Remove old content (everything except loading overlay)
                Array.from(container.children).forEach(child => {
                    if (!child.hasAttribute('x-show')) {
                        container.removeChild(child);
                    }
                });
                
                if (newContent) {
                    container.appendChild(newContent);
                }
                
                this.loading = false;
            })
            .catch(error => {
                console.error('Error:', error);
                this.loading = false;
            });
        }
    }
}

function showDetails(id) {
    alert('Feature coming soon: Detailed JSON view of changes');
}

function closeDetailsModal() {
    document.getElementById('detailsModal').classList.add('hidden');
}

// Event delegation for pagination
document.addEventListener('click', function(e) {
    if (e.target.closest('.pagination a')) {
        e.preventDefault();
        let url = e.target.closest('a').href;
        // Find the Alpine component
        let element = document.querySelector('[x-data]');
        if (element) {
            element.__x.$data.fetchLogs(url);
        }
    }
});
</script>
@endsection
@endsection
