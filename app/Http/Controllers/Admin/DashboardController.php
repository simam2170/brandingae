<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mitra;
use App\Models\Order;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $mitras = Mitra::latest()->get();
        $pendingCount = Mitra::where('status', 'pending')->count();

        $totalUsers = User::count();
        $totalMitras = Mitra::count();
        $totalOrders = Order::count();

        $totalOrderAmount = Order::whereIn('status', ['paid', 'selesai', 'proses', 'dikirim'])->sum('total');
        $approvedWithdrawals = Withdrawal::where('status', 'approved')->sum('amount');
        $totalRevenue = $totalOrderAmount - $approvedWithdrawals;

        $recentOrders = Order::with(['mitra', 'layanan'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard.index', compact(
            'mitras',
            'pendingCount',
            'totalUsers',
            'totalMitras',
            'totalOrders',
            'totalRevenue',
            'recentOrders'
        ));
    }

    public function approveMitra($id)
    {
        $mitra = Mitra::findOrFail($id);
        $mitra->update(['status' => 'approved']);

        return back()->with('success', 'Mitra approved successfully.');
    }
}
