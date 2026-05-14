 <!-- Start of ChefRunTown User Dashboard -->
 <header class="dashboard">
    <nav class="dashboard__nav">
        <div class="row">
            <div class="dashboard__logo fl" onclick="UIController.openTab(event, 'tab-0')">
                <a href="{{ route('homepage') }}">
                    <img src="{{ $logo_img }}" alt="logo-img" class="dashboard__logo--img" />
                </a>
            </div>

            <div class="col-lg-6">
                <div class="dashboard__search--box fl">
                    <i class="fl fal fa-search dashboard__search--icon"></i>
                    <form action="#" method="get">
                        <input type="text" placeholder="Transcations, e-wallet, account ....."
                            class="dashboard__search--input fl" />
                    </form>
                </div>
                {{-- <a href="#" data-ripple class="btn btn-prim dashboard__btn fr addFood"><i
                        class="fad fa-hat-chef"></i> Add food</a> --}}
            </div>
            <div class="col-lg-5">
                <div class="dashboard__profile">
                    <div class="dashboard__profile--bell-box mad-button-raised mad-ico-right bg-accented notiFY"
                        data-ripple="rgba(0,0,0, 0.1)" data-toggle="tooltip" data-placement="bottom"
                        title="Notifications">
                        <span>0</span>
                        <i class="fad fa-bell dashboard__profile--bell"></i>
                        <div class="dash__notify">

                        </div>
                    </div>
                    <div class="dashboard__profile--details" data-ripple>
                        <div class="dashboard__profile--details-imgbox fl">
                            <span></span>
                            <img src="{{ my_asset('chef/assets/img/user.png') }}" alt="profile-img"
                                class="dashboard__profile--details-img" />
                        </div>
                        <div class="dashboard__profile--details-info fl">
                            <p class="dashboard__profile--details-caption">{{ Auth::user()->fname }} {{ Auth::user()->lname }}</p>
                            <p class="dashboard__profile--details-position">Chef</p>
                        </div>
                        <i class="fal fa-angle-down"></i>
                    </div>
                    <i class="fad fa-bars toggle-rightbar toggle-rightbar-1 fr"></i>
                    <i class="fad toggle-rightbar fa-utensils-alt fr" data-toggle="tooltip" data-placement="bottom"
                        title="Orders"></i>
                </div>
            </div>
        </div>


    </nav>

</header>
