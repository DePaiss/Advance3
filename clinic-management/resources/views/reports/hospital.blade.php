<!-- resources/views/reports/hospital.blade.php -->
@extends('layouts.app')

@section('title', 'Laporan Rumah Sakit')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Laporan Klinik</h1>
    <p class="text-gray-600">Ringkasan pemasukan dan transaksi pada rentang tanggal</p>
    <form method="GET" class="mt-4 grid grid-cols-1 md:grid-cols-4 gap-4">
        <input type="date" name="start" value="{{ $start->toDateString() }}" class="border border-gray-300 rounded-lg px-4 py-2">
        <input type="date" name="end" value="{{ $end->toDateString() }}" class="border border-gray-300 rounded-lg px-4 py-2">
        <button class="bg-primary text-white px-6 py-2 rounded-lg">Terapkan</button>
        <a href="#" onclick="window.print()" class="bg-gray-600 text-white px-6 py-2 rounded-lg text-center">Cetak</a>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-gray-600">Total Transaksi</p>
        <p class="text-2xl font-semibold">{{ $summary['count'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-gray-600">Total Pemasukan</p>
        <p class="text-2xl font-semibold">Rp {{ number_format($summary['total_revenue']) }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-gray-600">Per Metode</p>
        <ul class="mt-2 text-sm">
            <li>Cash: Rp {{ number_format($summary['by_method']['cash']) }}</li>
            <li>Transfer: Rp {{ number_format($summary['by_method']['transfer']) }}</li>
            <li>BPJS: Rp {{ number_format($summary['by_method']['bpjs']) }}</li>
        </ul>
    </div>
    </div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pasien</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Metode</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($payments as $p)
            <tr>
                <td class="px-6 py-4 text-sm">{{ $p->payment_date->format('d/m/Y H:i') }}</td>
                <td class="px-6 py-4 text-sm">{{ $p->kode_transaksi }}</td>
                <td class="px-6 py-4 text-sm">{{ $p->appointment->patient->nama }}</td>
                <td class="px-6 py-4 text-sm">{{ $p->payment_method === 'mandiri' ? 'transfer' : $p->payment_method }}</td>
                <td class="px-6 py-4 text-sm">Rp {{ number_format($p->total_amount) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-4 text-center text-gray-500">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>
@endsection


