<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer', 'user'])->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }
    
    public function create()
    {
        $customers = Customer::all();
        $products = Product::where('stock', '>', 0)->get();
        return view('orders.create', compact('customers', 'products'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'products' => 'required|array',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ]);
        
        DB::beginTransaction();
        
        try {
            $total = 0;
            $orderNumber = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);
            
            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_id' => $validated['customer_id'],
                'user_id' => auth()->id(),
                'total' => 0,
            ]);
            
            foreach ($validated['products'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stock tidak cukup untuk {$product->name}");
                }
                
                $subtotal = $product->price * $item['quantity'];
                $total += $subtotal;
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ]);
                
                $product->decrement('stock', $item['quantity']);
            }
            
            $order->update(['total' => $total]);
            
            DB::commit();
            
            return redirect()->route('orders.show', $order)
                ->with('success', 'Order created successfully');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
    
    public function show(Order $order)
    {
        $order->load(['customer', 'user', 'items.product']);
        return view('orders.show', compact('order'));
    }
    
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,completed,cancelled',
        ]);
        
        $order->update(['status' => $validated['status']]);
        
        return back()->with('success', 'Order status updated');
    }
}