<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Layanan;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\CartItem;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Notifications\NewOrderNotification;

class UserOrderController extends Controller
{
    private function getUser($id = null)
    {
        return Auth::user();
    }

    public function index()
    {
        $user = $this->getUser();
        if (!$user)
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');

        $orders = Order::where('user_id', $user->id)
            ->with(['layanan', 'mitra'])
            ->latest()
            ->get()
            ->groupBy('status');

        return view('user.pesanan', compact('orders', 'user'));
    }

    public function checkout()
    {
        $user = $this->getUser();
        if (!$user) {
            return redirect()->route('login');
        }
        return view('user.checkout', compact('user'));
    }

    public function store(Request $request)
    {
        $user = $this->getUser();

        if (!$user) {
            return response()->json([
                'message' => 'User tidak ditemukan. Silakan login.'
            ], 401);
        }

        $items = $request->input('items');
        if (is_string($items)) {
            $items = json_decode($items, true);
        }

        if (empty($items)) {
            return response()->json([
                'message' => 'Keranjang kosong. Silakan tambahkan layanan terlebih dahulu.'
            ], 400);
        }

        // Get selected payment from request
        $paymentData = $request->input('payment');
        if (is_string($paymentData)) {
            $paymentData = json_decode($paymentData, true);
        }
        $metodePembayaran = $paymentData['id'] ?? 'bank_transfer';

        $orders = [];

        try {
            // Group items by Mitra
            $groupedByMitra = [];
            foreach ($items as $item) {
                $layananId = $item['serviceId'] ?? $item['id'] ?? null;
                if (!$layananId)
                    continue;

                $layanan = Layanan::find($layananId);
                if (!$layanan)
                    continue;

                $mitraId = $layanan->mitra_id;
                if (!isset($groupedByMitra[$mitraId])) {
                    $groupedByMitra[$mitraId] = [];
                }
                $groupedByMitra[$mitraId][] = [
                    'item' => $item,
                    'layanan' => $layanan
                ];
            }

            foreach ($groupedByMitra as $mitraId => $groupData) {
                $orderNumber = 'ORD-' . strtoupper(Str::random(10));

                // Calculate total for this specific Mitra order
                $totalOrder = 0;
                foreach ($groupData as $d) {
                    $totalOrder += ($d['item']['price'] * $d['item']['qty']);
                }

                $order = Order::create([
                    'order_number' => $orderNumber,
                    'user_id' => $user->id,
                    'mitra_id' => $mitraId,
                    'layanan_branding_id' => $groupData[0]['layanan']->id, // Representative service
                    'paket' => $groupData[0]['item']['pkgLabel'] ?? $groupData[0]['item']['pkg'] ?? 'Standard',
                    'jumlah' => count($groupData),
                    'total_harga' => $totalOrder,
                    'status' => 'menunggu_pembayaran',
                    'total' => $totalOrder,
                    'metode_pembayaran' => $metodePembayaran,
                    'expired_at' => now()->addHour(),
                    'catatan' => $request->input('user.note', '-'),
                    'whatsapp' => $request->input('user.whatsapp'),
                ]);

                foreach ($groupData as $d) {
                    OrderItem::create([
                        'pesanan_id' => $order->id,
                        'layanan_id' => $d['layanan']->id,
                        'jenis_layanan' => $d['item']['pkgLabel'] ?? $d['item']['pkg'] ?? 'Standard',
                        'qty' => $d['item']['qty'],
                        'harga' => $d['item']['price'],
                    ]);

                    // Clear from CartItem table if ID is provided
                    if (isset($d['item']['id'])) {
                        CartItem::where('user_id', $user->id)
                            ->where('id', $d['item']['id'])
                            ->delete();
                    }
                }

                $orders[] = $order;

                // Trigger NewOrderNotification
                if ($order->mitra) {
                    $order->mitra->notify(new NewOrderNotification($order));
                }
            }
        } catch (\Throwable $e) {
            Log::error('Checkout Error: ' . $e->getMessage(), [
                'exception' => $e,
                'items' => $items,
                'user' => $user
            ]);
            return response()->json([
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }

        if (empty($orders)) {
            return response()->json([
                'message' => 'Tidak ada pesanan yang dapat dibuat.'
            ], 400);
        }

        return response()->json([
            'message' => 'Pesanan berhasil dibuat. Silakan lakukan pembayaran.',
            'orders' => $orders,
            'redirect_url' => route('user.invoice', $orders[0]->id)
        ]);
    }

    public function show($id)
    {
        $user = $this->getUser();
        $order = Order::where('user_id', $user->id)
            ->with(['layanan', 'mitra', 'items.layanan', 'orderPost'])
            ->findOrFail($id);

        return view('user.invoice', compact('order', 'user'));
    }

    public function uploadPayment(Request $request, $id)
    {
        $user = $this->getUser();
        $order = Order::where('user_id', $user->id)->findOrFail($id);

        $request->validate([
            'bukti_pembayaran' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        if ($request->hasFile('bukti_pembayaran')) {
            $file = $request->file('bukti_pembayaran');
            $filename = time() . '_' . $order->order_number . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/payment_proofs'), $filename);

            $order->update([
                'bukti_pembayaran' => $filename,
                'status' => 'direview'
            ]);

            return response()->json(['message' => 'Bukti pembayaran berhasil diupload']);
        }

        return response()->json(['message' => 'Gagal mengupload bukti pembayaran'], 400);
    }

    public function cancel($id)
    {
        $user = $this->getUser();
        $order = Order::where('user_id', $user->id)->findOrFail($id);

        if (in_array($order->status, ['menunggu_pembayaran', 'direview'])) {
            $order->update(['status' => 'dibatalkan']);
            return response()->json(['message' => 'Pesanan dibatalkan.']);
        }

        return response()->json(['message' => 'Gagal membatalkan pesanan.'], 400);
    }
}
