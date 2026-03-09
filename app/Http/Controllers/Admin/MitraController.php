<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mitra;
use Illuminate\Http\Request;

class MitraController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');

        $mitras = Mitra::when($status, function ($query) use ($status) {
            return $query->where('status', $status);
        })
            ->with('profile')
            ->latest()
            ->paginate(10);

        return view('admin.mitra.index', compact('mitras'));
    }

    public function show($id)
    {
        $mitra = Mitra::with(['profile', 'bidangUsaha', 'bank', 'layanan'])->findOrFail($id);
        return view('admin.mitra.show', compact('mitra'));
    }

    public function approve($id)
    {
        $mitra = Mitra::findOrFail($id);
        $mitra->update(['status' => 'approved']);

        return redirect()->route('admin.mitras.index')->with('success', 'Mitra ' . $mitra->name . ' has been approved.');
    }

    public function reject($id)
    {
        $mitra = Mitra::findOrFail($id);
        $mitra->update(['status' => 'blocked']); // Or 'rejected' if you have that status

        return redirect()->route('admin.mitras.index')->with('success', 'Mitra ' . $mitra->name . ' has been blocked/rejected.');
    }
}
