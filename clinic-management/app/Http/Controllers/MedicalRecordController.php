<?php
// app/Http/Controllers/MedicalRecordController.php
namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicalRecordController extends Controller
{
    public function index()
    {
        $medicalRecords = MedicalRecord::with(['patient', 'doctor'])
                                     ->latest('tanggal_periksa')
                                     ->paginate(20);

        return view('medical-records.index', compact('medicalRecords'));
    }

    public function create(Request $request)
    {
        $appointment = null;
        
        if ($request->has('appointment')) {
            $appointment = Appointment::with(['patient', 'doctor'])
                                    ->findOrFail($request->appointment);
        }

        return view('medical-records.create', compact('appointment'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'keluhan' => 'required|string',
            'diagnosa' => 'required|string',
            'catatan_dokter' => 'nullable|string',
            'prescriptions' => 'array',
            'prescriptions.*.nama_obat' => 'required|string',
            'prescriptions.*.dosis' => 'required|string',
            'prescriptions.*.aturan_pakai' => 'required|string',
            'prescriptions.*.jumlah' => 'required|integer|min:1',
            'prescriptions.*.harga' => 'required|numeric|min:0'
        ]);

        $payment = null;
        DB::transaction(function() use ($validated, &$payment) {
            // Buat rekam medis
            $validated['tanggal_periksa'] = now();
            $medicalRecord = MedicalRecord::create($validated);

            // Buat resep obat jika ada
            if (isset($validated['prescriptions'])) {
                foreach ($validated['prescriptions'] as $prescription) {
                    $prescription['medical_record_id'] = $medicalRecord->id;
                    Prescription::create($prescription);
                }
            }

            // Update status appointment jika ada
            if ($validated['appointment_id']) {
                Appointment::find($validated['appointment_id'])
                          ->update(['status' => 'selesai']);

                // Hitung total biaya dari resep (jumlah * harga)
                $totalAmount = 0;
                if (isset($validated['prescriptions'])) {
                    foreach ($validated['prescriptions'] as $prescription) {
                        $totalAmount += ((int)($prescription['jumlah'])) * ((float)($prescription['harga']));
                    }
                }

                // Generate kode transaksi unik per hari
                $prefix = 'TRX' . now()->format('Ymd') . '-';
                $last = Payment::where('kode_transaksi', 'like', $prefix . '%')
                    ->orderBy('kode_transaksi', 'desc')
                    ->first();
                $lastSeq = 0;
                if ($last) {
                    $lastSeq = (int) substr($last->kode_transaksi, -4);
                }
                $nextSeq = $lastSeq + 1;
                $candidate = $prefix . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
                while (Payment::where('kode_transaksi', $candidate)->exists()) {
                    $nextSeq++;
                    $candidate = $prefix . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
                }

                // Buat record pembayaran (status pending, metode diset saat proses)
                $payment = Payment::create([
                    'appointment_id' => $validated['appointment_id'],
                    'kode_transaksi' => $candidate,
                    'total_amount' => $totalAmount,
                    'payment_method' => 'cash',
                    'status' => 'pending',
                    'payment_date' => null,
                ]);
            }
        });

        if ($payment) {
            return redirect()->route('payments.show', $payment)
                             ->with('success', 'Rekam medis berhasil disimpan. Silakan lakukan pembayaran.');
        }

        return redirect()->route('appointments.index')
                         ->with('success', 'Rekam medis berhasil disimpan');
    }

    public function show(MedicalRecord $medicalRecord)
    {
        $medicalRecord->load(['patient', 'doctor', 'prescriptions']);
        return view('medical-records.show', compact('medicalRecord'));
    }

    public function printPrescription(MedicalRecord $medicalRecord)
    {
        $medicalRecord->load(['patient', 'doctor', 'prescriptions']);
        return view('medical-records.print-prescription', compact('medicalRecord'));
    }
}