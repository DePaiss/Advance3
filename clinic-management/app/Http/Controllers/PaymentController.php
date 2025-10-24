<?php
// app/Http/Controllers/PaymentController.php
namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['appointment.patient']);

        // Filter berdasarkan tanggal
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan metode pembayaran
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $payments = $query->latest()->paginate(20);

        // Statistik
        $today = Carbon::today();
        $todayTotal = Payment::whereDate('payment_date', $today)
                            ->where('status', 'paid')
                            ->sum('total_amount');
        
        $pendingCount = Payment::where('status', 'pending')->count();
        $bpjsCount = Payment::where('payment_method', 'bpjs')
                           ->whereDate('created_at', $today)
                           ->count();
        $mandiriCount = Payment::where('payment_method', 'mandiri')
                              ->whereDate('created_at', $today)
                              ->count();

        return view('payments.index', compact(
            'payments', 
            'todayTotal', 
            'pendingCount', 
            'bpjsCount', 
            'mandiriCount'
        ));
    }

    public function processPayment(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'payment_method' => 'nullable|in:cash,bpjs,mandiri',
            'bank' => 'nullable|in:mandiri,bca,bri,bni',
            'approve' => 'nullable|boolean',
        ]);

        // Debug logging
        \Log::info('Payment Process Debug', [
            'payment_id' => $payment->id,
            'current_payment_method' => $payment->payment_method,
            'current_selected_bank' => $payment->selected_bank,
            'request_payment_method' => $validated['payment_method'] ?? null,
            'request_bank' => $validated['bank'] ?? null,
            'approve' => $request->boolean('approve')
        ]);

        // Jika metode transfer (mandiri), proses dua tahap: inisiasi -> acc admin
        if (($validated['payment_method'] ?? $payment->payment_method) === 'mandiri' && !$request->boolean('approve')) {
            $bank = $validated['bank'] ?? 'mandiri';
            $payment->update([
                'payment_method' => 'mandiri',
                'selected_bank' => $bank,
                'status' => 'pending',
                'payment_date' => null,
            ]);

            $account = '800589-0895-3829-8251-9';
            return redirect()->route('payments.show', $payment)
                             ->with('success', 'Instruksi transfer ' . strtoupper($bank) . ' dikirim. Silakan transfer ke ' . $account . ' lalu tunggu ACC admin.');
        }

        // Aksi ACC admin (atau pembayaran non-transfer)
        // ACC admin atau pembayaran non-transfer
        $newMethod = $validated['payment_method'] ?? $payment->payment_method; // jangan memaksa ke cash saat ACC
        
        // Jika metode transfer dan ada bank yang dipilih, pertahankan bank yang dipilih
        $updateData = [
            'status' => 'paid',
            'payment_method' => $newMethod,
            'payment_date' => now()
        ];
        
        // Jika ada bank yang dipilih dalam request, gunakan bank tersebut
        if (isset($validated['bank']) && $validated['bank']) {
            $updateData['selected_bank'] = $validated['bank'];
        }
        // Jika tidak ada bank baru yang dipilih, pertahankan bank yang sudah ada
        elseif ($payment->selected_bank && $newMethod === 'mandiri') {
            $updateData['selected_bank'] = $payment->selected_bank;
        }
        
        $payment->update($updateData);
        
        // Debug logging after update
        \Log::info('Payment Updated', [
            'payment_id' => $payment->id,
            'updated_payment_method' => $payment->fresh()->payment_method,
            'updated_selected_bank' => $payment->fresh()->selected_bank,
            'update_data' => $updateData
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        $methodLabel = $newMethod === 'mandiri' ? 'transfer' : $newMethod;
        
        // Tambahkan informasi bank jika transfer
        if ($newMethod === 'mandiri' && $payment->selected_bank) {
            $bankName = self::getBankDisplayName($payment->selected_bank);
            $methodLabel = 'transfer (' . $bankName . ')';
        }
        
        return redirect()->route('payments.show', $payment)
                         ->with('success', 'Pembayaran berhasil dibayar (' . $methodLabel . ').');
    }

    public function show(Payment $payment)
    {
        $payment->load(['appointment.patient', 'appointment.doctor']);
        return view('payments.show', compact('payment'));
    }

    /**
     * Get bank logo URL based on bank name
     */
    public static function getBankLogo($bankName)
    {
        $logos = [
            'mandiri' => 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 60" fill="#003366"><rect width="200" height="60" fill="#003366"/><text x="100" y="35" text-anchor="middle" fill="white" font-family="Arial" font-size="16" font-weight="bold">MANDIRI</text></svg>'),
            'bca' => 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 60" fill="#0066CC"><rect width="200" height="60" fill="#0066CC"/><text x="100" y="35" text-anchor="middle" fill="white" font-family="Arial" font-size="20" font-weight="bold">BCA</text></svg>'),
            'bri' => 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 60" fill="#FF6600"><rect width="200" height="60" fill="#FF6600"/><text x="100" y="35" text-anchor="middle" fill="white" font-family="Arial" font-size="18" font-weight="bold">BRI</text></svg>'),
            'bni' => 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 60" fill="#CC0000"><rect width="200" height="60" fill="#CC0000"/><text x="100" y="35" text-anchor="middle" fill="white" font-family="Arial" font-size="18" font-weight="bold">BNI</text></svg>'),
        ];

        return $logos[strtolower($bankName)] ?? null;
    }

    /**
     * Get payment method icon and label
     */
    public static function getPaymentMethodInfo($method)
    {
        $methods = [
            'cash' => [
                'icon' => 'fas fa-money-bill-wave',
                'color' => 'text-green-500',
                'label' => 'CASH'
            ],
            'bpjs' => [
                'icon' => 'fas fa-heartbeat',
                'color' => 'text-red-500',
                'label' => 'BPJS'
            ],
            'mandiri' => [
                'icon' => 'fas fa-university',
                'color' => 'text-blue-500',
                'label' => 'TRANSFER',
                'logo' => 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 60" fill="#003366"><rect width="200" height="60" fill="#003366"/><text x="100" y="35" text-anchor="middle" fill="white" font-family="Arial" font-size="16" font-weight="bold">MANDIRI</text></svg>')
            ]
        ];

        $result = $methods[strtolower($method)] ?? [
            'icon' => 'fas fa-credit-card',
            'color' => 'text-gray-500',
            'label' => strtoupper($method)
        ];

        // Debug: Log the method info
        \Log::info('Payment Method Info for ' . $method, $result);
        
        return $result;
    }

    /**
     * Get bank name for display
     */
    public static function getBankDisplayName($bankCode)
    {
        $banks = [
            'mandiri' => 'Bank Mandiri',
            'bca' => 'Bank BCA',
            'bri' => 'Bank BRI',
            'bni' => 'Bank BNI',
        ];

        return $banks[strtolower($bankCode)] ?? strtoupper($bankCode);
    }
}