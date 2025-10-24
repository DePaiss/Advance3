<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;

class AppointmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil beberapa pasien dan dokter yang sudah ada
        $patients = Patient::take(3)->get();
        $doctors = Doctor::take(2)->get();

        if ($patients->count() > 0 && $doctors->count() > 0) {
            $appointments = [
                [
                    'kode_antrian' => 'A001',
                    'patient_id' => $patients[0]->id,
                    'doctor_id' => $doctors[0]->id,
                    'tanggal_kunjungan' => now()->addDays(1)->format('Y-m-d'),
                    'jam_kunjungan' => '09:00:00',
                    'status' => 'menunggu',
                ],
                [
                    'kode_antrian' => 'A002',
                    'patient_id' => $patients[1]->id,
                    'doctor_id' => $doctors[0]->id,
                    'tanggal_kunjungan' => now()->addDays(1)->format('Y-m-d'),
                    'jam_kunjungan' => '10:00:00',
                    'status' => 'menunggu',
                ],
                [
                    'kode_antrian' => 'A003',
                    'patient_id' => $patients[2]->id,
                    'doctor_id' => $doctors[1]->id,
                    'tanggal_kunjungan' => now()->addDays(2)->format('Y-m-d'),
                    'jam_kunjungan' => '14:00:00',
                    'status' => 'menunggu',
                ],
            ];

            foreach ($appointments as $appointment) {
                Appointment::create($appointment);
            }
        }
    }
}
