<!-- resources/views/appointments/index.blade.php -->
@extends('layouts.app')

@section('title', 'Rawat Jalan - Antrian')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Rawat Jalan</h1>
        <p class="text-gray-600">Kelola antrian pasien</p>
    </div>
    <a href="{{ route('appointments.create') }}" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-200">
        <i class="fas fa-plus mr-2"></i>
        Buat Antrian
    </a>
</div>

<!-- Filter -->
<div class="bg-white p-4 rounded-lg shadow mb-6">
    <form method="GET" action="{{ route('appointments.index') }}">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="date" name="date" value="{{ request('date', date('Y-m-d')) }}" 
                   class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary">
            <select name="doctor" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary">
                <option value="">Semua Dokter</option>
                @foreach($doctors ?? [] as $doctor)
                <option value="{{ $doctor->id }}" {{ request('doctor') == $doctor->id ? 'selected' : '' }}>
                    Dr. {{ $doctor->nama }}
                </option>
                @endforeach
            </select>
            <select name="status" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="sedang_dilayani" {{ request('status') === 'sedang_dilayani' ? 'selected' : '' }}>Sedang Dilayani</option>
                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
            <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                <i class="fas fa-search mr-2"></i>Filter
            </button>
        </div>
    </form>
</div>

<!-- Queue Display -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <h3 class="text-lg font-semibold text-yellow-800 mb-2">Menunggu</h3>
        <p class="text-2xl font-bold text-yellow-600">{{ $waitingCount ?? 0 }}</p>
    </div>
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h3 class="text-lg font-semibold text-blue-800 mb-2">Sedang Dilayani</h3>
        <p class="text-2xl font-bold text-blue-600">{{ $servingCount ?? 0 }}</p>
    </div>
    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
        <h3 class="text-lg font-semibold text-green-800 mb-2">Selesai</h3>
        <p class="text-2xl font-bold text-green-600">{{ $completedCount ?? 0 }}</p>
    </div>
</div>

<!-- Appointments Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Antrian</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pasien</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dokter</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jam</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($appointments ?? [] as $appointment)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $appointment->kode_antrian }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div>
                        <div class="text-sm font-medium text-gray-900">{{ $appointment->patient->nama }}</div>
                        <div class="text-sm text-gray-500">{{ $appointment->patient->no_rekam_medis }}</div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Dr. {{ $appointment->doctor->nama }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $appointment->jam_kunjungan }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs font-medium rounded-full
                        @if($appointment->status === 'menunggu') bg-yellow-100 text-yellow-800
                        @elseif($appointment->status === 'sedang_dilayani') bg-blue-100 text-blue-800
                        @elseif($appointment->status === 'selesai') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <div class="flex space-x-2">
                        @if($appointment->status === 'menunggu')
                        <form action="{{ route('appointments.update-status', $appointment) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="sedang_dilayani">
                            <button type="submit" class="text-blue-600 hover:text-blue-900" title="Panggil">
                                <i class="fas fa-play"></i>
                            </button>
                        </form>
                        @endif
                        
                        @if($appointment->status === 'sedang_dilayani')
                        <a href="{{ route('medical-records.create', ['appointment' => $appointment->id]) }}" 
                           class="text-green-600 hover:text-green-900" title="Buat Rekam Medis">
                            <i class="fas fa-clipboard-list"></i>
                        </a>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-4 text-center text-gray-500">Tidak ada data antrian</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
@if(isset($appointments) && $appointments->hasPages())
<div class="mt-6">
    {{ $appointments->links() }}
</div>
@endif
@endsection