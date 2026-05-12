<header class="main-header">

    <div class="header-left">
        <button class="btn-hamburger" onclick="openMobileSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        <div>
            <div class="header-title">@yield('page_title', 'Dashboard')</div>
            <div class="header-breadcrumb">@yield('breadcrumb', 'Overview')</div>
        </div>
    </div>

    <div class="header-right">

        {{-- <div class="header-search">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search...">
        </div> --}}

        <button class="btn-icon" onclick="toggleTheme()" title="Toggle Theme">
            <i class="fas fa-moon" id="themeIcon"></i>
        </button>

        <button class="btn-icon">
            <i class="far fa-bell"></i>
            <span class="notif-badge"></span>
        </button>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}" id="logoutForm">
            @csrf
            <button type="submit" class="btn-icon" title="Logout">
                <i class="fas fa-sign-out-alt"></i>
            </button>
        </form>

    </div>

</header>