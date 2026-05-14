@extends('web.layouts.app' , ['title' => 'Our Dishes'])
@section('content')
	<!--title-bar start-->
	<section class="title-bar">
		<div class="container">
			<div class="row">
				<div class="col-md-6">
					<div class="left-title-text">
					<h3>Dishes</h3>
					</div>
				</div>
				<div class="col-md-6">
					<div class="right-title-text">
						<ul>
							<li class="breadcrumb-item"><a href="{{ route('homepage') }}">Home</a></li>
							<li class="breadcrumb-item active" aria-current="page">Dishes</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!--title-bar end-->
	<!--meals start-->
	<section class="all-partners">
		<div class="container">
				<div class="row">
					<div class="col-lg-3 col-md-4">
						<form action="{{ route("dish.index") }}" method="get">
							<div class="filters partner-bottom">
								<div class="filter-heading">
									<h3>Filters</h3>
								</div>
								<div class="accordion" id="accordionone">
									<div class="location">
									<button class="filter-dropdown" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">Location</button>
										<div id="collapseOne" class="collapse show" data-parent="#accordionone">
											<div class="search-area">
												<input class="search-area-input" name="searchKeyword" type="text" placeholder="Search keyword" value="{{ $searchKeyword ?? "" }}">
												<div class="icon-btn">
													<div class="cross-area-icon">
														<i class="fas fa-search"></i>
													</div>
												</div>
											</div>
											<div class="filter-checkbox">
												<p>
												  <input type="checkbox" id="filter_regions" value="All" {{ isset($locationIds['all']) ? "checked" : "" }}  name="filter_regions[all]">
												  <label for="filter_regions">All</label>
												</p>
												@foreach ($locations as $location)
													<p>
														<input type="checkbox" id="filter_regions{{ $location->id }}" value="{{ $location->id }}" {{ in_array($location->id , $locationIds) ? "checked" : "" }} name="filter_regions[{{ $location->id }}]">
														<label for="filter_regions{{ $location->id }}">{{ $location->name }}</label>
													</p> 
												@endforeach
											</div>
										</div>
									</div>
								</div>
								<div class="accordion" id="accordiontwo">
									<div class="location">
										<button class="filter-dropdown" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">Categories</button>
										<div id="collapseTwo" class="collapse" data-parent="#accordiontwo">
											<div class="filter-checkbox">
												<p>
												  <input type="checkbox" id="filter_categories" value="All" {{ isset($categoryIds['all']) ? "checked" : "" }}  name="filter_categories[all]">
												  <label for="filter_categories">All</label>
												</p>
												@foreach ($categories as $category)
													<p>
														<input type="checkbox" id="filter_categories{{ $category->id }}" value="{{ $category->id }}" {{ in_array($category->id , $categoryIds) ? "checked" : "" }} name="filter_categories[{{ $category->id }}]">
														<label for="filter_categories{{ $category->id }}">{{ $category->name }}</label>
													</p> 
												@endforeach
											</div>
										</div>
									</div>
								</div>
								<div class="accordion d-none" id="accordionfive">
									<div class="location">
										<button class="filter-dropdown" type="button" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">Price</button>
										<div id="collapseFive" class="collapse" data-parent="#accordionfive">
											<div class="filter-checkbox">

												<p>
												  <input type="checkbox" id="c39" name="cb">
												  <label for="c39">10% off</label>
												</p>
												
											</div>
										</div>
									</div>
								</div>
								<div class="accordion " id="accordionsix">
									<div class="location">
										<button class="filter-dropdown" type="button" data-toggle="collapse" data-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">Rating</button>
										<div id="collapseSix" class="collapse"  data-parent="#accordionsix">
											<div class="filter-checkbox">
												<p>
												  <input type="checkbox" id="c47" name="cb">
												  <label for="c47" class="rating-color"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></label>
												</p>
												<p>
												  <input type="checkbox" id="c48" name="cb">
												  <label for="c48" class="rating-color"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></label>
												</p>
												<p>
												  <input type="checkbox" id="c49" name="cb">
												  <label for="c49" class="rating-color"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></label>
												</p>
												<p>
												  <input type="checkbox" id="c50" name="cb">
												  <label for="c50" class="rating-color"><i class="fas fa-star"></i><i class="fas fa-star"></i></label>
												</p>
												<p>
												  <input type="checkbox" id="c51" name="cb">
												  <label for="c51" class="rating-color"><i class="fas fa-star"></i></label>
												</p>
											</div>
										</div>
									</div>
								</div>
								<button class="search-btn btn-link" type="submit">Find Food</button>
							</div>
						</form>
					</div>
					<div class="col-lg-9 col-md-8">
						<div class="col-lg-12 col-md-12 m-left m-right">
							<div class="all-meals-show">
								<div class="new-heading">
									<h1> All Meals </h1>
									<div class="loc-title">
										Meals In Your Area
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							@foreach ($dishes as $dish)
								<div class="col-md-4">
									@include('web.fragments.dish_item' , ['dish' => $dish])
								</div>
							@endforeach
						</div>
						<div class="row">
							<div class="col-lg-12 col-md-12 ">
								<div class="main-p-pagination m-top">
									<nav aria-label="Page navigation example">
										<ul class="pagination">
										{!! $dishes->links() !!}
										</ul>
									</nav>
								</div>
							</div>
						</div>
					</div>
	
				</div>
		</div>
	</section>
	<!--meals end-->
@endsection
