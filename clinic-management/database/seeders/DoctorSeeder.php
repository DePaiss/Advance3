<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctors = [
            [
                'nama' => 'Dr. Ahmad Rizki',
                'spesialisasi' => 'Dokter Umum',
                'no_izin' => 'SIP.001.2023',
                'jadwal' => 'Senin-Jumat 08:00-17:00',
            ],
            [
                'nama' => 'Dr. Sarah Putri',
                'spesialisasi' => 'Dokter Gigi',
                'no_izin' => 'SIP.002.2023',
                'jadwal' => 'Senin-Jumat 09:00-18:00',
            ],
            [
                'nama' => 'Dr. Budi Santoso',
                'spesialisasi' => 'Dokter Anak',
                'no_izin' => 'SIP.003.2023',
                'jadwal' => 'Senin-Jumat 08:00-16:00',
            ],
            [
                'nama' => 'Dr. Maya Indah',
                'spesialisasi' => 'Dokter Kandungan',
                'no_izin' => 'SIP.004.2023',
                'jadwal' => 'Senin-Jumat 09:00-17:00',
            ],
        ];

        foreach ($doctors as $doctor) {
            Doctor::create($doctor);
        }
    }
}
