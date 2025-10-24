@extends('layouts.app')

@section('title', 'Detail Jadwal Dokter - Klinik Management System')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Jadwal Dokter: {{ $doctor->nama }}</h1>
            <p class="text-gray-600">Detail jadwal praktek dan appointment</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('schedules.edit', $doctor) }}" 
               class="bg-yellow-600 hover:bg-yellow-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                <i class="fas fa-edit mr-2"></i>
                Edit Jadwal
            </a>
            <a href="{{ route('schedules.index') }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Doctor Information -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Dokter</h3>
            <div class="space-y-3">
                <div class="flex items-center">
                    <i class="fas fa-user-md text-blue-600 mr-3 w-5"></i>
                    <span class="text-gray-700"><strong>Nama:</strong> {{ $doctor->nama }}</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-stethoscope text-green-600 mr-3 w-5"></i>
                    <span class="text-gray-700"><strong>Spesialisasi:</strong> {{ $doctor->spesialisasi }}</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-id-card text-purple-600 mr-3 w-5"></i>
                    <span class="text-gray-700"><strong>No. Izin:</strong> {{ $doctor->no_izin }}</span>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-clock text-orange-600 mr-3 w-5 mt-1"></i>
                    <span class="text-gray-700"><strong>Jadwal Praktek:</strong> {{ $doctor->jadwal }}</span>
                </div>
            </div>
        </div>

        <div class="bg-blue-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Jadwal Praktek</h3>
            <div class="bg-blue-100 border border-blue-200 rounded-lg p-4">
                <p class="text-blue-800 font-medium text-lg">{{ $doctor->jadwal }}</p>
            </div>
        </div>
    </div>

    <!-- Appointments -->
    <div class="bg-white border border-gray-200 rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Appointment yang Dijadwalkan</h3>
        </div>
        
        @if($appointments->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tanggal
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Waktu
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Pasien
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($appointments as $appointment)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ \Carbon\Carbon::parse($appointment->tanggal_kunjungan)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ \Carbon\Carbon::parse($appointment->jam_kunjungan)->format('H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-8 w-8">
                                            <div class="h-8 w-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                                                <i class="fas fa-user text-sm"></i>
                                            </div>
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $appointment->patient->nama ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-medium rounded-full
                                        @if($appointment->status == 'selesai') bg-green-100 text-green-800
                                        @elseif($appointment->status == 'sedang_dilayani') bg-yellow-100 text-yellow-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <div class="text-gray-400 mb-4">
                    <i class="fas fa-calendar-times text-4xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Appointment</h3>
                <p class="text-gray-600">Belum ada appointment yang dijadwalkan untuk dokter ini</p>
            </div>
        @endif
    </div>
</div>
@endsection
