<table class="table table-bordered mt-3">
    <thead>
        <tr>
            <th>Product</th>
            <th>Purchased Qty</th>
            <th>Return Qty</th>
            <th>Unit Price</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($purchase->items as $index => $item)
            <tr>
                <td>
                    {{ $item->product->name }}
                    <input type="hidden" name="products[{{ $index }}][product_id]" value="{{ $item->product_id }}">
                </td>
                <td>{{ $item->quantity }}</td>
                <td>
                    <input type="number" name="products[{{ $index }}][quantity]" class="form-control return-qty" min="0" max="{{ $item->quantity }}">
                </td>
                <td>
                    <input type="text" name="products[{{ $index }}][price]" class="form-control unit-price" readonly value="{{ $item->unit_price }}">
                </td>
                <td>
                    <input type="text" name="products[{{ $index }}][subtotal]" class="form-control subtotal" readonly value="0.00">
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
