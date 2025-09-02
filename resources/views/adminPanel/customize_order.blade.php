@include('adminPanel.header')
@include('adminPanel.sidebar')
@include('adminPanel.navbar')
<h1 class="text-center my-2">All Products</h1>

<table class="table table-bordered border border-light">

  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Jacket Style</th>
      <th scope="col">Lather Type</th>
      <th scope="col">Size</th>
      <th scope="col">Fiting</th>
      <th scope="col">Sleeves</th>
      <th scope="col">Color</th>
      <th scope="col">Zipper Type</th>
      <th scope="col">Collar Style</th>
      <th scope="col">Cuff Style</th>
      <th scope="col">Pocket Style</th>
      <th scope="col">Inner Pocket</th>
      <th scope="col">Logo</th>
      <th scope="col">Logo Image</th>
      <th scope="col">Initial Engraving</th>
      <th scope="col">Removeable Hoods</th>
      <th scope="col">Delievery Adress</th>
      <th scope="col">Quantity</th>
      <th scope="col">Order Status</th>
      <th scope="col">Order Type</th>
      <th scope="col">User email</th>
      <th scope="col">Order Placement Time</th>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach($custom as $p)
    <tr>
      <td scope="col">{{$p->id}}</td>
      <td scope="col">{{$p->jacket_style}}</td>
      <td scope="col">{{$p->latherType}}</td>
      <td scope="col">{{$p->size}}</td>
      <td scope="col">{{$p->fiting}}</td>
      <td scope="col">{{$p->sleeves}}</td>
      <td scope="col">{{$p->color}}</td>
      <td scope="col">{{$p->zipperType}}</td>
      <td scope="col">{{$p->collarStyle}}</td>
      <td scope="col">{{$p->cuffStyle}}</td>
      <td scope="col">{{$p->pocketStyle}}</td>
      <td scope="col">{{$p->innerPocket}}</td>
      <td scope="col">{{$p->logo}}</td>
      <td scope="col"><img style="height:50px" src="{{url('./orderImage' , $p->logoImage)}}" alt=""></td>
      <td scope="col">{{$p->initialEngraving}}</td>
      <td scope="col">{{$p->removeableHood}}</td>
      <td scope="col">{{$p->delieveryAdress}}</td>
      <td scope="col">{{$p->quantity}}</td>
      <td scope="col">{{$p->order_status}}</td>
      <td scope="col">{{$p->order_type}}</td>
      <td scope="col">{{$p->user_name}}</td>
      <td scope="col">{{$p->created_at}}</td>
      <td scope="col">
        <a onclick="return confirm('are you sure You want to delete this')" href="{{url('./deleteProduct' , $p->id)}}" class="btn btn-primary btn-sm">In Process</a>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

@include('adminPanel.footer')
@include('adminPanel.script')