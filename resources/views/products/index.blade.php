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


        /* Product Grid */
.product-container {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
    max-width: 1200px;
    margin: 30px auto;
}

/* Small screens: Info left, image right */
.product-card {
    display: flex;
    flex-direction: row;
    background: white;
    border: 1px solid #ddd;
    border-radius: 10px;
    overflow: hidden;
}

.product-info {
    flex: 1;
    padding: 15px;
}

.product-card img {
    width: 120px;
    height: 140px;
    object-fit: cover;
}

/* Medium screens: Image top */
@media (min-width: 768px) {
    .product-container {
        grid-template-columns: repeat(2, 1fr);
    }

    .product-card {
        flex-direction: column;
    }

    .product-card img {
        width: 100%;
        height: 220px;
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

   <h1 style="text-align:center;">Products List</h1>

<div class="product-container">

    @forelse($products as $product)

        <div class="product-card">

            <!-- Product Information -->
            <div class="product-info">
                <h2>{{ $product->name }}</h2>

                <p>{{ $product->description }}</p>

                <p class="price">
                    ${{ number_format($product->price, 2) }}
                </p>
            </div>

            <!-- Product Image -->
            <img
                src="{{ asset($product->image) }}"
                alt="{{ $product->name }}"
            >

        </div>

    @empty
        <p>No products found.</p>
    @endforelse

</div>

<!-- Pagination -->
<div style="text-align:center; margin:30px;">
    {{ $products->links() }}
</div>

</body>
</html>