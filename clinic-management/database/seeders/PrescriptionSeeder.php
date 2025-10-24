<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MedicalRecord;
use App\Models\Prescription;

class PrescriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil medical record pertama jika ada
        $medicalRecord = MedicalRecord::first();
        
        if ($medicalRecord) {
            // Buat beberapa resep untuk testing
            Prescription::create([
                'medical_record_id' => $medicalRecord->id,
                'nama_obat' => 'Paracetamol',
                'dosis' => '500mg',
                'aturan_pakai' => '3x1 sehari setelah makan',
                'jumlah' => 10,
                'harga' => 5000.00,
                'status_bayar' => 'belum_bayar'
            ]);

            Prescription::create([
                'medical_record_id' => $medicalRecord->id,
                'nama_obat' => 'Amoxicillin',
                'dosis' => '500mg',
                'aturan_pakai' => '3x1 sehari sebelum makan',
                'jumlah' => 7,
                'harga' => 15000.00,
                'status_bayar' => 'belum_bayar'
            ]);

            Prescription::create([
                'medical_record_id' => $medicalRecord->id,
                'nama_obat' => 'Vitamin C',
                'dosis' => '1000mg',
                'aturan_pakai' => '1x1 sehari pagi',
                'jumlah' => 30,
                'harga' => 25000.00,
                'status_bayar' => 'belum_bayar'
            ]);

            $this->command->info('Prescription data seeded successfully!');
        } else {
            $this->command->warn('No medical records found. Please create medical records first.');
        }
    }
}
