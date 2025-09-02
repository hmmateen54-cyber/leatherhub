<!DOCTYPE html>
<html>

<head>
  <title>LeatherHub - Cash On Delivery</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: Arial, sans-serif;
    }

    .panel {
      margin-top: 50px;
      border-radius: 10px;
    }

    .panel-heading {
      background-color: #007bff;
      color: white;
      border-radius: 10px 10px 0 0;
      padding: 10px;
      text-align: center;
    }

    .panel-body {
      background-color: #fff;
      padding: 30px;
      border-radius: 0 0 10px 10px;
    }

    .btn-primary {
      background-color: #007bff;
      border-color: #007bff;
    }

    .alert {
      text-align: center;
      font-size: 18px;
    }
  </style>
</head>

<body>
  <div class="container">
    <h1 class="text-center">LeatherHub - Cash On Delivery</h1>
    <div class="row">
      <div class="col-md-6 col-md-offset-3">
        <div class="panel panel-default credit-card-box">
          <div class="panel-heading display-table">
            <h3 class="panel-title">Confirm Order</h3>
          </div>
          <div class="panel-body">
          
            <form method="POST" action="{{ route('cod.order') }}">
              @csrf
              <input type="hidden" name="fullName" value="{{ $fullName }}">
              <input type="hidden" name="phone" value="{{ $phone }}">
              <input type="hidden" name="bill" value="{{ $bill }}">
              <input type="hidden" name="address" value="{{ $address }}">
              <button class="btn btn-primary btn-lg btn-block" type="submit">Cash On Delivery (${{ $bill }})</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
  $(document).ready(function () {
    $('#orderForm').on('submit', function (e) {
      e.preventDefault(); // stop immediate submission
      $('#submitBtn').prop('disabled', true).text('Processing...');
      
      setTimeout(() => {
        this.submit(); // after 2 seconds, submit form
      }, 2000);
    });
  });
</script>


</body>

</html>
