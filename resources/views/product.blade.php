<!DOCTYPE html>
<html>
<head>
    <title>{{ $product['name'] }}</title>
    <style>
        body { font-family: Arial; text-align:center; }
        img { width:300px; }
        button { padding: 10px 20px; cursor: pointer; }
    </style>
</head>
<body>
    <a href="/">← Back to Home</a>
    <h1>{{ $product['name'] }}</h1>
    <img src="{{ asset('images/'.$product['image']) }}" alt="{{ $product['name'] }}">
    <p>{{ $product['description'] }}</p>
    <p>Price: ${{ $product['price'] }}</p>
    <button onclick="alert('Checkout coming soon!')">Buy Now</button>
</body>
</html>