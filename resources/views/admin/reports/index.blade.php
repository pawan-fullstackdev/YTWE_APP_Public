@extends('layouts.admin')

@section('content')
<div
    x-data="reportsPage({
        endpoint: @js(route('admin.reports.index')),
        initialFilters: @js([
            'range' => $range,
            'from'  => optional($from)->format('Y-m-d'),
            'to'    => optional($to)->format('Y-m-d'),
        ]),
        defaultFilters: @js([
            'range' => $defaultFilters['range'],
            'from'  => optional($defaultFilters['from'])->format('Y-m-d'),
            'to'    => optional($defaultFilters['to'])->format('Y-m-d'),
        ]),
        exportRoutes: @js(array_filter([
            'admin.reports.subscriptions.export' => route('admin.reports.subscriptions.export'),
            'admin.reports.trials.export'        => route('admin.reports.trials.export'),
            'admin.reports.payments.export'      => route('admin.reports.payments.export'),
            'admin.reports.attendance.export'    => \Illuminate\Support\Facades\Route::has('admin.reports.attendance.export')
                ? route('admin.reports.attendance.export')
                : null,
            'admin.reports.recording-access.export' => route('admin.reports.recording-access.export'),
            'admin.reports.deductions.export'       => route('admin.reports.deductions.export'),
        ])),
    })"
    x-on:show-attendance.window="attendanceModalOpen = true; attendanceMeetingId = $event.detail.id"
    x-on:show-deductions.window="deductionsModalOpen = true; deductionsMeetingId = String($event.detail.id)"
    class="space-y-6"
