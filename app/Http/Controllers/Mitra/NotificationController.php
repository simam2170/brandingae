<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function markAsRead(Request $request)
    {
        $mitra = Auth::guard('mitra')->user();
        if ($mitra) {
            $mitra->unreadNotifications->markAsRead();
        }

        return back();
    }
}
