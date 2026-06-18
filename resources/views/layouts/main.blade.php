<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistem Informasi Sekolah">
    <meta name="author" content="Sisfo">
    <title>Sisfo – @yield('judul')</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">

    <style>
        /* ===== BASE ===== */
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f4f6fb;
        }

        /* ===== SIDEBAR ===== */
        #wrapper { display: flex; }

        #sidebar-wrapper {
            width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, #4e54c8 0%, #8f94fb 100%);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            transition: width 0.3s ease;
            box-shadow: 4px 0 15px rgba(78,84,200,0.25);
        }

        #sidebar-wrapper.toggled { width: 0; overflow: hidden; }

        .sidebar-brand {
            padding: 1.5rem 1rem;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }
        .sidebar-brand .brand-icon {
            font-size: 2rem;
            color: white;
            margin-bottom: 0.5rem;
        }
        .sidebar-brand h2 {
            color: white;
            font-size: 1.4rem;
            font-weight: 800;
            letter-spacing: 2px;
            margin: 0;
        }
        .sidebar-brand small {
            color: rgba(255,255,255,0.7);
            font-size: 0.7rem;
            letter-spacing: 1px;
        }

        .sidebar-nav { padding: 1rem 0; }

        .sidebar-section-title {
            color: rgba(255,255,255,0.5);
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 0.75rem 1.5rem 0.25rem;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            color: white;
            background: rgba(255,255,255,0.15);
            border-left-color: white;
        }
        .sidebar-nav a i {
            width: 20px;
            margin-right: 0.75rem;
            font-size: 0.85rem;
        }

        .sidebar-divider {
            border-top: 1px solid rgba(255,255,255,0.15);
            margin: 0.5rem 1rem;
        }

        /* ===== CONTENT WRAPPER ===== */
        #content-wrapper {
            margin-left: 250px;
            width: calc(100% - 250px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease, width 0.3s ease;
        }
        #content-wrapper.expanded {
            margin-left: 0;
            width: 100%;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            padding: 0 1.5rem;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
        }
        .topbar-left { display: flex; align-items: center; gap: 1rem; }
        .topbar-right { display: flex; align-items: center; gap: 0.75rem; }

        .btn-toggle-sidebar {
            background: none;
            border: none;
            color: #6c757d;
            font-size: 1.1rem;
            cursor: pointer;
            padding: 0.4rem 0.6rem;
            border-radius: 0.4rem;
            transition: all 0.2s;
        }
        .btn-toggle-sidebar:hover { background: #f0f0f0; color: #4e54c8; }

        .topbar-page-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #3d3d5c;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            cursor: pointer;
            padding: 0.4rem 0.75rem;
            border-radius: 2rem;
            transition: all 0.2s;
        }
        .user-info:hover { background: #f4f6fb; }
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 0.85rem;
        }
        .user-name {
            font-size: 0.875rem;
            font-weight: 700;
            color: #3d3d5c;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content { padding: 1.5rem; flex: 1; }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .page-title {
            font-size: 1.4rem;
            font-weight: 800;
            color: #3d3d5c;
            margin: 0;
        }
        .breadcrumb-custom {
            font-size: 0.8rem;
            color: #9a9ab0;
            margin: 0.2rem 0 0;
        }
        .breadcrumb-custom a { color: #4e54c8; text-decoration: none; }

        /* ===== CARDS ===== */
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }
        .card-header {
            background: white;
            border-bottom: 1px solid #f0f2f8;
            border-radius: 1rem 1rem 0 0 !important;
            padding: 1rem 1.5rem;
        }
        .card-body { padding: 1.5rem; }

        /* ===== FOOTER ===== */
        .main-footer {
            background: white;
            border-top: 1px solid #f0f2f8;
            padding: 1rem 1.5rem;
            text-align: center;
            color: #9a9ab0;
            font-size: 0.8rem;
        }

        /* ===== BADGES & BUTTONS ===== */
        .badge-level {
            padding: 0.3rem 0.7rem;
            border-radius: 2rem;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .badge-admin { background: #e8eaff; color: #4e54c8; }
        .badge-guru  { background: #e8fff5; color: #00b894; }
        .badge-staff { background: #fff8e8; color: #fdcb6e; }

        .btn-primary {
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            border: none;
            border-radius: 0.5rem;
            font-weight: 700;
            transition: all 0.2s;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(78,84,200,0.4);
            background: linear-gradient(135deg, #3d44c0, #7b82f9);
        }
        .btn-success { border-radius: 0.5rem; font-weight: 600; }
        .btn-danger  { border-radius: 0.5rem; font-weight: 600; }
        .btn-warning { border-radius: 0.5rem; font-weight: 600; }

        /* ===== FORMS ===== */
        .form-control {
            border-radius: 0.5rem;
            border: 2px solid #e9ecef;
            padding: 0.6rem 1rem;
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: #4e54c8;
            box-shadow: 0 0 0 0.2rem rgba(78,84,200,0.15);
        }
        .select2-container--default .select2-selection--multiple {
            border: 2px solid #e9ecef;
            border-radius: 0.5rem;
            min-height: 42px;
        }
        .select2-container--default.select2-container--focus .select2-selection--multiple {
            border-color: #4e54c8;
        }

        /* ===== TABLE ===== */
        .table thead th {
            border-top: none;
            border-bottom: 2px solid #f0f2f8;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #9a9ab0;
            padding: 0.75rem 1rem;
        }
        .table tbody td {
            vertical-align: middle;
            padding: 0.875rem 1rem;
            border-color: #f8f9fc;
            font-size: 0.875rem;
        }

        /* ===== ALERT ===== */
        .alert {
            border: none;
            border-radius: 0.75rem;
            border-left: 4px solid;
        }
        .alert-success { border-left-color: #00b894; background: #e8fff5; color: #00695c; }
        .alert-danger  { border-left-color: #e74c3c; background: #ffeaea; color: #b71c1c; }

        /* ===== SCROLL TO TOP ===== */
        .scroll-top {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(78,84,200,0.4);
            transition: all 0.2s;
            opacity: 0;
            visibility: hidden;
        }
        .scroll-top.visible { opacity: 1; visibility: visible; }
        .scroll-top:hover { transform: translateY(-3px); color: white; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            #sidebar-wrapper { width: 0; }
            #sidebar-wrapper.mobile-open { width: 250px; }
            #content-wrapper { margin-left: 0; width: 100%; }
        }
    </style>

    @yield('styles')
</head>
<body id="page-top">

<div id="wrapper">
    <!-- Sidebar -->
    @include('layouts.sidebar')

    <!-- Content Wrapper -->
    <div id="content-wrapper">
        <!-- Topbar -->
        @include('layouts.topbar')

        <!-- Main Content -->
        <div class="main-content">
            <div class="page-header">
                <div>
                    <h1 class="page-title">@yield('judul')</h1>
                    <div class="breadcrumb-custom">
                        <a href="{{ url('/home') }}">Dashboard</a> /
                        <span>@yield('judul')</span>
                    </div>
                </div>
                @yield('header-action')
            </div>

            @yield('konten')
        </div>

        <!-- Footer -->
        <footer class="main-footer">
            &copy; {{ date('Y') }} <strong>Sisfo</strong> – Sistem Informasi Sekolah. All rights reserved.
        </footer>
    </div>
</div>

<!-- Scroll to Top -->
<a href="#page-top" class="scroll-top" id="scrollTop">
    <i class="fas fa-angle-up"></i>
</a>

<!-- Logout Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 1rem; border: none;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-weight-bold text-danger">
                    <i class="fas fa-sign-out-alt mr-2"></i> Konfirmasi Keluar
                </h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body text-muted">
                Apakah Anda yakin ingin keluar dari aplikasi Sisfo?
            </div>
            <div class="modal-footer border-0 pt-0">
                <button class="btn btn-light btn-sm" type="button" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Batal
                </button>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-danger btn-sm">
                        <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    // Toggle Sidebar
    document.getElementById('sidebarToggle').addEventListener('click', function () {
        const sidebar = document.getElementById('sidebar-wrapper');
        const content = document.getElementById('content-wrapper');
        sidebar.classList.toggle('toggled');
        content.classList.toggle('expanded');
    });

    // Mobile Sidebar Toggle
    const mobileToggle = document.getElementById('sidebarToggleMobile');
    if (mobileToggle) {
        mobileToggle.addEventListener('click', function () {
            document.getElementById('sidebar-wrapper').classList.toggle('mobile-open');
        });
    }

    // Scroll to Top
    window.addEventListener('scroll', function () {
        const btn = document.getElementById('scrollTop');
        btn.classList.toggle('visible', window.scrollY > 200);
    });

    document.getElementById('scrollTop').addEventListener('click', function (e) {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Select2
    $(document).ready(function () {
        $('.select2-multiple').select2({
            placeholder: "Pilih Level",
            allowClear: true
        });

        // DataTables auto-init
        if ($('#dataTable').length) {
            $('#dataTable').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                },
                responsive: true
            });
        }
    });
</script>

@yield('scripts')
</body>
</html>
