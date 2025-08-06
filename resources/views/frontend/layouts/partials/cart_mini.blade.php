<li class="dropdown cart_dropdown">
    <a class="nav-link cart_trigger" href="#" data-bs-toggle="dropdown">
        <i class="linearicons-cart"></i>
        <span class="cart_count">{{ cart_count() }}</span>
    </a>
    <div class="cart_box dropdown-menu dropdown-menu-right"> 
        <ul class="cart_list">

            @forelse($cart as $key => $value)
            <li>
                <a href="#" class="item_remove remove-mini-cart-item" data-id="{{ $key }}"><i class="ion-close"></i></a>
                <a href="#"><img src="{{ asset($value['options']['image']) }}">{{ $value['name'] }}</a>
                <span class="cart_quantity"> {{ $value['quantity'] }} x <span class="cart_amount"> <span class="price_symbole">$</span></span>{{ $value['quantity'] * $value['price'] }}</span>
            </li>
            @empty
                <h3>Cart is empty!!</h3>
                <h4><a href="{{ route('index') }}">Back To Shop!!</a></h4>
            @endforelse

            {{-- <li>
                <a href="#" class="item_remove"><i class="ion-close"></i></a>
                <a href="#"><img src="{{ asset('frontend') }}/assets/images/cart_thamb1.jpg" alt="cart_thumb1">Variable product 001</a>
                <span class="cart_quantity"> 1 x <span class="cart_amount"> <span class="price_symbole">$</span></span>78.00</span>
            </li>
            <li>
                <a href="#" class="item_remove"><i class="ion-close"></i></a>
                <a href="#"><img src="{{ asset('frontend') }}/assets/images/cart_thamb2.jpg" alt="cart_thumb2">Ornare sed consequat</a>
                <span class="cart_quantity"> 1 x <span class="cart_amount"> <span class="price_symbole">$</span></span>81.00</span>
            </li> --}}
        </ul>
        <div class="cart_footer">
            <p class="cart_total mini_cart_subtotal"><strong>Subtotal:</strong> <span class="cart_price"> <span class="price_symbole">$</span></span>{{ cart_total() }}</p>
            <p class="cart_buttons"><a href="{{ route('cart') }}" class="btn btn-fill-line view-cart">View Cart</a><a href="#" class="btn btn-fill-out checkout">Checkout</a></p>
        </div>
    </div>
</li>