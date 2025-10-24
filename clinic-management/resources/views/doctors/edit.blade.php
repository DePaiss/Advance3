@extends('layouts.app')

@section('title', 'Edit Dokter - Klinik Management System')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Data Dokter</h1>
            <p class="text-gray-600">Update informasi dokter: {{ $doctor->nama }}</p>
        </div>
        <a href="{{ route('doctors.index') }}" 
           class="bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali
        </a>
    </div>

    <!-- Form -->
    <div class="max-w-2xl">
        <form action="{{ route('doctors.update', $doctor) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Dokter</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Dokter <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="nama" 
                               name="nama" 
                               value="{{ old('nama', $doctor->nama) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('nama') border-red-500 @enderror"
                               placeholder="Masukkan nama dokter"
                               required>
                        @error('nama')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="spesialisasi" class="block text-sm font-medium text-gray-700 mb-2">
                            Spesialisasi <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="spesialisasi" 
                               name="spesialisasi" 
                               value="{{ old('spesialisasi', $doctor->spesialisasi) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('spesialisasi') border-red-500 @enderror"
                               placeholder="Contoh: Dokter Umum, Dokter Gigi"
                               required>
                        @error('spesialisasi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Praktek</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="no_izin" class="block text-sm font-medium text-gray-700 mb-2">
                            No. Izin Praktek <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="no_izin" 
                               name="no_izin" 
                               value="{{ old('no_izin', $doctor->no_izin) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('no_izin') border-red-500 @enderror"
                               placeholder="Contoh: SIP.001.2023"
                               required>
                        @error('no_izin')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="jadwal" class="block text-sm font-medium text-gray-700 mb-2">
                            Jadwal Praktek <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="jadwal" 
                               name="jadwal" 
                               value="{{ old('jadwal', $doctor->jadwal) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('jadwal') border-red-500 @enderror"
                               placeholder="Contoh: Senin-Jumat 08:00-17:00"
                               required>
                        @error('jadwal')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-blue-600 mr-2 mt-1"></i>
                        <div class="text-sm text-blue-800">
                            <p class="font-medium mb-1">Tips pengisian:</p>
                            <ul class="list-disc list-inside space-y-1">
                                <li>Pastikan nama dokter sesuai dengan dokumen resmi</li>
                                <li>Spesialisasi harus jelas dan spesifik</li>
                                <li>No. Izin harus valid dan terdaftar</li>
                                <li>Jadwal praktek harus mudah dipahami pasien</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6">
                <a href="{{ route('doctors.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                    Batal
                </a>
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-200">
                    <i class="fas fa-save mr-2"></i>
                    Update Dokter
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
