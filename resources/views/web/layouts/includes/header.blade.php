	<!--header start-->
    <header id="header" class="default">
        <div class="topbar">
                <div class="container">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="topbar-left text-center text-md-left">
                                <ul class="list-inline">
                                    <li> <a href="{{ route('contact_us') }}"> Contact </a></li>
                                    <li> <a href="{{ route('about_us') }}"> About Us </a></li>
                                    {{-- <li> <a href="{{ route('our_blog') }}"> Blog </a></li> --}}
                                    <li> <a href="{{ route('partner_with_us') }}"> Become a Partner </a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="topbar-right text-center text-md-right">
                                @auth
                                <ul class="list-inline">
                                    <li><a href="{{ route("user.dashboard") }}#my-orders"><i class="far fa-bookmark"></i>Orders <span class="badge badge-secondary">{{ pendingOrdersCount() }}</span></a></li>
                                    <li><a href="{{ route('cart.items') }}"><i class="fas fa-shopping-cart"></i>Cart <span class="badge badge-secondary cart_count">{{ getUserCart()->items }}</span></a></li>

                                    <li class="nav-item dropdown">
                                    <a  class="dropdown-toggle-no-caret" href="#" id="accountDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-user-circle"></i>{{ auth('web')->user()->getFullName() }}<i class="fas fa-caret-down"></i></a>
                                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="accountDropdown">
                                            @if (userRole('CHEF'))
                                                <a class="dropdown-item" href="{{ route('chef.dashboard') }}">Chef Area</a>
                                            @endif
                                            @if (userRole('ADMIN'))
                                                <a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin Area</a>
                                            @endif
                                            @if(userRole('DELIVERY'))
                                                <a class="dropdown-item" href="{{ route('delivery_agent.dashboard') }}">Delivery Agent Area</a>
                                            @endif
                                            <a class="dropdown-item" href="{{ route('user.dashboard') }}"> My Profile</a>
                                            {{-- <a class="dropdown-item" href="#"> Bookmarks</a>
                                            <a class="dropdown-item" href="#"> Booking Chefs</a>
                                            <a class="dropdown-item" href="#"> Find Friends</a> --}}
                                            <a class="dropdown-item" href="{{ route('user.settings') }}"> Setting</a>
                                          <a class="dropdown-item" href="{{route('logout')}}"> Logout</a>
                                       </div>
                                    </li>
                                </ul>
                                @else
                                <ul class="list-inline">
                                    <li><a href="{{ route('register') }}">Register </a></li>
                                    <li><a href="{{ route('login') }}">Login </a></li>

                                </ul>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
        </div>
        <div class="menu">
            <div class="container">
                <div class="row">
                    <div class="col-md-2 col-sm-12 col-xs-12">
                        <div class="menu-left text-center text-md-left">
                            <div class="logo-box">
                                <!-- <a href="{{ route('homepage') }}"><img src="{{ $logo_img }}" alt="" width="70"></a> -->
                                <a href="{{ route('homepage') }}"><h1 class="logo-text"><span>C</span>he<span>F</span>run<span>T</span>own</h1></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-10 col-sm-12 col-xs-12">
                        <div class="menu-items">
                            <nav class="navbar navbar-expand-lg navbar-light bg-light menu-right">
                                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                    <span class="navbar-toggler-icon"></span>
                                </button>

                                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                    <ul class="navbar-nav mr-auto nav-text">
                                        <li class="nav-item active">
                                            <a class="nav-link" href="{{ url('/') }}">Home </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('how_to_order') }}">How to order?</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('dish.index') }}">Dishes</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('web.chef.index') }}">Chefs</a>
                                        </li>
                                    </ul>
                                </div>

                            </nav>
                            <div class="icons-set">
                                <ul class="list-inline">
                                    <li class="icon-items nav-item dropdown ">
                                    <a class="nav-link dropdown-toggle-no-caret" href="#" id="navbarDropdown1" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-search"></i></a>
                                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown1">
                                        <div class="notification-item">
                                            <div class="search-details">
                                                <form class="form-inline" action="{{ route('dish.index') }}" method="GET">
                                                  <input class="form-control " name="searchKeyword" required value="{{ $searchKeyword ?? "" }}" type="search" placeholder="Search" aria-label="Search">
                                                  <button class="s-btn btn-link " type="submit"><i class="fas fa-search"></i></button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    </li>
                                    <li class="icon-items nav-item dropdown">
                                    <a class="nav-link dropdown-toggle-no-caret" href="#" id="navbarDropdown2" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-bell"></i></a>
                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown2">
                                        <div class="notification-item">
                                            <div class="property">
                                                <ul>
                                                    <li><div class="setting"><a href="#">Setting</a></div></li>
                                                    <li><div class="clear"><a href="#">Clear</a></div></li>
                                                </ul>
                                            </div>
                                            <div class="notification-details">
                                                <div class="media">
                                                    <div class="media-left">
                                                        <a href="#"><img src="images/notification-img-2.png" alt=""></a>
                                                    </div>
                                                    <div class="media-body">
                                                        <h4 class="media-heading">Jassica William</h4>
                                                        <p>comment on your Video.</p>
                                                        <div class="comment-date">10 min ago</div>
                                                    </div>
                                                </div>
                                                <div class="media">
                                                    <div class="media-left">
                                                        <a href="#"><img src="images/notification-img-3.png" alt=""></a>
                                                    </div>
                                                    <div class="media-body">
                                                        <h4 class="media-heading">Congratulations!</h4>
                                                        <p>Your Order is Accepted.</p>
                                                        <div class="comment-date">
                                                            15 min ago
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="media">
                                                    <div class="media-left">
                                                        <a href="#"><img src="images/notification-img-4.png" alt=""></a>
                                                    </div>
                                                    <div class="media-body">
                                                        <h4 class="media-heading">Order Delivered!</h4>
                                                        <p>Your Order is Delivered.</p>
                                                        <div class="comment-date">20 min ago</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    </li>
                                    <li class="partner-btn">
                                        @if (userRole('CHEF'))
                                            <a href="{{ route('chef.dashboard') }}" class="b-btn btn-link">Chef Dashboard</a>
                                        @else
                                            <a href="{{ route('chef.apply') }}" class="b-btn btn-link">Become a Chef</a>
                                        @endif
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
<!--header end-->
