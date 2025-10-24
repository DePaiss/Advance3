<!-- resources/views/payments/index.blade.php -->
@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Pembayaran</h1>
    <p class="text-gray-600">Kelola pembayaran pasien</p>
</div>

<!-- Filter -->
<div class="bg-white p-4 rounded-lg shadow mb-6">
    <form method="GET" action="{{ route('payments.index') }}">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="date" name="date" value="{{ request('date') }}" 
                   class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary">
            <select name="status" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Gagal</option>
            </select>
            <select name="payment_method" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary">
                <option value="">Semua Metode</option>
                <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                <option value="bpjs" {{ request('payment_method') === 'bpjs' ? 'selected' : '' }}>BPJS</option>
                <option value="mandiri" {{ request('payment_method') === 'mandiri' ? 'selected' : '' }}>Mandiri</option>
            </select>
            <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                <i class="fas fa-search mr-2"></i>Filter
            </button>
        </div>
    </form>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white p-4 rounded-lg shadow">
        <div class="flex items-center">
            <div class="p-2 bg-green-100 rounded">
                <i class="fas fa-money-bill text-green-600"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-gray-600">Total Hari Ini</p>
                <p class="text-lg font-semibold">Rp {{ number_format($todayTotal ?? 0) }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow">
        <div class="flex items-center">
            <div class="p-2 bg-yellow-100 rounded">
                <i class="fas fa-clock text-yellow-600"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-gray-600">Pending</p>
                <p class="text-lg font-semibold">{{ $pendingCount ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow">
        <div class="flex items-center">
            <div class="p-2 bg-blue-100 rounded">
                <i class="fas fa-credit-card text-blue-600"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-gray-600">BPJS</p>
                <p class="text-lg font-semibold">{{ $bpjsCount ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow">
        <div class="flex items-center">
            <div class="p-2 bg-purple-100 rounded">
                <i class="fas fa-university text-purple-600"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-gray-600">Mandiri</p>
                <p class="text-lg font-semibold">{{ $mandiriCount ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Payments Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode Transaksi</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pasien</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Metode</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($payments ?? [] as $payment)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $payment->kode_transaksi }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div>
                        <div class="text-sm font-medium text-gray-900">{{ $payment->appointment->patient->nama }}</div>
                        <div class="text-sm text-gray-500">{{ $payment->appointment->patient->no_rekam_medis }}</div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Rp {{ number_format($payment->total_amount) }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    <div class="flex items-center space-x-2">
                        @php
                            $methodInfo = \App\Http\Controllers\PaymentController::getPaymentMethodInfo($payment->payment_method);
                        @endphp
                        @if(isset($methodInfo['logo']) && !empty($methodInfo['logo']))
                            <img src="{{ $methodInfo['logo'] }}" alt="{{ $methodInfo['label'] }}" class="h-8 w-12 object-contain" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                            <i class="{{ $methodInfo['icon'] }} {{ $methodInfo['color'] }}" style="display: none;"></i>
                        @else
                            <i class="{{ $methodInfo['icon'] }} {{ $methodInfo['color'] }} text-xl"></i>
                        @endif
                        <div>
                            <div class="font-medium">{{ $methodInfo['label'] }}</div>
                            @if($payment->payment_method === 'mandiri' && $payment->selected_bank)
                            <div class="text-xs text-gray-500 flex items-center space-x-1">
                                <img src="{{ \App\Http\Controllers\PaymentController::getBankLogo($payment->selected_bank) }}" alt="{{ strtoupper($payment->selected_bank) }}" class="h-3 w-4 object-contain">
                                <span>{{ \App\Http\Controllers\PaymentController::getBankDisplayName($payment->selected_bank) }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs font-medium rounded-full
                        @if($payment->status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($payment->status === 'paid') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($payment->status) }}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ $payment->payment_date ? $payment->payment_date->format('d/m/Y H:i') : '-' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    @if($payment->status === 'pending')
                    <a href="{{ route('payments.show', $payment) }}" class="text-green-600 hover:text-green-900 mr-2">
                        <i class="fas fa-check"></i> Bayar
                    </a>
                    @endif
                    <a href="{{ route('payments.show', $payment) }}" class="text-blue-600 hover:text-blue-900">
                        <i class="fas fa-eye"></i>
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada data pembayaran</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script></script>
@endsection