<?php
// use App\Http\Controllers\AddProductController;

use App\Models\orders;
use App\Models\products;
use App\Models\DealProduct;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AddProductController;
use App\Http\Controllers\StripePaymentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/addProduct', [AddProductController::class, 'addProduct']);
Route::get('/delieveredOrders', [AddProductController::class, 'delieveredOrders']);
Route::get('/allProducts', [AddProductController::class, 'allProducts']);
Route::get('/deal_product', [AddProductController::class, 'deal_product']);
Route::post("/uploadProduct", [AddProductController::class, 'uploadProduct']);
Route::get('/editProduct/{id}', [AddProductController::class, 'editProduct']);
Route::get('/deleteProduct/{id}', [AddProductController::class, 'deleteProduct']);
Route::get('/delete_product/{id}', [AddProductController::class, 'delete_product']);
Route::post('/update_product/{id}', [AddProductController::class, 'update_product']);
Route::get('/details_product/{id}', [AddProductController::class, 'details_product']);
Route::post('/req_order/{id}', [AddProductController::class, 'req_order']);
Route::get('/quantity_increase/{id}', [AddProductController::class, 'quantity_increase']);
Route::get('/quantity_decrease/{id}', [AddProductController::class, 'quantity_decrease']);
Route::get('/pendingOrders', [AddProductController::class, 'pendingOrders']);
Route::get('/sucess_order', [AddProductController::class, 'sucess_order']);
Route::get('/inProcess/{id}', [AddProductController::class, 'inProcess']);
Route::get('/sucess/{id}', [AddProductController::class, 'sucess']);
Route::get('/process_order', [AddProductController::class, 'process_order']);
Route::get('/single_req_order/{id}', [AddProductController::class, 'single_req_order']);

Route::get('/customize_order', [AddProductController::class, 'customize_order']);
Route::post('/uploadDealProduct', [AddProductController::class, 'uploadDealProduct']);

Route::get('/cheackout', [UserController::class, 'cheackout']);
Route::post('/CheakoutDetails', [UserController::class, 'CheakoutDetails']);
Route::get('/CustomItems', [UserController::class, 'CustomItems']);
Route::post('/custom_order_sent', [UserController::class, 'custom_order_sent']);
Route::get('/', [UserController::class, 'DealItems']);



Route::get('/cheackout', [StripePaymentController::class, 'cheackout'])->name('cheackout');
Route::post('/payment', [StripePaymentController::class, 'payment'])->name('payment');
Route::post('/cod-order', [UserController::class, 'codOrder'])->name('cod.order');



// Route::get('/checkout', [CheckoutController::class, 'checkout'])->name('checkout');
// Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
// Route::get('/checkout/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');





Route::get('/', function () {
    $product = products::all();
    $deal_product = DealProduct::all();

    $orders = []; // Default empty array
    $totalAmount = 0; // Default total amount

    if (Auth::check()) {  // Check if user is logged in
        $orders = orders::where('user_name', Auth::user()->name)->get();

        $totalAmount = $orders->sum('total_amount');
    }

    return view('userpanel.index', compact('product', 'orders', 'deal_product', 'totalAmount'));
});

Route::get('/shop', function () {
    $orders = []; // Default empty array
    $totalAmount = 0; // Default total amount

    if (Auth::check()) {  // Check if user is logged in
        $orders = orders::where('user_name', Auth::user()->name)->get();
        $totalAmount = $orders->sum('total_amount');
    }

    $product = products::paginate(12);
    return view('userpanel.shop', compact('product', 'orders', 'totalAmount'));
});


Route::get('/addProduct', function () {
    if (Auth::User()->usertype == "2") {
        return view('adminPanel.addProduct');
    } else {
        return redirect()->back();
    }
});




Route::get('/add_deal_product', function () {
    if (Auth::User()->usertype == "2") {
        return view('adminPanel.add_deal_product');
    } else {
        return redirect()->back();
    }
});



Route::get('/m_leather', function () {

    $orders = []; // Default empty array
    $totalAmount = 0; // Default total amount

    if (Auth::check()) {  // Check if user is logged in
        $orders = orders::where('user_name', Auth::user()->name)->get();
        $totalAmount = $orders->sum('total_amount');
    }

    $product = Products::where('category', 'man')->where('type', 'Lather')->get();
    return view('userpanel.m_leather', compact('product', 'orders', 'totalAmount'));
});

Route::get('/w_leather', function () {
    $orders = []; // Default empty array
    $totalAmount = 0; // Default total amount

    if (Auth::check()) {  // Check if user is logged in
        $orders = orders::where('user_name', Auth::user()->name)->get();
        $totalAmount = $orders->sum('total_amount');
    }

    $product = Products::where('category', 'women')->where('type', 'Lather')->get();
    return view('userpanel.w_leather', compact('product', 'orders', 'totalAmount'));
});

Route::get('/m_bomber', function () {

    $orders = []; // Default empty array
    $totalAmount = 0; // Default total amount

    if (Auth::check()) {  // Check if user is logged in
        $orders = orders::where('user_name', Auth::user()->name)->get();
        $totalAmount = $orders->sum('total_amount');
    }

    $product = Products::where('category', 'man')->where('type', 'bomber')->get();
    return view('userpanel.m_bomber', compact('product', 'orders', 'totalAmount'));
});

