<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->paginate(5);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $products = Product::all();
        return view('orders.create', compact('products'));
    }

    public function store(Request $request)
    {
        if (!$request->products) {
            return back()->with('error', 'Đơn hàng không được rỗng!');
        }

        $order = Order::create([
            'customer_name' => $request->customer_name,
            'status' => 'pending',
            'total' => 0
        ]);

        $total = 0;

        foreach ($request->products as $id => $qty) {
            if ($qty > 0) {
                $product = Product::find($id);

                $subtotal = $product->price * $qty;
                $total += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $qty,
                    'price' => $product->price
                ]);
            }
        }

        if ($total == 0) {
            $order->delete();
            return back()->with('error', 'Phải chọn ít nhất 1 sản phẩm!');
        }

        $order->update(['total' => $total]);

        return redirect()->route('orders.index')->with('success', 'Tạo đơn thành công!');
    }

    public function show($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    public function updateStatus($id)
    {
        $order = Order::findOrFail($id);

        if ($order->status == 'pending') {
            $order->status = 'processing';
        } elseif ($order->status == 'processing') {
            $order->status = 'completed';
        }

        $order->save();

        return back();
    }
}
