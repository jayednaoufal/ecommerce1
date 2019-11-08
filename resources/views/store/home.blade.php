@extends('layouts.app')

@section('content')

<!--<div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
  <ol class="carousel-indicators">
    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
  </ol>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img class="d-block w-100" src="190923_JJ_40off_Slider_EN_1920x.jpg" alt="First slide">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100" src="https://www.plantationpalms.net/wp-content/uploads/2018/06/pro-shop-640x341.jpg" alt="Second slide">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100" src="https://www.plantationpalms.net/wp-content/uploads/2018/06/pro-shop-640x341.jpg" alt="Third slide">
    </div>
  </div>
  <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </a>
</div>
-->
<div class="row" id="div1">
  @foreach($products as $product)
  <div class="col-md-4" id="div11">
    <img id="img" src="{{$product->Picture}}">
    <p class="h">{{$product->ProductName}}</p>
    <p>{{$product->UnitPrice}}$</p>
    <div id="button">
      <button class="btn btn-danger">Add to cart</button>
      <a class="btn btn-dark" href="{{url('/cart')}}">Show Cart</a>
    </div>
  </div>
  @endforeach
</div>
@endsection
