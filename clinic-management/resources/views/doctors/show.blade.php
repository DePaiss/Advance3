@extends('layouts.app')

@section('title', 'Detail Dokter - Klinik Management System')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Detail Dokter</h1>
            <p class="text-gray-600">Informasi lengkap dokter dan jadwal praktek</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('doctors.edit', $doctor) }}" 
               class="bg-yellow-600 hover:bg-yellow-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                <i class="fas fa-edit mr-2"></i>
                Edit Dokter
            </a>
            <a href="{{ route('doctors.index') }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>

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
            <div class="mt-4 text-sm text-gray-600">
                <p><i class="fas fa-info-circle mr-2"></i>Jadwal ini dapat diubah melalui menu edit</p>
            </div>
        </div>
    </div>

    <!-- Additional Information -->
    <div class="bg-white border border-gray-200 rounded-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Sistem</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="font-medium text-gray-900 mb-2">Data Dibuat</h4>
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-calendar-plus mr-2"></i>
                    {{ $doctor->created_at->format('d/m/Y H:i') }}
                </div>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="font-medium text-gray-900 mb-2">Terakhir Diupdate</h4>
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-calendar-check mr-2"></i>
                    {{ $doctor->updated_at->format('d/m/Y H:i') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
