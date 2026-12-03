<x-layouts.app>
    <div class="mb-6 flex items-center text-sm">
        <a href="{{ route('dashboard') }}"
            class="text-blue-600 dark:text-blue-400 hover:underline">Dashboard</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-2 text-gray-400" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-gray-500 dark:text-gray-400">Pesanan</span>
    </div>

    @php
        $orderFilterQuery = array_filter([
            'customer_phone' => $customerPhone ?: null,
            'status' => $statusFilter ?: null,
            'division' => $divisionFilter ?: null,
            'all_time' => !empty($hasPeriodFilter) && !empty($allTime) ? 1 : null,
            'start_date' => !empty($hasPeriodFilter) && empty($allTime) ? ($startDate ?? null) : null,
            'end_date' => !empty($hasPeriodFilter) && empty($allTime) ? ($endDate ?? null) : null,
            'year' => !empty($hasPeriodFilter) && empty($allTime) ? ($year ?? null) : null,
            'month' => !empty($hasPeriodFilter) && empty($allTime) ? ($month ?? null) : null,
        ], fn ($value) => $value !== null && $value !== '');
        $filterFormQuery = collect($orderFilterQuery)->except(['status', 'division'])->all();
    @endphp

    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:justify-between sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Pesanan</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">Kelola pesanan</p>
            @if(!empty($customerPhone) || !empty($statusFilter) || !empty($divisionFilter) || !empty($hasPeriodFilter))
                <p class="mt-2 text-sm text-blue-700 dark:text-blue-300">
                    @if(!empty($customerPhone))
                        {{ __('Filter nomor WA:') }} <span class="font-semibold">{{ $customerPhone }}</span>
                    @endif
                    @if(!empty($statusFilter))
                        <span class="{{ !empty($customerPhone) ? 'ml-3' : '' }}">{{ __('Status:') }} <span class="font-semibold">{{ $statusFilter }}</span></span>
                    @endif
                    @if(!empty($divisionFilter))
                        <span class="{{ (!empty($customerPhone) || !empty($statusFilter)) ? 'ml-3' : '' }}">{{ __('Divisi:') }} <span class="font-semibold">{{ $divisionFilter }}</span></span>
                    @endif
                    @if(!empty($hasPeriodFilter))
                        <span class="{{ (!empty($customerPhone) || !empty($statusFilter) || !empty($divisionFilter)) ? 'ml-3' : '' }}">{{ __('Periode:') }} <span class="font-semibold">{{ $periodLabel }}</span></span>
                    @endif
                    <a href="{{ route('orders.index') }}" class="ml-2 underline">{{ __('Hapus filter') }}</a>
                </p>
            @endif
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('orders.pdf', $orderFilterQuery) }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md text-sm text-gray-800 dark:text-gray-100 hover:bg-gray-50 dark:hover:bg-gray-600">
                {{ __('Download PDF') }}
            </a>
            <a href="{{ route('orders.excel', $orderFilterQuery) }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-md text-sm hover:bg-emerald-700">
                {{ __('Download Excel') }}
            </a>
            @if(auth()->user()->hasPermission('create-orders'))
                <a href="{{ route('orders.create') }}">
                    <x-button type="primary">Buat Pesanan</x-button>
                </a>
            @endif
        </div>
    </div>

    <form method="GET" action="{{ route('orders.index') }}" class="mb-4 bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-4">
        @foreach($filterFormQuery as $name => $value)
            <input type="hidden" name="{{ $name }}" value="{{ $value }}">
        @endforeach
        <div class="flex flex-col sm:flex-row sm:items-end gap-3">
            <div>
                <label for="order-status-filter" class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">{{ __('Status') }}</label>
                <select
                    id="order-status-filter"
                    name="status"
                    onchange="this.form.submit()"
                    class="px-3 py-2 rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm min-w-[12rem]"
                >
                    <option value="">{{ __('Semua status') }}</option>
                    @foreach($orderStatuses as $orderStatus)
                        <option value="{{ $orderStatus->name }}" @selected(strcasecmp((string) $statusFilter, (string) $orderStatus->name) === 0)>{{ $orderStatus->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="order-division-filter" class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">{{ __('Divisi') }}</label>
                <select
                    id="order-division-filter"
                    name="division"
                    onchange="this.form.submit()"
                    class="px-3 py-2 rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm min-w-[12rem]"
                >
                    <option value="">{{ __('Semua divisi') }}</option>
                    @foreach($divisions as $division)
                        <option value="{{ $division->nama }}" @selected(strcasecmp((string) $divisionFilter, (string) $division->nama) === 0)>{{ $division->nama }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md w-fit">
                {{ __('Terapkan') }}
            </button>
        </div>
    </form>

    <div class="min-w-0 bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 dt-scroll-x">
            <table id="orders-table" class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">No. Pesanan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Divisi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Penjemputan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Pembuat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Dibuat Pada</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.tailwindcss.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    @include('partials.datatables-mobile')

    <script>
        $(document).ready(function() {
            $('#orders-table').DataTable({
                processing: true,
                serverSide: true,
                scrollX: true,
                autoWidth: false,
                ajax: @json(route('orders.index', $orderFilterQuery)),
                columns: [
                    { data: 'order_number', name: 'order_number' },
                    { data: 'customer_name', name: 'customer_name' },
                    { data: 'division_name', name: 'division.nama' },
                    { data: 'pickup_datetime', name: 'pickup_datetime' },
                    { data: 'price', name: 'price' },
                    { data: 'status_badge', name: 'order_status_id' },
                    { data: 'created_by_name', name: 'created_by_name' },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-right whitespace-nowrap' }
                ],
                order: [[7, 'desc']],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Cari pesanan...",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ pesanan",
                    infoEmpty: "Pesanan tidak ditemukan",
                    infoFiltered: "(difilter dari _MAX_ total pesanan)",
                    zeroRecords: "Tidak ada pesanan yang cocok",
                    emptyTable: "Belum ada pesanan"
                },
                dom: '<"flex flex-col md:flex-row justify-between items-center mb-4"lf>rt<"flex flex-col md:flex-row justify-between items-center mt-4"ip>',
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                stripeClasses: ['bg-white dark:bg-gray-800', 'bg-gray-50 dark:bg-gray-900']
            });
        });
    </script>

    <style>
        #orders-table {
            border-collapse: separate !important;
            border-spacing: 0;
        }
        
        #orders-table thead th {
            border-bottom: 2px solid #e5e7eb;
            background-color: #f9fafb;
        }
        
        .dark #orders-table thead th {
            border-bottom-color: #374151;
            background-color: #1f2937;
        }
        
        #orders-table tbody tr {
            border-bottom: 1px solid #e5e7eb;
        }
        
        .dark #orders-table tbody tr {
            border-bottom-color: #374151;
        }
        
        #orders-table tbody tr.odd {
            background-color: #ffffff;
        }
        
        #orders-table tbody tr.even {
            background-color: #f9fafb;
        }
        
        .dark #orders-table tbody tr.odd {
            background-color: #1f2937;
        }
        
        .dark #orders-table tbody tr.even {
            background-color: #111827;
        }
        
        #orders-table tbody tr:hover {
            background-color: #e5e7eb !important;
        }
        
        .dark #orders-table tbody tr:hover {
            background-color: #374151 !important;
        }
        
        #orders-table tbody td {
            border-right: 1px solid #e5e7eb;
            padding: 12px 24px;
        }
        
        .dark #orders-table tbody td {
            border-right-color: #374151;
        }
        
        #orders-table tbody td:last-child {
            border-right: none;
        }
        
        #orders-table thead th {
            border-right: 1px solid #e5e7eb;
        }
        
        .dark #orders-table thead th {
            border-right-color: #374151;
        }
        
        #orders-table thead th:last-child {
            border-right: none;
        }
        
        #orders-table tbody td a,
        #orders-table tbody td form {
            display: inline;
            white-space: nowrap;
        }
        
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            @apply px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            @apply px-3 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 mx-1;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            @apply bg-blue-600 text-white border-blue-600;
        }
        
        .dataTables_wrapper .dataTables_info {
            @apply text-sm text-gray-600 dark:text-gray-400;
        }
    </style>
</x-layouts.app>
