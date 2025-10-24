<!-- resources/views/medical-records/create.blade.php -->
@extends('layouts.app')

@section('title', 'Buat Rekam Medis')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Buat Rekam Medis</h1>
    <p class="text-gray-600">Catat hasil pemeriksaan pasien</p>
</div>

@if(isset($appointment))
<div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
    <h3 class="font-semibold text-blue-900">Informasi Kunjungan</h3>
    <div class="grid grid-cols-2 gap-4 mt-2 text-sm">
        <div>
            <span class="text-blue-700">Pasien:</span> {{ $appointment->patient->nama }}
        </div>
        <div>
            <span class="text-blue-700">No. RM:</span> {{ $appointment->patient->no_rekam_medis }}
        </div>
        <div>
            <span class="text-blue-700">Dokter:</span> Dr. {{ $appointment->doctor->nama }}
        </div>
        <div>
            <span class="text-blue-700">Tanggal:</span> {{ $appointment->tanggal_kunjungan->format('d/m/Y') }}
        </div>
    </div>
</div>
@endif

<div class="bg-white rounded-lg shadow p-6">
    <form action="{{ route('medical-records.store') }}" method="POST" id="medicalRecordForm">
        @csrf
        @if(isset($appointment))
            <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
            <input type="hidden" name="patient_id" value="{{ $appointment->patient->id }}">
            <input type="hidden" name="doctor_id" value="{{ $appointment->doctor->id }}">
        @endif

        <div class="space-y-6">
            <div>
                <label for="keluhan" class="block text-sm font-medium text-gray-700 mb-2">Keluhan Pasien *</label>
                <textarea id="keluhan" name="keluhan" rows="3" required
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary focus:border-transparent @error('keluhan') border-red-500 @enderror">{{ old('keluhan') }}</textarea>
                @error('keluhan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="diagnosa" class="block text-sm font-medium text-gray-700 mb-2">Diagnosa *</label>
                <textarea id="diagnosa" name="diagnosa" rows="3" required
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary focus:border-transparent @error('diagnosa') border-red-500 @enderror">{{ old('diagnosa') }}</textarea>
                @error('diagnosa')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="catatan_dokter" class="block text-sm font-medium text-gray-700 mb-2">Catatan Dokter</label>
                <textarea id="catatan_dokter" name="catatan_dokter" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary focus:border-transparent @error('catatan_dokter') border-red-500 @enderror">{{ old('catatan_dokter') }}</textarea>
                @error('catatan_dokter')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Resep Obat -->
            <div>
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Resep Obat</h3>
                    <button type="button" id="addPrescription" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">
                        <i class="fas fa-plus mr-2"></i>Tambah Obat
                    </button>
                </div>

                <div id="prescriptions" class="space-y-4">
                    <!-- Template will be added here -->
                </div>
            </div>
        </div>

        <div class="flex justify-end space-x-4 mt-8">
            <a href="{{ route('appointments.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition duration-200">
                Batal
            </a>
            <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition duration-200">
                <i class="fas fa-save mr-2"></i>
                Simpan Rekam Medis
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const addPrescriptionBtn = document.getElementById('addPrescription');
    const prescriptionsDiv = document.getElementById('prescriptions');
    let prescriptionCount = 0;

    addPrescriptionBtn.addEventListener('click', function() {
        addPrescriptionRow();
    });

    function addPrescriptionRow() {
        const row = document.createElement('div');
        row.className = 'bg-gray-50 p-4 rounded-lg';
        row.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Obat</label>
                    <input type="text" name="prescriptions[${prescriptionCount}][nama_obat]" 
                           class="w-full border border-gray-300 rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dosis</label>
                    <input type="text" name="prescriptions[${prescriptionCount}][dosis]" 
                           class="w-full border border-gray-300 rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Aturan Pakai</label>
                    <input type="text" name="prescriptions[${prescriptionCount}][aturan_pakai]" 
                           class="w-full border border-gray-300 rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
                    <input type="number" name="prescriptions[${prescriptionCount}][jumlah]" 
                           class="w-full border border-gray-300 rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga</label>
                    <div class="flex">
                        <input type="number" step="0.01" name="prescriptions[${prescriptionCount}][harga]" 
                               class="w-full border border-gray-300 rounded-l px-3 py-2" required>
                        <button type="button" onclick="removePrescriptionRow(this)" 
                                class="bg-red-500 text-white px-3 py-2 rounded-r hover:bg-red-600">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        prescriptionsDiv.appendChild(row);
        prescriptionCount++;
    }

    window.removePrescriptionRow = function(button) {
        button.closest('.bg-gray-50').remove();
    };

    // Add initial prescription row
    addPrescriptionRow();
});
</script>
@endsection