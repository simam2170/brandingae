<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');

        $users = User::when($status, function ($query) use ($status) {
            return $query->where('status', $status);
        })
            ->with('profile')
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function show($id)
    {
        $user = User::with(['profile'])->findOrFail($id);

        // Orders calculation for the profile summary
        $totalOrders = \App\Models\Order::where('user_id', $id)->count();
        $totalSpent = \App\Models\Order::where('user_id', $id)->where('status', 'selesai')->sum('total');
        $orderHistory = \App\Models\Order::where('user_id', $id)->with(['mitra', 'layanan'])->latest()->take(10)->get();

        return view('admin.users.show', compact('user', 'totalOrders', 'totalSpent', 'orderHistory'));
    }

    public function block($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'blocked']);

        return redirect()->route('admin.users.index')->with('success', 'User ' . $user->name . ' has been blocked.');
    }

    public function unblock($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'active']);

        return redirect()->route('admin.users.index')->with('success', 'User ' . $user->name . ' has been unblocked.');
    }
}
