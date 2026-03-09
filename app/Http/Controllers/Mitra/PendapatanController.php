<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PendapatanController extends Controller
{
    public function index()
    {
        $mitra = Auth::guard('mitra')->user();

        // Real Data
        $data = (object) [
            'total_pendapatan' => Order::where('mitra_id', $mitra->id)->where('status', 'selesai')->sum('total'),
            'saldo_utama' => $mitra->balance,
            'saldo_tertahan' => Withdrawal::where('mitra_id', $mitra->id)->where('status', 'pending')->sum('amount'),
            'saldo_dibayarkan' => Withdrawal::where('mitra_id', $mitra->id)->where('status', 'approved')->sum('amount'),
            'riwayat' => Withdrawal::where('mitra_id', $mitra->id)->latest()->get()
        ];

        return view('mitra.pendapatan', compact('mitra', 'data'));
    }

    public function withdraw(Request $request)
    {
        $mitra = Auth::guard('mitra')->user();

        $request->validate([
            'amount' => 'required|numeric|min:10000|max:' . $mitra->balance,
        ], [
            'amount.max' => 'Saldo Anda tidak mencukupi.',
            'amount.min' => 'Minimal penarikan adalah Rp 10.000.',
        ]);

        // Get bank info from mitra profile/bank info
        $bank = $mitra->bank;

        if (!$bank) {
            return back()->with('error', 'Silakan lengkapi informasi bank di profil Anda terlebih dahulu.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($mitra, $request, $bank) {
            // Create withdrawal request
            Withdrawal::create([
                'mitra_id' => $mitra->id,
                'amount' => $request->amount,
                'bank_name' => $bank->nama_bank,
                'account_number' => $bank->nomor_rekening,
                'account_name' => $bank->nama_pemilik_rekening,
                'status' => 'pending',
            ]);

            // Deduct balance
            $mitra->decrement('balance', $request->amount);
        });

        return back()->with('success', 'Permintaan penarikan dana berhasil dikirim.');
    }
}
