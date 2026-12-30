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
        background-color: #f5f5f5;
        padding: 30px;
    }

    header {
        text-align: center;
        margin-bottom: 40px;
    }

    header h1 {
        color: #333;
        font-size: 36px;
    }

    header p {
        color: #777;
        margin-top: 10px;
    }

    /* Mobile: 1 column */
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
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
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
        font-size: 21px;
        margin-bottom: 10px;
    }

    .product-info p {
        color: #777;
        font-size: 14px;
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

    .buy-button:hover {
        background: #1d4ed8;
    }

    /* Medium screens: 2 columns */
    @media (min-width: 768px) {
        .product-container {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    /* Large screens: 3 columns */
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

    <div class="product-card">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQdQXk9ETs3t1ItoFU4lG0hM1ekHiSGjIyhrCmpaZFEeGfB3eiI1RR2rACp&s=10" alt="iPhone 16">
        <div class="product-info">
            <h2>Notebook</h2>
            <div class="price">$5</div>
            <p>Stationery For everyday notes.</p>
            <a href="#" class="buy-button">View Product</a>
        </div>
    </div>

    <div class="product-card">
        <img src="https://res.cloudinary.com/bloomsbury-atlas/image/upload/w_568,c_scale,dpr_1.5/jackets/9781839025129.jpg" alt="Samsung Galaxy S25">
        <div class="product-info">
            <h2>Pen Set</h2>
            <div class="price">$8</div>
            <p>Stationery For everyday notes.</p>
            <a href="#" class="buy-button">View Product</a>
        </div>
    </div>

    <div class="product-card">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSU4fOyBU1nuu4Gd4rXCNsl_lKLRqtuKjIlaAwkX3ItKaFdG3qj6mdAK90&s=10" alt="MacBook Air">
        <div class="product-info">
            <h2>Desk Lamp</h2>
            <div class="price">$18</div>
            <p>Stationery For everyday notes.</p>
            <a href="#" class="buy-button">View Product</a>
        </div>
    </div>


</main>


</body>
</html>
