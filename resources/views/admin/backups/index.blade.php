@extends('layouts.admin')

@section('title', 'Database Backups')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-white to-rose-50 rounded-lg shadow-lg p-6 border border-rose-100">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold flex items-center text-gray-800">
                    <i class="fas fa-database mr-3 text-rose-600"></i>
                    Database Backups
                </h1>
                <p class="mt-2 text-gray-600">Manage your database backups and restore points</p>
            </div>
            <form action="{{ route('admin.backups.create') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-rose-600 text-white hover:bg-rose-700 font-semibold py-3 px-6 rounded-lg shadow-lg transition duration-150 flex items-center">
                    <i class="fas fa-plus-circle mr-2"></i> Create Backup Now
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                <p class="text-green-700 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
                <p class="text-red-700 font-medium">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <!-- Backups Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-rose-600 px-6 py-4">
            <h2 class="text-lg font-semibold text-white flex items-center">
                <i class="fas fa-list mr-2"></i> Available Backups ({{ count($backups) }})
            </h2>
        </div>
        <div class="p-6">
            @if(count($backups) > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Filename</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Size</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($backups as $backup)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <i class="fas fa-file-archive text-cyan-600 mr-2"></i>
                                            <span class="text-sm font-medium text-gray-900">{{ $backup['filename'] }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $backup['size_formatted'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $backup['date']->format('M d, Y • h:i A') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <div class="flex items-center space-x-2">
                                            <button type="button" 
                                                    class="inline-flex items-center px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white rounded-md transition"
                                                    onclick="openRestoreModal('{{ $backup['filename'] }}')">
                                                <i class="fas fa-undo mr-1"></i> Restore
                                            </button>
                                            <button type="button"
                                                    class="inline-flex items-center px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-md transition"
                                                    onclick="openDeleteModal('{{ $backup['filename'] }}')">
                                                <i class="fas fa-trash mr-1"></i> Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-database text-gray-300 text-6xl mb-4"></i>
                    <p class="text-gray-500 text-lg font-medium">No backups found</p>
                    <p class="text-gray-400 text-sm mt-2">Create your first backup using the button above</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Backup Information -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden border-l-4 border-yellow-500">
        <div class="bg-yellow-50 px-6 py-4">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                <i class="fas fa-info-circle text-yellow-600 mr-2"></i> Backup Information
            </h3>
        </div>
        <div class="p-6">
            <ul class="space-y-2 text-gray-700">
                <li class="flex items-start">
                    <i class="fas fa-clock text-cyan-600 mr-3 mt-1"></i>
                    <div>
                        <strong>Automated Backups:</strong> Daily at 1:00 AM IST
                    </div>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-calendar-alt text-cyan-600 mr-3 mt-1"></i>
                    <div>
                        <strong>Retention Policy:</strong> 30 days (automatic cleanup)
                    </div>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-envelope text-cyan-600 mr-3 mt-1"></i>
                    <div>
                        <strong>Email Notifications:</strong> Sent at backup completion
                    </div>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-folder text-cyan-600 mr-3 mt-1"></i>
                    <div>
                        <strong>Storage Location:</strong> storage/app/backups/
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Restore Modal -->
<div id="restoreModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-2xl max-w-md w-full mx-4">
        <div class="bg-red-600 text-white px-6 py-4 rounded-t-lg flex items-center justify-between">
            <h3 class="text-lg font-semibold flex items-center">
                <i class="fas fa-exclamation-triangle mr-2"></i> Restore Database
            </h3>
            <button onclick="closeRestoreModal()" class="text-white hover:text-gray-200">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form action="{{ route('admin.backups.restore') }}" method="POST">
            @csrf
            <div class="p-6 space-y-4">
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded">
                    <p class="text-red-800 text-sm font-medium">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>WARNING:</strong> This will REPLACE your current database with the backup. This action cannot be undone!
                    </p>
                </div>
                
                <input type="hidden" name="filename" id="restore-filename">
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Backup to restore:</label>
                    <p class="text-gray-600 bg-gray-50 p-3 rounded" id="restore-filename-display"></p>
                </div>

                <div>
                    <label for="restore-password" class="block text-sm font-semibold text-gray-700 mb-2">
                        Enter Restore Password:
                    </label>
                    <input type="password" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                           id="restore-password" 
                           name="password" 
                           required 
                           placeholder="Enter restore password">
                    <p class="text-xs text-gray-500 mt-2">Contact EngiNerds admin for the restore password.</p>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end space-x-3">
                <button type="button" 
                        onclick="closeRestoreModal()" 
                        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition flex items-center">
                    <i class="fas fa-undo mr-2"></i> Restore Database
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openRestoreModal(filename) {
    document.getElementById('restore-filename').value = filename;
    document.getElementById('restore-filename-display').textContent = filename;
    document.getElementById('restoreModal').classList.remove('hidden');
}

function closeRestoreModal() {
    document.getElementById('restoreModal').classList.add('hidden');
    document.getElementById('restore-password').value = '';
}

</script>

<!-- Delete Modal -->
<div id="deleteModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-2xl max-w-md w-full mx-4">
        <div class="bg-red-600 text-white px-6 py-4 rounded-t-lg flex items-center justify-between">
            <h3 class="text-lg font-semibold flex items-center">
                <i class="fas fa-trash mr-2"></i> Delete Backup
            </h3>
            <button onclick="closeDeleteModal()" class="text-white hover:text-gray-200">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form action="{{ route('admin.backups.delete', 'PLACEHOLDER') }}" method="POST" id="deleteForm">
            @csrf
            @method('DELETE')
            <div class="p-6 space-y-4">
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded">
                    <p class="text-red-800 text-sm font-medium">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>WARNING:</strong> This will permanently delete the backup file. This action cannot be undone!
                    </p>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Backup to delete:</label>
                    <p class="text-gray-600 bg-gray-50 p-3 rounded" id="delete-filename-display"></p>
                </div>

                <div>
                    <label for="delete-password" class="block text-sm font-semibold text-gray-700 mb-2">
                        Enter Delete Password:
                    </label>
                    <input type="password" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                           id="delete-password" 
                           name="delete_password" 
                           required 
                           placeholder="Enter delete password">
                    <p class="text-xs text-gray-500 mt-2">Contact EngiNerds admin for the delete password.</p>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end space-x-3">
                <button type="button" 
                        onclick="closeDeleteModal()" 
                        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition flex items-center">
                    <i class="fas fa-trash mr-2"></i> Delete Backup
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openRestoreModal(filename) {
    document.getElementById('restore-filename').value = filename;
    document.getElementById('restore-filename-display').textContent = filename;
    document.getElementById('restoreModal').classList.remove('hidden');
}

function closeRestoreModal() {
    document.getElementById('restoreModal').classList.add('hidden');
    document.getElementById('restore-password').value = '';
}

function openDeleteModal(filename) {
    document.getElementById('delete-filename-display').textContent = filename;
    const form = document.getElementById('deleteForm');
    form.action = form.action.replace('PLACEHOLDER', filename);
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    document.getElementById('delete-password').value = '';
}

// Close modals on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeRestoreModal();
        closeDeleteModal();
    }
});

// Close modals on background click
document.getElementById('restoreModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeRestoreModal();
    }
});

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});
</script>
@endsection
