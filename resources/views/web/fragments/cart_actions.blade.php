
@if (auth('web')->check())
@php
    $item = $item ?? cartHasItem($product->id);
    $useIcons = $useIcons ?? false;
@endphp
    @if(!empty($item))
        <form action="{{ route('cart.process') }}" method="post" item_id="{{$product->id}}" class="cart_ajax_form" id="cart_action_form_{{$product->id}}"> @csrf
            <input type="hidden" name="product_id" value="{{$product->id}}">
            <input type="hidden" name="quantity" class="quantity_input_{{$product->id}}" value="{{$item_quantity ?? 1}}">
            <button type="submit" class="product_enroll_btn btn cart_btn_{{$product->id}} {{ $useIcons == false ? 'on-btn btn-link' : '' }}" title="Remove from cart">
                <span class="spinner-border text-light spinner cart_btn_spinner_{{$product->id}} d-none"></span>
                <span class="cart_btn_text_{{$product->id}} {{ $useIcons == true ? 'useIcons' : '' }}">
                    @if ($useIcons == true)
                        <i class="fas fa-shopping-cart cart_added"></i>
                    @else
                        Remove from cart
                    @endif
                </span>
            </button>
        </form>
    @else
        <form action="{{ route('cart.process') }}" method="post" item_id="{{$product->id}}" class="cart_ajax_form" id="cart_action_form_{{$product->id}}"> @csrf
            <input type="hidden" name="product_id" value="{{$product->id}}">
            <input type="hidden" name="quantity" class="quantity_input_{{$product->id}}" value="{{$item_quantity ?? 1}}">
            <button type="submit" class="product_enroll_btn btn cart_btn_{{$product->id}} {{ $useIcons == false ? 'on-btn btn-link' : '' }}" title="Add To Cart">
                <span class="spinner-border text-light spinner cart_btn_spinner_{{$product->id}} d-none"></span>
                <span class="cart_btn_text_{{$product->id}} {{ $useIcons == true ? 'useIcons' : '' }}">
                    @if ($useIcons == true)
                        <i class="fas fa-shopping-cart"></i>
                    @else
                        Add to cart
                    @endif
            </button>
        </form>
    @endif
@endif


