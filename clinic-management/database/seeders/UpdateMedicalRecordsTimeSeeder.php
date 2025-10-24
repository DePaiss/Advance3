<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MedicalRecord;
use Carbon\Carbon;

class UpdateMedicalRecordsTimeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update medical records yang memiliki jam 00:00 dengan jam yang lebih realistis
        $medicalRecords = MedicalRecord::whereTime('tanggal_periksa', '00:00:00')->get();
        
        foreach ($medicalRecords as $record) {
            // Set jam periksa antara 08:00 - 17:00 (jam kerja klinik)
            $randomHour = rand(8, 17);
            $randomMinute = rand(0, 59);
            
            $newDateTime = Carbon::parse($record->tanggal_periksa)
                ->setTime($randomHour, $randomMinute, 0);
            
            $record->update([
                'tanggal_periksa' => $newDateTime
            ]);
        }
        
        $this->command->info('Updated ' . $medicalRecords->count() . ' medical records with realistic time.');
    }
}
