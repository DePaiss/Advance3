<!-- resources/views/medical-records/index.blade.php -->
@extends('layouts.app')

@section('title', 'Rekam Medis - Klinik Management System')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Rekam Medis</h1>
            <p class="text-gray-600">Kelola data rekam medis pasien</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('medical-records.create') }}" 
               class="bg-primary hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200 flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Tambah Rekam Medis
            </a>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="mb-6">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <div class="relative">
                    <input type="text" 
                           id="search" 
                           placeholder="Cari berdasarkan nama pasien, dokter, atau diagnosa..." 
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                </div>
            </div>
            <div class="flex gap-2">
                <select id="filterStatus" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    <option value="">Semua Status</option>
                    <option value="baru">Baru</option>
                    <option value="lama">Lama</option>
                </select>
                <button onclick="resetFilters()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-200">
                    Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Medical Records Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200 rounded-lg">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                        No
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                        Tanggal Periksa
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                        Nama Pasien
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                        Dokter
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                        Keluhan
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                        Diagnosa
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                        Status
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($medicalRecords as $index => $record)
                <tr class="hover:bg-gray-50 transition duration-200">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ ($medicalRecords->currentPage() - 1) * $medicalRecords->perPage() + $index + 1 }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        <div class="flex flex-col">
                            <span class="font-medium">{{ $record->tanggal_periksa->format('d/m/Y') }}</span>
                            <span class="text-xs text-gray-500">{{ $record->tanggal_periksa->format('H:i') }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10">
                                <div class="h-10 w-10 rounded-full bg-primary text-white flex items-center justify-center">
                                    <i class="fas fa-user text-sm"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $record->patient->nama }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    ID: {{ $record->patient->id }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-8 w-8">
                                <div class="h-8 w-8 rounded-full bg-green-100 text-green-800 flex items-center justify-center">
                                    <i class="fas fa-user-md text-xs"></i>
                                </div>
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $record->doctor->nama }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $record->doctor->spesialisasi }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                        <div class="max-w-xs truncate" title="{{ $record->keluhan }}">
                            {{ Str::limit($record->keluhan, 50) }}
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                        <div class="max-w-xs truncate" title="{{ $record->diagnosa }}">
                            {{ Str::limit($record->diagnosa, 50) }}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $daysDiff = now()->diffInDays($record->tanggal_periksa);
                            $status = $daysDiff <= 7 ? 'baru' : 'lama';
                        @endphp
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                            {{ $status === 'baru' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $status === 'baru' ? 'Baru' : 'Lama' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <a href="{{ route('medical-records.show', $record->id) }}" 
                               class="text-primary hover:text-blue-700 transition duration-200"
                               title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($record->prescriptions->count() > 0)
                            <span class="text-green-600" title="Memiliki Resep">
                                <i class="fas fa-prescription-bottle-medical"></i>
                            </span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center">
                        <div class="text-gray-500">
                            <i class="fas fa-clipboard-list text-4xl mb-4"></i>
                            <p class="text-lg font-medium">Belum ada rekam medis</p>
                            <p class="text-sm">Mulai dengan menambahkan rekam medis pertama</p>
                            <a href="{{ route('medical-records.create') }}" 
                               class="inline-block mt-3 px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition duration-200">
                                Tambah Rekam Medis
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($medicalRecords->hasPages())
    <div class="mt-6">
        {{ $medicalRecords->links() }}
    </div>
    @endif

    <!-- Statistics Cards -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-clipboard-list text-blue-600 text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-blue-600">Total Rekam Medis</p>
                    <p class="text-2xl font-bold text-blue-900">{{ $medicalRecords->total() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-calendar-day text-green-600 text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-green-600">Hari Ini</p>
                    <p class="text-2xl font-bold text-green-900">
                        {{ $medicalRecords->where('tanggal_periksa', '>=', now()->startOfDay())->count() }}
                    </p>
                </div>
            </div>
        </div>
        
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-clock text-yellow-600 text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-yellow-600">Minggu Ini</p>
                    <p class="text-2xl font-bold text-yellow-900">
                        {{ $medicalRecords->where('tanggal_periksa', '>=', now()->startOfWeek())->count() }}
                    </p>
                </div>
            </div>
        </div>
        
        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-prescription-bottle-medical text-purple-600 text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-purple-600">Dengan Resep</p>
                    <p class="text-2xl font-bold text-purple-900">
                        {{ $medicalRecords->filter(function($record) { return $record->prescriptions->count() > 0; })->count() }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Search functionality
document.getElementById('search').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// Filter functionality
document.getElementById('filterStatus').addEventListener('change', function(e) {
    const filterValue = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        if (!filterValue) {
            row.style.display = '';
            return;
        }
        
        const statusCell = row.querySelector('td:nth-child(7)');
        if (statusCell) {
            const status = statusCell.textContent.toLowerCase().trim();
            if (status.includes(filterValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    });
});

function resetFilters() {
    document.getElementById('search').value = '';
    document.getElementById('filterStatus').value = '';
    
    const rows = document.querySelectorAll('tbody tr');
    rows.forEach(row => {
        row.style.display = '';
    });
}
</script>
@endsection