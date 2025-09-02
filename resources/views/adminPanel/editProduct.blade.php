@include('adminPanel.header')
@include('adminPanel.sidebar')
@include('adminPanel.navbar')

<div class="container my-2 w-75">
  <h1 class="text-center my-2 display-6">Edit Product</h1>

  <form action="{{url('/update_product' , $edit->id)}}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="my-3">
      <input type="text" value="{{$edit->name}}" name="name" placeholder="Enter Rider Name" class="form-control border border-danger" id="">
    </div>
    <div class="my-3">
      <input type="text" value="{{$edit->color}}" name="color" placeholder="Enter Rider Email" class="form-control border border-danger" id="">
    </div>
    <div class="my-3">
      <input type="text" value="{{$edit->size}}" name="size" placeholder="Enter Rider Phone" class="form-control border border-danger" id="">
    </div>
    <div class="my-3">
      <input type="text" value="{{$edit->meterial}}" name="meterial" placeholder="Enter Rider Address" class="form-control border border-danger" id="">
    </div>
    <div class="my-3">
      <label for="">Old image</label>
      <img style="height: 100px;" src="{{url('/productimage' , $edit->image)}}" alt="">
    </div>
    <div class="my-3">
      <label for="">New image</label>
      <input type="file" value="" name="image" class="form-control border border-danger" id="">
    </div>

    <div class="my-2 border border-light">
      <select class="form-select" aria-label="Default select example" name="category">
        <option selected>Man</option>
        <option value="women">women</option>
        <option value="Kids">Kids</option>
      </select>
    </div>

    <div class="my-2 border border-light">
      <select class="form-select" aria-label="Default select example" name="type">
        <option selected>Lather</option>
        <option value="Suade">Suade</option>
        <option value="Bomber">Bomber</option>
      </select>
    </div>

    <div class="my-3">
      <button class="btn btn-danger">Update Rider</button>
    </div>
  </form>
</div>

@include('adminPanel.footer')
@include('adminPanel.script')