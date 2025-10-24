@extends('layouts.app')

@section('title', 'Edit Jadwal Dokter - Klinik Management System')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Jadwal Dokter</h1>
            <p class="text-gray-600">Update jadwal praktek untuk {{ $doctor->nama }}</p>
        </div>
        <a href="{{ route('schedules.show', $doctor) }}" 
           class="bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali
        </a>
    </div>

    <!-- Form -->
    <div class="max-w-2xl">
        <form action="{{ route('schedules.update', $doctor) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Dokter</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Dokter</label>
                        <input type="text" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-600" 
                               value="{{ $doctor->nama }}" readonly>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Spesialisasi</label>
                        <input type="text" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-600" 
                               value="{{ $doctor->spesialisasi }}" readonly>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Jadwal Praktek</h3>
                
                <div class="mb-4">
                    <label for="jadwal" class="block text-sm font-medium text-gray-700 mb-2">
                        Jadwal Praktek <span class="text-red-500">*</span>
                    </label>
                    <textarea 
                        id="jadwal" 
                        name="jadwal" 
                        rows="4" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('jadwal') border-red-500 @enderror"
                        placeholder="Contoh: Senin-Jumat 08:00-17:00, Sabtu 08:00-12:00"
                        required
                    >{{ old('jadwal', $doctor->jadwal) }}</textarea>
                    
                    @error('jadwal')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    
                    <p class="mt-2 text-sm text-gray-600">
                        <i class="fas fa-info-circle mr-1"></i>
                        Masukkan jadwal praktek dokter dengan format yang jelas dan mudah dipahami.
                    </p>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('schedules.show', $doctor) }}" 
                       class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                        Batal
                    </a>
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-200">
                        <i class="fas fa-save mr-2"></i>
                        Update Jadwal
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
