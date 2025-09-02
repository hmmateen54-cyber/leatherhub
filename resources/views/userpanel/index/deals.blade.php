<!-- Categories Section Begin -->
<section class="categories spad">

  <div class="container">
    @foreach($deal_product as $d)
    <div class="row">
      <div class="col-lg-3">
        <div class="categories__text">
          <h2>Clothings Hot <br /> <span>Shoe Collection</span> <br /> Accessories</h2>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="categories__hot__deal">
          <a href="{{url('/details_product', $d->id)}}">
            <img style="height: 400px; width: 300px;" src="{{url('/productImage', $d->image)}}" alt="">
          </a>
          <div class="hot__deal__sticker">
            <span>Sale Of</span>
            <h5>${{$d->prize}}</h5>
          </div>
        </div>
      </div>
      <div class="col-lg-4 offset-lg-1">
        <div class="categories__deal__countdown">
          <span>Deal Of The Week</span>
          <h2>Multi-pocket Chest Bag Black</h2>
          <div class="categories__deal__countdown__timer" id="countdown">
            <div class="cd-item">
              <span>3</span>
              <p>Days</p>
            </div>
            <div class="cd-item">
              <span>1</span>
              <p>Hours</p>
            </div>
            <div class="cd-item">
              <span>50</span>
              <p>Minutes</p>
            </div>
            <div class="cd-item">
              <span>18</span>
              <p>Seconds</p>
            </div>
          </div>
          <a href="{{url('single_req_order' , $d->id)}}" class="primary-btn">Shop now</a>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</section>
<!-- Categories Section End -->