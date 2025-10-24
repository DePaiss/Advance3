<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * Display a listing of doctor schedules.
     */
    public function index()
    {
        $doctors = Doctor::with('appointments')->get();
        return view('schedules.index', compact('doctors'));
    }

    /**
     * Show the schedule for a specific doctor.
     */
    public function show(Doctor $doctor)
    {
        $appointments = $doctor->appointments()->orderBy('tanggal_kunjungan')->get();
        return view('schedules.show', compact('doctor', 'appointments'));
    }

    /**
     * Show the form for editing doctor schedule.
     */
    public function edit(Doctor $doctor)
    {
        return view('schedules.edit', compact('doctor'));
    }

    /**
     * Update the doctor schedule.
     */
    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'jadwal' => 'required|string',
        ]);

        $doctor->update([
            'jadwal' => $request->jadwal
        ]);

        return redirect()->route('schedules.show', $doctor)
            ->with('success', 'Jadwal dokter berhasil diperbarui.');
    }
}
