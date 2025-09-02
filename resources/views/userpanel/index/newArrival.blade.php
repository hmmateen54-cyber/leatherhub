<!-- Product Section Begin -->
<section class="product spad">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <ul class="filter__controls">
          <li class="active" data-filter=".new-arrivals">New Arrivals</li>
          <li data-filter=".hot-sales">Hot Sales</li>
        </ul>
      </div>
    </div>
    <div class="row product__filter">
      @foreach($product->sortByDesc('created_at')->take(4) as $p)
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
            <p class="small text-secondary" style="height: 40px; overflow: hidden;">{{$p->textArea}}</p>

            <!-- Add to Cart Button -->
            @if(Auth::id())

            <a href="{{url('single_req_order' , $p->id)}}" class="btn btn-dark w-100 add-cart">+ Add to Cart</a>
            @else

            <a href="/login" class="btn btn-dark w-100 add-cart">Login for Add to Cart</a>
            @endif
          </div>

        </div>
      </div>
      @endforeach
    </div>
    <div style="display: flex; justify-content: center; align-items: center;">
      <a href="./shop" class="btn btn-info text-center">More items</a>
    </div>

  </div>
</section>
<!-- Product Section End -->