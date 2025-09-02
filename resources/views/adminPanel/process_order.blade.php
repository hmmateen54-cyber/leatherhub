@include('adminPanel.header')
@include('adminPanel.sidebar')
@include('adminPanel.navbar')
<h1 class="text-center my-2">Pending Orders</h1>

<table class="table table-bordered border border-light">

  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Product Category</th>
      <th scope="col">User Name</th>
      <th scope="col">Product Type</th>
      <th scope="col">Product Name</th>
      <th scope="col">Product prize</th>
      <th scope="col">Order Status </th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    @foreach($products as $p)
    <tr>
      <td scope="col">{{$p->id}}</td>
      <td scope="col">{{$p->product_category}}</td>
      <td scope="col">{{$p->user_name}}</td>
      <td scope="col">{{$p->product_type}}</td>
      <td scope="col">{{$p->product_name}}</td>
      <td scope="col">{{$p->product_prize}}</td>
      <td scope="col">{{$p->order_status}}</td>
      <td scope="col">
        <a href="{{url('./sucess' , $p->id)}}" class="btn btn-primary btn-sm">Sucessfuly Send</a>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

@include('adminPanel.footer')
@include('adminPanel.script')