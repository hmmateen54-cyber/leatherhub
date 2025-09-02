<?php

namespace App\Http\Controllers;

use Stripe;
use App\Models\orderItems;
use App\Models\CartItem;
use App\Models\detailsItem;
use App\Models\orders;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StripePaymentController extends Controller
{
    public function cheackout(Request $request)
    {
        $bill = $request->input('bill');
        $fullName = $request->input('fullName');
        $phone = $request->input('phone');
        $address = $request->input('address');

        return view('checkout', compact('bill', 'fullName', 'phone', 'address'));
    }

    public function payment(Request $request)
    {
        Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

        try {
            $charge = Stripe\Charge::create([
                "amount" => $request->input('bill') * 100, // Convert to cents
                "currency" => "usd",
                "source" => $request->stripeToken,
                "description" => "Your payment was successfully processed"
            ]);

            if (Auth::check()) {
                $order = new orderItems();
                $order->status = "Paid";
                $order->customerId = Auth::id();
                $order->bill = $request->bill;
                $order->address = $request->address;
                $order->fullName = $request->fullName;
                $order->phone = $request->phone;

                if ($order->save()) {
                    $cartItems = orders::where('user_id', Auth::id())->get();

                    foreach ($cartItems as $cartItem) {
                        $product = products::find($cartItem->product_id); // ✅ correct field name
                        if ($product) {
                            $orderItem = new detailsItem();
                            $orderItem->orderId = $order->id; // ✅ must link the order
                            $orderItem->productId = $cartItem->product_id;
                            $orderItem->quantity = $cartItem->product_quantity;
                            $orderItem->price = $product->prize;
                            $orderItem->save();
                        }
                        $cartItem->delete();
                    }
                }

                return response()->json(['success' => 'Your order has been placed successfully!']);
            }


            return response()->json(['message' => 'Payment successful!']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
