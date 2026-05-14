@extends('web.layouts.app' , ['title' => $dish->name .' Dish Details'])
@section('content')
<!--title-bar start-->
	<section class="title-bar">
		<div class="container">
			<div class="row">
				<div class="col-md-6">
					<div class="left-title-text">
					<h3>{{ $dish->name }}</h3>
					</div>
				</div>
				<div class="col-md-6">
					<div class="right-title-text">
						<ul>
							<li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
							<li class="breadcrumb-item"><a href="meals.html">All Meals</a></li>
							<li class="breadcrumb-item active" aria-current="page">{{ $dish->name }} Details</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!--title-bar end-->
	<!--meal-detail-start-->
	<section class="all-partners">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 col-md-8">
					<div id="sync1" class="owl-carousel owl-theme">
						@if ($dish->images->count() > 0)
                            @foreach ($dish->images as $image)
                                <div class="item">
                                    <img src="{{$image->getImage()}}" alt="">
                                </div>
                            @endforeach
                        @else
                            <div class="item">
                                <img src="{{$dish->defaultImage()}}" alt="">
                            </div>
                        @endif
					</div>

					<div id="sync2" class="owl-carousel owl-theme">
						@if ($dish->images->count() > 0)
                            @foreach ($dish->images as $image)
                                <div class="item">
                                    <img src="{{$image->getImage()}}" alt="">
                                </div>
                            @endforeach
                        @else
                            <div class="item">
                                <img src="{{$dish->defaultImage()}}" alt="">
                            </div>
                        @endif
					</div>

					<div class="resto-meal-dt">
						<div class="resto-detail">
							<div class="resto-picy">
								<a href="restaurant_detail.html"><img src="{{ $dish->chef->getImage() }}" alt=""></a>
							</div>
							<div class="name-location">
								<a href="restaurant_detail.html"><h1>{{ $dish->chef->getFullName() }}</h1></a>
								<p><span><i class="fas fa-map-marker-alt"></i></span>Chef Location</p>
							</div>
						</div>
						<div class="right-side-btns">
							<div class="bagde-dt">
								<div class="partner-badge">
									Verified
								</div>
							</div>
							<div class="resto-review-stars">
								@php
									$review = getFoodRatingStats($dish->id);
								@endphp
								@for ($i = 0; $i < 5; $i++)
									@if ($i < $review["average"])
										<i class="fas fa-star" data-rating="1"></i>
									@else
										<i class="fas fa-star" data-rating="1" style="color: grey"></i>
									@endif
								@endfor
								<span>{{ $review["average"] }}/5</span>
							</div>
						</div>
					</div>
					<div class="published-like-comments">
						<div class="published-time">
							<span><i class="far fa-calendar-alt"></i> Member since {{ date('F Y' , strtotime($dish->chef->created_at)) }}</span>
						</div>
						<div class="like-comments">
							<ul>
								<li>
									<span class="views" data-toggle="tooltip" data-placement="top" title="Likes">
										<i class="fas fa-heart"></i>
										<ins>{{ $meta["likes_count"] }}</ins>
									</span>
								</li>
								<li>
									<span class="views" data-toggle="tooltip" data-placement="top" title="Comments">
										<i class="fas fa-comment-alt"></i>
										<ins>{{ $meta["comments_count"] }}</ins>
									</span>
								</li>
								<li>
									<span class="views" data-toggle="tooltip" data-placement="top" title="Views">
										<i class="fas fa-eye"></i>
										<ins>{{ $meta["views_count"] }}</ins>
									</span>
								</li>
								<li>
									<div class="btn-group social-share">
										<span class="dropdown-toggle-no-caret views" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="main" title="share">
											<i class="fas fa-share-alt"></i>
											<ins>Share</ins></span>
										<div class="dropdown-menu dropdown-menu-right">
											<a href="#"><i class="fab fa-facebook-f"></i>Facebook</a>
											<a  href="#"><i class="fab fa-twitter"></i>Twitter</a>
											<a  href="#"><i class="fab fa-google-plus-g"></i>Google+</a>
											<a  href="#"><i class="fab fa-instagram"></i>Instagram</a>
											<a  href="#"><i class="fab fa-pinterest-p"></i>Pinterest</a>
											<a  href="#"><i class="fab fa-linkedin-in"></i>LinkedIn</a>
										</div>
									</div>
								</li>
							</ul>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-4">
					<div class="right-side">
						<div class="new-heading t-bottom">
							<h1>{{ $dish->name }}</h1>
						</div>
						<div class="about-meal">
							<h4> Description</h4>
							<p>{{ str_limit($dish->description , 100) }}<span id="more"> {{ $dish->description }} </span></p>
							<a href="javascript:;" onclick="myFunction()" id="readBtn">See All</a>
						</div>
						<div class="price">
							<span>{{ format_money($dish->price )}}</span>
						</div>
						<div class="dt-detail">
							<ul>
								<li>
									<div class="delivery"><i class="fas fa-shopping-cart"></i>Delivery Fee : Free</div>
								</li>
								<li>
									<div class="time"><i class="far fa-clock"></i>Delivery Time : {{ getDeliveryTimes($dish->delivery_time) }}</div>
								</li>
							</ul>
                        </div>
                        @auth
                            @php
                                $item = cartHasItem($dish->id)
                            @endphp
                            <form action="{{ route('cart.update_quantity') }}" id="quantity_form_{{$dish->id}}" method="POST">@csrf

                                <div class="Qty">
                                    <h4> Qty</h4>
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

                            <div class="total-cost">
                                <div class="total-text">
                                    <h5>Total</h5>
                                </div>
                                <div class="total-price">
                                    <p class="dish_total_price_{{$dish->id}}" >{{ format_money($dish->price) }}</p>
                                </div>
                            </div>
                            <div class="order-now-check">
                                @include('web.fragments.cart_actions' , ['product' => $dish , 'item_quantity' => $item->quantity ?? 1])
                            </div>
                        @else
                            <div class="order-now-check">
                                <a href="{{ route('login') }}">
                                    <button class="on-btn btn-link">
                                        Login to proceed
                                    </button>
                                </a>
                            </div>
                        @endauth
					</div>

				</div>
            </div>
            <div class="row">
                <div class="col-md-8">
                    <div class="all-tabs">
						<ul class="nav nav-tabs" role="tablist">
						<li class ="nav-item" role="presentation">
							<a href="#comments" class="nav-link active" aria-controls="comments" role="tab" data-toggle="tab">{{ $meta["comments_count"] }} Comments</a>
						</li>
						<li class ="nav-item" role="presentation">
							<a href="#reviews" class="nav-link" aria-controls="reviews" role="tab" data-toggle="tab">{{ $meta["reviews_count"] }} Reviews</a>
						</li>
						</ul>
						<div class="tab-content">
							<div class="tab-pane active" role="tabpanel" id="comments">

								@auth
									<div class="comment-post">
										<div class="post-items">
											<div class="img-dp">
												<i class="fas fa-user"></i>
												{{-- <img src="{{ auth()->user()->getImage() }}" alt=""> --}}
											</div>
											<form action="{{ route('user.dish.comment.store') }}" id="commentform" method="POST"> @csrf
												<input type="hidden" name="food_id" value="{{ $dish->id }}" required>
												<input type="text" class="post-input" name="comment" placeholder="Write a comment" required>
												<input class="submit-btn btn-link" type="submit" value="Post Comment">
											</form>
										</div>
									</div>
								@endauth

								@if($comments->count() > 0)
									@foreach ($comments as $comment)
										<div class="main-comments">
											<div class="comment-1">
												<div class="user-detail-heading">
													<a href="#"><img src="{{ $comment->user->getImage() }}" alt=""></a>
													<h4>{{ $comment->user->getFullName() }}</h4>
												</div>
												<div class="reply-time">
													<p><i class="far fa-clock"></i>12 hours ago</p>
												</div>
												<div class="comment-description">
													<p>
														{!! $comment->comment !!}
													</p>
												</div>
											</div>
										</div>
									@endforeach

									<div class="main-pagination ">
                                        <nav aria-label="Page navigation example">
                                            <ul class="pagination">
                                                <li class="page-item">
                                                <a class="page-link" href="#" aria-label="Previous">
                                                    <i class="fas fa-chevron-left"></i>
                                                </a>
                                                </li>
                                                <li class="page-item"><a class="page-link active" href="#">1</a></li>
                                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                                <li class="page-item">
                                                <a class="page-link" href="#" aria-label="Next">
                                                    <i class="fas fa-chevron-right"></i>
                                                </a>
                                                </li>
                                            </ul>
                                        </nav>
								    </div>
								<br>
								<br>
								@else
									<div class="main-comments text-center p-4 mb-4">Be the first to comment...</div>
                                @endif
                                <br>
                                <br>


							</div>

							<div class="tab-pane" role="tabpanel" id="reviews">
								@auth
									<div class="comment-post">
										<div class="post-items">
											<a href="my_dashboard.html">
											<div class="img-dp">
												<i class="fas fa-user"></i>
											</div>
											</a>
											<div class="select-rating">
												<h4>Your Rating :</h4>
												<ul class="rating-stars yellow rate_dish">
													@for ($i = 1; $i <= 5; $i++)
														@if($i <= (!empty($my_review) ? $my_review->rating : 0) )
															<i class="fas fa-star" data-rating="{{ $i }}"></i>
														@else
														<i class="far fa-star" data-rating="{{ $i }}"></i>
														@endif
													@endfor
												</ul>
											</div>
											<form action="{{ route('user.dish.review.store') }}" id="reviewform" method="POST"> @csrf
												<input type="hidden" name="food_id" value="{{ $dish->id }}" required>
												<input type="hidden" name="rating" id="dish_review_input" value="{{ !empty($my_review) ? $my_review->rating : '' }}" required>
												<input type="text" class="rating-input" name="comment" value="{{ !empty($my_review) ? $my_review->comment : '' }}" placeholder="Please describe the reason for your rating to help the chef" required>
												<input class="rating-btn btn-link" type="submit" value="Save Review">
											</form>
										</div>
									</div>
								@endauth

								@if($reviews->count() > 0)
									@foreach ($reviews as $review)
										<div class="main-comments">
											<div class="rating-1">
												<div class="user-detail-heading">
													<a href="#"><img src="{{ $review->user->getImage() }}" alt=""></a>
													<h4>{{ $review->user->getFullName() }}</h4><br>
													<div class="rate-star">
														@for ($i = 0; $i < 5; $i++)
															@if ($i < $review->rating )
																<i class="fas fa-star"></i>
															@else
																<i class="far fa-star"></i>
															@endif
														@endfor
														<span>{{ $review->rating }}.0</span>
													</div>
												</div>
												<div class="reply-time">
													<p><i class="far fa-clock"></i>12 hours ago</p>
												</div>
												<div class="comment-description">
													<p>
														{!! $review->comment !!}
													</p>
												</div>
											</div>
										</div>
									@endforeach
								@else
									<div class="main-comments text-center p-4 mb-4">Lets know what you think...</div>
								@endif
							</div>
						</div>
					</div>
                </div>
            </div>
		</div>
	</section>
	<!--meal-deail end-->
@endsection
