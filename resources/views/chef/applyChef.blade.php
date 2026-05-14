@extends('web.layouts.app' , ['title' => 'Become A Chef'])
@section('content')

	@include('web.fragments.title_breadcrumb_area' ,[ 'title' => 'Become A Chef' , 'seccondTitle' => 'Become A Chef' ])
	<!--add-restaurant start-->
	<section class="add-restaurant mb-5">
		<form action="{{ url('submit-chef-application') }}" method="POST" enctype="multipart/form-data" id="chefApplyForm">@csrf
			<div class="container">
				<div class="row justify-content-between">

					<div class="col-md-5 col-12">
						<div class="new-heading">
							<h1>How It Works</h1>
						</div>
						<div class="how-it-work-1">
							<img src="{{ $web_source }}/images/add-restaurant/icon-1.svg" alt="">
							<h4>Fill Form</h4>
							<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. In laoreet leo id enim mollis volutpat. Donec venenatis</p>
						</div>
						<div class="how-it-work-1">
							<img src="{{ $web_source }}/images/add-restaurant/icon-2.svg" alt="">
							<h4>Send Information</h4>
							<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. In laoreet leo id enim mollis volutpat. Donec venenatis</p>
						</div>
						<div class="how-it-work-1 m-bottom">
							<img src="{{ $web_source }}/images/add-restaurant/icon-3.svg" alt="">
							<h4>Verified Listing & Start Working With Natto</h4>
							<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. In laoreet leo id enim mollis volutpat. Donec venenatis</p>
						</div>
					</div>
					<div class="col-md-7 col-12">
						<div class="resto-heading">
							<img src="{{ $web_source }}/images/partner-with-us/icon-1.svg" alt="">
							<h1>Lets get started!</h1>
						</div>

						@if (!empty($user->chef))
							<div class="card alert {{ $user->chef->status == 0 ? 'alert-info' : 'alert-danger' }} p-3">
								<div class="h6">Application Status: {{ optional($user->chef)->getStatus() }}</div>
								@if (!empty(optional($user->chef)->comment))
									<div class="">Reason: {{ optional($user->chef)->comment }}</div>
								@endif
							</div>
						@endif

						<div class="basic-info">
							<h4>Basic Info</h4>
							<div class="form-group">
								<label for="emailAddress">Social Security No*</label>
								<input type="text" class="video-form" name="social_no" placeholder="Social Security No" required>
							</div>
							<div class="form-row">
								<div class="col-md-6  mb-4">
									<label for="searchCity">Selfie*</label>
									<input type="file"  name="photo" class="video-form" id="searchCity" placeholder="Search City" required>
								</div>
								<div class="col-md-6  mb-4">
									<label for="searchCity">ID Card/Passport*</label>
									<input type="file" name="id_card" class="video-form" id="searchCity" placeholder="Search City" required>
								</div>
							</div>

						</div>
						<div class="basic-info">
							<h4>Contact Info</h4>

							<div class="form-row">
								<div class="col-md-6  mb-4">
									<label for="telNumber1">Phone Number*</label>
									<input type="tel" class="video-form" id="telNumber1" name="phone" placeholder="Owner / Manager Phone Number" required>
								</div>
								<div class="col-md-6  mb-4">
									<label for="telNumber2">Alternative Phone Number*</label>
									<input type="tel" class="video-form" id="telNumber2" name="phone_2" placeholder="Alternative Phone Number">
								</div>
							</div>


						</div>
						<div class="basic-info">
							<h4>Contact Info</h4>

							<h4 class="mt-3">Kitchen Info</h4>

							<div class="form-row">

								<div class="col-md-7  mb-4">
									<label for="telNumber1">Display Name*</label>
									<input type="text" class="video-form" id="telNumber1" name="display_name" placeholder="e.g: McDonald`s Kitchen..." required>
								</div>
								<div class="col-md-5  mb-4">
									<label for="telNumber2">Display Photo*</label>
									<input type="file" class="video-form" id="telNumber2" name="display_photo" >
								</div>

								<div class="col-md-4  mb-4">
									<label for="telNumber1">Country*</label>
									<select type="tel" class="video-form loadLocationOptions" url="{{ route('api.general.country.states') }}" data-target="#statesInput" id="telNumber1" name="country_id"  required>
										<option value="" disabled selected> Select Country</option>
										@foreach ($countries as $country)
											<option value="{{ $country->id }}">{{ $country->name }}</option>
										@endforeach
									</select>
								</div>
								<div class="col-md-4 mb-4">
									<label for="telNumber2">State*</label>
									<select type="tel" class="video-form loadLocationOptions" url="{{ route('api.general.state.cities') }}" data-target="#citiesInput" id="statesInput" name="state_id"  required>
										<option value="" disabled selected> Select State</option>
									</select>
								</div>
								<div class="col-md-4 mb-4">
									<label for="telNumber2">City*</label>
									<select type="tel" class="video-form" id="citiesInput" name="city_id" >
										<option value="" disabled selected> Select City</option>
									</select>
								</div>
							</div>
							<div class="form-group">
								<label for="webSite">Address*</label>
								<input type="text" name="kitchen_address" class="video-form" id="webSite" placeholder="Kitchen Address" required>
							</div>
							<div class="form-group">
								<div class="checkbox-title">Open Status*</div>
								<div class="filter-radio">
									<ul>
										<li>
										<input type="radio" id="c3" name="open_status" value="0" required>
										<label for="c3">This place already open</label>
										</li>
										<li>
										<input type="radio" id="c4" name="open_status" value="1" required>
										<label for="c4">This place is opening soon</label>
										</li>
									</ul>
								</div>
							</div>
						</div>
						<div class="basic-info">
							<h4>Timing</h4>
							<div class="form-group">
								<div class="checkbox-title">Add Time*</div>
								<div class="filter-checkboxs">
									<ul>
										<input type="hidden" id="available_days_input" name="available_days" required>
										@foreach (getWeekDays() as $day)
											<li>
												<input type="checkbox" id="c2{{ $day }}" class="select_days" value="{{ $day }}">
												<label class="selected_days_label"  for="c2{{ $day }}" title="{{ $day }}">{{ str_limit($day , 3 , '') }}</label>
											</li>
										@endforeach
									</ul>
								</div>
							</div>
							<div class="row">
								<div class="col-md-3 col-12">
									<div class="form-group">
										<div class="checkbox-title">From*</div>
										<select class="selectpicker" tabindex="-98" name="available_from" required>
											<option value="" disabled selected>Select Time</option>
											@foreach (getTimeForChef("AM") as $key => $value)
												<option value="{{ $key }}">{{ $value }}</option>
											@endforeach
										</select>
									</div>
								</div>
								<div class="col-md-3 col-12">
									<div class="form-group">
										<div class="checkbox-title">To*</div>
										<select class="selectpicker" tabindex="-98" name="available_to" required>
											<option value="" disabled selected>Select Time</option>
											@foreach (getTimeForChef("PM") as $key => $value)
												<option value="{{ $key }}">{{ $value }}</option>
											@endforeach
										</select>
									</div>
								</div>
								<div class="col-md-3 col-12">
									<button type="submit" class="add-time-btn">Submit</button>
								</div>

							</div>
						</div>
						<div class="text-center m-4" >
							<div class="text-center d-none card alert p-3" id="messageBody">
								<div class="" id="messageText"></div>
							</div>
						</div>
					</div>
				</div>

			</div>
		</form>
	</section>
    <!--add-restaurant end-->
    @stop
