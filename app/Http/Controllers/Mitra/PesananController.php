<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    public function index()
    {
        $mitra = Auth::guard('mitra')->user();

        $orders = Order::with(['layanan', 'items'])
            ->where('mitra_id', $mitra->id)
            ->whereIn('status', ['direview', 'diproses', 'selesai', 'ditolak'])
            ->latest()
            ->get();

        return view('mitra.pesanan.index', compact('mitra', 'orders'));
    }

    public function show($id)
    {
        $mitra = Auth::guard('mitra')->user();

        $order = Order::with(['layanan', 'user', 'items', 'orderPost'])
            ->where('mitra_id', $mitra->id)
            ->whereIn('status', ['direview', 'diproses', 'selesai', 'ditolak'])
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

    public function storePost(Request $request, $id)
    {
        $request->validate([
            'platform'        => 'required|in:youtube,instagram',
            'post_link'       => 'required|url',
            'judul_konten'    => 'nullable|string|max:255',
            'keterangan'      => 'nullable|string|max:1000',
            'tanggal_publish' => 'required|date',
        ]);

        $mitra = Auth::guard('mitra')->user();
        $order = Order::where('mitra_id', $mitra->id)
            ->where('status', 'selesai')
            ->findOrFail($id);

        // Only allow one post per order
        if ($order->orderPost) {
            return back()->with('error', 'Data postingan untuk pesanan ini sudah ada.');
        }

        OrderPost::create([
            'order_id'        => $order->id,
            'mitra_id'        => $mitra->id,
            'platform'        => $request->platform,
            'post_link'       => $request->post_link,
            'judul_konten'    => $request->judul_konten,
            'keterangan'      => $request->keterangan,
            'tanggal_publish' => $request->tanggal_publish,
        ]);

        return back()->with('success', 'Hasil konten berhasil ditambahkan!');
    }
}