Route::get('/w_bomber', function () {
    $orders = []; // Default empty array
    $totalAmount = 0; // Default total amount

    if (Auth::check()) {  // Check if user is logged in
        $orders = orders::where('user_name', Auth::user()->name)->get();
        $totalAmount = $orders->sum('total_amount');
    }

    $product = Products::where('category', 'women')->where('type', 'bomber')->get();
    return view('userpanel.w_bomber', compact('product', 'orders', 'totalAmount'));
});

Route::get('/m_suade', function () {
    $orders = []; // Default empty array
    $totalAmount = 0; // Default total amount

    if (Auth::check()) {  // Check if user is logged in
        $orders = orders::where('user_name', Auth::user()->name)->get();
        $totalAmount = $orders->sum('total_amount');
    }

    $product = Products::where('category', 'man')->where('type', 'suade')->get();
    return view('userpanel.m_suade', compact('product', 'orders', 'totalAmount'));
});

Route::get('/w_suade', function () {

    $orders = []; // Default empty array
    $totalAmount = 0; // Default total amount

    if (Auth::check()) {  // Check if user is logged in
        $orders = orders::where('user_name', Auth::user()->name)->get();
        $totalAmount = $orders->sum('total_amount');
    }

    $product = Products::where('category', 'women')->where('type', 'suade')->get();
    return view('userpanel.w_suade', compact('product', 'orders', 'totalAmount'));
});

Route::get('/m_blazer', function () {

    $orders = []; // Default empty array
    $totalAmount = 0; // Default total amount

    if (Auth::check()) {  // Check if user is logged in
        $orders = orders::where('user_name', Auth::user()->name)->get();
    }

    $product = Products::where('category', 'man')->where('type', 'blazer')->get();
    $totalAmount = $orders->sum('total_amount');
    return view('userpanel.m_blazer', compact('product', 'orders', 'totalAmount'));
});

Route::get('/w_blazer', function () {
    $orders = []; // Default empty array
    $totalAmount = 0; // Default total amount

    if (Auth::check()) {  // Check if user is logged in
        $orders = orders::where('user_name', Auth::user()->name)->get();
        $totalAmount = $orders->sum('total_amount');
    }

    $product = Products::where('category', 'women')->where('type', 'blazer')->get();
    return view('userpanel.w_blazer', compact('product', 'orders', 'totalAmount'));
});

Route::get('/k_leather', function () {
    $orders = []; // Default empty array
    $totalAmount = 0; // Default total amount


    if (Auth::check()) {  // Check if user is logged in
        $orders = orders::where('user_name', Auth::user()->name)->get();
        $totalAmount = $orders->sum('total_amount');
    }

    $product = Products::where('category', 'kids')->where('type', 'Lather')->get();
    return view('userpanel.k_leather', compact('product', 'orders', 'totalAmount'));
});

Route::get('/k_bomber', function () {
    $orders = []; // Default empty array
    $totalAmount = 0; // Default total amount

    if (Auth::check()) {  // Check if user is logged in
        $orders = orders::where('user_name', Auth::user()->name)->get();
        $totalAmount = $orders->sum('total_amount');
    }

    $product = Products::where('category', 'kids')->where('type', 'bomber')->get();
    return view('userpanel.k_bomber', compact('product', 'orders', 'totalAmount'));
});

Route::get('/k_suade', function () {
    $orders = []; // Default empty array
    $totalAmount = 0; // Default total amount

    if (Auth::check()) {  // Check if user is logged in
        $orders = orders::where('user_name', Auth::user()->name)->get();
        $totalAmount = $orders->sum('total_amount');
    }

    $product = Products::where('category', 'kids')->where('type', 'suade')->get();
    return view('userpanel.k_suade', compact('product', 'orders', 'totalAmount'));
});


// Route::get('/allProducts', function () {
//     return view('adminPanel.allProducts');
// });

// Route::get('/delieveredOrders', function () {
//     return view('adminPanel.delieveredOrders');
// });

// Route::get('/pendingOrders', function () {
//     if (Auth::User()->usertype == "2") {
//         return view('adminPanel.pendingOrders');
//     } else {
//         return redirect()->back();
//     }
// });

Route::get('/cancelledOrders', function () {
    if (Auth::User()->usertype == "2") {
        return view('adminPanel.cancelledOrders');
    } else {
        return redirect()->back();
    }
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        if (Auth::id()) {
            if (Auth::User()->usertype == "0") {
                $product = products::all();
                $deal_product = DealProduct::all();

                $orders = []; // Default empty array

                if (Auth::check()) {  // Check if user is logged in
                    $orders = orders::where('user_name', Auth::user()->name)->get();
                    $totalAmount = $orders->sum('total_amount');
                }
                return view('userpanel.index', compact('product', 'orders', 'deal_product', 'totalAmount'));
            } else if (Auth::User()->usertype == "1") {
                return view('sellerPanel.index');
            } else {
                return view('adminPanel.index');
            }
        } else {
            return redirect()->back();
        }
    })->name('dashboard');
});
