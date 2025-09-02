@include("userpanel.shopFolder.header")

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
            <li class=""><a href="./CustomItems">Cutomize</a></li>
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
                <li><a href="./w_blazer">Blazer</a></li>
              </ul>
            </li>
            <li class="active"><a href="#">Kids</a>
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





  <section class="breadcrumb-option">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="breadcrumb__text">
            <h4>Shop</h4>
            <div class="breadcrumb__links">
              <a href="./k_leather">Kids</a>
              <span>Kids Leather</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

<section class="product spad">
  <div class="container">

    <div class="row product__filter my-6">
      @foreach($product as $p)
      <div class="col-lg-3 col-md-6 col-sm-6 col-md-6 col-sm-6 my-6 mix new-arrivals">
        <div class="card border-0 shadow-sm product__item">

          <!-- Product Image -->
          <div class="product__item__pic position-relative">
            <span class="badge bg-danger position-absolute top-0 start-0 m-2">{{$p->type}}</span>
            <a href="{{url('/details_product', $p->id)}}">
              <img src="{{url('/productimage', $p->image1)}}" alt="{{$p->name}}" class="card-img-top img-fluid" style="height: 200px; object-fit: cover;">
            </a>
          </div>

          <!-- Product Details -->
          <div class="card-body text-center">
            <h6 class="fw-bold">{{$p->name}}</h6>
            <h5 class="text-primary">${{$p->prize}}</h5>
            <p class="text-muted">{{$p->type}}</p>
            <p class="small text-secondary">{{$p->textArea}}</p>

            <!-- Add to Cart Button -->
            <a href="{{url('single_req_order' , $p->id)}}" class="btn btn-dark w-100 add-cart">+ Add to Cart</a>
          </div>

        </div>
      </div>
      @endforeach

    </div>
  </div>
</section>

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


@include("userpanel.shopFolder.footer")
@include("userpanel.shopFolder.script")