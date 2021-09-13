<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-light" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <a class="nav-link">
                    <div class="sb-nav-link-icon"></div>
                </a>

                <a class="nav-link {{ mainMenuActive('admin/dashboard') }}" href="{{url('admin')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                    Dashboard
                </a>


                {{-- <div class="sb-sidenav-menu-heading">Driver List</div> --}}

                <a class="nav-link {{ mainMenuActive('admin/driver') }}" href="{{route('admin.driver.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-caret-right"></i></div>
                    Driver List
                </a>
                <a class="nav-link {{ mainMenuActive('admin/change-password') }}"
                    href="{{route('admin.adminChangePassword')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-caret-right"></i></div>
                    Setting
                </a>

                {{-- <a class="nav-link {{ mainMenuActive('admin/score') }}" href="{{route('driverScore')}}">
                <div class="sb-nav-link-icon"><i class="fas fa-caret-right"></i></div>
                User Feedback
                </a> --}}



            </div>
        </div>
        <div class="sb-sidenav-footer">
            <div class="small">Logged in as:</div>
            Super Admin
        </div>
    </nav>
</div>
