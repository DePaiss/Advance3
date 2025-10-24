@extends('layouts.app')

@section('title', 'Jadwal Dokter - Klinik Management System')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Jadwal Dokter</h1>
            <p class="text-gray-600">Kelola jadwal praktek dokter</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Doctor Schedules Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($doctors as $doctor)
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-200">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="p-3 bg-blue-100 rounded-full">
                            <i class="fas fa-user-md text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $doctor->nama }}</h3>
                            <p class="text-sm text-gray-600">{{ $doctor->spesialisasi }}</p>
                        </div>
                    </div>
                    
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-id-card mr-2 text-gray-400"></i>
                            <span><strong>No. Izin:</strong> {{ $doctor->no_izin }}</span>
                        </div>
                        <div class="flex items-start text-sm text-gray-600">
                            <i class="fas fa-clock mr-2 text-gray-400 mt-1"></i>
                            <span><strong>Jadwal:</strong> {{ $doctor->jadwal }}</span>
                        </div>
                    </div>
                    
                    <div class="flex space-x-2">
                        <a href="{{ route('schedules.show', $doctor) }}" 
                           class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center font-medium py-2 px-4 rounded-lg transition duration-200">
                            <i class="fas fa-eye mr-2"></i>
                            Lihat Jadwal
                        </a>
                        <a href="{{ route('schedules.edit', $doctor) }}" 
                           class="flex-1 bg-yellow-600 hover:bg-yellow-700 text-white text-center font-medium py-2 px-4 rounded-lg transition duration-200">
                            <i class="fas fa-edit mr-2"></i>
                            Edit
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="text-center py-12">
                    <div class="text-gray-400 mb-4">
                        <i class="fas fa-calendar-times text-6xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Jadwal</h3>
                    <p class="text-gray-600">Belum ada dokter yang memiliki jadwal praktek</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
