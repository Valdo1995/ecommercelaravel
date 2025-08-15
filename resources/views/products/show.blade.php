<!DOCTYPE html>
<html>
<head>
    <title>{{ $product->name }}</title>
</head>
<body>
    <h1>{{ $product->name }}</h1>
    <img src="/images/{{ $product->image }}" width="200">
    <p>{{ $product->description }}</p>
    <p>Price: Rp{{ $product->price }}</p>
    <button onclick="alert('Added To Cart')">Add To Cart</button>
</body>
</html>