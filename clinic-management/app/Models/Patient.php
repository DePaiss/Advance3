<?php
// app/Models/Patient.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'nik',
        'no_rekam_medis',
        'nama',
        'alamat',
        'telepon',
        'tanggal_lahir',
        'jenis_kelamin',
        'no_bpjs'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date'
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class);
    }
}