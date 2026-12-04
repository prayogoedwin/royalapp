<x-layouts.app>
    <div class="mb-6 flex items-center text-sm">
        <a href="{{ route('dashboard') }}" class="text-blue-600 dark:text-blue-400 hover:underline">Dashboard</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <a href="{{ route('orders.index') }}" class="text-blue-600 dark:text-blue-400 hover:underline">Pesanan</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-gray-500 dark:text-gray-400">Detail</span>
    </div>

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Pesanan {{ $order->order_number }}</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">Detail pesanan dan kendaraan.</p>
        </div>
        <div class="flex gap-2">
            @php
                $canAccessEdit = auth()->user()->hasPermission('edit-orders')
                    || auth()->user()->hasPermission('edit-order-report')
                    || auth()->user()->hasPermission('create-order-expenses')
                    || auth()->user()->hasPermission('create-order-etoll')
                    || auth()->user()->hasPermission('create-order-photos')
                    || auth()->user()->hasPermission('create-order-vehicle-issues')
                    || auth()->user()->hasPermission('edit-order-vehicle-issues');
            @endphp
            <x-button type="primary" tag="a" href="{{ route('orders.surat-jalan', $order) }}" target="_blank">
                Surat Jalan
            </x-button>
            <x-button type="secondary" tag="a" href="{{ route('orders.invoice', $order) }}" target="_blank">
                Invoice
            </x-button>
            @if($canAccessEdit)
                <a href="{{ route('orders.edit', $order) }}">
                    <x-button type="secondary">
                        {{ auth()->user()->hasPermission('edit-orders') ? 'Ubah Pesanan' : 'Input Data Driver' }}
                    </x-button>
                </a>
            @endif
        </div>
    </div>

    <div class="space-y-6">
        <div class="space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Informasi Pesanan</h2>
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Pelanggan</dt>
                            <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->customer_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Telepon</dt>
                            <dd class="text-base text-gray-900 dark:text-gray-100">
                                @if($order->whatsappAppUrl())
                                    <a href="{{ $order->whatsappAppUrl() }}" target="_blank" rel="noopener noreferrer" class="text-green-600 dark:text-green-400 hover:underline">{{ $order->customer_phone }}</a>
                                    <div class="mt-1 flex flex-wrap gap-x-3 gap-y-1 text-xs">
                                        <a href="{{ $order->whatsappAppUrl() }}" target="_blank" rel="noopener noreferrer" class="text-green-600 dark:text-green-400 hover:underline">Buka aplikasi WhatsApp</a>
                                        <a href="{{ $order->whatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="text-gray-500 dark:text-gray-400 hover:underline">Buka WhatsApp Web</a>
                                    </div>
                                @else
                                    {{ $order->customer_phone }}
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Divisi</dt>
                            <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->division->nama }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Kode Unit</dt>
                            <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->unit_code ?? '-' }}</dd>
                        </div>
                        <div class="md:col-span-2">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Alamat Penjemputan</dt>
                            <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->pickup_address }}</dd>
                            @if($order->pickup_maps_url)
                                <dd class="mt-1">
                                    <a href="{{ $order->pickup_maps_url }}" target="_blank" rel="noopener noreferrer" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
                                        Buka penjemputan di Google Maps
                                    </a>
                                </dd>
                            @endif
                        </div>
                        <div class="md:col-span-2">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Alamat Tujuan</dt>
                            <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->destination_address }}</dd>
                            @if($order->destination_maps_url)
                                <dd class="mt-1">
                                    <a href="{{ $order->destination_maps_url }}" target="_blank" rel="noopener noreferrer" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
                                        Buka tujuan di Google Maps
                                    </a>
                                </dd>
                            @endif
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Waktu Penjemputan</dt>
                            <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->pickup_datetime->format('d M Y H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Janji Temu</dt>
                            <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->appointment ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Harga</dt>
                            <dd class="text-base text-gray-900 dark:text-gray-100">Rp {{ number_format($order->price, 0, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Metode Pembayaran</dt>
                            <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->payment_method ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status Pembayaran</dt>
                            <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->payment_status ?? '-' }}</dd>
                        </div>
                        <div class="md:col-span-2">
                            @include('orders.partials.payment-proof', [
                                'order' => $order,
                                'showInput' => false,
                                'showPreview' => true,
                            ])
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                            <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->orderStatus->name }}</dd>
                        </div>
                        @if($order->notes)
                        <div class="md:col-span-2">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Catatan</dt>
                            <dd class="text-base text-gray-900 dark:text-gray-100 whitespace-pre-line">{{ $order->notes }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>

            @if($order->orderAmbulance)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="p-6">
                        <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Detail Ambulans</h2>
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Nama</dt>
                                <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->orderAmbulance->patient_name ?: '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Kondisi Pasien</dt>
                                <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->orderAmbulance->patient_condition ?: '-' }}</dd>
                            </div>
                            <div class="md:col-span-2">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Kebutuhan Medis</dt>
                                <dd class="text-base text-gray-900 dark:text-gray-100 whitespace-pre-line">{{ $order->orderAmbulance->medical_needs ?: '-' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            @endif

            @if($order->orderTowing)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="p-6">
                        <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Detail Towing</h2>
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Jenis Mobil</dt>
                                <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->orderTowing->car_type ?: '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Kondisi Mobil</dt>
                                <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->orderTowing->car_condition ?: '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Warna Mobil</dt>
                                <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->orderTowing->car_color ?: '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Nopol</dt>
                                <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->orderTowing->nopol ?: '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">No. Rangka</dt>
                                <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->orderTowing->chassis_number ?: '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Nama Penerima</dt>
                                <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->orderTowing->receiver_name ?: '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">No. HP Penerima</dt>
                                <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->orderTowing->receiver_phone ?: '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Ketentuan Pembayaran</dt>
                                <dd class="text-base text-gray-900 dark:text-gray-100 whitespace-pre-line">{{ $order->orderTowing->payment_requirement ?: '-' }}</dd>
                            </div>
                            <div class="md:col-span-2">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Catatan</dt>
                                <dd class="text-base text-gray-900 dark:text-gray-100 whitespace-pre-line">{{ $order->orderTowing->notes ?: '-' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            @endif

            {{-- Order Report --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Laporan Pesanan</h2>
                    @if(!$order->orderReport)
                        <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada laporan untuk pesanan ini.</p>
                    @else
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">KM Awal</dt>
                                <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->orderReport->km_awal }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">KM Akhir</dt>
                                <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->orderReport->km_akhir }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">KM Selisih</dt>
                                <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->orderReport->km_selisih !== null ? number_format($order->orderReport->km_selisih, 2, ',', '.') : '—' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status order</dt>
                                <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->orderStatus?->name ?? '—' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Waktu Selesai</dt>
                                <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->orderReport->deliver_datetime?->format('d M Y H:i') ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Saldo Sebelum E-Toll</dt>
                                <dd class="text-base text-gray-900 dark:text-gray-100">
                                    {{ $order->orderReport->saldo_etoll_before !== null ? 'Rp '.number_format($order->orderReport->saldo_etoll_before, 0, ',', '.') : '-' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Saldo Sesudah E-Toll</dt>
                                <dd class="text-base text-gray-900 dark:text-gray-100">
                                    {{ $order->orderReport->saldo_etoll_after !== null ? 'Rp '.number_format($order->orderReport->saldo_etoll_after, 0, ',', '.') : '-' }}
                                </dd>
                            </div>
                            @if($order->orderReport->submitted_at)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Dikirim Pada</dt>
                                    <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->orderReport->submitted_at?->format('d M Y H:i') }}</dd>
                                </div>
                            @endif
                            @if($order->orderReport->approved_at)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Disetujui Pada</dt>
                                    <dd class="text-base text-gray-900 dark:text-gray-100">{{ $order->orderReport->approved_at?->format('d M Y H:i') }}</dd>
                                </div>
                            @endif
                            @if($order->orderReport->notes)
                                <div class="md:col-span-2">
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Catatan</dt>
                                    <dd class="text-base text-gray-900 dark:text-gray-100 whitespace-pre-line">{{ $order->orderReport->notes }}</dd>
                                </div>
                            @endif
                        </dl>
                    @endif
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Crew</h2>
                    @if($order->orderCrews->isEmpty())
                        <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada crew untuk pesanan ini.</p>
                    @else
                        <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($order->orderCrews as $crew)
                                <li class="py-2 flex justify-between items-center">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $crew->employee->full_name ?? '-' }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $crew->role ?? ($crew->employee->position->nama ?? '-') }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Foto</h2>
                    @if($order->orderPhotos->isEmpty())
                        <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada foto untuk pesanan ini.</p>
                    @else
                        <div x-data="imageLightbox()">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                @foreach($order->orderPhotos as $photo)
                                    <div class="space-y-2">
                                        <button
                                            type="button"
                                            class="block w-full cursor-zoom-in"
                                            @click="show(@js(asset('storage/'.$photo->path)), @js($photo->title ?? 'Foto'))"
                                        >
                                            <img src="{{ asset('storage/'.$photo->path) }}"
                                                 alt="{{ $photo->title }}"
                                                 class="rounded-md w-full object-cover max-h-40 bg-gray-100 dark:bg-gray-900">
                                        </button>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $photo->title }}</p>
                                            @if($photo->description)
                                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $photo->description }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @include('orders.partials.image-lightbox')
                        </div>
                    @endif
                </div>
            </div>

            {{-- Order Expenses --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Pengeluaran Pesanan</h2>
                    @if($order->orderExpenses->isEmpty())
                        <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada pengeluaran untuk pesanan ini.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-200 dark:border-gray-700 text-xs uppercase text-gray-500 dark:text-gray-400">
                                        <th class="py-2 pr-4 text-left">Kategori</th>
                                        <th class="py-2 pr-4 text-left">Deskripsi</th>
                                        <th class="py-2 pr-4 text-right">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($order->orderExpenses as $expense)
                                        <tr>
                                            <td class="py-2 pr-4 text-gray-900 dark:text-gray-100">
                                                {{ \App\Models\OrderExpense::getCategoryLabel($expense->expense_category) }}
                                            </td>
                                            <td class="py-2 pr-4 text-gray-900 dark:text-gray-100">
                                                {{ $expense->description ?? '-' }}
                                            </td>
                                            <td class="py-2 pr-4 text-right text-gray-900 dark:text-gray-100">
                                                Rp {{ number_format($expense->amount, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            {{-- E-Toll Transactions --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">E-Toll</h2>
                    @if($order->orderEtollTransactions->isEmpty())
                        <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada transaksi e-toll untuk pesanan ini.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-200 dark:border-gray-700 text-xs uppercase text-gray-500 dark:text-gray-400">
                                        <th class="py-2 pr-4 text-right">Bayar Per Pintu Tol</th>
                                        <th class="py-2 pr-4 text-left">Foto</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($order->orderEtollTransactions as $trx)
                                        @php
                                            $paidPerGate = $trx->usage_amount;
                                            if ($paidPerGate === null && $trx->balance_before !== null && $trx->balance_after !== null) {
                                                $paidPerGate = max(0, (float) $trx->balance_before - (float) $trx->balance_after);
                                            }
                                        @endphp
                                        <tr>
                                            <td class="py-2 pr-4 text-right text-gray-900 dark:text-gray-100">
                                                Rp {{ number_format($paidPerGate ?? 0, 0, ',', '.') }}
                                            </td>
                                            <td class="py-2 pr-4">
                                                @if($trx->receipt_photo ?? null)
                                                    <a href="{{ asset('storage/'.$trx->receipt_photo) }}" target="_blank" class="text-blue-600 dark:text-blue-400 hover:underline text-xs">Lihat foto</a>
                                                @else
                                                    <span class="text-gray-400 text-xs">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Vehicle Issues, susunan sama seperti di halaman edit, ditaruh di bawah --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Masalah Kendaraan</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Daftar masalah kendaraan untuk pesanan ini.</p>

                @if($order->orderVehicleIssues->isEmpty())
                    <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada masalah kendaraan.</p>
                @else
                    <ul class="space-y-2">
                        @foreach($order->orderVehicleIssues as $issue)
                            <li class="flex items-center gap-3 py-2 border-b border-gray-200 dark:border-gray-700 last:border-0">
                                <span class="text-gray-700 dark:text-gray-300">
                                    {{ \App\Models\OrderVehicleIssue::getCategoryLabel($issue->issue_category ?? '') }} – {{ \Illuminate\Support\Str::limit($issue->description, 40) }}
                                </span>
                                <a href="{{ route('order-vehicle-issues.show', $issue) }}" class="text-blue-600 dark:text-blue-400 hover:underline text-sm">Lihat</a>
                                @if(auth()->user()->hasPermission('edit-orders'))
                                    <a href="{{ route('order-vehicle-issues.edit', $issue) }}" class="text-gray-600 dark:text-gray-400 hover:underline text-sm">Edit</a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
