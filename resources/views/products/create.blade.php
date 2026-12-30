<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f4f4;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 10px #ddd;
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            height: 120px;
            resize: vertical;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #0f766e;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #115e59;
        }

        .back {
            display: inline-block;
            margin-top: 15px;
            color: #0f766e;
            text-decoration: none;
        }

        .error {
            color: red;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Add New Product</h1>

    <!-- Display Validation Errors -->
    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST">

    @csrf

    <label>Product Name</label>
    <input type="text" name="name" value="{{ old('name') }}" required>

    <label>Description</label>
    <textarea name="description" required>{{ old('description') }}</textarea>

    <label>Price</label>
    <input type="number" name="price" step="0.01"
           value="{{ old('price') }}" required>

    <label>Image URL or Path</label>
    <input type="text" name="image" value="{{ old('image') }}">

    <button type="submit">Save Product</button>

</form>

    <a href="{{ route('products.index') }}" class="back">
        ← Back to Products
    </a>

</div>

</body>
</html>