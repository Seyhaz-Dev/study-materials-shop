<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Study Materials Shop</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <h1>Study Materials Shop</h1>

    <h2>Featured Products</h2>

    <div class="product-grid">

        @foreach($products as $product)

            @include('products.card',   ['product' => $product])

        @endforeach

         <div class="pagination">
        {{ $products->links() }}
    </div>


    </div>

</body>
</html>