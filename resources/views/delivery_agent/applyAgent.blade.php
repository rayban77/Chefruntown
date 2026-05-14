@extends('web.layouts.app' , ['title' => 'Become A Delivery Agent'])
@section('content')

	@include('web.fragments.title_breadcrumb_area' ,[ 'title' => 'Become A Delivery Agent' , 'seccondTitle' => 'Become A Delivery Agent' ])
	<!--add-restaurant start-->
	<section class="add-restaurant mb-5">
		<form action="{{ route('delivery_agent.applyAgent.submit') }}" method="POST" enctype="multipart/form-data" id="agentApplyForm">@csrf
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

						@if (!empty($user->agent))
							<div class="card alert {{ $user->agent->status == 0 ? 'alert-info' : 'alert-danger' }} p-3">
								<div class="h6">Application Status: {{ optional($user->agent)->getStatus() }}</div>
								@if (!empty(optional($user->agent)->comment))
									<div class="">Reason: {{ optional($user->agent)->comment }}</div>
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


						

							<div class="form-row">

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
								<input type="text" name="company_address" class="video-form" id="webSite" placeholder="Company Address" required>
							</div>
						</div>
						<div class="basic-info">
							<div class="row">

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
