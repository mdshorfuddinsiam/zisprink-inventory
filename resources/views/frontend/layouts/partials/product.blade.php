@forelse($data as $row)
<div class="item">
    <div class="product_wrap">
        <div class="product_img">
            <a href="shop-product-detail.html">
                <img src="{{ asset($row->image) }}" alt="el_img2">
                <img class="product_hover_img" src="{{ asset('frontend') }}/assets/images/el_hover_img2.jpg" alt="el_hover_img2">
            </a>
            <div class="product_action_box">
                <ul class="list_none pr_action_btn">

                    <li class="add-to-cart">
                        <a href="javascript:void(0)" class="btn-add-to-cart" data-id="{{ $row->id }}"><i class="icon-basket-loaded"></i> Add To Cart</a>
                    </li>

                    <li><a href="shop-compare.html" class="popup-ajax"><i class="icon-shuffle"></i></a></li>
                    <li><a href="shop-quick-view.html" class="popup-ajax"><i class="icon-magnifier-add"></i></a></li>
                    <li><a href="#"><i class="icon-heart"></i></a></li>
                </ul>
            </div>
        </div>
        <div class="product_info">
            <h6 class="product_title"><a href="shop-product-detail.html">{{ $row->name }}</a></h6>
            <div class="product_price">
                <span class="price">${{ $row->price }}</span>
                @if ($row->old_price)
                    @php
                        $discount = (($row->old_price - $row->price) / $row->old_price) * 100;
                        $discount = round($discount); // optional: round to nearest integer
                    @endphp
                    <del>${{ $row->old_price }}</del>
                    <div class="on_sale">
                        {{-- <span>{{ (($row->old_price - $row->price) / $row->old_price) * 100 }}% Off</span> --}}
                        <span>{{ $discount }}% Off</span>
                    </div>
                @else
                    <span class="badge bg-secondary">No Offer</span>
                @endif
            </div>
            <div class="rating_wrap">
                <div class="rating">
                    <div class="product_rate" style="width:68%"></div>
                </div>
                <span class="rating_num">(15)</span>
            </div>
            <div class="pr_desc">
                <p>{{ $row->short_description }}</p>
            </div>
        </div>
    </div>
</div>
@empty
@endforelse