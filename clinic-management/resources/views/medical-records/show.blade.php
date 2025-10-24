@extends('layouts.app')

@section('title', 'Detail Rekam Medis - Klinik Management System')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Detail Rekam Medis</h1>
            <p class="text-gray-600">Informasi lengkap rekam medis pasien</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('medical-records.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <!-- Medical Record Information -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Patient Information -->
        <div class="bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-user text-primary mr-2"></i>
                Informasi Pasien
            </h3>
            <div class="space-y-3">
                <div class="flex items-center">
                    <div class="w-20 text-sm font-medium text-gray-600">Nama:</div>
                    <div class="text-gray-900">{{ $medicalRecord->patient->nama }}</div>
                </div>
                <div class="flex items-center">
                    <div class="w-20 text-sm font-medium text-gray-600">NIK:</div>
                    <div class="text-gray-900">{{ $medicalRecord->patient->nik }}</div>
                </div>
                <div class="flex items-center">
                    <div class="w-20 text-sm font-medium text-gray-600">Umur:</div>
                    <div class="text-gray-900">{{ $medicalRecord->patient->umur }} tahun</div>
                </div>
                <div class="flex items-center">
                    <div class="w-20 text-sm font-medium text-gray-600">Alamat:</div>
                    <div class="text-gray-900">{{ $medicalRecord->patient->alamat }}</div>
                </div>
                <div class="flex items-center">
                    <div class="w-20 text-sm font-medium text-gray-600">No. HP:</div>
                    <div class="text-gray-900">{{ $medicalRecord->patient->telepon }}</div>
                </div>
            </div>
        </div>

        <!-- Doctor Information -->
        <div class="bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-user-md text-primary mr-2"></i>
                Informasi Dokter
            </h3>
            <div class="space-y-3">
                <div class="flex items-center">
                    <div class="w-20 text-sm font-medium text-gray-600">Nama:</div>
                    <div class="text-gray-900">{{ $medicalRecord->doctor->nama }}</div>
                </div>
                <div class="flex items-center">
                    <div class="w-20 text-sm font-medium text-gray-600">Spesialis:</div>
                    <div class="text-gray-900">{{ $medicalRecord->doctor->spesialisasi }}</div>
                </div>
                <div class="flex items-center">
                    <div class="w-20 text-sm font-medium text-gray-600">No. SIP:</div>
                    <div class="text-gray-900">{{ $medicalRecord->doctor->no_izin }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Medical Record Details -->
    <div class="bg-gray-50 rounded-lg p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-clipboard-list text-primary mr-2"></i>
            Detail Pemeriksaan
        </h3>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="space-y-3">
                <div class="flex items-center">
                    <div class="w-32 text-sm font-medium text-gray-600">Tanggal Periksa:</div>
                    <div class="text-gray-900">{{ $medicalRecord->tanggal_periksa->format('d/m/Y H:i') }}</div>
                </div>
                <div class="flex items-center">
                    <div class="w-32 text-sm font-medium text-gray-600">No. Appointment:</div>
                    <div class="text-gray-900">{{ $medicalRecord->appointment->no_appointment ?? 'N/A' }}</div>
                </div>
            </div>
            <div class="space-y-3">
                <div class="flex items-center">
                    <div class="w-32 text-sm font-medium text-gray-600">Status:</div>
                    <div class="text-gray-900">
                        @if($medicalRecord->tanggal_periksa->diffInDays(now()) <= 7)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Baru
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                Lama
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Medical Symptoms and Diagnosis -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Symptoms -->
        <div class="bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-thermometer-half text-primary mr-2"></i>
                Keluhan Pasien
            </h3>
            <div class="bg-white rounded-lg p-4 border border-gray-200">
                <p class="text-gray-700 leading-relaxed">
                    {{ $medicalRecord->keluhan ?: 'Tidak ada keluhan yang dicatat' }}
                </p>
            </div>
        </div>

        <!-- Diagnosis -->
        <div class="bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-stethoscope text-primary mr-2"></i>
                Diagnosa Dokter
            </h3>
            <div class="bg-white rounded-lg p-4 border border-gray-200">
                <p class="text-gray-700 leading-relaxed">
                    {{ $medicalRecord->diagnosa ?: 'Belum ada diagnosa' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Doctor Notes -->
    @if($medicalRecord->catatan_dokter)
    <div class="bg-gray-50 rounded-lg p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-notes-medical text-primary mr-2"></i>
            Catatan Dokter
        </h3>
        <div class="bg-white rounded-lg p-4 border border-gray-200">
            <p class="text-gray-700 leading-relaxed">
                {{ $medicalRecord->catatan_dokter }}
            </p>
        </div>
    </div>
    @endif


    <!-- Prescriptions -->
    @if($medicalRecord->prescriptions && $medicalRecord->prescriptions->count() > 0)
    <div class="bg-gray-50 rounded-lg p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-pills text-primary mr-2"></i>
            Resep Obat ({{ $medicalRecord->prescriptions->count() }} item)
        </h3>
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Nama Obat
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Dosis
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aturan Pakai
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Jumlah
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Harga
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($medicalRecord->prescriptions as $prescription)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $prescription->nama_obat }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $prescription->dosis }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">
                                {{ $prescription->aturan_pakai }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $prescription->jumlah }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            Rp {{ number_format($prescription->harga, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="bg-gray-50 rounded-lg p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-pills text-primary mr-2"></i>
            Resep Obat
        </h3>
        <div class="bg-white rounded-lg border border-gray-200 p-6 text-center">
            <p class="text-gray-500">Tidak ada resep obat untuk rekam medis ini</p>
        </div>
    </div>
    @endif

    <!-- Action Buttons -->
    <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
        <a href="{{ route('medical-records.index') }}" 
           class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-6 rounded-lg transition duration-200">
            Kembali ke Daftar
        </a>
        @if($medicalRecord->prescriptions && $medicalRecord->prescriptions->count() > 0)
        <a href="{{ route('medical-records.print-prescription', $medicalRecord) }}" 
           target="_blank"
           class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-6 rounded-lg transition duration-200 flex items-center">
            <i class="fas fa-print mr-2"></i>
            Cetak Resep
        </a>
        @endif
    </div>
</div>
@endsection
