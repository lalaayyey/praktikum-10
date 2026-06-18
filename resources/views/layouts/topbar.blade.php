<nav class="topbar">
    <div class="topbar-left">
        <!-- Sidebar Toggle (Desktop) -->
        <button id="sidebarToggle" class="btn-toggle-sidebar" title="Toggle Sidebar">
            <i class="fas fa-bars"></i>
        </button>
        <!-- Mobile Toggle -->
        <button id="sidebarToggleMobile" class="btn-toggle-sidebar d-md-none" title="Menu">
            <i class="fas fa-bars"></i>
        </button>
        <span class="topbar-page-title d-none d-sm-inline">
            @yield('judul', 'Dashboard')
        </span>
    </div>

    <div class="topbar-right">
        @if(\Auth::check())
            <!-- Notification Bell (dekoratif) -->
            <div style="position:relative; cursor:pointer; color:#9a9ab0; font-size:1rem;">
                <i class="fas fa-bell"></i>
            </div>

            <!-- User Dropdown -->
            <div class="dropdown">
                <div class="user-info" id="userDropdown" data-toggle="dropdown"
                     aria-haspopup="true" aria-expanded="false">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="d-none d-md-block">
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div style="font-size:0.7rem; color:#9a9ab0; margin-top:-2px;">
                            @if(Auth::user()->level)
                                @foreach(json_decode(Auth::user()->level) as $lvl)
                                    <span>{{ $lvl }}</span>
                                @endforeach
                            @endif
                        </div>
                    </div>
                    <i class="fas fa-chevron-down" style="font-size:0.7rem; color:#9a9ab0; margin-left:0.25rem;"></i>
                </div>

                <div class="dropdown-menu dropdown-menu-right shadow animated"
                     style="border-radius:0.75rem; border:none; min-width:180px; padding:0.5rem;">
                    <div class="dropdown-item-text py-2 px-3">
                        <div style="font-weight:700; font-size:0.875rem; color:#3d3d5c;">{{ Auth::user()->name }}</div>
                        <div style="font-size:0.75rem; color:#9a9ab0;">{{ Auth::user()->email }}</div>
                    </div>
                    <div class="dropdown-divider my-1"></div>
                    <a class="dropdown-item" href="#" style="font-size:0.875rem;">
                        <i class="fas fa-user fa-sm mr-2 text-muted"></i> Profil
                    </a>
                    <a class="dropdown-item" href="#" style="font-size:0.875rem;">
                        <i class="fas fa-cog fa-sm mr-2 text-muted"></i> Pengaturan
                    </a>
                    <div class="dropdown-divider my-1"></div>
                    <a class="dropdown-item text-danger" href="#" data-toggle="modal"
                       data-target="#logoutModal" style="font-size:0.875rem;">
                        <i class="fas fa-sign-out-alt fa-sm mr-2"></i> Logout
                    </a>
                </div>
            </div>
        @endif
    </div>
</nav>
