<ul class="pcoded-item pcoded-left-item">
    <li class="{{ strtolower(($activePage ?? '')) == 'dashboard' ? 'active' : '' }}">
        <a href="#" class="waves-effect waves-dark">
            <span class="pcoded-micon"><i class="ti-home"></i><b>D</b></span>
            <span class="pcoded-mtext" data-i18n="nav.dash.main">Dashboard</span>
            <span class="pcoded-mcaret"></span>
        </a>
    </li>

    <li class="pcoded-hasmenu {{ ($activeGroup ?? '') == 'chef_center' ? 'active' : '' }}">
        <a href="javascript:void(0)" class="waves-effect waves-dark">
            <span class="pcoded-micon"><i class="ti-layout-grid2-alt"></i></span>
            <span class="pcoded-mtext" data-i18n="nav.basic-components.main">Chefs Center</span</span>
            <span class="pcoded-mcaret"></span>
        </a>
        <ul class="pcoded-submenu">
            <li class="{{ strtolower(($activePage ?? '')) == 'pending_chefs' ? 'active' : '' }}">
                <a href="{{ route("admin.chefs.index" , ["status" => "pending"]) }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                    <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Unverified Chefs</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>
            <li class="{{ strtolower(($activePage ?? '')) == 'active_chefs' ? 'active' : '' }}">
                <a href="{{ route('admin.chefs.index' , ["status" => "active"]) }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                    <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Verified Chefs</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>


        </ul>
    </li>


    <li class="pcoded-hasmenu {{ ($activeGroup ?? '') == 'dish_center' ? 'active' : '' }}">
        <a href="javascript:void(0)" class="waves-effect waves-dark">
            <span class="pcoded-micon"><i class="ti-layout-grid2-alt"></i></span>
            <span class="pcoded-mtext" data-i18n="nav.basic-components.main">Dish Center</span</span>
            <span class="pcoded-mcaret"></span>
        </a>
        <ul class="pcoded-submenu">
            <li class="{{ strtolower(($activePage ?? '')) == 'image_category' ? 'active' : '' }}">
                <a href="{{ route('admin.image.categories.index') }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                    <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Image Categories</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>
            <li class="{{ strtolower(($activePage ?? '')) == 'image_gallery' ? 'active' : '' }}">
                <a href="{{ route('admin.image.gallery.index') }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                    <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Image Gallery</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>
            <li class="{{ strtolower(($activePage ?? '')) == 'unverified' ? 'active' : '' }}">
                <a href="{{ route('admin.unapproved_dishes') }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                    <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Unverified Dishes</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>
            <li class="{{ strtolower(($activePage ?? '')) == 'verified' ? 'active' : '' }}">
                <a href="{{ route('admin.approved_dishes') }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                    <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Verified Dishes</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>


        </ul>
    </li>



    <li class="pcoded-hasmenu {{ ($activeGroup ?? '') == 'regions' ? 'active' : '' }}">
        <a href="javascript:void(0)" class="waves-effect waves-dark">
            <span class="pcoded-micon"><i class="ti-layout-grid2-alt"></i></span>
            <span class="pcoded-mtext" data-i18n="nav.basic-components.main">Food Region</span</span>
            <span class="pcoded-mcaret"></span>
        </a>
        <ul class="pcoded-submenu">
            <li class="{{ strtolower(($activePage ?? '')) == 'add' ? 'active' : '' }}">
                <a href="{{ route('admin.regions.create') }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                    <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Add Region</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>
            <li class="{{ strtolower(($activePage ?? '')) == 'all' ? 'active' : '' }}">
                <a href="{{ route('admin.regions.index') }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                    <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">All Regions</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>


        </ul>
    </li>

    <li class="pcoded-hasmenu {{ ($activeGroup ?? '') == 'food_cats' ? 'active' : '' }}">
        <a href="javascript:void(0)" class="waves-effect waves-dark">
            <span class="pcoded-micon"><i class="ti-layout-grid2-alt"></i></span>
            <span class="pcoded-mtext" data-i18n="nav.basic-components.main">Food Categories</span</span>
            <span class="pcoded-mcaret"></span>
        </a>
        <ul class="pcoded-submenu">
            <li class="{{ strtolower(($activePage ?? '')) == 'add' ? 'active' : '' }}">
                <a href="{{ route('admin.categories.create') }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                    <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Add Category</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>
            <li class="{{ strtolower(($activePage ?? '')) == 'all' ? 'active' : '' }}">
                <a href="{{ route('admin.categories.index') }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                    <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">All Category</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>
        </ul>
    </li>

    <li class="pcoded-hasmenu {{ ($activeGroup ?? '') == 'users_management' ? 'active' : '' }}">
        <a href="javascript:void(0)" class="waves-effect waves-dark">
            <span class="pcoded-micon"><i class="ti-layout-grid2-alt"></i></span>
            <span class="pcoded-mtext" data-i18n="nav.basic-components.main">Users Management</span</span>
            <span class="pcoded-mcaret"></span>
        </a>
        <ul class="pcoded-submenu">
            <li class="{{ strtolower(($activePage ?? '')) == 'customers' ? 'active' : '' }}">
                <a href="{{ route('home') }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                    <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Customers</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>
            <li  class="pcoded-hasmenu {{ strtolower(($activePage ?? '')) == 'delivery' ? 'active' : '' }}">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                    <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Delivery Agents</span>
                    <span class="pcoded-mcaret"></span>
                </a>
                <ul class="pcoded-submenu">
                    <li class="{{ strtolower(($activePage ?? '')) == 'add' ? 'active' : '' }}">
                        <a href="{{ route('admin.agents.create') }}" class="waves-effect waves-dark">
                            <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Add Agent</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                    </li>
                    <li class="{{ strtolower(($activePage ?? '')) == 'all' ? 'active' : '' }}">
                        <a href="{{ route('admin.agents.index') }}" class="waves-effect waves-dark">
                            <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">All Agents</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                    </li>

                    <li class="{{ strtolower(($activePage ?? '')) == 'verify_delivery_agents' ? 'active' : '' }}">
                        <a href="{{ route('admin.unverified_agents') }}" class="waves-effect waves-dark">
                            <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Unverified Delivery Agents</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </li>

    <li class="pcoded-hasmenu {{ ($activeGroup ?? '') == 'users_transaction' ? 'active' : '' }}">
        <a href="javascript:void(0)" class="waves-effect waves-dark">
            <span class="pcoded-micon"><i class="ti-layout-grid2-alt"></i></span>
            <span class="pcoded-mtext" data-i18n="nav.basic-components.main">Users Transactions</span</span>
            <span class="pcoded-mcaret"></span>
        </a>
        <ul class="pcoded-submenu">
            <li class="{{ strtolower(($activePage ?? '')) == 'debit' ? 'active' : '' }}">
                <a href="#" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                    <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Debits</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>
            <li class="{{ strtolower(($activePage ?? '')) == 'credit' ? 'active' : '' }}">
                <a href="#" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                    <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Credits</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>


        </ul>
    </li>

    <li class="pcoded-hasmenu {{ ($activeGroup ?? '') == 'investments' ? 'active' : '' }}">
        <a href="javascript:void(0)" class="waves-effect waves-dark">
            <span class="pcoded-micon"><i class="ti-layout-grid2-alt"></i></span>
            <span class="pcoded-mtext" data-i18n="nav.basic-components.main">Order Requests</span</span>
            <span class="pcoded-mcaret"></span>
        </a>
    </li>

    <li class="pcoded-hasmenu {{ ($activeGroup ?? '') == 'withdrawals' ? 'active' : '' }}">
        <a href="javascript:void(0)" class="waves-effect waves-dark">
            <span class="pcoded-micon"><i class="ti-layout-grid2-alt"></i></span>
            <span class="pcoded-mtext" data-i18n="nav.basic-components.main">Withdrawal Requests</span</span>
            <span class="pcoded-mcaret"></span>
        </a>
    </li>

    <li class="pcoded-hasmenu {{ ($activeGroup ?? '') == 'referrals' ? 'active' : '' }}">
        <a href="javascript:void(0)" class="waves-effect waves-dark">
            <span class="pcoded-micon"><i class="ti-layout-grid2-alt"></i></span>
            <span class="pcoded-mtext" data-i18n="nav.basic-components.main">Referrals</span</span>
            <span class="pcoded-mcaret"></span>
        </a>
    </li>

    <li class="pcoded-hasmenu {{ ($activeGroup ?? '') == 'annoucements' ? 'active' : '' }}">
        <a href="javascript:void(0)" class="waves-effect waves-dark">
            <span class="pcoded-micon"><i class="ti-layout-grid2-alt"></i></span>
            <span class="pcoded-mtext" data-i18n="nav.basic-components.main">Annoucements</span</span>
            <span class="pcoded-mcaret"></span>
        </a>
    </li>
</ul>
