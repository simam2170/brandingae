<?php

namespace App\Http\Controllers;

use App\Models\Mitra;
use App\Models\User;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function pelanggan()
    {
        $mitraCount = Mitra::where('status', 'approved')->count();
        $userCount = User::count(); // Asumsi label satisfaction diganti user count

        return view('beranda.pelanggan', compact('mitraCount', 'userCount'));
    }

    public function getStats()
    {
        return response()->json([
            'mitraCount' => Mitra::where('status', 'approved')->count(),
            'userCount' => User::count(),
        ]);
    }

    public function index()
    {
        return view('beranda.index');
    }

    public function mitra()
    {
        return view('beranda.mitra');
    }
}
