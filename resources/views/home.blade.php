<!DOCTYPE html>
<html>
<head>
    <title>Rakhalda Shop</title>
    <style>
        body { font-family: Arial; }
        .products { display: flex; flex-wrap: wrap; }
        .product { border: 1px solid #ccc; margin:10px; padding:10px; width:200px; text-align:center; }
        .product img { width:100%; height:150px; object-fit: cover; }
    </style>
</head>
<body>
    <h1>Welcome to Rakhalda Shop</h1>
    <div class="products">
        @foreach($products as $product)
            <div class="product">
                <img src="{{ asset('images/'.$product['image']) }}" alt="{{ $product['name'] }}">
                <h3>{{ $product['name'] }}</h3>
                <p>${{ $product['price'] }}</p>
                <a href="/product/{{ $product['id'] }}">See Details</a>
            </div>
        @endforeach
    </div>
</body>
</html>