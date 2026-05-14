<div class="tab-pane" id="about">
    <div class="profile-about">
        <div class="tab-content-heading">
            <h4>About</h4>
            <a href="{{ route('user.settings') }}"><i class="far fa-edit"></i>Edit Info</a>
        </div>
        <div class="about-dtp">
            <div class="about-bg">
                <ul>
                    <li>
                        <div class="dp-detail">
                            <h6>Ful Name</h6>
                            <p>{{ Auth::user()->fname }} {{ Auth::user()->lname }}</p>
                        </div>
                    </li>
                    {{-- <li>
                        <div class="dp-detail">
                            <h6>Location</h6>
                            <p>Hill District, Sydney, Australia</p>
                        </div>
                    </li> --}}
                    <li>
                        <div class="dp-detail">
                            <h6>Mobile Number</h6>
                            <p>{{ Auth::user()->phone }}</p>
                        </div>
                    </li>
                    <li>
                        <div class="dp-detail">
                            <h6>Email Address</h6>
                            <p>{{ Auth::user()->email }}</p>
                        </div>
                    </li>

                </ul>
            </div>
        </div>
    </div>
</div>
