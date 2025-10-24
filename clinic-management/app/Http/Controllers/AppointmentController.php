<?php
// app/Http/Controllers/AppointmentController.php - Method tambahan
namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['patient', 'doctor']);

        // Filter berdasarkan tanggal
        if ($request->filled('date')) {
            $query->whereDate('tanggal_kunjungan', $request->date);
        } else {
            $query->whereDate('tanggal_kunjungan', Carbon::today());
        }

        // Filter berdasarkan dokter
        if ($request->filled('doctor')) {
            $query->where('doctor_id', $request->doctor);
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $appointments = $query->orderBy('jam_kunjungan')->paginate(20);

        // Hitung statistik antrian
        $today = $request->get('date', Carbon::today()->toDateString());
        $waitingCount = Appointment::whereDate('tanggal_kunjungan', $today)
                                  ->where('status', 'menunggu')->count();
        $servingCount = Appointment::whereDate('tanggal_kunjungan', $today)
                                  ->where('status', 'sedang_dilayani')->count();
        $completedCount = Appointment::whereDate('tanggal_kunjungan', $today)
                                    ->where('status', 'selesai')->count();

        $doctors = Doctor::all();

        return view('appointments.index', compact(
            'appointments', 
            'doctors', 
            'waitingCount', 
            'servingCount', 
            'completedCount'
        ));
    }

    public function create()
    {
        $doctors = Doctor::all();
        return view('appointments.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'tanggal_kunjungan' => 'required|date',
            'jam_kunjungan' => 'required'
        ]);

        // Generate kode antrian yang unik per tanggal (global, tidak per dokter)
        $date = Carbon::parse($validated['tanggal_kunjungan']);
        $prefix = 'A' . $date->format('dmy') . '-';

        // Ambil kode terakhir untuk tanggal tsb (urut desc sudah aman karena 3 digit padded)
        $lastToday = Appointment::where('kode_antrian', 'like', $prefix.'%')
            ->orderBy('kode_antrian', 'desc')
            ->first();

        $lastSeq = 0;
        if ($lastToday) {
            $lastSeq = (int) substr($lastToday->kode_antrian, -3);
        }

        $nextSeq = $lastSeq + 1;
        $candidate = $prefix . str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        // Safeguard: jika ada collision karena request bersamaan, naikkan sampai unik
        while (Appointment::where('kode_antrian', $candidate)->exists()) {
            $nextSeq++;
            $candidate = $prefix . str_pad($nextSeq, 3, '0', STR_PAD_LEFT);
        }

        $validated['kode_antrian'] = $candidate;

        Appointment::create($validated);

        return redirect()->route('appointments.index')
                        ->with('success', 'Antrian berhasil dibuat dengan kode: ' . $validated['kode_antrian']);
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'status' => 'required|in:menunggu,sedang_dilayani,selesai,batal'
        ]);

        $appointment->update($validated);

        return redirect()->back()->with('success', 'Status antrian berhasil diperbarui');
    }
}