@include('adminPanel.header')
@include('adminPanel.sidebar')
@include('adminPanel.navbar')
<h1 class="text-center my-2">All Products</h1>

<table class="table table-bordered border border-light">

  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Product Name</th>
      <th scope="col">Product Color</th>
      <th scope="col">Product Size</th>
      <th scope="col">Product Prize</th>
      <th scope="col">Product Meterial</th>
      <th scope="col">Product Image</th>
      <th scope="col">Product Description</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    @foreach($products as $p)
    <tr>
      <td scope="col">{{$p->id}}</td>
      <td scope="col">{{$p->name}}</td>
      <td scope="col">{{$p->color}}</td>
      <td scope="col">{{$p->prize}}</td>
      <td scope="col">{{$p->size}}</td>
      <td scope="col">{{$p->meterial}}</td>
      <td scope="col">{{$p->s_date}}</td>
      <td scope="col">{{$p->e_date}}</td>
      <td scope="col"><img style="height:50px" src="{{url('./productimage' , $p->image)}}" alt=""></td>
      <td scope="col">{{$p->name}}</td>
      <td scope="col">
        <a onclick="return confirm('are you sure You want to delete this')" href="{{url('./deleteProduct' , $p->id)}}" class="btn btn-primary btn-sm">delete</a>
        <a href="{{url('./editProduct' , $p->id)}}" class="btn btn-primary btn-sm">edit</a>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

@include('adminPanel.footer')
@include('adminPanel.script')