<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class PosController extends Controller
{
    /**
     * Show the receipt for a completed sale.
     */
    public function receipt($saleId)
    {
        $sale = Sale::with(['saleDetails.product', 'cashier'])->findOrFail($saleId);
        return view('cashier.receipt', compact('sale'));
    }

    /**
     * Show the POS interface with product list.
     */
    public function index()
    {
        $products = Product::with('category', 'supplier')->get();
        $categories = Category::all();
        return view('cashier.dashboard', compact('products', 'categories'));
    }

    /**
     * Add a product to the cart (session).
     */
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $product = Product::find($request->product_id);
        $cart = Session::get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += 1;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
            ];
        }
        Session::put('cart', $cart);
        return response()->json(['cart' => $cart, 'subtotal' => $this->calculateSubtotal($cart)]);
    }

    /**
     * Update quantity of a cart item.
     */
    public function updateCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);
        $cart = Session::get('cart', []);
        if (isset($cart[$request->product_id])) {
            $cart[$request->product_id]['quantity'] = $request->quantity;
            Session::put('cart', $cart);
        }
        return response()->json(['cart' => $cart, 'subtotal' => $this->calculateSubtotal($cart)]);
    }

    /**
     * Remove an item from the cart.
     */
    public function removeFromCart(Request $request)
    {
        $cart = Session::get('cart', []);

        if ($request->input('clear_all')) {
            Session::forget('cart');
            return response()->json(['cart' => []]);
        }

        $productId = $request->input('product_id');
        unset($cart[$productId]);
        Session::put('cart', $cart);
        return response()->json(['cart' => $cart]);
    }

    /**
     * Checkout: create Sale and SaleDetails, clear cart.
     */
    public function checkout(Request $request)
    {
        // Validate payment method
        $validMethods = ['cash', 'card'];
        $paymentMethod = $request->input('payment_method', 'cash');
        if (!in_array($paymentMethod, $validMethods)) {
            return response()->json(['error' => 'Invalid payment method'], 400);
        }

        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return response()->json(['error' => 'Cart is empty'], 400);
        }
        // Stock validation before processing
        foreach ($cart as $item) {
            $product = Product::find($item['id']);
            if (!$product) {
                return response()->json(['error' => "Product not found for ID {$item['id']}"], 400);
            }
            if ($product->stock < $item['quantity']) {
                return response()->json(['error' => "Insufficient stock for {$product->name}"], 400);
            }
        }
        $total = $this->calculateSubtotal($cart);
        $sale = null;
        DB::transaction(function () use ($cart, $total, $request, &$sale, $paymentMethod) {
            $sale = Sale::create([
                'cashier_id' => Auth::id(),
                'total' => $total,
                'payment_method' => $paymentMethod,
            ]);
            foreach ($cart as $item) {
                // Deduct stock
                $product = Product::find($item['id']);
                $product->stock -= $item['quantity'];
                $product->save();
                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }
        });
        // Ensure sale was created
        if (is_null($sale)) {
            return response()->json(['error' => 'Checkout failed, please try again'], 500);
        }
        Session::forget('cart');
        $receiptUrl = route('cashier.receipt', ['sale' => $sale->id]);
        return response()->json(['receipt_url' => $receiptUrl]);
    }

    /**
     * Helper to compute subtotal.
     */
    private function calculateSubtotal(array $cart): float
    {
        $sum = 0;
        foreach ($cart as $item) {
            $sum += $item['price'] * $item['quantity'];
        }
        return $sum;
    }
}
