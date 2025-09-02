@include("userpanel.index.header")

<!-- Page Preloder -->
<div id="preloder">
  <div class="loader"></div>
</div>

<!-- Offcanvas Menu Begin -->
<div class="offcanvas-menu-overlay"></div>
<div class="offcanvas-menu-wrapper">
  <div class="offcanvas__nav__option">
    <a href="#" id="cart-button"><img src="./userTheme/img/icon/cart.png" alt=""> <span>0</span></a>
    <div class="price" id="cart-total-header">$0.00</div>
  </div>
  <div id="mobile-menu-wrap"></div>
  <div class="offcanvas__text">
  </div>
</div>
<!-- Offcanvas Menu End -->

<!-- Header Section Begin -->
<header class="header">
  <div class="container">
    <div class="row">
      <div class="col-lg-3 col-md-3">
        <div class="header__logo">
          <a href="./"><img src="./userTheme/img/logo.png" alt=""></a>
        </div>
      </div>
      <div class="col-lg-6 col-md-6">
        <nav class="header__menu mobile-menu">
          <ul>
            <li><a href="./">Home</a></li>
            <li><a href="./shop">Shop</a></li>
            <li class="active"><a href="./CustomItems">Cutomize</a></li>
            <li><a href="#">Man</a>
              <ul class="dropdown">
                <li><a href="./m_leather">Leather</a></li>
                <li><a href="./m_bomber">Bomber</a></li>
                <li><a href="./m_suade">Suade</a></li>
                <li><a href="./m_blazer">Blazer</a></li>
              </ul>
            </li>
            <li><a href="#">Women</a>
              <ul class="dropdown">
                <li><a href="./w_leather">Lather</a></li>
                <li><a href="./w_bomber">Bomber</a></li>
                <li><a href="./w_suade">Suade</a></li>
                <li><a href="./w_leather_blazer">Blazer</a></li>
              </ul>
            </li>
            <li><a href="#">Kids</a>
              <ul class="dropdown">
                <li><a href="./k_leather">Leather</a></li>
                <li><a href="./k_bomber">Bomber</a></li>
                <li><a href="./k_suade">Suade</a></li>
              </ul>
            </li>
            @if(Auth::check())
            <li>
              <x-app-layout></x-app-layout>
            </li>
            @else
            <li><a href="./login">Login</a></li>
            <li><a href="./register">Register</a></li>
            @endif
          </ul>
        </nav>
      </div>
      <div class="col-lg-3 col-md-3">
        <div class="header__nav__option">
          <a href="#" class="search-switch"><img src="./userTheme/img/icon/search.png" alt=""></a>
          <a href="#"><img src="./userTheme/img/icon/heart.png" alt=""></a>
          <a href="#" id="cart-button"><img src="./userTheme/img/icon/cart.png" alt=""> <span>0</span></a>
          <div class="price" id="cart-total-header">$0.00</div>
        </div>
      </div>
    </div>
    <div class="canvas__open"><i class="fa fa-bars"></i></div>
  </div>
</header>
<!-- Header Section End -->

<!-- Shopping Cart Section (Hidden by Default) -->
@if(Auth::check())
<div id="cart-section" class="container my-5" style="display: none;">
  <h2 class="text-center mb-4">Shopping Cart</h2>
  <div class="row">
    <div class="col-lg-8">
      <div class="card shadow p-3">
        <table class="table align-middle">
          <thead class="table-light">
            <tr>
              <th>Product</th>
              <th>Price</th>
              <th>Total Price</th>
              <th>Quantity</th>
            </tr>
          </thead>
          <tbody id="cart-items">
            @if($orders && count($orders) > 0)
            @foreach($orders as $o)
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <span>{{$o->product_name}}</span>
                </div>
              </td>
              <td>${{$o->product_prize}}</td>

              <td class="total-price">${{$o->total_amount}}</td>
              <td class="flex justify-between items-center">
                <a href="{{ url('/quantity_decrease', $o->id) }}"
                  class="btn btn-danger btn-sm remove-item"
                  id="remove-btn-{{ $o->id }}"
                  @if($o->product_quantity > 1) style="display: inline-block;" @else style="display: none;" @endif>
                  -
                </a>
                <p>{{$o->product_quantity}}</p>
                <a href="{{ url('/quantity_increase', $o->id ) }}"
                  class="btn btn-success btn-sm add-item"
                  id="add-btn-{{$o->id}}">+</a>
              </td>
              <td><a onclick="return confirm('are you sure You want to delete this')" href="{{url('./delete_product' , $o->id)}}" class="btn btn-danger">Remove</a></td>
            </tr>
            @endforeach
            @else
            <tr>
              <td colspan="5" class="text-center">No items in the cart.</td>
            </tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="card p-3 shadow">
        <h4>Cart Summary</h4>
        <hr>
        <p class="d-flex justify-content-between">
          <span>Subtotal:</span>
          <strong id="cart-total-summary">$0.00</strong>
        </p>
        <form action="{{URL::to('cheackout')}}">
          <input type="text" name="fullName" class="form-control mt-2" placeholder="Enter Your Full Name" id="" require>
          <input type="text" name="phone" require class="form-control mt-2 total_price" placeholder="Enter Number" id="">
          <input type="hidden" value="{{$totalAmount}}" name="bill" require class="form-control mt-2" id="">
          <textarea name="address" require class="form-control mt-2" placeholder="Enter Your Full Address" id=""></textarea>
          <input type="submit" name="cheackOut" class="btn btn-info mt-2 btn-block" value="proceed to checkout" id="">
        </form>
      </div>
    </div>
  </div>
