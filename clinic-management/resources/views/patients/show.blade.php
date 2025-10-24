<!-- resources/views/patients/show.blade.php -->
@extends('layouts.app')

@section('title', 'Detail Pasien')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Detail Pasien</h1>
            <p class="text-gray-600">Informasi lengkap data pasien</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('patients.edit', $patient) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition duration-200">
                <i class="fas fa-edit mr-2"></i>
                Edit
            </a>
            <a href="{{ route('patients.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Patient Information -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Informasi Pasien</h2>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">No. Rekam Medis</label>
                <p class="mt-1 text-sm text-gray-900 font-medium">{{ $patient->no_rekam_medis }}</p>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">NIK</label>
                <p class="mt-1 text-sm text-gray-900">{{ $patient->nik }}</p>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                <p class="mt-1 text-sm text-gray-900">{{ $patient->nama }}</p>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Telepon</label>
                <p class="mt-1 text-sm text-gray-900">{{ $patient->telepon }}</p>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Alamat</label>
                <p class="mt-1 text-sm text-gray-900">{{ $patient->alamat }}</p>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                <p class="mt-1 text-sm text-gray-900">{{ $patient->tanggal_lahir ? $patient->tanggal_lahir->format('d F Y') : '-' }}</p>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                <p class="mt-1 text-sm text-gray-900">{{ $patient->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Nomor BPJS</label>
                <p class="mt-1 text-sm text-gray-900">{{ $patient->no_bpjs ?: '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Appointments -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Riwayat Janji Temu</h2>
        @if($patient->appointments->count() > 0)
            <div class="space-y-3">
                @foreach($patient->appointments->take(5) as $appointment)
                <div class="border-l-4 border-blue-500 pl-4 py-2">
                    <p class="text-sm font-medium text-gray-900">{{ $appointment->doctor->nama ?? 'Dokter tidak tersedia' }}</p>
                    <p class="text-xs text-gray-600">{{ $appointment->tanggal_kunjungan ? $appointment->tanggal_kunjungan->format('d M Y') : '-' }} - {{ $appointment->jam_kunjungan ? $appointment->jam_kunjungan->format('H:i') : '-' }}</p>
                    <p class="text-xs text-gray-500">{{ $appointment->status }}</p>
                </div>
                @endforeach
            </div>
            @if($patient->appointments->count() > 5)
                <p class="text-sm text-gray-500 mt-3">Dan {{ $patient->appointments->count() - 5 }} janji temu lainnya...</p>
            @endif
        @else
            <p class="text-gray-500 text-sm">Belum ada riwayat janji temu</p>
        @endif
    </div>
</div>

<!-- Medical Records -->
<div class="mt-6 bg-white rounded-lg shadow p-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Riwayat Medis</h2>
    @if($patient->medicalRecords->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dokter</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Diagnosis</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($patient->medicalRecords->take(10) as $record)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $record->tanggal_periksa ? $record->tanggal_periksa->format('d M Y') : '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $record->doctor->nama ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ Str::limit($record->diagnosa, 50) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ Str::limit($record->catatan_dokter, 50) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-gray-500 text-sm">Belum ada riwayat medis</p>
    @endif
</div>
@endsection
