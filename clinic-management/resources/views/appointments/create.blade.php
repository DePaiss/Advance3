<!-- resources/views/appointments/create.blade.php -->
@extends('layouts.app')

@section('title', 'Buat Antrian Baru')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Buat Antrian Baru</h1>
    <p class="text-gray-600">Buat antrian kunjungan untuk pasien</p>
</div>

<div class="bg-white rounded-lg shadow p-6">
    <form action="{{ route('appointments.store') }}" method="POST" id="appointmentForm">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label for="patient_search" class="block text-sm font-medium text-gray-700 mb-2">Cari Pasien *</label>
                <div class="relative">
                    <input type="text" id="patient_search" placeholder="Ketik nama atau nomor rekam medis..."
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary focus:border-transparent">
                    <div id="patient_results" class="absolute z-10 w-full bg-white border border-gray-300 rounded-lg mt-1 hidden max-h-40 overflow-y-auto"></div>
                </div>
                <input type="hidden" id="patient_id" name="patient_id" required>
                <div id="selected_patient" class="mt-2 p-3 bg-blue-50 border border-blue-200 rounded hidden">
                    <p class="font-medium text-blue-900" id="selected_patient_name"></p>
                    <p class="text-sm text-blue-700" id="selected_patient_rm"></p>
                </div>
                @error('patient_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="doctor_id" class="block text-sm font-medium text-gray-700 mb-2">Dokter *</label>
                <select id="doctor_id" name="doctor_id" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary focus:border-transparent @error('doctor_id') border-red-500 @enderror">
                    <option value="">Pilih Dokter</option>
                    @foreach($doctors ?? [] as $doctor)
                    <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                        Dr. {{ $doctor->nama }} - {{ $doctor->spesialisasi }}
                    </option>
                    @endforeach
                </select>
                @error('doctor_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tanggal_kunjungan" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kunjungan *</label>
                <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" 
                       value="{{ old('tanggal_kunjungan', date('Y-m-d')) }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary focus:border-transparent @error('tanggal_kunjungan') border-red-500 @enderror">
                @error('tanggal_kunjungan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="jam_kunjungan" class="block text-sm font-medium text-gray-700 mb-2">Jam Kunjungan *</label>
                <input type="time" id="jam_kunjungan" name="jam_kunjungan" 
                       value="{{ old('jam_kunjungan') }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary focus:border-transparent @error('jam_kunjungan') border-red-500 @enderror">
                @error('jam_kunjungan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex justify-end space-x-4 mt-8">
            <a href="{{ route('appointments.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition duration-200">
                Batal
            </a>
            <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition duration-200">
                <i class="fas fa-save mr-2"></i>
                Buat Antrian
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const patientSearch = document.getElementById('patient_search');
    const patientResults = document.getElementById('patient_results');
    const patientIdInput = document.getElementById('patient_id');
    const selectedPatientDiv = document.getElementById('selected_patient');
    const selectedPatientName = document.getElementById('selected_patient_name');
    const selectedPatientRM = document.getElementById('selected_patient_rm');

    let searchTimeout;

    patientSearch.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value;

        if (query.length < 2) {
            patientResults.classList.add('hidden');
            return;
        }

        searchTimeout = setTimeout(() => {
            // Simulasi pencarian pasien - dalam implementasi nyata gunakan AJAX
            fetch(`/api/patients/search?q=${query}`)
                .then(response => response.json())
                .then(data => {
                    patientResults.innerHTML = '';
                    
                    if (data.length > 0) {
                        data.forEach(patient => {
                            const div = document.createElement('div');
                            div.className = 'p-2 hover:bg-gray-100 cursor-pointer';
                            div.innerHTML = `
                                <p class="font-medium">${patient.nama}</p>
                                <p class="text-sm text-gray-600">${patient.no_rekam_medis}</p>
                            `;
                            div.addEventListener('click', () => selectPatient(patient));
                            patientResults.appendChild(div);
                        });
                        patientResults.classList.remove('hidden');
                    } else {
                        patientResults.innerHTML = '<div class="p-2 text-gray-500">Tidak ada pasien ditemukan</div>';
                        patientResults.classList.remove('hidden');
                    }
                })
                .catch(() => {
                    patientResults.innerHTML = '<div class="p-2 text-red-500">Error mencari pasien</div>';
                    patientResults.classList.remove('hidden');
                });
        }, 300);
    });

    function selectPatient(patient) {
        patientIdInput.value = patient.id;
        patientSearch.value = patient.nama;
        selectedPatientName.textContent = patient.nama;
        selectedPatientRM.textContent = patient.no_rekam_medis;
        selectedPatientDiv.classList.remove('hidden');
        patientResults.classList.add('hidden');
    }

    // Hide results when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#patient_search') && !e.target.closest('#patient_results')) {
            patientResults.classList.add('hidden');
        }
    });
});
</script>
@endsection