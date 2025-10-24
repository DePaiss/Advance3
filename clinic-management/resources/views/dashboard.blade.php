<!-- resources/views/dashboard.blade.php -->
@extends('layouts.app')

@section('title', 'Dashboard - Klinik Management System')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
    <p class="text-gray-600">Selamat datang di Sistem Manajemen Klinik Paiss</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-full">
                <i class="fas fa-users text-blue-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <h2 class="text-lg font-semibold text-gray-900">{{ $totalPatients ?? 0 }}</h2>
                <p class="text-gray-600">Total Pasien</p>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-full">
                <i class="fas fa-calendar-check text-green-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <h2 class="text-lg font-semibold text-gray-900">{{ $todayAppointments ?? 0 }}</h2>
                <p class="text-gray-600">Kunjungan Hari Ini</p>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center">
            <div class="p-3 bg-yellow-100 rounded-full">
                <i class="fas fa-user-md text-yellow-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <h2 class="text-lg font-semibold text-gray-900">{{ $totalDoctors ?? 0 }}</h2>
                <p class="text-gray-600">Dokter</p>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center">
            <div class="p-3 bg-purple-100 rounded-full">
                <i class="fas fa-money-bill text-purple-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <h2 class="text-lg font-semibold text-gray-900">Rp {{ number_format($todayRevenue ?? 0) }}</h2>
                <p class="text-gray-600">Pendapatan Hari Ini</p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activities -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Antrian Hari Ini</h3>
        <div class="space-y-3">
            @forelse($recentAppointments ?? [] as $appointment)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                <div>
                    <p class="font-medium">{{ $appointment->patient->nama }}</p>
                    <p class="text-sm text-gray-600">Dr. {{ $appointment->doctor->nama }}</p>
                </div>
                <span class="px-2 py-1 text-xs font-medium rounded-full
                    @if($appointment->status === 'menunggu') bg-yellow-100 text-yellow-800
                    @elseif($appointment->status === 'sedang_dilayani') bg-blue-100 text-blue-800
                    @elseif($appointment->status === 'selesai') bg-green-100 text-green-800
                    @else bg-red-100 text-red-800 @endif">
                    {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                </span>
            </div>
            @empty
            <p class="text-gray-500 text-center">Tidak ada antrian hari ini</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pasien Terbaru</h3>
        <div class="space-y-3">
            @forelse($recentPatients ?? [] as $patient)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                <div>
                    <p class="font-medium">{{ $patient->nama }}</p>
                    <p class="text-sm text-gray-600">{{ $patient->no_rekam_medis }}</p>
                </div>
                <span class="text-sm text-gray-500">{{ $patient->created_at->diffForHumans() }}</span>
            </div>
            @empty
            <p class="text-gray-500 text-center">Belum ada pasien terdaftar</p>
            @endforelse
        </div>
    </div>
</div>
@endsection