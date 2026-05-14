<ul class="pcoded-item pcoded-left-item">
    <li class="{{ strtolower(($activePage ?? '')) == 'dashboard' ? 'active' : '' }}">
        <a href="{{ route("delivery_agent.dashboard") }}" class="waves-effect waves-dark">
            <span class="pcoded-micon"><i class="ti-home"></i><b>D</b></span>
            <span class="pcoded-mtext" data-i18n="nav.dash.main">Dashboard</span>
            <span class="pcoded-mcaret"></span>
        </a>
    </li>

    <li class="pcoded-hasmenu {{ ($activeGroup ?? '') == 'orders' ? 'active' : '' }}">
        <a href="javascript:void()" class="waves-effect waves-dark">
            <span class="pcoded-micon"><i class="ti-layout-grid2-alt"></i></span>
            <span class="pcoded-mtext" data-i18n="nav.basic-components.main">Orders</span>
            <span class="pcoded-mcaret"></span>
        </a>
        <ul class="pcoded-submenu">
            <li class="{{ strtolower(($activePage ?? '')) == 'pending' ? 'active' : '' }}">
                <a href="{{ route("delivery_agent.orders.index" , ["status" => "pending" ]) }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                    <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Pending</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>
            <li class="{{ strtolower(($activePage ?? '')) == 'processing' ? 'active' : '' }}">
                <a href="{{ route("delivery_agent.orders.index" , ["status" => "processing" ]) }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                    <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Processing</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>
            <li class="{{ strtolower(($activePage ?? '')) == 'completed' ? 'active' : '' }}">
                <a href="{{ route("delivery_agent.orders.index" , ["status" => "completed" ]) }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                    <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Completed</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>


        </ul>
    </li>


</ul>
