@extends('web.layouts.app' , ['title' => 'Blog Details'])
@section('content')

	@include('web.fragments.title_breadcrumb_area' ,[ 'title' => 'About Us' , 'seccondTitle' => 'Blog' , 'thirdTitle' => 'Details' ])
	<!--partners start-->
	<section class="all-partners">			
		<div class="container">		
			<div class="row">					
				<div class="col-lg-9 col-md-12 col-12">					
					<div class="event-picy-view">						
						<img src="images/blogs/big-img.jpg" alt="">						
					</div>
					<div class="blog-published-like-comments">
						<div class="published-time">
							<span><i class="far fa-calendar-alt"></i>Published 2 days ago</span>
						</div>
						<div class="like-comments">
							<ul>
								<li>
									<span class="views" data-toggle="tooltip" data-placement="top" title="Likes">
										<i class="fas fa-heart"></i>
										<ins>562</ins>
									</span>
								</li>
								<li>
									<span class="views" data-toggle="tooltip" data-placement="top" title="Comments">
										<i class="fas fa-comment-alt"></i>
										<ins>5</ins>
									</span>
								</li>
								<li>
									<span class="views" data-toggle="tooltip" data-placement="top" title="Views">
										<i class="fas fa-eye"></i>
										<ins>1.5k</ins>
									</span>
								</li>
								<li>
									<div class="btn-group social-share">
										<span class="dropdown-toggle-no-caret views" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="main" title=""><i class="fas fa-share-alt"></i>Share</span>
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
					<div class="event-details">
						<div class="event-name-dt">							
							<div class="event-title">
								<h1>Blog Title Here</h1>
								<p>By Admin</p>
								
							</div>							
						</div>
						
					</div>
					<div class="event-description">
						<h4>Description</h4>
						<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean vestibulum commodo mauris, ut volutpat lacus. Curabitur ac dui nisl. Duis iaculis interdum nulla ut ultricies. Nam porta ante orci, in tincidunt dolor eleifend eu. Phasellus massa ligula, vulputate sit amet ligula et, faucibus aliquam ligula. Morbi rhoncus metus sit amet mollis molestie. Morbi pretium sapien vitae ex porttitor pulvinar. Mauris quis congue lacus. In elementum, urna vel laoreet laoreet, nulla lacus congue est, in pharetra nulla justo id lorem. Sed sed purus velit. Sed lacinia ante eu erat convallis, non rhoncus neque auctor.</p>
						<p>Suspendisse pellentesque diam sem, eu sollicitudin ipsum interdum quis. Maecenas luctus eu augue ac tempor. Interdum et malesuada fames ac ante ipsum primis in faucibus. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Sed convallis iaculis lacus a facilisis. Nullam dapibus quam at velit blandit porta. Ut sed metus sit amet libero maximus fringilla at eget mauris. Proin sit amet est sed ipsum varius tempor. Proin a interdum ex, eget tincidunt tortor. Donec viverra, urna porttitor bibendum viverra, orci mi fringilla neque, vitae semper nunc arcu vitae lacus. Etiam efficitur nisl a justo ornare consectetur. Sed consequat eros eu nisl tristique, eu pretium sem placerat. Sed egestas, urna tincidunt ornare aliquam, sapien augue faucibus erat, at lobortis arcu mi sed mi. Quisque condimentum mattis risus, id vulputate elit luctus sed. Nullam volutpat enim ut accumsan interdum. Curabitur eu nunc et nibh posuere vestibulum.</p>
					</div>
					<div class="orgnizar-dt">
						<div class="profile-toolbar padding-b padding-t">
							<div class="user-details">
								<div class="user-picy">
									<a href="user_profile_view.html"><img src="images/recipe-details/user-dp.png" alt=""></a>
								</div>
								<div class="name-location">
									<a href="user_profile_view.html"><h4>John Doe</h4></a>
									<p>Orgnaizer</p>
								</div>
							</div>
							<div class="right-side-btn">					
								<button class="follow-btn-o btn-link" title="Order Now">Follow</button>
							</div>
						</div>
					</div>
					<div class="event-comments">
						<div class="comment-post">
							<div class="post-items">
								<a href="my_dashboard.html">
								<div class="img-dp">
									<i class="fas fa-user"></i>
								</div>
								</a>
								<form>
									<input type="text" class="event-input" name="post" placeholder="Write a comment">
									<input class="submit-btn btn-link" type="submit" value="Post Comment">
								</form>
							</div>
						</div>
						<div class="main-comments">
							<div class="comment-1">
								<div class="user-detail-heading">
									<a href="user_profile_view.html"><img src="images/recipe-details/comment-1.png" alt=""></a>
									<h4> Rock Smith</h4>
								</div>
								<div class="reply-time">
									<a href="#reply-comment">Reply</a>
									<p><i class="far fa-clock"></i>12 hours ago</p>
								</div>
								<div class="comment-description">
									<p>Morbi hendrerit ipsum vel feugiat maximus. Duis posuere justo neque, sit amet efficitur quam aliquam non. Integer gravida ex quis lacinia consectetur.</p>
								</div>
							</div>
							<div class="reply-1">
								<div class="user-detail-heading">
									<a href="user_profile_view.html"><img src="images/recipe-details/reply-1.png" alt=""></a>
									<h4> Rock Smith</h4>
								</div>
								<div class="reply-time">								
									<p><i class="far fa-clock"></i>12 hours ago</p>
								</div>
								<div class="comment-description">
									<p><a href="user_profile_view.html">@RockSmith</a>Thank you</p>
								</div>
							</div>
							<div class="reply-comment" id="reply-comment">
								<div class="post-items">											
									<div class="reply-dp">
										<a href="my_dashboard.html"><img src="images/recipe-details/reply-1.png" alt=""></a>
									</div>
									<form>
										<input type="text" class="reply-input" name="post" placeholder="Write a reply">
										<input class="reply-btn btn-link" type="submit" value="Reply">
									</form>
								</div>
							</div>
						</div>
						<div class="main-comments">
							<div class="comment-1">
								<div class="user-detail-heading">
									<a href="user_profile_view.html"><img src="images/recipe-details/comment-2.png" alt=""></a>
									<h4> Jassica William</h4>
								</div>
								<div class="reply-time">
									<a href="#reply-comment">Reply</a>
									<p><i class="far fa-clock"></i>12 hours ago</p>
								</div>
								<div class="comment-description">
									<p>Morbi hendrerit ipsum vel feugiat maximus. Duis posuere justo neque, sit amet efficitur quam aliquam non. Integer gravida ex quis lacinia consectetur.</p>
								</div>
							</div>									
						</div>
					</div>					
				</div>

				<div class="col-lg-3 col-md-6">
					<div class="suggested-people">
						<div class="sd-title">
							<h3>Suggested Peoples</h3>						
						</div><!--sd-title end-->
						<div class="suggestions full-width">							
							<div class="suggestions-list">
								<div class="suggestion-usd">
									<a href="user_profile_view.html"><img src="images/find-recipes/user-1.png" alt=""></a>
									<div class="sgt-text">
										<a href="user_profile_view.html"><h4>Johnson</h4></a>
										<span>7 Reviews</span>
									</div>
									<button><i class="fas fa-user-plus"></i></button>
								</div>
								<div class="suggestion-usd">
									<a href="user_profile_view.html"><img src="images/find-recipes/user-2.png" alt=""></a>
									<div class="sgt-text">
										<a href="user_profile_view.html"><h4>Jassia William</h4></a>
										<span>5 Reviews</span>
									</div>
									<button><i class="fas fa-user-plus"></i></button>
								</div>
								<div class="suggestion-usd">
									<a href="user_profile_view.html"><img src="images/find-recipes/user-3.png" alt=""></a>
									<div class="sgt-text">
										<a href="user_profile_view.html"><h4>Rock</h4></a>
										<span>0 Reviews</span>
									</div>
									<button><i class="fas fa-user-plus"></i></button>
								</div>
								<div class="suggestion-usd">
									<a href="user_profile_view.html"><img src="images/find-recipes/user-4.png" alt=""></a>
									<div class="sgt-text">
										<a href="user_profile_view.html"><h4>Davil Smith</h4></a>
										<span>10 Reviews</span>
									</div>
									<button><i class="fas fa-user-plus"></i></button>
								</div>
								<div class="suggestion-usd">
									<a href="user_profile_view.html"><img src="images/find-recipes/user-5.png" alt=""></a>
									<div class="sgt-text">
										<a href="user_profile_view.html"><h4>Ricky Doe</h4></a>
										<span>3 Reviews</span>
									</div>
									<button><i class="fas fa-user-plus"></i></button>
								</div>
							</div><!--suggestions-list end-->
						</div>						
					</div>										
					<div class="google-ads">
						<a href="#"><img src="images/partners/google-ad.jpg" alt="image" title="Google Ads"></a>
					</div>
				</div>
			</div>			
		</div>
	</section>			
	<!--partners end-->
	<!--footer start-->
	<footer class="footer">
		<div class="subscribe-now line">
			<div class="container">
				<div class="row justify-content-between">
					<div class="col-lg-5 col-md-6">
						<div class="subscribe-newsletter">
							<div class="sub-text">
								<p>Connect with us for update and offers.</p>
							</div>
							<form>
								<input class="input-subscribe" name="newsletter" type="text" placeholder="Enter your email address">
								<div class="subscribe-btn">							
									<div class="s-n-btn">
										<button class="newsletter-btn btn-link">Subscribe Now</button>
									</div>
								</div>
							</form>
						</div>
					</div>
					<div class="col-lg-2 col-md-3">
						<div class="language">	
							<form method="post" enctype="multipart/form-data" id="form-language">
							<div class="btn-group open">
								<button class="lang-btn l-btn-link dropdown-toggle-no-caret" data-toggle="dropdown" aria-expanded="true">
									<i class="fas fa-globe"></i><span class="hidden-xs">English</span><i class="fas fa-caret-down"></i>
								</button>
								<ul class="dropdown-menu">
									<li><a href="javascript:;">English</a></li>
									<li><a href="javascript:;">Spanish</a></li>
									<li><a href="javascript:;">Hindi</a></li>
									<li><a href="javascript:;">Punjabi</a></li>
								</ul>
							</div>
						</form>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
					<div class="img-title">
						<a href="index.html"><img src="images/logo-2.svg" alt=""></a>
					</div>
					<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam interdum leo at finibus ornare. 
					Aliquam gravida condimentum neque, vel ultrices purus dignissim a. </p>
				</div>
				<div class="col-md-3 col-sm-12 col-xs-12">
					<div class="link-title">
						<h4>About Natto</h4>
						<ul class="links">
							<li><a href="about.html">About Us</a></li>
							<li><a href="#">Careers</a></li>
							<li><a href="our_blog.html">Blog</a></li>
							<li><a href="#">Developers</a></li>
							<li><a href="#">Mobile Apps</a></li>
							<li><a href="contact.html">Contact</a></li>
						</ul>
					</div>					
				</div>
				<div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
					<div class="link-title">
						<h4>Business</h4>
						<ul class="links">
							<li><a href="add_restaurant.html">Add a Restaurant</a></li>
							<li><a href="#">Buniess Order Guidelines</a></li>
							<li><a href="#">Orders</a></li>
							<li><a href="#">Book</a></li>
							<li><a href="#">Trace</a></li>
							<li><a href="#">Advertise</a></li>
						</ul>
					</div>					
				</div>
				<div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
					<div class="link-title">
						<h4>Partner With Us</h4>
						<ul class="links">
							<li><a href="add_restaurant.html">For Restaurants</a></li>
							<li><a href="add_driver.html">For Driver</a></li>							
						</ul>
						<div class="social-btns">
							<a href="#"><div class="social-btn soc-btn"><i class="fab fa-facebook-f"></i></div></a>
							<a href="#"><div class="social-btn soc-btn"><i class="fab fa-twitter"></i></div></a>
							<a href="#"><div class="social-btn soc-btn"><i class="fab fa-instagram"></i></div></a>
							<a href="#"><div class="social-btn soc-btn"><i class="fab fa-linkedin-in"></i></div></a>
							<a href="#"><div class="social-btn soc-btn"><i class="fab fa-youtube"></i></div></a>
						</div>
					</div>					
				</div>				
			</div>
		</div>
		<div class="privacy-cards">
			<div class="container">
				<div class="row">
					<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
						<div class="privacy-terms">
							<ul>
								<li><a href="#">Privacy</a></li>
								<li><a href="#">Terms & Conditions</a></li>
								<li><a href="#">Sitemap</a></li>
							</ul>
						</div>
					</div>
					<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
						<div class="cards">
							<img src="images/cards.png" alt="">
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="copyright">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-md-12">
						<div class="copyright-text">
						<i class="far fa-copyright"></i>Copyright 2019 <a href="index.html">Natto</a> by Gambol. All Rights Reserved.
						</div>
					</div>			
				</div>
			</div>
		</div>
	</footer>
	<!--footer end-->  				
	
    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
	<!-- Assect scripts for this page-->
	<script src="assets/owlcarousel/owl.carousel.js"></script>
	<script src="js/custom.js"></script>
	<script src="js/thumbnail.slider.js"></script>
	<script src="js/bootstrap-datepicker.js"></script>
	<script src="js/bootstrap-select.js"></script>
	<script>
	$(function(){
		$('.datepicker').datepicker();
	});
	</script>

  </body>

</html>
