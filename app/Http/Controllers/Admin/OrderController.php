<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Order;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'layanan', 'mitra'])
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => Order::count(),
            'pending' => Order::whereIn('status', ['menunggu_pembayaran', 'direview'])->count(),
            'processing' => Order::where('status', 'diproses')->count(),
            'completed' => Order::where('status', 'selesai')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'stats'));
    }

    public function show($id)
    {
        $order = Order::with(['user', 'layanan', 'mitra', 'items.layanan'])
            ->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    public function approve(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($order->status !== 'direview') {
            return back()->with('error', 'Pesanan tidak dalam status review.');
        }

        try {
            $order->update([
                'status' => 'diproses',
                'catatan_admin' => $request->input('catatan_admin')
            ]);

            return redirect()->route('admin.orders.index')->with('success', 'Pesanan berhasil disetujui.');
        } catch (\Throwable $e) {
            Log::error('Order Approve Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal menyetujui pesanan.');
        }
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => 'required|string'
        ]);

        $order = Order::findOrFail($id);

        if ($order->status !== 'direview') {
            return back()->with('error', 'Pesanan tidak dalam status review.');
        }

        try {
            $order->update([
                'status' => 'ditolak',
                'catatan_admin' => $request->input('catatan_admin')
            ]);

            return redirect()->route('admin.orders.index')->with('success', 'Pesanan telah ditolak.');
        } catch (\Throwable $e) {
            Log::error('Order Reject Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal menolak pesanan.');
        }
    }
}