>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-chart-bar text-red-600 mr-2"></i>
                Admin Reports
            </h1>
            <p class="mt-1 text-sm text-gray-600">Switch between subscriptions, trials, payments, and meeting attendance.</p>
        </div>

        {{-- Top section cards acting as large tabs --}}
        <div class="grid grid-cols-1 md:grid-cols-6 gap-4 mb-6">
            <button type="button" @click="activeTab = 'subscriptions'"
                    :class="activeTab === 'subscriptions' ? 'bg-red-600 text-white shadow' : 'bg-white text-gray-800 border border-gray-200 hover:border-red-300'"
                    class="text-left rounded-xl p-5 transition">
                <p class="text-xs uppercase tracking-wide font-semibold"
                   :class="activeTab === 'subscriptions' ? 'text-red-100' : 'text-gray-500'">
                    Subscriptions
                </p>
                <p class="mt-2 text-lg font-semibold" :class="activeTab === 'subscriptions' ? 'text-white' : 'text-gray-900'">
                    All active and recent plans
                </p>
            </button>

            <button type="button" @click="activeTab = 'trials'"
                    :class="activeTab === 'trials' ? 'bg-red-600 text-white shadow' : 'bg-white text-gray-800 border border-gray-200 hover:border-red-300'"
                    class="text-left rounded-xl p-5 transition">
                <p class="text-xs uppercase tracking-wide font-semibold"
                   :class="activeTab === 'trials' ? 'text-red-100' : 'text-gray-500'">
                    New Joinees & Trials
                </p>
                <p class="mt-2 text-lg font-semibold" :class="activeTab === 'trials' ? 'text-white' : 'text-gray-900'">
                    Recent enquiries and signups
                </p>
            </button>

            <button type="button" @click="activeTab = 'payments'"
                    :class="activeTab === 'payments' ? 'bg-red-600 text-white shadow' : 'bg-white text-gray-800 border border-gray-200 hover:border-red-300'"
                    class="text-left rounded-xl p-5 transition">
                <p class="text-xs uppercase tracking-wide font-semibold"
                   :class="activeTab === 'payments' ? 'text-red-100' : 'text-gray-500'">
                    Payments
                </p>
                <p class="mt-2 text-lg font-semibold" :class="activeTab === 'payments' ? 'text-white' : 'text-gray-900'">
                    Captured and failed transactions
                </p>
            </button>

            <button type="button" @click="activeTab = 'attendance'"
                    :class="activeTab === 'attendance' ? 'bg-red-600 text-white shadow' : 'bg-white text-gray-800 border border-gray-200 hover:border-red-300'"
                    class="text-left rounded-xl p-5 transition">
                <p class="text-xs uppercase tracking-wide font-semibold"
                   :class="activeTab === 'attendance' ? 'text-red-100' : 'text-gray-500'">
                    Meetings & Attendance
                </p>
                <p class="mt-2 text-lg font-semibold" :class="activeTab === 'attendance' ? 'text-white' : 'text-gray-900'">
                    Session-wise attendance details
                </p>
            </button>

            <button type="button" @click="activeTab = 'recordings'"
                    :class="activeTab === 'recordings' ? 'bg-red-600 text-white shadow' : 'bg-white text-gray-800 border border-gray-200 hover:border-red-300'"
                    class="text-left rounded-xl p-5 transition">
                <p class="text-xs uppercase tracking-wide font-semibold"
                   :class="activeTab === 'recordings' ? 'text-red-100' : 'text-gray-500'">
                    Recording Access
                </p>
                <p class="mt-2 text-lg font-semibold" :class="activeTab === 'recordings' ? 'text-white' : 'text-gray-900'">
                    Who watched recordings
                </p>
            </button>

            <button type="button" @click="activeTab = 'deductions'"
                    :class="activeTab === 'deductions' ? 'bg-red-600 text-white shadow' : 'bg-white text-gray-800 border border-gray-200 hover:border-red-300'"
                    class="text-left rounded-xl p-5 transition">
                <p class="text-xs uppercase tracking-wide font-semibold"
                   :class="activeTab === 'deductions' ? 'text-red-100' : 'text-gray-500'">
                    Session Deductions
                </p>
                <p class="mt-2 text-lg font-semibold" :class="activeTab === 'deductions' ? 'text-white' : 'text-gray-900'">
                    Meeting-wise deduction log
                </p>
            </button>
        </div>

        <form
            method="GET"
            class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-2"
            x-on:submit.prevent="submitFilters()"
        >
            <div class="md:col-span-2 flex items-center space-x-2">
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Quick Range</span>
                <div class="flex flex-wrap gap-2">
                    <button
                        type="button"
                        class="px-3 py-1.5 text-xs font-semibold rounded-full border transition"
                        :class="filters.range === 'this_month' ? 'bg-red-600 text-white border-red-600' : 'bg-white text-gray-700 border-gray-300'"
                        x-on:click="changeRange('this_month')"
                    >
                        This Month
                    </button>
                    <button
                        type="button"
                        class="px-3 py-1.5 text-xs font-semibold rounded-full border transition"
                        :class="filters.range === 'last_30_days' ? 'bg-red-600 text-white border-red-600' : 'bg-white text-gray-700 border-gray-300'"
                        x-on:click="changeRange('last_30_days')"
                    >
                        Last 30 Days
                    </button>
                    <button
                        type="button"
                        class="px-3 py-1.5 text-xs font-semibold rounded-full border transition"
                        :class="filters.range === 'last_7_days' ? 'bg-red-600 text-white border-red-600' : 'bg-white text-gray-700 border-gray-300'"
                        x-on:click="changeRange('last_7_days')"
                    >
                        Last 7 Days
                    </button>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">From</label>
                <input
                    type="date"
                    name="from"
                    value="{{ optional($from)->format('Y-m-d') }}"
                    x-model="filters.from"
                    x-on:change="markCustomRange()"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-xs"
                >
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">To</label>
                <input
                    type="date"
                    name="to"
                    value="{{ optional($to)->format('Y-m-d') }}"
                    x-model="filters.to"
                    x-on:change="markCustomRange()"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-xs"
                >
            </div>
            <div class="flex items-end gap-2">
                <button
                    type="button"
                    class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-semibold transition disabled:opacity-60 disabled:cursor-not-allowed"
                    :disabled="isLoading"
                    x-on:click="submitFilters()"
                >
                    <i class="fas fa-filter mr-2"></i>
                    Filter
                </button>
                <button
                    type="button"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-lg text-xs font-semibold transition disabled:opacity-60 disabled:cursor-not-allowed"
                    :disabled="isLoading"
                    x-on:click="resetFilters()"
                >
                    <i class="fas fa-undo mr-2"></i>
                    Reset
                </button>
            </div>
        </form>
        <div
            x-show="isLoading"
            x-transition
            class="mt-4 flex items-center text-xs text-red-600 space-x-2"
            x-cloak
        >
            <i class="fas fa-spinner fa-spin"></i>
            <span>Updating reports…</span>
        </div>
        <p
            x-show="errorMessage"
            x-text="errorMessage"
            class="mt-4 text-xs text-red-600"
            x-cloak
        ></p>
    </div>

    <div class="bg-white rounded-lg shadow" x-ref="dataWrapper">
        @include('admin.reports.partials.data')
    </div>
    


