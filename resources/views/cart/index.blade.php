<!DOCTYPE html>
<html>
    <head>
        <title>My Cart</title>
        <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
</head>
<body>
    <h2>Your Cart</h2>
    
    @if(count($cart) > 0)
        @foreach($cart as $id => $item)
            <div class="cart-item">
                <p><strong>{{ $item['name'] }}</strong></p>
                <p>Price: Rp{{ number_format($item['price'], 2, ',',',')}}</p>
                <p>Quantity: {{ $item['quantity'] }}</p>

                <form method="POST" action="/cart/remove" onsubmit="return confirmRemove();">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $id }}">
                    <button type="submit">Remove</button>
                </form>
            </div>
            @endforeach

            <a href="/checkout" class="checkout-btn">Proceed To Checkout</a>
        @else
            <p>Your Cart Is Empty</p>
        @endif

        <script>
            function confirmRemove() {
                return confirm('Are You Sure You Want Remove This Item??');
            }
            </script>
</body>
</html>