</div>
@else
<div class="container my-5">
  <p class="text-center">Please <a href="./login">login</a> to view your cart.</p>
</div>
@endif

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!-- JavaScript for Cart Toggle & Functionality -->


<script>
$(document).ready(function() {

  // Cart Section ko toggle karne wala code
  $(document).on("click", "#cart-button", function(event) {
    event.preventDefault();
    $("#cart-section").slideToggle();
  });

  updateCartTotal(); // Page load pe total update kar lo

  // Quantity Increase
  $(document).on("click", ".add-item", function(event) {
    event.preventDefault();
    let button = $(this);
    let row = button.closest("tr");
    let productId = button.attr("href").split('/').pop();

    $.ajax({
      url: "/quantity_increase/" + productId,
      type: "GET",
      success: function(response) {
        let quantityElement = row.find("p");
        let newQuantity = parseInt(quantityElement.text()) + 1;
        quantityElement.text(newQuantity);

        // Agar quantity > 1 ho to "-" button ko dikhado
        row.find(".remove-item").show();

        updateRowTotal(row);
      }
    });
  });

  // Quantity Decrease
  $(document).on("click", ".remove-item", function(event) {
    event.preventDefault();
    let button = $(this);
    let row = button.closest("tr");
    let productId = button.attr("href").split('/').pop();

    $.ajax({
      url: "/quantity_decrease/" + productId,
      type: "GET",
      success: function(response) {
        let quantityElement = row.find("p");
        let newQuantity = parseInt(quantityElement.text()) - 1;

        if (newQuantity > 0) {
          quantityElement.text(newQuantity);
          updateRowTotal(row);

          // Agar quantity == 1 ho jaye to "-" button hide kar do
          if (newQuantity == 1) {
            row.find(".remove-item").hide();
          }

        } else {
          // Agar 0 ho gaya to row hata do
          row.remove();
          updateCartTotal();
        }
      }
    });
  });

  // Remove Item from Cart
  $(document).on("click", ".delete-item", function(event) {
    event.preventDefault();
    let button = $(this);
    let row = button.closest("tr");
    let productId = button.attr("href").split('/').pop();

    $.ajax({
      url: "/delete_product/" + productId,
      type: "GET",
      success: function(response) {
        row.remove();
        updateCartTotal();
      }
    });
  });

  // --- Helper Functions ---

  function updateRowTotal(row) {
    let price = parseFloat(row.find("td:eq(1)").text().replace("$", ""));
    let quantity = parseInt(row.find("p").text());
    let total = price * quantity;
    row.find(".total-price").text(`$${total.toFixed(2)}`);

    updateCartTotal();
  }

  function updateCartTotal() {
    let total = 0;
    $(".total-price").each(function() {
      total += parseFloat($(this).text().replace("$", ""));
    });

    $("#cart-total-header, #cart-total-summary").text(`$${total.toFixed(2)}`);
    $("input[name='bill']").val(total.toFixed(2)); // Checkout form mein hidden bill input update
  }

});
</script>

<style>
  body {
    background-color: #f8f9fa;
  }

  .form-container {
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    padding: 20px;
    margin: 20px auto;
    max-width: 800px;
  }

  .form-container h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
  }

  .form-control {
    border-radius: 5px;
    border: 1px solid #ddd;
    padding: 10px;
  }

  .form-control:focus {
    border-color: #80bdff;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.25);
  }

  .form-label {
    font-weight: 500;
    color: #555;
  }

  .btn-primary {
    background-color: #007bff;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    font-size: 16px;
  }

  .btn-primary:hover {
    background-color: #0056b3;
  }

  .form-group {
    margin-bottom: 15px;
  }

  .form-group label {
    display: block;
    margin-bottom: 5px;
  }

  .form-group select,
  .form-group input,
  .form-group textarea {
    width: 100%;
  }

  .form-group textarea {
    resize: vertical;
  }
</style>
</head>

