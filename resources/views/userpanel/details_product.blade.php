@include("userpanel.index.header")

<!-- Page Preloder -->
<div id="preloder">
  <div class="loader"></div>
</div>

<!-- Offcanvas Menu Begin -->
<div class="offcanvas-menu-overlay"></div>
<div class="offcanvas-menu-wrapper">
  <div class="offcanvas__nav__option">
    <a href="#" class="search-switch"><img src="./userTheme/img/icon/search.png" alt=""></a>
    <a href="#"><img src="./userTheme/img/icon/heart.png" alt=""></a>
    <a href="#" id="cart-button"><img src="./userTheme/img/icon/cart.png" alt=""> <span>0</span></a>
    <div class="price" id="cart-total-header">$0.00</div>
  </div>
  <div id="mobile-menu-wrap"></div>
  <div class="offcanvas__text">
  </div>
</div>
<!-- Offcanvas Menu End -->

<!-- Header Section Begin -->
<header class="header custom-navbar">
  <div class="container">
    <div class="row">
      <div class="col-lg-3 col-md-3">
        <div class="header__logo">
          <a href="./"><img src="{{asset('./userTheme/img/logo.png')}}" alt=""></a>
        </div>
      </div>
      <div class="col-lg-6 col-md-6">
        <nav class="header__menu mobile-menu">
          <ul>
            <li><a href="{{asset('./')}}">Home</a></li>
            <li><a href="{{asset('./shop')}}">Shop</a></li>
            <li><a href="{{asset('./CustomItems')}}">Cutomize</a></li>
            <li><a href="#">Man</a>
              <ul class="dropdown">
                <li><a href="{{asset('./m_leather')}}">Leather</a></li>
                <li><a href="{{asset('./m_bomber')}}">Bomber</a></li>
                <li><a href="{{asset('./m_suade')}}">Suade</a></li>
                <li><a href="{{asset('./m_blazer')}}">Blazer</a></li>
              </ul>
            </li>
            <li><a href="#">Women</a>
              <ul class="dropdown">
                <li><a href="{{asset('./w_leather')}}">Lather</a></li>
                <li><a href="{{asset('./w_bomber')}}">Bomber</a></li>
                <li><a href="{{asset('./w_suade')}}">Suade</a></li>
                <li><a href="{{asset('./w_leather_blazer')}}">Blazer</a></li>
              </ul>
            </li>
            <li><a href="#">Kids</a>
              <ul class="dropdown">
                <li><a href="{{asset('./k_leather')}}">Leather</a></li>
                <li><a href="{{asset('./k_bomber')}}">Bomber</a></li>
                <li><a href="{{asset('./k_suade')}}">Suade</a></li>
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
          <a href="#"><img src="{{asset('./userTheme/img/icon/heart.png')}}" alt=""></a>

          <a href="#" id="cart-button"><img src="{{asset('./userTheme/img/icon/cart.png')}}" alt=""> <span>0</span></a>
          <div class="price" id="cart-total-header">$0.00</div>

        </div>
      </div>
    </div>
    <div class="canvas__open"><i class="fa fa-bars"></i></div>
  </div>
</header>
<!-- Header Section End -->

<!-- Shopping Cart Section (Hidden by Default) -->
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
              <th>Actions</th>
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
  .car-card {
    border-radius: 12px;
    box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    border: 1px solid #e0e0e0;
    background: #fff;
  }

  .car-banner {
    background: #3b82f6;
    color: white;
    padding: 15px;
    text-align: center;
  }

  .car-image {
    width: 100%;
    height: 600px;
    border-radius: 10px;
    object-fit: cover;
  }

  .icon-text {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 14px;
    color: #6b7280;
  }

  .price {
    font-size: 22px;
    font-weight: bold;
    color: #111;
  }

  .btn-rent {
    background-color: #3b82f6;
    color: white;
    font-weight: bold;
    border-radius: 5px;
    padding: 10px 18px;
    transition: 0.3s;
  }

  .btn-rent:hover {
    background-color: #1e40af;
  }

  .small-text {
    font-size: 13px;
    color: #6b7280;
  }

  .heart-icon {
    font-size: 22px;
    color: #6b7280;
    cursor: pointer;
    transition: 0.3s;
  }

  .heart-icon:hover {
    color: red;
  }
</style>



<div class="container mt-5">
  <div class="card car-card p-3">
    <!-- Banner -->
    <div class="car-banner">
      <h5>{{$product->textArea}}</h5>
    </div>
    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000" data-bs-pause="hover">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img style="height: 400px;" src="{{ asset('productImage/' . $product->image1) }}" class="d-block w-100" alt="Car Image">
        </div>
        <div class="carousel-item">
          <img style="height: 400px;" src="{{ asset('productImage/' . $product->image2) }}" class="d-block w-100" alt="Car Image">
        </div>
        <div class="carousel-item">
          <img style="height: 400px;" src="{{ asset('productImage/' . $product->image3) }}" class="d-block w-100" alt="Car Image">
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>

    <form action="{{ url('/req_order/' . $product->id) }}" method="POST">
      @csrf

      <!-- Details -->
      <div class="mt-3 px-3">
        <div class="d-flex justify-content-between">
          <div>
            <h4 class="mb-0">{{$product->name}}</h4>
            <p class="text-muted small-text">⭐ 440+ Reviews</p>
          </div>
          <div class="heart-icon">&#9825;</div> <!-- Heart Icon -->
        </div>


        <!-- Specs -->
        <div class="row text-center px-3">
          <div class="col">
            <p class="small-text mb-0">Type</p>
            <strong>{{$product->type}}</strong>
          </div>
          <div class="col">
            <p class="small-text mb-0">Category</p>
            <strong>{{$product->category}}</strong>
          </div>
          <div class="col">
            <p class="small-text mb-0">Material</p>
            <strong>{{$product->meterial}}</strong>
          </div>
          <div class="col">
            <p class="small-text mb-0">Size</p>
            <strong>{{$product->size}}</strong>
          </div>
        </div>

        <!-- Price & Button -->
        <div class="d-flex justify-content-between align-items-center mt-3 px-3">
          <div>
            <p class="price mb-0">${{$product->prize}} <span class="small-text"></span></p>
          </div>
          <div class="quantity" style="margin-left: 100px;">
            <input style="height: 40px; width: 100px;"
              class="border border-dark form-control"
              type="number"
              min="1"
              value="1"
              name="product_quantity">
            @if(Auth::id())

            <button type="submit" class="btn btn-primary">AddToCart</a>
          </div>


    </form>

    @else
    <div>
      <a href="/login" class="btn btn-primary btn-rent">Login for Add to Cart</a>
    </div>
    @endif
  </div>
</div>
</div>
</form>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@include("userpanel.index.footer")
@include("userpanel.index.script")