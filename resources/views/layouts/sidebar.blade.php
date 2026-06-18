<div id="sidebar-wrapper">
    <!-- Brand -->
    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="fas fa-school"></i>
        </div>
        <h2>SISFO</h2>
        <small>Sistem Informasi Sekolah</small>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        <div class="sidebar-section-title">Menu Utama</div>

        <a href="{{ url('/home') }}"
           class="{{ request()->is('home') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>

        <hr class="sidebar-divider">
        <div class="sidebar-section-title">Manajemen</div>

        <a href="{{ route('users.index') }}"
           class="{{ request()->is('users*') ? 'active' : '' }}">
            <i class="fas fa-users"></i>
            <span>Users</span>
        </a>

        <hr class="sidebar-divider">
        <div class="sidebar-section-title">Akun</div>

        <a href="#" data-toggle="modal" data-target="#logoutModal">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </nav>
</div>
