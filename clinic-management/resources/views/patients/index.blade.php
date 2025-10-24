<!-- resources/views/patients/index.blade.php -->
@extends('layouts.app')

@section('title', 'Data Pasien')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Data Pasien</h1>
        <p class="text-gray-600">Kelola data pasien klinik</p>
    </div>
    <a href="{{ route('patients.create') }}" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-200">
        <i class="fas fa-plus mr-2"></i>
        Tambah Pasien
    </a>
</div>

<!-- Search Bar -->
<div class="bg-white p-4 rounded-lg shadow mb-6">
    <form method="GET" action="{{ route('patients.index') }}">
        <div class="flex gap-4">
            <input type="text" name="search" placeholder="Cari nama, NIK, atau nomor rekam medis..." 
                   value="{{ request('search') }}" 
                   class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary focus:border-transparent">
            <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </form>
</div>

<!-- Patients Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. RM</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIK</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telepon</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Kelamin</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">BPJS</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($patients as $patient)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $patient->no_rekam_medis }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $patient->nik }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $patient->nama }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $patient->telepon }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $patient->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $patient->no_bpjs ?: '-' }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <div class="flex space-x-2">
                        <a href="{{ route('patients.show', $patient) }}" class="text-blue-600 hover:text-blue-900">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('patients.edit', $patient) }}" class="text-indigo-600 hover:text-indigo-900">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('patients.destroy', $patient) }}" method="POST" class="inline" 
                              onsubmit="return confirm('Yakin ingin menghapus data pasien ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada data pasien</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
@if($patients->hasPages())
<div class="mt-6">
    {{ $patients->links() }}
</div>
@endif
@endsection