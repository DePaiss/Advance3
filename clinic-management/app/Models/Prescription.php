<?php
// app/Models/Prescription.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'medical_record_id',
        'nama_obat',
        'dosis',
        'aturan_pakai',
        'jumlah',
        'harga',
        'status_bayar'
    ];

    protected $casts = [
        'harga' => 'decimal:2'
    ];

    public function medicalRecord()
    {
        return $this->belongsTo(MedicalRecord::class);
    }
}