<nav class="pcoded-navbar">
    <div class="sidebar_toggle"><a href="#"><i class="icon-close icons"></i></a></div>
    <div class="pcoded-inner-navbar main-menu">
        <div class="">
            <div class="main-menu-header">
<<<<<<< HEAD:resources/views/delivery_agent/layouts/includes/sidebars/index.blade.php
                <img class="img-80 img-radius" src="{{ $dashboard_source }}/images/avatar-4.jpg"
                    alt="User-Profile-Image">
=======
                <img class="img-80 img-radius" src="{{ auth()->user()->getImage() }}" alt="Avatar">
>>>>>>> c4ace707aa042d9fd26431edef4bd49034cacd54:resources/views/layouts/includes/sidebars/index.blade.php
                <div class="user-details">
                    <span id="more-details">{{ auth()->user()->getFullName() }}<i class="fa fa-caret-down"></i></span>
                </div>
            </div>

            <div class="main-menu-content">
                <ul>
                    <li class="more-details">
                        {{-- <a href="user-profile.html"><i class="ti-user"></i>View
                            Profile</a>
                        <a href="#!"><i class="ti-settings"></i>Settings</a> --}}
                        <a href="{{ route('logout') }}">
                            <i class="ti-layout-sidebar-left"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="p-15 p-b-0"></div>
<<<<<<< HEAD:resources/views/delivery_agent/layouts/includes/sidebars/index.blade.php
       @include("layouts.includes.sidebars.admin" , ["activePage" => $activePage ?? "" , "activeGroup" => $activeGroup ?? ""])
=======
        @include("layouts.includes.sidebars.agent" , ["activePage" => $activePage ?? "" , "activeGroup" => $activeGroup
        ?? ""])
>>>>>>> c4ace707aa042d9fd26431edef4bd49034cacd54:resources/views/layouts/includes/sidebars/index.blade.php
    </div>
</nav>
