@include('adminPanel.header')
@include('adminPanel.sidebar')
@include('adminPanel.navbar')
<h1 class="text-center my-2">Add Products</h1>

<form action="/uploadProduct" method="POST" enctype="multipart/form-data">
  @csrf
  <div class="container w-75">
    <div class="my-2">
      <input class="form-control border border-light" type="text" placeholder="Product Name" aria-label=".form-control-lg example" name="name">
    </div>
    <div class="my-2">
      <input class="form-control border border-light" type="text" placeholder="Product Color" aria-label=".form-control-lg example" name="color">
    </div>

    <div class="my-2">
      <input class="form-control border border-light" type="text" placeholder="Product prize" aria-label=".form-control-lg example" name="prize">
    </div>

    <div class="my-2">
      <input class="form-control border border-light" type="file" aria-label=".form-control-lg example" name="image1">
    </div>
    <div class="my-2">
      <input class="form-control border border-light" type="file" aria-label=".form-control-lg example" name="image2">
    </div>
    <div class="my-2">
      <input class="form-control border border-light" type="file" aria-label=".form-control-lg example" name="image3">
    </div>

    <div class="my-2">
      <select class="form-select" aria-label="Default select example" name="meterial">
        <option selected>Lather</option>
        <option value="women">Bomber</option>
        <option value="Kids">Bikers</option>
        <option value="Kids">Suade</option>
        <option value="Kids">blazer</option>
      </select>
    </div>


    <div class="my-2 border border-light">
      <select class="form-select" aria-label="Default select example" name="size">
        <option selected>XS</option>
        <option value="S">S</option>
        <option value="M">M</option>
        <option value="XL">XL</option>
        <option value="2XL">2XL</option>
        <option value="XXL">XXL</option>
        <option value="3XL">3XL</option>
        <option value="4XL">4XL</option>
      </select>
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


    <div class="my-2">
      <textarea name="textArea" id="" class="form-control border border-light" cols="30" rows="4" placeholder="Product Description"></textarea>
    </div>

    <div class="my-2">
      <button type="submit" class="btn btn-primary">Submit</button>
    </div>
  </div>
</form>

@include('adminPanel.footer')
@include('adminPanel.script')