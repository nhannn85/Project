<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $ordersQuery = Order::query()
            ->with(['user', 'orderDetails.product'])
            ->orderByDesc('created_at');

        if ($request->filled('start_date')) {
            $ordersQuery->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $ordersQuery->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $ordersQuery->where('status', $request->status);
        }

        $orders = $ordersQuery->get();

        return view('editor.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'orderDetails.product']);

        return view('editor.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,processing,completed,canceled'],
        ]);

        $order->status = $data['status'];
        $order->save();

        return redirect()->route('editor.orders.show', $order->id)->with('success', 'Order status updated.');
    }
}
