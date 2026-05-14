<tr class="cartItem_{{ $dish->id }}">
    <td>
        <div class="checkout-thumb">
            <a href="{{ $dish->getDishDetailsRoute() }}">
                <img src="{{ $dish->defaultImage() }}" class="img-responsive obj-fit" alt="thumb" title="{{$dish->name}}">
            </a>
        </div>
        <div class="name">
            <a href="{{ $dish->getDishDetailsRoute() }}"><h4>{{$dish->name}}</h4></a>
            <a href="{{ $dish->chef->getResturantRoute() }}"><p>{{ str_limit($dish->chef->getFullName() ,10) }}</p></a>
            <div class="star">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="far fa-star"></i>
                <span>4.5</span>
            </div>
        </div>
    </td>
    <td class="td-content">
        <div class="input-group">
            <form action="{{ route('cart.update_quantity') }}" id="quantity_form_{{$dish->id}}" method="POST">@csrf

                <div class="Qty">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <button type="button" class="minus-btn btn-sm quantity_minus_btn" data-target=".product_cart_item_quantity_{{$dish->id}}" ><i class="fas fa-minus-square"></i></button>
                        </div>
                        <input  type="number"
                                name="quantity"
                                id="qty_input_{{$dish->id}}"
                                cart_item_id="{{ !empty($item) ? $item->id : ''}}"
                                item_id="{{$dish->id}}"
                                data-target=".quantity_input_{{$dish->id}}"
                                product-target=".dish_total_price_{{$dish->id}}"
                                class="product_qty_control qty-control product_cart_item_quantity_{{$dish->id}}"
                                value="{{ !empty($item) ? $item->quantity : '1'}}"
                                min="1"
                                required>
                        <div class="input-group-prepend">
                            <button type="button" class="add-btn btn-sm quantity_plus_btn"  data-target=".product_cart_item_quantity_{{$dish->id}}" ><i class="fas fa-plus-square"></i></button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </td>
    <td class="td-content">{{ $dish->getFormattedPrice() }}</td>
    <td>
        <form action="{{ route('cart.process') }}" method="post" item_id="{{$dish->id}}" class="cart_ajax_form hideItem"> @csrf
            <input type="hidden" name="product_id" value="{{$dish->id}}">
            <input type="hidden" name="quantity" class="quantity_input_{{$dish->id}}" value="{{ $item->quantity ?? 1}}">
            <button type="submit" class="product_enroll_btn btn cart_btn_{{$dish->id}} btn-link" title="Remove from cart">
                <span class="spinner-border text-light spinner cart_btn_spinner_{{$dish->id}} d-none"></span>
                <span class="cart_btn_text_{{$dish->id}}">X</span>
            </button>
        </form>
    </td>
</tr>
