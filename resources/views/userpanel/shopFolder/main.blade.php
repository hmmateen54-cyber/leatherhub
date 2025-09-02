<!-- Shop Section Begin -->
<section class="shop spad">
  <div class="container">
    <div class="row">
      <div class="col-lg-3">
        <div class="shop__sidebar">
          <div class="shop__sidebar__search">
            <form action="#">
              <input type="text" placeholder="Search...">
              <button type="submit"><span class="icon_search"></span></button>
            </form>
          </div>
          <div class="shop__sidebar__accordion">
            <div class="accordion" id="accordionExample">


              <div class="card">
                <div class="card-heading">
                  <a data-toggle="collapse" data-target="#collapseThree">Filter Price</a>
                </div>
                <div id="collapseThree" class="collapse show" data-parent="#accordionExample">
                  <div class="card-body">
                    <div class="shop__sidebar__price">
                    <ul>
  <li><a href="{{ url('/shop') }}?price=0-50">$0.00 - $50.00</a></li>
  <li><a href="{{ url('/shop') }}?price=50-100">$50.00 - $100.00</a></li>
  <li><a href="{{ url('/shop') }}?price=100-150">$100.00 - $150.00</a></li>
  <li><a href="{{ url('/shop') }}?price=150-200">$150.00 - $200.00</a></li>
  <li><a href="{{ url('/shop') }}?price=200-250">$200.00 - $250.00</a></li>
  <li><a href="{{ url('/shop') }}?price=250-99999">250.00+</a></li>
</ul>

                    </div>
                  </div>
                </div>
              </div>
              <div class="card">
                <div class="card-heading">
                  <a data-toggle="collapse" data-target="#collapseFour">Size</a>
                </div>
                <div id="collapseFour" class="collapse show" data-parent="#accordionExample">
                  <div class="card-body">
                    <div class="shop__sidebar__size">
                      <label for="xs">xs
                        <input type="radio" id="xs">
                      </label>
                      <label for="sm">s
                        <input type="radio" id="sm">
                      </label>
                      <label for="md">m
                        <input type="radio" id="md">
                      </label>
                      <label for="xl">xl
                        <input type="radio" id="xl">
                      </label>
                      <label for="2xl">2xl
                        <input type="radio" id="2xl">
                      </label>
                      <label for="xxl">xxl
                        <input type="radio" id="xxl">
                      </label>
                      <label for="3xl">3xl
                        <input type="radio" id="3xl">
                      </label>
                      <label for="4xl">4xl
                        <input type="radio" id="4xl">
                      </label>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card">
                <div class="card-heading">
                  <a data-toggle="collapse" data-target="#collapseFive">Colors</a>
                </div>
                <div id="collapseFive" class="collapse show" data-parent="#accordionExample">
                  <div class="card-body">
                    <div class="shop__sidebar__color">
                      <label class="c-1" for="sp-1">
                        <input type="radio" id="sp-1">
                      </label>
                      <label class="c-2" for="sp-2">
                        <input type="radio" id="sp-2">
                      </label>
                      <label class="c-3" for="sp-3">
                        <input type="radio" id="sp-3">
                      </label>
                      <label class="c-4" for="sp-4">
                        <input type="radio" id="sp-4">
                      </label>
                      <label class="c-5" for="sp-5">
                        <input type="radio" id="sp-5">
                      </label>
                      <label class="c-6" for="sp-6">
                        <input type="radio" id="sp-6">
                      </label>
                      <label class="c-7" for="sp-7">
                        <input type="radio" id="sp-7">
                      </label>
                      <label class="c-8" for="sp-8">
                        <input type="radio" id="sp-8">
                      </label>
                      <label class="c-9" for="sp-9">
                        <input type="radio" id="sp-9">
                      </label>
                    </div>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-9">
        <div class="shop__product__option">
          <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6">
              
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6">
              <div class="shop__product__option__right">
                <p>Sort by Price:</p>
                <select>
                  <option value="">Low To High</option>
                  <option value="">$0 - $55</option>
                  <option value="">$55 - $100</option>
                </select>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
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
                <p class="small text-secondary" style="height: 40px; overflow: hidden;">{{$p->textArea}}</p>

                <!-- Add to Cart Button -->
                <a href="{{url('single_req_order' , $p->id)}}" class="btn btn-dark w-100 add-cart">+ Add to Cart</a>
              </div>

            </div>
          </div>
          @endforeach

        </div>
        {{$product->links()}}
        
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Shop Section End -->