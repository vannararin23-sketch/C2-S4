<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Products List</title>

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

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        .product-container {
            max-width: 1200px;
            margin: auto;
            display: grid;
            grid-template-columns: 1fr;
            gap: 25px;
        }

        .product-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px #ddd;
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
            margin-bottom: 10px;
        }

        .product-info p {
            color: #777;
            margin-bottom: 10px;
        }

        .price {
            color: green;
            font-size: 20px;
            font-weight: bold;
        }

        /* Pagination */
        .pagination {
            margin: 30px auto;
            display: flex;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 10px 15px;
            background: white;
            color: #2563eb;
            text-decoration: none;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .pagination .active span {
            background: #2563eb;
            color: white;
        }

        .pagination .disabled span {
            color: #aaa;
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

    <h1>Products List</h1>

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

                </div>

            </div>

        @endforeach

    </main>

    <!-- Pagination Buttons -->
    <div class="pagination">
        {{ $products->links() }}
    </div>

</body>
</html>