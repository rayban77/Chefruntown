<nav class="pcoded-navbar">
    <div class="sidebar_toggle"><a href="#"><i class="icon-close icons"></i></a></div>
    <div class="pcoded-inner-navbar main-menu">
        <div class="">
            <div class="main-menu-header">
                <img class="img-80 img-radius" src="{{ $dashboard_source }}/images/avatar-4.jpg"
                    alt="User-Profile-Image">
                <div class="user-details">
                    <span id="more-details">{{ $user->fname }} {{ $user->lname }}<i class="fa fa-caret-down"></i></span>
                </div>
            </div>

            <div class="main-menu-content">
                <ul>
                    <li class="more-details">
                        <a href="user-profile.html"><i class="ti-user"></i>View Profile</a>
                        <a href="#!"><i class="ti-settings"></i>Settings</a>
                        <a href="{{ route('logout') }}"><i
                                class="ti-layout-sidebar-left"></i>Logout</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="p-15 p-b-0"></div>
       @include("admin.layouts.includes.sidebars.admin" , ["activePage" => $activePage ?? "" , "activeGroup" => $activeGroup ?? ""])
    </div>
</nav>
