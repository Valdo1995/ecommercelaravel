<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
</head>
<body>
    <h2>Checkout</h2>
    <form method="POST" action="/checkout">
        @csrf
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <button type="submit">Place Order</button>
</form>
</body>
</html>