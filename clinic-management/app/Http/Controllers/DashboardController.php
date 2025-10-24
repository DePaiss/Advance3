<?php
// app/Http/Controllers/DashboardController.php
namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        $data = [
            'totalPatients' => Patient::count(),
            'totalDoctors' => Doctor::count(),
            'todayAppointments' => Appointment::whereDate('tanggal_kunjungan', $today)->count(),
            'todayRevenue' => Payment::whereDate('payment_date', $today)
                                    ->where('status', 'paid')
                                    ->sum('total_amount'),
            'recentAppointments' => Appointment::with(['patient', 'doctor'])
                                              ->whereDate('tanggal_kunjungan', $today)
                                              ->orderBy('jam_kunjungan')
                                              ->take(5)
                                              ->get(),
            'recentPatients' => Patient::latest()->take(5)->get()
        ];

        return view('dashboard', $data);
    }

    public function report(Request $request)
    {
        $start = Carbon::parse($request->get('start', Carbon::now()->startOfMonth()->toDateString()));
        $end = Carbon::parse($request->get('end', Carbon::now()->endOfMonth()->toDateString()));

        $payments = Payment::with(['appointment.patient'])
            ->whereBetween('payment_date', [$start, $end])
            ->where('status', 'paid')
            ->orderBy('payment_date')
            ->get();

        $summary = [
            'range' => [$start->toDateString(), $end->toDateString()],
            'total_revenue' => $payments->sum('total_amount'),
            'count' => $payments->count(),
            'by_method' => [
                'cash' => $payments->where('payment_method', 'cash')->sum('total_amount'),
                'transfer' => $payments->where('payment_method', 'mandiri')->sum('total_amount'),
                'bpjs' => $payments->where('payment_method', 'bpjs')->sum('total_amount'),
            ],
        ];

        return view('reports.hospital', compact('payments', 'summary', 'start', 'end'));
    }
}