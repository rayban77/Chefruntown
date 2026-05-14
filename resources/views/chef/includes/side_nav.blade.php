<div class="sidenav">
    <div class="sidenav__profile">
        <div class="sidenav__profile--imgbox">
            <span></span>
            <img src="{{ asset('chef/assets/img/user.png') }}" alt="profile-img" class="sidenav__profile--img">
        </div>
        <p class="sidenav__profile--name"><i class="fad fa-utensils-alt"></i> Paul Emas</p>
        <p class="sidenav__profile--caption"><span>Position:</span> Chef</p>
    </div>
    <div class="sidenav__toggle-box fr">
        <i class="fa fa-bars"></i>
    </div>
    <ul class="dashboard-box">
    <li data-ripple="rgba(0, 0, 0, .2)" class="dash-icons {{ $activePage == 'home' ? 'active' : ''}}"
            onclick="OpenPageTab('{{ route('chef.dashboard')}}');">
            <img src="https://img.icons8.com/color/96/000000/dashboard--v1.png" alt="sidenav-icons"
                class="sidenav__img" />
            <p class="sidenav__img--name">Dashboard</p>
        </li>
        <li data-ripple="rgba(0, 0, 0, .2)" class="dash-icons {{ $activePage == 'dishes' ? 'active' : ''}}"
            onclick="OpenPageTab('{{ route('chef.dishes.index')}}');">
            <img src="https://img.icons8.com/cotton/96/000000/cheeseburger.png" alt="sidenav-icons"
                class="sidenav__img" />
            <p class="sidenav__img--name">Dishes</p>
        </li>
        <li data-ripple="rgba(0, 0, 0, .2)" class="dash-icons {{ $activePage == 'orders' ? 'active' : ''}}"
        onclick="OpenPageTab('{{ route('chef.orders.index')}}');">
        <img src="https://img.icons8.com/cotton/96/000000/cheeseburger.png" alt="sidenav-icons"
            class="sidenav__img" />
        <p class="sidenav__img--name">Orders</p>
    </li>
        <li data-ripple="rgba(0, 0, 0, .2)" class="dash-icons {{ $activePage == 'account' ? 'active' : ''}}"
            onclick="OpenPageTab('{{ route('chef.account') }}');">
            <img src="https://img.icons8.com/color/96/000000/wallet.png" alt="sidenav-icons"
                class="sidenav__img" />
            <p class="sidenav__img--name">My Account</p>
        </li>
        <li data-ripple="rgba(0, 0, 0, .2)" class="dash-icons {{ $activePage == 'profile' ? 'active' : ''}}"
            onclick="OpenPageTab('#');">
            <img src="https://img.icons8.com/color/96/000000/edit-user-male--v1.png" alt="sidenav-icons"
                class="sidenav__img" />
            <p class="sidenav__img--name">Subscriptions</p>
        </li>
    </ul>
</div>
