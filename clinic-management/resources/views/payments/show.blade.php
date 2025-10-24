<!-- resources/views/payments/show.blade.php -->
@extends('layouts.app')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Detail Pembayaran</h1>
    <p class="text-gray-600">{{ $payment->kode_transaksi }}</p>
    <div class="mt-3 no-print">
        <button onclick="window.print()" class="bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-800">
            <i class="fas fa-print mr-2"></i>Cetak Pembayaran
        </button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Informasi Pembayaran -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pembayaran</h3>
        <dl class="space-y-3">
            <div class="flex justify-between">
                <dt class="text-gray-600">Kode Transaksi:</dt>
                <dd class="font-medium">{{ $payment->kode_transaksi }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-600">Total Amount:</dt>
                <dd class="font-medium text-green-600">Rp {{ number_format($payment->total_amount) }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-600">Metode Pembayaran:</dt>
                <dd class="font-medium">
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
                        <span>{{ $methodInfo['label'] }}</span>
                    </div>
                </dd>
            </div>
            @if($payment->payment_method === 'mandiri' && $payment->selected_bank)
            <div class="flex justify-between">
                <dt class="text-gray-600">Bank yang Dipilih:</dt>
                <dd class="font-medium">
                    <div class="flex items-center space-x-2">
                        <img src="{{ \App\Http\Controllers\PaymentController::getBankLogo($payment->selected_bank) }}" alt="{{ strtoupper($payment->selected_bank) }}" class="h-6 w-8 object-contain">
                        <span>{{ \App\Http\Controllers\PaymentController::getBankDisplayName($payment->selected_bank) }}</span>
                    </div>
                </dd>
            </div>
            @endif
            <div class="flex justify-between">
                <dt class="text-gray-600">Status:</dt>
                <dd>
                    <span class="px-2 py-1 text-xs font-medium rounded-full
                        @if($payment->status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($payment->status === 'paid') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($payment->status) }}
                    </span>
                </dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-600">Tanggal Bayar:</dt>
                <dd class="font-medium">
                    {{ $payment->payment_date ? $payment->payment_date->format('d/m/Y H:i') : 'Belum dibayar' }}
                </dd>
            </div>
        </dl>
    </div>

    <!-- Informasi Pasien -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pasien</h3>
        <dl class="space-y-3">
            <div class="flex justify-between">
                <dt class="text-gray-600">Nama:</dt>
                <dd class="font-medium">{{ $payment->appointment->patient->nama }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-600">No. Rekam Medis:</dt>
                <dd class="font-medium">{{ $payment->appointment->patient->no_rekam_medis }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-600">Dokter:</dt>
                <dd class="font-medium">Dr. {{ $payment->appointment->doctor->nama }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-600">Tanggal Kunjungan:</dt>
                <dd class="font-medium">{{ $payment->appointment->tanggal_kunjungan->format('d/m/Y') }}</dd>
            </div>
        </dl>

        @if($payment->status === 'pending')
        <div class="mt-6">
            <form method="POST" action="{{ route('payments.process', $payment) }}" class="space-y-4" id="paymentForm">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">Metode Pembayaran</label>
                    <select name="payment_method" id="payment_method" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        <option value="cash">Cash</option>
                        <option value="mandiri">Transfer</option>
                        <option value="bpjs">BPJS</option>
                    </select>
                </div>

                <div id="bankSection" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Bank</label>
                    <div class="grid grid-cols-2 gap-3">
                        @php
                            $banks = ['mandiri', 'bca', 'bri', 'bni'];
                        @endphp
                        @foreach($banks as $bank)
                        <label class="flex items-center space-x-3 border rounded-lg p-3 cursor-pointer hover:bg-gray-50 {{ ($bank === 'mandiri' && !$payment->selected_bank) || $bank === $payment->selected_bank ? 'border-blue-300 bg-blue-50' : '' }}">
                            <input type="radio" name="bank" value="{{ $bank }}" {{ ($bank === 'mandiri' && !$payment->selected_bank) || $bank === $payment->selected_bank ? 'checked' : '' }}>
                            <img src="{{ \App\Http\Controllers\PaymentController::getBankLogo($bank) }}" alt="{{ strtoupper($bank) }}" class="h-8 w-20 object-contain">
                            <span class="text-sm font-medium">{{ strtoupper($bank) }}</span>
                        </label>
                        @endforeach
                    </div>
                    <div class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded">
                        <p class="text-sm text-blue-900">Nomor Virtual Account:</p>
                        <p class="text-lg font-semibold text-blue-900">800589-0895-3829-8251-9</p>
                        <p class="text-xs text-blue-700">Gunakan nomor di atas untuk transfer melalui bank yang dipilih, lalu tunggu ACC admin.</p>
                    </div>
                </div>

                <button type="submit" class="w-full bg-green-500 text-white py-2 px-4 rounded-lg hover:bg-green-600">
                    <i class="fas fa-check mr-2"></i>Bayar Sekarang
                </button>

                <div class="flex items-center mt-2">
                    <input id="approveNow" type="checkbox" class="mr-2">
                    <label for="approveNow" class="text-sm text-gray-700">ACC Admin (centang untuk melunasi otomatis)</label>
                </div>
            </form>
        </div>
        @else
        <div class="mt-6">
            <div class="p-3 bg-green-50 border border-green-200 rounded text-green-800">
                Pembayaran telah disetujui. Terima kasih.
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Riwayat Transaksi -->
<div class="bg-white rounded-lg shadow p-6 mt-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Riwayat Transaksi</h3>
    <div class="space-y-2">
        <div class="flex justify-between text-sm">
            <span class="text-gray-600">{{ $payment->created_at->format('d/m/Y H:i') }}</span>
            <span>Transaksi dibuat</span>
        </div>
        @if($payment->payment_date)
        <div class="flex justify-between text-sm">
            <span class="text-gray-600">{{ $payment->payment_date->format('d/m/Y H:i') }}</span>
            <span class="text-green-600">Pembayaran berhasil</span>
        </div>
        @endif
    </div>
</div>

<script>
const methodSelect = document.getElementById('payment_method');
const bankSection = document.getElementById('bankSection');
function toggleBank() {
    bankSection.classList.toggle('hidden', methodSelect.value !== 'mandiri');
}
methodSelect.addEventListener('change', toggleBank);
toggleBank();

// Jika admin mencentang ACC, kirim field approve=1 saat submit
const approveNow = document.getElementById('approveNow');
const form = document.getElementById('paymentForm');
form.addEventListener('submit', function() {
    if (approveNow && approveNow.checked) {
        const hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'approve';
        hidden.value = '1';
        form.appendChild(hidden);
    }
});
</script>

<style>
@media print {
    .no-print { display: none !important; }
    .fixed { display: none !important; }
    body { background: #fff; }
}
</style>
@endsection