<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalUsers' => User::query()->count(),
            'totalProducts' => Product::query()->count(),
            'totalOrders' => Order::query()->count(),
        ]);
    }
}

