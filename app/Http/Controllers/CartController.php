<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Display the cart page.
     */
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        $total = $cartItems->sum(fn ($item) => $item->quantity * $item->product->price);

        return view('cart', compact('cartItems', 'total'));
    }

    /**
     * Add a product to the cart (or increment quantity).
     */
    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $quantity = (int) ($data['quantity'] ?? 1);

        $cart = Cart::where('user_id', auth()->id())
            ->where('product_id', $data['product_id'])
            ->first();

        if ($cart) {
            $cart->increment('quantity', $quantity);
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $data['product_id'],
                'quantity' => $quantity,
            ]);
        }

        return redirect()->back()->with('success', 'Đã thêm sản phẩm vào giỏ hàng!');
    }

    /**
     * Remove a product from the cart entirely.
     */
    public function remove(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
        ]);

        Cart::where('user_id', auth()->id())
            ->where('product_id', $data['product_id'])
            ->delete();

        return redirect()->route('cart.index')->with('success', 'Product removed from cart.');
    }

    /**
     * Process checkout: validate delivery info, insert order + order_details, then clear cart.
     */
    public function checkout(Request $request)
    {
        $cartItems = Cart::where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Your cart is empty.']);
        }

        $data = $request->validate([
            'fullname' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
        ]);

        $total = $cartItems->sum(fn ($item) => $item->quantity * $item->product->price);

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => auth()->id(),
                'total_amount' => $total,
                'status' => 'pending',
                'fullname' => $data['fullname'],
                'phone' => $data['phone'],
                'address' => $data['address'],
            ]);

            foreach ($cartItems as $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);
            }

            Cart::where('user_id', auth()->id())->delete();

            DB::commit();

            return redirect()->route('home')->with('success', 'Đặt hàng thành công!');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('cart.index')->withErrors(['cart' => 'Checkout failed. Please try again.']);
        }
    }
}
