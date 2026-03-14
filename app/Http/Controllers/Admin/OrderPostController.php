<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderPost;

class OrderPostController extends Controller
{
    public function index()
    {
        $posts = OrderPost::with(['order.user', 'order.layanan', 'mitra'])
            ->latest()
            ->paginate(20);

        return view('admin.order-posts.index', compact('posts'));
    }
}
