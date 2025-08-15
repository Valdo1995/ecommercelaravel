<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Product List</h1>
    <div class="product-container">
        @foreach($products as $product)
          <div class="product-card" onclick="location.href='/product/{{ $product->id }}'">
            <img src="/images/{{ $product->image }}" width="150">
            <h2>{{ $product->name }}</h2>
            <p>Rp{{ $product->price }}</p>
          </div>
        @endforeach
    </div>
</body>
</html>