<body>
  <div class="max-w-2xl mx-auto p-6 bg-white shadow-lg rounded-lg">
    <h2 class="text-2xl font-bold mb-6 text-center">Customize Your Order</h2>
    <form action="/custom_order_sent" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="mb-4">
        <label for="jacket_style" class="block text-sm font-medium text-gray-700">Jacket Style</label>
        <select id="jacket_style" name="jacket_style" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
          <option value="Biker" selected>Biker</option>
          <option value="Bomber">Bomber</option>
          <option value="Blazer">Blazer</option>
          <option value="Varsity">Varsity</option>
        </select>
      </div>

      <div class="mb-4">
        <label for="latherType" class="block text-sm font-medium text-gray-700">Leather Type</label>
        <select id="latherType" name="latherType" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
          <option value="Cow Hide" selected>Cow Hide</option>
          <option value="Sheep Skin">Sheep Skin</option>
          <option value="Goat Skin">Goat Skin</option>
          <option value="Faux Lather">Faux Lather</option>
        </select>
      </div>

      <div class="mb-4">
        <label for="size" class="block text-sm font-medium text-gray-700">Size</label>
        <select id="size" name="size" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
          <option value="XS" selected>XS</option>
          <option value="S">S</option>
          <option value="M">M</option>
          <option value="L">L</option>
          <option value="XL">XL</option>
        </select>
      </div>

      <div class="mb-4">
        <label for="fiting" class="block text-sm font-medium text-gray-700">Fitting</label>
        <select id="fiting" name="fiting" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
          <option value="Slim Fit" selected>Slim Fit</option>
          <option value="Regular Fit">Regular Fit</option>
          <option value="Loose Fit">Loose Fit</option>
        </select>
      </div>

      <div class="mb-4">
        <label for="sleeves" class="block text-sm font-medium text-gray-700">Sleeves</label>
        <select id="sleeves" name="sleeves" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
          <option value="Full" selected>Full</option>
          <option value="Half">Half</option>
          <option value="Detachable">Detachable</option>
        </select>
      </div>

      <div class="mb-4">
        <label for="color" class="block text-sm font-medium text-gray-700">Color</label>
        <input type="text" required id="color" name="color" placeholder="Enter Color" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
      </div>

      <div class="mb-4">
        <label for="zipperType" class="block text-sm font-medium text-gray-700">Zipper Type</label>
        <input type="text" required id="zipperType" name="zipperType" placeholder="Enter Zipper Type" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
      </div>

      <div class="mb-4">
        <label for="collarStyle" class="block text-sm font-medium text-gray-700">Collar Style</label>
        <select id="collarStyle" name="collarStyle" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
          <option value="Stand Collar" selected>Stand Collar</option>
          <option value="Lapel">Lapel</option>
          <option value="Hooded">Hooded</option>
        </select>
      </div>

      <div class="mb-4">
        <label for="cuffStyle" class="block text-sm font-medium text-gray-700">Cuff Style</label>
        <select id="cuffStyle" name="cuffStyle" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
          <option value="Zippered" selected>Zippered</option>
          <option value="Buttoned">Buttoned</option>
          <option value="Ribbed">Ribbed</option>
        </select>
      </div>

      <div class="mb-4">
        <label for="pocketStyle" class="block text-sm font-medium text-gray-700">Pocket Style</label>
        <input type="text" required id="pocketStyle" name="pocketStyle" placeholder="Enter Pocket Style" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
      </div>

      <div class="mb-4">
        <label for="innerPocket" class="block text-sm font-medium text-gray-700">Inner Pocket</label>
        <select id="innerPocket" name="innerPocket" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
          <option value="Yes" selected>Yes</option>
          <option value="No">No</option>
        </select>
      </div>

      <div class="mb-4">
        <label for="logo" class="block text-sm font-medium text-gray-700">Logo Text</label>
        <input type="text" required id="logo" name="logo" placeholder="Enter Logo Text" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
      </div>

      <div class="mb-4">
        <label for="logoImage" class="block text-sm font-medium text-gray-700">Logo Image</label>
        <input type="file" required id="logoImage" name="logoImage" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
      </div>

      <div class="mb-4">
        <label for="initialEngraving" class="block text-sm font-medium text-gray-700">Initial Engraving</label>
        <input type="text" required id="initialEngraving" name="initialEngraving" placeholder="Enter Initial Engraving" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
      </div>

      <div class="mb-4">
        <label for="removeableHood" class="block text-sm font-medium text-gray-700">Removable Hood</label>
        <select id="removeableHood" name="removeableHood" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
          <option value="Yes" selected>Yes</option>
          <option value="No">No</option>
        </select>
      </div>

      <div class="mb-4">
        <label for="delieveryAdress" class="block text-sm font-medium text-gray-700">Delivery Address</label>
        <textarea id="delieveryAdress" required name="delieveryAdress" rows="5" placeholder="Enter Delivery Address" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm"></textarea>
      </div>

      <div class="mb-4">
        <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity</label>
        <input type="number" required id="quantity" name="quantity" placeholder="Enter Quantity" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
      </div>

      <div class="text-center">
        @if(Auth::id())
        <button type="submit" class="bg-blue-800 text-black px-4 py-2 rounded-md hover:bg-blue-600">Submit</button>
        @else
        <a href="/login" class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-900 w-full block">Login for Order</a>
        @endif
      </div>
    </form>
  </div>
  <!-- Bootstrap JS (Optional) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

@include("userpanel.index.footer")


@include("userpanel.index.script")