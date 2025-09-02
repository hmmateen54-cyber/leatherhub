<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\User;
use App\Models\orders;
use App\Models\products;
use App\Models\DealProduct;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Customization;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AddProductController extends Controller
{
    public function addProduct()
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                return view('adminPanel.addProduct');
            } else {

                return redirect()->back();
            }
        } else {

            return redirect()->back();
        }
    }

    public function customize_order()
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                $custom = Customization::all();
                return view('adminPanel.customize_order', compact('custom'));
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }


    public function uploadProduct(Request $request)
    {
        $products = new products();
        // image 1
        $image1 = $request->image1;
        $imageName1 = Str::random(10) . '.' . $image1->getClientOriginalExtension();
        $image1->move('productImage', $imageName1);
        $products->image1 = $imageName1;

        // image 2
        $image2 = $request->image2;
        $imageName2 = Str::random(10) . '.' . $image2->getClientOriginalExtension();
        $image2->move('productImage', $imageName2);
        $products->image2 = $imageName2;

        // image 3
        $image3 = $request->image3;
        $imageName3 = Str::random(10) . '.' . $image3->getClientOriginalExtension();
        $image3->move('productImage', $imageName3);
        $products->image3 = $imageName3;
        //
        $products->name = $request->name;
        $products->color = $request->color;
        $products->prize = $request->prize;
        $products->size = $request->size;
        $products->meterial = $request->meterial;
        $products->textArea = $request->textArea;
        $products->category = $request->category;
        $products->type = $request->type;
        $products->save();
        return redirect()->back();
    }


    public function allProducts()
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                $product = products::all();
                return view('adminPanel.allProducts', compact('product'));
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }


    public function pendingOrders()
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {

                $order = Customization::where('order_status', 'Pending')->get();
                $products = orders::where('order_status', 'Pending')->get();
                return view('adminPanel.pendingOrders', compact('products', 'order'));
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }

    public function inProcess($id)
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                $order = orders::find($id);
                $order->order_status = 'In Process';
                $order->save();
                return redirect()->back();
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }

    public function process_order()
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                $products = orders::where('order_status', 'In Process')->get();
                return view('adminPanel.process_order', compact('products'));
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }


    public function sucess($id)
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                $order = orders::find($id);
                $order->order_status = 'Success fully Send';
                $order->save();
                return redirect()->back();
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }

    public function sucess_order()
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                $products = orders::where('order_status', 'Success fully Send')->get();
                return view('adminPanel.sucess_order', compact('products'));
            }
        }
    }



    // public function cart_product()
    // {
    // $product = orders::all();

    //     $product = orders::where('user_name', Auth::User()->name)->get();
    //     return view('userpanel.index', compact('product'));
    // }

    public function deal_product()
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                return view('adminPanel.deal_product', compact('product'));
            } else {

                return redirect()->back();
            }
        } else {

            return redirect()->back();
        }
    }

    public function editProduct($id)
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                $edit = products::find($id);
                return view('adminPanel.editProduct', compact('edit'));
            }
        }
    }

    public function deleteProduct($id)
    {
        $delete = products::find($id)->delete();
        return redirect()->back();
    }


    public function delete_product($id)
    {
        $delete = orders::find($id)->delete();
        return redirect()->back();
    }



    public function quantity_increase($id)
    {
        // Order ka record find karo
        $order = orders::find($id);

        if ($order) {
            // Quantity increase karo
            $order->product_quantity += 1;

            // Total amount update karo
            $order->total_amount = $order->product_prize * $order->product_quantity;

            // Save changes
            $order->save();
        }

        return redirect()->back();
    }

    public function quantity_decrease($id)
    {
        $order = orders::find($id);

        if ($order) {
            // Agar quantity > 1 hai toh sirf decrease karo
            if ($order->product_quantity >= 1) {
                $order->product_quantity -= 1;
                $order->total_amount = $order->product_prize * $order->product_quantity;
                $order->save();
            } else {
                // Agar quantity 1 hai toh product remove kar do
                $order->delete();
            }
        }

        return redirect()->back();
    }


    // public function add_to_cart(Request $data)
    // {

    //     if (Auth::check()) {
    //         $item = new Cart();
    //         $item->quantity = $data->input('quantity');
    //         $item->product_id = $data->input('id');
    //         $item->customerId = Auth::User()->id;
    //         $item->save();
    //         return redirect()->back();
    //     } else {
    //         return redirect()->back();
    //     }
    // }


    public function cancelledOrders()
    {
        return view('adminPanel.cancelledOrders');
    }

    public function delieveredOrders()
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                $product = products::all();
                return view('adminPanel.delieveredOrders', compact('product'));
            } else {

                return redirect()->back();
            }
        } else {

            return redirect()->back();
        }
    }


    public function update_product(Request $request, $id)
    { {
            $products = products::find($id);
            $image = $request->image;
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $request->image->move("productImage",  $imageName);
            $products->image = $imageName;
            $products->name = $request->name;
            $products->color = $request->color;
            $products->prize = $request->prize;
            $products->size = $request->size;
            $products->meterial = $request->meterial;
            $products->textArea = $request->textArea;
            $products->category = $request->category;
            $products->type = $request->type;
            $products->save();
            return redirect('allProducts');
        }
    }

    public function details_product($id)

    {
        $product = products::find($id);
        $deal_product = DealProduct::all();

        $orders = []; // Default empty array

        if (Auth::check()) {  // Check if user is logged in
            $orders = orders::where('user_name', Auth::user()->name)->get();
            $totalAmount = $orders->sum('total_amount');
        }
        return view('userpanel.details_product', compact('product', 'orders', 'deal_product', 'totalAmount'));
    }

    public function single_req_order(Request $request, $id)
    {
        $products = products::find($id);
        $existingOrder = orders::where('product_name', $products->name)
            ->where('user_name', Auth::User()->name)
            ->where('order_status', 'Pending')
            ->first();

        if ($existingOrder) {
            // Agar product already order mein hai, toh quantity badhao
            $existingOrder->product_quantity += 1;
            $existingOrder->total_amount = $existingOrder->product_prize * $existingOrder->product_quantity;
            $existingOrder->save();
        } else {
            // Naya product order mein add karo
            $order = new orders();
            $order->product_category = $products->category;
            $order->product_type = $products->type;
            $order->user_id = Auth::User()->id;
            $order->user_name = Auth::User()->name;
            $order->product_prize = $products->prize;
            $order->product_size = $products->size;
            $order->product_id = $request->id;
            $order->product_color = $products->color;
            $order->product_quantity = 1; // ✅ Yeh line add kari hai (initial quantity set)
            $order->total_amount = $products->prize * $order->product_quantity;
            $order->order_status = 'Pending';
            $order->product_name = $products->name;
            $order->save();
        }

        return redirect()->back()->with('success', 'Order placed successfully');
    }


    public function req_order(Request $request, $id)
    {
        $products = products::find($id);

        // Pehle check karo ke product already order/cart me hai ya nahi
        $existingOrder = orders::where('product_name', $products->name)
            ->where('user_name', Auth::User()->name)
            ->where('order_status', 'Pending')
            ->first();

        if ($existingOrder) {
            // Agar product already mojood hai, toh sirf quantity badhao
            $existingOrder->product_quantity += $request->product_quantity;
            $existingOrder->total_amount = $existingOrder->product_prize * 1 * $existingOrder->product_quantity;
            $existingOrder->save();
        } else {
            // Naya product add karo
            // $p = products::where('id', $id);
            $order = new orders();
            $order->product_category = $products->category;
            $order->product_type = $products->type;
            $order->user_id = Auth::User()->id;
            $order->user_name = Auth::User()->name;
            $order->product_prize = $products->prize;
            $order->product_color = $products->color;
            $order->product_size = $products->size;
            $order->product_id = $request->id;
            $order->product_quantity = $request->product_quantity;
            $order->total_amount = $products->prize * $request->product_quantity;
            $order->order_status = 'Pending';
            $order->product_name = $products->name;
            $order->save();
        }

        return redirect()->back()->with('success', 'Order added to cart successfully');
    }




    public function dealProduct()
    {
        return view('adminPanel.add_deal_product');
    }
    public function uploadDealProduct(Request $request)
    {
        $products = new DealProduct();
        $image = $request->image;
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $request->image->move("productImage",  $imageName);
        $products->image = $imageName;
        $products->name = $request->name;
        $products->color = $request->color;
        $products->prize = $request->prize;
        $products->size = $request->size;
        $products->meterial = $request->meterial;
        $products->textArea = $request->textArea;
        $products->category = $request->category;
        $products->type = $request->type;
        $products->save();
        return redirect()->back();
    }
}
