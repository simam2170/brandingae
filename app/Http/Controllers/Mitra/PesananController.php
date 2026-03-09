<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Order;

class PesananController extends Controller
{
    public function index()
    {
        $mitra = Auth::guard('mitra')->user();

        $orders = Order::with(['layanan', 'items'])
            ->where('mitra_id', $mitra->id)
            ->whereIn('status', ['diproses', 'selesai'])
            ->latest()
            ->get();

        return view('mitra.pesanan.index', compact('mitra', 'orders'));
    }

    public function show($id)
    {
        $mitra = Auth::guard('mitra')->user();

        $order = Order::with(['layanan', 'user', 'items'])
            ->where('mitra_id', $mitra->id)
            ->whereIn('status', ['diproses', 'selesai'])
            ->findOrFail($id);

        return view('mitra.pesanan.show', compact('mitra', 'order'));
    }

    public function complete(Request $request, $id)
    {
        $request->validate([
            'bukti_selesai' => 'required|file|mimes:jpg,jpeg,png,pdf,zip,rar|max:5120',
        ]);

        $mitra = Auth::guard('mitra')->user();
        $order = Order::where('mitra_id', $mitra->id)->findOrFail($id);

        if ($request->hasFile('bukti_selesai')) {
            $file = $request->file('bukti_selesai');
            $filename = time() . '_complete_' . $order->order_number . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/completion_proofs'), $filename);

            $order->update([
                'status' => 'selesai',
                'bukti_selesai' => $filename
            ]);

            // Tambahkan saldo ke mitra
            $mitra->increment('balance', $order->total);

            return back()->with('success', 'Pesanan berhasil diselesaikan dan saldo Anda telah bertambah.');
        }

        return back()->with('error', 'Gagal memproses penyelesaian pesanan.');
    }
}
