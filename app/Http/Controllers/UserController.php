<?php

namespace App\Http\Controllers;


use App\Models\User;
use App\Models\orders;
use App\Models\detailsItem;
use App\Models\products;
use App\Models\orderItems;
use App\Models\DealProduct;
use Illuminate\Http\Request;
use App\Models\Customization;
use App\Models\CheakoutDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
  public function CustomItems()
  {
    $orders = []; // Default empty array
    $totalAmount = 0; // Default total amount

    if (Auth::check()) {  // Check if user is logged in
      $orders = orders::where('user_name', Auth::user()->name)->get();
      $totalAmount = $orders->sum('total_amount');
    }

    return view('userpanel.CustomItems', compact('orders', 'totalAmount'));
  }

  public function custom_order_sent(Request $request)
  {
    $order = new Customization();
    $logoImage = $request->logoImage;
    $imageName = time() . '.' . $logoImage->getClientOriginalExtension();
    $request->logoImage->move("orderImage",  $imageName);
    $order->logoImage = $imageName;
    $order->jacket_style = $request->jacket_style;
    $order->latherType = $request->latherType;
    $order->size = $request->size;
    $order->fiting = $request->fiting;
    $order->sleeves = $request->sleeves;
    $order->color = $request->color;
    $order->zipperType = $request->zipperType;
    $order->collarStyle = $request->collarStyle;
    $order->cuffStyle = $request->cuffStyle;
    $order->pocketStyle = $request->pocketStyle;
    $order->innerPocket = $request->innerPocket;
    $order->logo = $request->logo;
    $order->initialEngraving = $request->initialEngraving;
    $order->removeableHood = $request->removeableHood;
    $order->delieveryAdress = $request->delieveryAdress;
    $order->quantity = $request->quantity;
    $order->user_name = Auth::User()->email;
    $order->order_status = 'Pending';
    $order->order_type = 'Custom';
    $order->save();
    return redirect()->back()->with('success', 'Your order is in process');
  }

  public function DealItems()
  {
    $deal_product = DealProduct::all();
    return view('userpanel.index', compact('deal_product'));
  }



  //  ???????????????????????????????????????????????????????????????????????????????????//



  public function codOrder(Request $request)
{
  if (Auth::check()) {
    // ✅ Create New Order
    $order = new orderItems();
    $order->status = "pending";
    $order->customerId = Auth::id();
    $order->bill = $request->bill;
    $order->address = $request->address;
    $order->fullName = $request->fullName;
    $order->phone = $request->phone;
    // orders::where('user_id', Auth::id())->delete();

    if ($order->save()) {
      // ✅ Get Cart Items
      $cartItems = orders::where('user_id', Auth::id())->get();


      foreach ($cartItems as $cartItem) {
        $product = products::find($cartItem->productId);
        if ($product) {
          // ✅ Insert Order Items
          $orderItem = new detailsItem();
          $orderItem->productId = $cartItem->product_id;
          $orderItem->quantity = $cartItem->product_quantity;
          $orderItem->price = $product->prize;
          $orderItem->save();
        }
        // ✅ Remove from Cartz
        $cartItem->delete();
      }
    }

    return redirect('/')->with('sucess', 'Your order has been placed successfully!');

  }    
}

}