</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('reportsPage', ({ endpoint, initialFilters, defaultFilters, exportRoutes }) => ({
            endpoint,
            filters: { ...initialFilters },
            defaultFilters,
            exportRoutes,
            activeTab: 'subscriptions',
            attendanceModalOpen: false,
            attendanceMeetingId: null,
            deductionsModalOpen: false,
            deductionsMeetingId: null,
            isLoading: false,
            errorMessage: '',
            memoizedHtml: '',
            init() {
                this.$nextTick(() => {
                    if (this.$refs.dataWrapper) {
                        this.memoizedHtml = this.$refs.dataWrapper.innerHTML;
                    }
                });
            },
            changeRange(range) {
                if (this.isLoading) {
                    return;
                }

                this.filters.range = range;
                this.filters.from = '';
                this.filters.to = '';
                this.fetchData();
            },
            markCustomRange() {
                this.filters.range = 'custom';
                if (this.filters.from && this.filters.to && !this.isLoading) {
                    this.fetchData();
                }
            },
            resetFilters() {
                if (this.isLoading) {
                    return;
                }

                this.filters = { ...this.defaultFilters };
                this.fetchData();
            },
            exportUrl(routeName) {
                const base = this.exportRoutes[routeName];
                if (!base) {
                    return '#';
                }

                const params = new URLSearchParams({
                    range: this.filters.range ?? '',
                    from: this.filters.from ?? '',
                    to: this.filters.to ?? '',
                });

                return `${base}?${params.toString()}`;
            },
            submitFilters() {
                if (this.isLoading) {
                    return;
                }

                this.fetchData();
            },
            async fetchData() {
                this.isLoading = true;
                this.errorMessage = '';

                try {
                    const params = { range: this.filters.range };
                    if (this.filters.from) {
                        params.from = this.filters.from;
                    }
                    if (this.filters.to) {
                        params.to = this.filters.to;
                    }

                    let payload;

                    if (window.axios) {
                        const response = await window.axios.get(this.endpoint, {
                            headers: { 'Accept': 'application/json' },
                            params,
                        });
                        payload = response?.data;
                    } else {
                        const url = new URL(this.endpoint, window.location.origin);
                        Object.entries(params).forEach(([key, value]) => {
                            if (value !== undefined && value !== null && value !== '') {
                                url.searchParams.set(key, value);
                            }
                        });

                        const response = await fetch(url.toString(), {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            credentials: 'same-origin',
                        });

                        if (!response.ok) {
                            throw new Error(`Request failed with status ${response.status}`);
                        }

                        payload = await response.json();
                    }

                    if (payload?.html) {
                        this.$refs.dataWrapper.innerHTML = payload.html;
                        this.memoizedHtml = payload.html;
                        if (window.Alpine && typeof window.Alpine.initTree === 'function') {
                            window.Alpine.initTree(this.$refs.dataWrapper);
                        }
                    }

                    if (payload?.filters) {
                        this.filters = {
                            range: payload.filters.range ?? this.filters.range,
                            from: payload.filters.from ?? this.filters.from,
                            to: payload.filters.to ?? this.filters.to,
                        };
                    }
                } catch (error) {
                    console.error('Failed to fetch reports data', error);
                    this.errorMessage = 'Could not refresh reports. Please try again.';

                    if (this.memoizedHtml) {
                        this.$refs.dataWrapper.innerHTML = this.memoizedHtml;
                    }
                } finally {
                    this.isLoading = false;
                }
            },
        }));

        Alpine.data('tableSorter', () => ({
            sortStates: {},
            
            sortTable(tableId, columnIndex, isNumeric = false) {
                const table = document.getElementById(tableId);
                if (!table) return;
                
                const tbody = table.querySelector('tbody');
                if (!tbody) return;
                
                const rows = Array.from(tbody.querySelectorAll('tr'));
                if (rows.length === 0) return;
                
                // Check if first row is an empty message row
                if (rows.length === 1 && rows[0].querySelector('td[colspan]')) {
                    return; // Don't sort empty table message
                }
                
                // Toggle sort direction
                const stateKey = `${tableId}-${columnIndex}`;
                const currentDirection = this.sortStates[stateKey] || 'asc';
                const newDirection = currentDirection === 'asc' ? 'desc' : 'asc';
                this.sortStates[stateKey] = newDirection;
                
                // Sort rows
                rows.sort((a, b) => {
                    const cellA = a.cells[columnIndex];
                    const cellB = b.cells[columnIndex];
                    
                    if (!cellA || !cellB) return 0;
                    
                    // Get sort value from data attribute or text content
                    let valA = cellA.getAttribute('data-sort-value') || cellA.textContent.trim();
                    let valB = cellB.getAttribute('data-sort-value') || cellB.textContent.trim();
                    
                    // Clean up values
                    valA = valA.replace(/^[₹#\s]+/, '').replace(/,/g, '');
                    valB = valB.replace(/^[₹#\s]+/, '').replace(/,/g, '');
                    
                    // Handle numeric sorting
                    if (isNumeric || (!isNaN(parseFloat(valA)) && !isNaN(parseFloat(valB)))) {
                        const numA = parseFloat(valA) || 0;
                        const numB = parseFloat(valB) || 0;
                        return newDirection === 'asc' ? numA - numB : numB - numA;
                    }
                    
                    // String comparison
                    const comparison = valA.toLowerCase().localeCompare(valB.toLowerCase());
                    return newDirection === 'asc' ? comparison : -comparison;
                });
                
                // Re-append rows in sorted order
                rows.forEach(row => tbody.appendChild(row));
                
                // Visual feedback - update header icons
                const headers = table.querySelectorAll('thead th');
                headers.forEach((th, idx) => {
                    const icon = th.querySelector('.sort-icon');
                    if (icon) {
                        // Reset all to default inactive state
                        icon.textContent = '↕';
                        icon.classList.remove('text-red-600');
                        icon.classList.add('text-gray-400');
                        
                        if (idx === columnIndex) {
                            // Set active state
                            icon.textContent = newDirection === 'asc' ? '↑' : '↓';
                            icon.classList.remove('text-gray-400');
                            icon.classList.add('text-red-600');
                        }
                    }
                });
            }
        }));
    });
</script>
@endpush


































