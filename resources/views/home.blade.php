<!DOCTYPE html>

<html lang="en"> <head>     <meta charset="UTF-8">     <meta name="viewport" content="width=device-width, initial-scale=1.0">     <title>Featured Products\</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        background: #f5f5f5;
        padding: 30px;
    }

    header {
        text-align: center;
        margin-bottom: 40px;
    }

    header h1 {
        font-size: 36px;
        color: #333;
    }

    header p {
        color: #777;
        margin-top: 10px;
    }

    .product-container {
        display: grid;
        grid-template-columns: 1fr;
        gap: 25px;
        max-width: 1200px;
        margin: auto;
    }

    .product-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        transition: 0.3s;
    }

    .product-card:hover {
        transform: translateY(-5px);
    }

    .product-card img {
        width: 100%;
        height: 220px;
        object-fit: cover;
    }

    .product-info {
        padding: 20px;
    }

    .product-info h2 {
        color: #333;
        margin-bottom: 10px;
    }

    .product-info p {
        color: #777;
        margin-bottom: 15px;
    }

    .price {
        color: #16a34a;
        font-size: 22px;
        font-weight: bold;
    }

    .buy-button {
        display: block;
        text-align: center;
        background: #2563eb;
        color: white;
        padding: 12px;
        text-decoration: none;
        border-radius: 6px;
        margin-top: 15px;
    }

    @media (min-width: 768px) {
        .product-container {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (min-width: 1024px) {
        .product-container {
            grid-template-columns: repeat(3, 1fr);
        }
    }
</style>


</head>

<body>


<header>
    <h1>Featured Products</h1>
    <p>Discover our latest products and best prices.</p>
</header>

<main class="product-container">

    @foreach($products as $product)

        <div class="product-card">

            <img src="{{ $product->image }}"
                 alt="{{ $product->name }}">

            <div class="product-info">

                <h2>{{ $product->name }}</h2>

                <p>{{ $product->description }}</p>

                <div class="price">
                    ${{ $product->price }}
                </div>

                <a href="#" class="buy-button">
                    View Product
                </a>

            </div>

        </div>

    @endforeach

</main>


</body> </html>
