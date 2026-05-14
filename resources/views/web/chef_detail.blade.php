@extends('web.layouts.app' , ['title' => 'Chef details'])
@section('content')
	@include('web.fragments.title_breadcrumb_area' ,[ 'title' => $chef->getDisplayName().'`s Detail' , 'seccondTitle' => 'Chefs' , 'thirdTitle' => 'Chef Detail' ])

	<!--partner-restaurant start-->
	<section class="all-partners">
		<div class="container">
			<div class="row">
				<div class="col-lg-9 col-md-12">
					<div id="sync1" class="owl-carousel owl-theme">
						<div class="item">
							<img src="{{ $web_source }}/images/restaurant-detail/img-1.jpg" alt="">
						</div>
					</div>

					<div class="profile-toolbar padding-b padding-t">
						<div class="user-details">
							<div class="user-picy">
								<a href="user_profile_view.html"><img src="{{ $web_source }}/images/recipe-details/user-dp.png" alt=""></a>
							</div>
							<div class="name-location">
								<a href="user_profile_view.html"><h4>{{ $user->getFullName() }}</h4></a>
								<p>Owner</p>
							</div>
						</div>
						<div class="right-side-btns">
							<div class="online-offline-2">
								<p><span class="span-1 active"><i class="fas fa-circle"></i></span>Online</p>
							</div>
							{{-- <a href="#" class="right-btn-c btn-link" title="Call Us"><i class="fas fa-phone"></i>Call Us</a>
							<a href="#" class="right-btn-c btn-link" title="Order Now">Order Now</a> --}}
						</div>
					</div>
					<div class="resto-dt">
						<div class="resto-detail">
							<div class="resto-picy">
								<a href="restaurant_detail.html"><img src="{{ $web_source }}/images/restaurant-detail/logo-10.jpg" alt=""></a>
							</div>
							<div class="name-location">
								<a href="restaurant_detail.html"><h1>{{ $chef->getDisplayName() }}</h1></a>
								<p><span><i class="fas fa-map-marker-alt"></i></span>{{ $chef->getFullAddress() }}</p>
							</div>
						</div>
						<div class="right-side-btns">
							<div class="bagde-dt">
								<div class="partner-badge">
									Verified
								</div>
							</div>
							@for ($i = 0; $i < 5; $i++)
								@if ($i < $chef->rating_stars)
									<i class="fas fa-star"></i>
								@else
									<i class="fas fa-star" style="color: grey"></i>
								@endif
							@endfor
							<span>{{ number_format($chef->rating_stars, 1) }}</span>
						</div>
					</div>
					<div class="published-like-comments">
						<div class="published-time">
							<span><i class="far fa-calendar-alt"></i> Member since {{ date("F Y" , strtotime($chef->created_at)) }}</span>
						</div>
						<div class="like-comments">
							<ul>
								<li>
									<span class="views" data-toggle="tooltip" data-placement="top" title="Bookmark">
										<i class="far fa-bookmark"></i>
										<ins>Bookmark</ins>
									</span>
								</li>
								<li>
									<span class="views" data-toggle="tooltip" data-placement="top" title="Add Reviews">
										<i class="fas fa-pencil-alt"></i>
										<ins>Add Reviews</ins>
									</span>
								</li>
								<li>
									<div class="btn-group social-share">
										<span class="dropdown-toggle-no-caret views" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="main" title="">
											<i class="fas fa-share-alt"></i>
											<ins>Share</ins></span>
										<div class="dropdown-menu dropdown-menu-right">
											<a href="#"><i class="fab fa-facebook-f"></i>Facebook</a>
											<a href="#"><i class="fab fa-twitter"></i>Twitter</a>
											<a href="#"><i class="fab fa-google-plus-g"></i>Google+</a>
											<a href="#"><i class="fab fa-instagram"></i>Instagram</a>
											<a href="#"><i class="fab fa-pinterest-p"></i>Pinterest</a>
											<a href="#"><i class="fab fa-linkedin-in"></i>LinkedIn</a>
										</div>
									</div>
								</li>
							</ul>
						</div>
					</div>
					<div class="all-tabs">
						<ul class="nav nav-tabs">
							<li class="nav-item">
								<a href="#overview" class="nav-link active" data-toggle="tab">Overview</a>
							</li>
							<li class="nav-item">
								<a href="#order-online" class="nav-link" data-toggle="tab">Menu</a>
							</li>
							<li class="nav-item">
								<a href="#reviews" class="nav-link" data-toggle="tab">Reviews</a>
							</li>
						</ul>
						<div class="tab-content">
							<div class="tab-pane active" id="overview">
								<div class="restaurants-detail-bg">
									<h4>About {{ $chef->getType() }}</h4>
									<div class="overview-details">
										<div class="container">
											<div class="row">
												<div class="col-md-6">
													<div class="flex-dt">
														<ul class="view-dt">
															<li>Name</li>
															<li>Owner</li>
															<li>Cuisines</li>
														</ul>
														<ul class="view-dt">
															<li>:</li>
															<li>:</li>
															<li>:</li>
														</ul>
														<ul class="view-dt-1">
															<li>{{ $chef->getDisplayName() }}</li>
															<li>{{ $user->getFullName() }}</li>
															<li>{{ $chef->getCuisines() }}</li>
														</ul>
													</div>
												</div>
												<div class="col-md-6">
													<div class="flex-dt">
														<ul class="view-dt">
															<li>Opening Hours</li>
															<li>Status</li>
															<li>Address</li>
														</ul>
														<ul class="view-dt">
															<li>:</li>
															<li>:</li>
															<li>:</li>
														</ul>
														<ul class="view-dt-1">
															<li>{{ $chef->getAvailableTimes() }}</li>
															<li>{{ $chef->getOnlineStatus() }}</li>
															<li>{{ $chef->getFullAddress() }}</li>
														</ul>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="restaurants-detail-bg">
									<h4>Description</h4>
									<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras vehicula ut nisl id aliquam. Phasellus vestibulum ante eget aliquet sodales. Aliquam erat enim, venenatis eget fringilla ac, euismod ac sapien. Sed tincidunt diam eget orci finibus blandit. Sed eget interdum quam. Proin arcu dolor, eleifend ut commodo sed, accumsan et ipsum. Mauris laoreet bibendum dolor, at vestibulum neque facilisis sed. Donec a eros quam. Cras lobortis, nunc a dignissim maximus, leo nunc imperdiet tellus, sed viverra felis elit ac arcu. Sed et sapien venenatis leo ullamcorper finibus eu id lectus. Aliquam tristique pulvinar vehicula.</p>
								</div>
								<div class="ads-offer">
									<div class="container">
										<div class="row">
											<div class="col-md-12">
												<div class="ads-offer-1" style="background-image: url({{ $web_source }}/images/restaurant-detail/offer-bnnr-1.jpg)"></div>
												<div class="offer-bnnr-items">
													<h1>10% off </h1>
													<p>on all orders get the code : 156CD85</p>
												</div>
												<div class="offer-order">
													<a href="#" class="offer-btn-1 btn-link" title="Order Now">Order Now </a>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="tab-pane" id="order-online">
								<div class="restaurants-order-bg m-bottom">
									<h4>Restaurant Order Online Meals</h4>
									<div class="order-tabs">
										<ul class="nav nav-tabs">
											<li>
												<a href="#breakfast" data-toggle="tab" class="active">
													<div class="meal-tab-icons">
														<img src="images/homepage/quick-searches/meal-1.svg" class="img-responsive" alt="">
														<p> Breakfast </p>
													</div>
												</a>
											</li>
											<li>
												<a href="#lunch" data-toggle="tab">
													<div class="meal-tab-icons">
														<img src="images/homepage/quick-searches/meal-2.svg" class="img-responsive" alt="">
														<p> Launch </p>
													</div>
												</a>
											</li>
											<li class="">
												<a href="#dinner" data-toggle="tab">
													<div class="meal-tab-icons">
														<img src="images/homepage/quick-searches/meal-3.svg" class="img-responsive" alt="">
														<p> Dinner </p>
													</div>
												</a>
											</li>
											<li>
												<a href="#cafes" data-toggle="tab">
													<div class="meal-tab-icons">
														<img src="images/homepage/quick-searches/meal-4.svg" class="img-responsive" alt="">
														<p> Cafe's </p>
													</div>
												</a>
											</li>
											<li>
												<a href="#delivery" data-toggle="tab">
													<div class="meal-tab-icons">
														<img src="images/homepage/quick-searches/meal-5.svg" class="img-responsive" alt="">
														<p> Delivery </p>
													</div>
												</a>
											</li>
										</ul>
									</div>
									<div class="tab-content">
										<div class="tab-pane active" id="breakfast">
											<div class="all-meals-tab">
												<h6>Breakfast Meals</h6>
												<div class="all-meal-dt">
													<div class="row">
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-1.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Double Tikki Burgur</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-2.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Chicken Stir-Fry</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-3.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Chinese Egg Noodles</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-4.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Tandoori Kabaab</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-5.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Italian Pasta Full Plate</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-6.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Chicken Masala Full Plate</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-7.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Large Size Cheese Pizza</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-8.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Cheese Burgur with French</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="spinner n-bottom">
															<div class="d-flex justify-content-center">
																<a href="#"><div class="spinner-border" role="status">
																	<span class="sr-only">Loading...</span>
																</div></a>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="tab-pane" id="lunch">
											<div class="all-meals-tab">
												<h6>Lunch Meals</h6>
												<div class="all-meal-dt">
													<div class="row">
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-1.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Double Tikki Burgur</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-2.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Chicken Stir-Fry</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-3.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Chinese Egg Noodles</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-4.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Tandoori Kabaab</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-5.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Italian Pasta Full Plate</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-6.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Chicken Masala Full Plate</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-7.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Large Size Cheese Pizza</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-8.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Cheese Burgur with French</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="spinner n-bottom">
															<div class="d-flex justify-content-center">
																<a href="#"><div class="spinner-border" role="status">
																	<span class="sr-only">Loading...</span>
																</div></a>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="tab-pane" id="dinner">
											<div class="all-meals-tab">
												<h6>Dinner  Meals</h6>
												<div class="all-meal-dt">
													<div class="row">
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-1.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Double Tikki Burgur</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-2.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Chicken Stir-Fry</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-3.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Chinese Egg Noodles</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-4.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Tandoori Kabaab</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-5.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Italian Pasta Full Plate</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-6.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Chicken Masala Full Plate</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-7.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Large Size Cheese Pizza</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-8.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Cheese Burgur with French</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="spinner n-bottom">
															<div class="d-flex justify-content-center">
																<a href="#"><div class="spinner-border" role="status">
																	<span class="sr-only">Loading...</span>
																</div></a>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="tab-pane" id="cafes">
											<div class="all-meals-tab">
												<h6>Cafe's Meals</h6>
												<div class="all-meal-dt">
													<div class="row">
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-1.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Double Tikki Burgur</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-2.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Chicken Stir-Fry</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-3.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Chinese Egg Noodles</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-4.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Tandoori Kabaab</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-5.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Italian Pasta Full Plate</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-6.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Chicken Masala Full Plate</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-7.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Large Size Cheese Pizza</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-8.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Cheese Burgur with French</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="spinner n-bottom">
															<div class="d-flex justify-content-center">
																<a href="#"><div class="spinner-border" role="status">
																	<span class="sr-only">Loading...</span>
																</div></a>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="tab-pane " id="delivery">
											<div class="all-meals-tab">
												<h6>Delivery Meals</h6>
												<div class="all-meal-dt">
													<div class="row">
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-1.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Double Tikki Burgur</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-2.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Chicken Stir-Fry</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-3.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Chinese Egg Noodles</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-4.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Tandoori Kabaab</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-5.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Italian Pasta Full Plate</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-6.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Chicken Masala Full Plate</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-right">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-7.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Large Size Cheese Pizza</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="col-md-6 pm-left">
															<div class="meals-dt">
																<div class="meal-list">
																	<ul class="list-unstyled">
																		<li>
																			<img src="{{ $web_source }}/images/restaurant-detail/meal-8.jpg" class="img-responsive" alt="image" title="image">
																			<div class="caption-meal">
																				<a href="meal-detail.html"><h4>Cheese Burgur with French</h4></a>
																				<div class="star">
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="fas fa-star"></i>
																					<i class="far fa-star"></i>
																					<span>4.5</span>
																				</div>
																				<p>$5.00</p>
																			</div>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
														<div class="spinner n-bottom">
															<div class="d-flex justify-content-center">
																<a href="#"><div class="spinner-border" role="status">
																	<span class="sr-only">Loading...</span>
																</div></a>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="tab-pane" id="reviews">
								<div class="comment-post">
									<div class="post-items">
										<a href="my_dashboard.html">
										<div class="img-dp">
											<i class="fas fa-user"></i>
										</div>
										</a>
										<div class="select-rating">
											<h4>Your Rating :</h4>
											<ul class="rating-stars">
												<li><i class="fas fa-star"></i></li>
												<li><i class="fas fa-star"></i></li>
												<li><i class="fas fa-star"></i></li>
												<li><i class="fas fa-star"></i></li>
												<li><i class="fas fa-star"></i></li>
											</ul>
										</div>
										<form>
											<textarea class="description-area" name="post" placeholder="Please describe the reason for your rating to help the restaurant (150 words)"></textarea>
											<input type="text" class="rating-input" name="search" placeholder="@ Tags with friends">
										</form>
										<div class="add-image">
											<input type="file" id="file">
											<label for="file"><i class="far fa-image"></i> Add Photo</label>
										</div>
										<div class="images">
											<div class="select-images">
												<ul >
													<li class="image-select">
														<img src="{{ $web_source }}/images/restaurant-detail/add-1.jpg" alt="">
														<div class="close-icon">
															<i class="fas fa-window-close"></i>
														</div>
													</li>
													<li class="image-select">
														<img src="{{ $web_source }}/images/restaurant-detail/add-2.jpg" alt="">
														<div class="close-icon">
															<i class="fas fa-window-close"></i>
														</div>
													</li>
													<li class="image-select">
														<img src="{{ $web_source }}/images/restaurant-detail/add-3.jpg" alt="">
														<div class="close-icon">
															<i class="fas fa-window-close"></i>
														</div>
													</li>
												</ul>

											</div>
										</div>
										<div class="publish">
											<form>
												<input class="rating-btn btn-link" type="submit" value="Publish Review">
											</form>
										</div>
									</div>
								</div>
								<div class="main-comments">
									<div class="rating-1">
										<div class="user-detail-heading">
											<a href="user_profile_view.html"><img src="{{ $web_source }}/images/recipe-details/comment-5.png" alt=""></a>
											<h4> Joy Cutler</h4><br>
											<div class="rate-star">
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="far fa-star"></i>
												<span>4.5</span>
											</div>
										</div>
										<div class="reply-time">
											<p><i class="far fa-clock"></i>12 hours ago</p>
										</div>
										<div class="comment-description">
											<p>Morbi hendrerit ipsum vel feugiat maximus. Duis posuere justo neque, sit amet efficitur quam aliquam non. Integer gravida ex quis lacinia consectetur.</p>
										</div>

									</div>
									<div class="review-tags">
										<p><ins>Tags :</ins><a href="#">Johnson,</a> <a href="#"> Jasica,</a><a href="#"> Joy William,</a> <a href="#"> Johnson,</a><a href="#"> Jass Singh,</a>&nbsp; <span> and</span>&nbsp; <a href="#">8 others</a></p>
									</div>
									<div class="post-images">
										<div class="select-images">
											<ul>
												<li class="image-select">
													<img src="{{ $web_source }}/images/restaurant-detail/add-1.jpg" alt="">
												</li>
												<li class="image-select">
													<img src="{{ $web_source }}/images/restaurant-detail/add-2.jpg" alt="">
												</li>
												<li class="image-select">
													<img src="{{ $web_source }}/images/restaurant-detail/add-3.jpg" alt="">
												</li>
											</ul>
										</div>
									</div>
									<div class="like-comment-dt">
										<ul>
											<li>
												<span class="views" data-toggle="tooltip" data-placement="top" title="Likes">
													<i class="fas fa-heart"></i>
													<ins>Like 562</ins>
												</span>
											</li>
											<li>
												<span class="views" data-toggle="tooltip" data-placement="top" title="Comments">
													<i class="fas fa-comment-alt"></i>
													<ins>Comments 01</ins>
												</span>
											</li>
										</ul>
									</div>
									<div class="reply-review-1">
										<div class="user-detail-heading">
											<a href="user_profile_view.html"><img src="{{ $web_source }}/images/recipe-details/reply-1.png" alt=""></a>
											<h4>Rock Smith</h4>
										</div>
										<div class="reply-time">
											<p><i class="far fa-clock"></i>2 hours ago</p>
										</div>
										<div class="comment-description">
											<p> Thank you</p>
										</div>
										<div class="like-report">
										<ul>
											<li>
												<span class="views" data-toggle="tooltip" data-placement="top" title="Likes">
													<i class="fas fa-heart"></i>
													<ins>Like 1</ins>
												</span>
											</li>
											<li>
												<span class="views" data-toggle="tooltip" data-placement="top" title="Comments">
													<ins>Report</ins>
												</span>
											</li>
										</ul>
									</div>
									</div>
									<div class="reply-comment">
										<div class="post-items">
											<div class="reply-dp">
												<a href="my_dashboard.html"><img src="{{ $web_source }}/images/recipe-details/reply-1.png" alt=""></a>
											</div>
											<form>
												<input type="text" class="comment-input" name="post" placeholder="Write a comment - @tag friends">
												<input class="reply-btn btn-link" type="submit" value="Post Comment">
											</form>
										</div>
									</div>
								</div>
								<div class="main-comments">
									<div class="rating-1">
										<div class="user-detail-heading">
											<a href="user_profile_view.html"><img src="{{ $web_source }}/images/recipe-details/comment-4.png" alt=""></a>
											<h4> Rock Smith</h4><br>
											<div class="rate-star">
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="far fa-star"></i>
												<span>4.5</span>
											</div>
										</div>
										<div class="reply-time">
											<p><i class="far fa-clock"></i>13 hours ago</p>
										</div>
										<div class="comment-description">
											<p>Duis posuere justo neque, sit amet efficitur quam aliquam non. Integer gravida ex quis lacinia consectetur.</p>
										</div>

									</div>
									<div class="review-tags">
										<p><ins>Tags :</ins><a href="#">Johnson,</a> <a href="#"> Jasica,</a><a href="#"> Joy William,</a> <a href="#"> Johnson,</a><a href="#"> Jass Singh,</a>&nbsp; <span> and</span>&nbsp; <a href="#">8 others</a></p>
									</div>
									<div class="like-comment-dt">
										<ul>
											<li>
												<span class="views" data-toggle="tooltip" data-placement="top" title="Likes">
													<i class="fas fa-heart"></i>
													<ins>Like 562</ins>
												</span>
											</li>
											<li>
												<span class="views" data-toggle="tooltip" data-placement="top" title="Comments">
													<i class="fas fa-comment-alt"></i>
													<ins>Comments 0</ins>
												</span>
											</li>
										</ul>
									</div>

									<div class="reply-comment">
										<div class="post-items">
											<div class="reply-dp">
												<a href="my_dashboard.html"><img src="{{ $web_source }}/images/recipe-details/reply-1.png" alt=""></a>
											</div>
											<form>
												<input type="text" class="comment-input" name="post" placeholder="Write a comment - @tag friends">
												<input class="reply-btn btn-link" type="submit" value="Post Comment">
											</form>
										</div>
									</div>
								</div>
								<div class="spinner m-bottom">
									<div class="d-flex justify-content-center">
										<a href="#"><div class="spinner-border" role="status">
											<span class="sr-only">Loading...</span>
										</div></a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-3 col-md-4">
					@include("web.fragments.popular_resturants" , ["popular_chefs" => $popular_chefs ])
				</div>
			</div>
		</div>
	</section>

	<!--partner-restaurant end-->
@endsection
