<div class="product-card">

    <img src="{{ $product->image }}"
         alt="{{ $product->name }}"
         class="product-image">

    <div class="product-info">

        <h3>{{ $product->name }}</h3>

        <p class="price">
            ${{ number_format($product->price, 2) }}
        </p>

        <p>School</p>

        <p>{{ $product->description }}</p>

    </div>

</div>