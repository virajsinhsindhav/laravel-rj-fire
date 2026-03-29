<nav class="sidenav shadow-right sidenav-light">
    <div class="sidenav-menu">
        <div class="nav accordion" id="accordionSidenav">
            <div class="sidenav-menu-heading">Project</div>
            <a class="nav-link" href="{{url('/admin/home')}}">
                <div class="nav-link-icon"><i data-feather="activity"></i></div>
                Dashboard
            </a>    

            <a class="nav-link" href="{{url('/admin/service')}}">
                <div class="nav-link-icon"><i data-feather="user"></i></div>
                Service
            </a>

            <a class="nav-link" href="{{url('/admin/pages',[1,'edit'])}}">
                <div class="nav-link-icon"><i data-feather="user"></i></div>
                Pages
            </a>

            <a class="nav-link" href="{{url('admin/settings',[1,'edit'])}}">
                <div class="nav-link-icon"><i data-feather="settings"></i></div>
                Settings
            </a>
        </div>
    </div>
    <div class="sidenav-footer">
        <div class="sidenav-footer-content">
            <div class="sidenav-footer-subtitle">Logged in as:</div>
            <div class="sidenav-footer-title">{{ Auth::user()->name }}</div>
        </div>
    </div>
</nav>