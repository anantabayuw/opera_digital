<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Required meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Title Page-->
    <title>@yield('title', 'Dashboard') | Opera Digital - Monitoring Realisasi Anggaran</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Select2 & Bootstrap 5 Theme -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">

    <!-- CoolAdmin Custom Theme CSS (Nuansa Orange) -->
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #f97316 0%, #ea580c 50%, #c2410c 100%);
            --sidebar-bg: #1c1917;
            --sidebar-active: #292524;
            --sidebar-hover: #292524;
            --accent-orange: #f97316;
            --accent-orange-dark: #ea580c;
            --accent-orange-light: #ffedd5;
            --primary-color: #ea580c;
            --primary-hover: #c2410c;
            --accent-blue: #3b82f6;
            --accent-green: #10b981;
            --accent-purple: #8b5cf6;
            --accent-amber: #f59e0b;
            --accent-rose: #f43f5e;
            --bg-light: #fafaf9;
            --card-border: rgba(231, 229, 228, 0.8);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: #292524;
            overflow-x: hidden;
        }

        /* Primary utility overrides for Orange Nuance */
        .text-primary {
            color: #ea580c !important;
        }
        .bg-primary {
            background-color: #ea580c !important;
        }
        .border-primary {
            border-color: #ea580c !important;
        }
        .bg-primary-subtle {
            background-color: #fff7ed !important;
            color: #ea580c !important;
            border-color: #fed7aa !important;
        }
        .btn-primary {
            background: linear-gradient(135deg, #f97316, #ea580c) !important;
            border-color: #ea580c !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.25);
        }
        .btn-primary:hover, .btn-primary:focus {
            background: linear-gradient(135deg, #ea580c, #c2410c) !important;
            border-color: #c2410c !important;
            color: #ffffff !important;
            box-shadow: 0 6px 16px rgba(234, 88, 12, 0.35);
        }
        .btn-outline-primary {
            color: #ea580c !important;
            border-color: #f97316 !important;
        }
        .btn-outline-primary:hover, .btn-outline-primary:active {
            background: linear-gradient(135deg, #f97316, #ea580c) !important;
            border-color: #ea580c !important;
            color: #ffffff !important;
        }

        /* Sidebar Styling */
        .page-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar-wrapper {
            width: 270px;
            background-color: var(--sidebar-bg);
            color: #a8a29e;
            flex-shrink: 0;
            transition: all 0.3s ease;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.12);
        }

        .sidebar-brand {
            padding: 24px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            text-decoration: none;
            color: #ffffff;
        }

        .sidebar-brand .brand-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #f97316, #ea580c);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #fff;
            box-shadow: 0 4px 14px rgba(234, 88, 12, 0.45);
        }

        .sidebar-brand .brand-text h5 {
            font-size: 16px;
            font-weight: 700;
            margin: 0;
            letter-spacing: 0.5px;
            color: #fff;
        }

        .sidebar-brand .brand-text span {
            font-size: 11px;
            color: #fb923c;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .sidebar-menu {
            padding: 20px 12px;
            flex-grow: 1;
            overflow-y: auto;
        }

        .sidebar-heading {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #78716c;
            font-weight: 700;
            padding: 12px 14px 6px;
        }

        .nav-item-custom {
            margin-bottom: 4px;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 11px 16px;
            color: #a8a29e;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .nav-link-custom i {
            font-size: 16px;
            width: 20px;
            text-align: center;
            transition: all 0.2s ease;
        }

        .nav-link-custom:hover {
            color: #ffffff;
            background-color: var(--sidebar-hover);
            transform: translateX(3px);
        }

        .nav-link-custom.active {
            color: #ffffff;
            background: linear-gradient(135deg, #f97316, #ea580c);
            box-shadow: 0 4px 14px rgba(234, 88, 12, 0.4);
            font-weight: 600;
        }

        .nav-link-custom.active i {
            color: #ffffff;
        }

        /* Main Content Wrapper */
        .main-content-wrapper {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* Top Navbar */
        .top-navbar {
            background-color: #ffffff;
            height: 70px;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e7e5e4;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
        }

        .top-navbar .toggle-btn {
            background: none;
            border: none;
            font-size: 20px;
            color: #78716c;
            cursor: pointer;
            padding: 6px 10px;
            border-radius: 8px;
            transition: background 0.2s;
        }

        .top-navbar .toggle-btn:hover {
            background-color: #f5f5f4;
            color: #1c1917;
        }

        .user-dropdown .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #f97316, #ea580c);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 15px;
            box-shadow: 0 4px 10px rgba(234, 88, 12, 0.3);
        }

        /* Main Content Area */
        .content-area {
            padding: 28px;
            flex-grow: 1;
        }

        /* Card Styles */
        .card-custom {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid var(--card-border);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            margin-bottom: 24px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card-custom-header {
            padding: 20px 24px;
            border-bottom: 1px solid #f5f5f4;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-custom-title {
            font-size: 16px;
            font-weight: 700;
            color: #1c1917;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-custom-body {
            padding: 24px;
        }

        /* CoolAdmin Stat Cards */
        .stat-card {
            border-radius: 16px;
            padding: 22px;
            color: #ffffff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
        }

        .stat-card.bg-grad-blue, .stat-card.bg-grad-orange {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 50%, #c2410c 100%);
        }

        .stat-card.bg-grad-green {
            background: linear-gradient(135deg, #10b981 0%, #047857 100%);
        }

        .stat-card.bg-grad-amber {
            background: linear-gradient(135deg, #f59e0b 0%, #b45309 100%);
        }

        .stat-card.bg-grad-purple {
            background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%);
        }

        .stat-card .stat-icon {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 54px;
            opacity: 0.18;
        }

        .stat-card .stat-title {
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            opacity: 0.9;
            margin-bottom: 6px;
        }

        .stat-card .stat-value {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 4px;
            letter-spacing: -0.5px;
        }

        .stat-card .stat-desc {
            font-size: 12px;
            opacity: 0.85;
        }

        /* Buttons */
        .btn-custom-primary {
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: #ffffff;
            border: none;
            padding: 9px 18px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 13.5px;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.28);
        }

        .btn-custom-primary:hover {
            background: linear-gradient(135deg, #ea580c, #c2410c);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(234, 88, 12, 0.38);
        }

        /* Table Styling */
        .table thead th {
            background-color: #fafaf9;
            color: #57534e;
            font-size: 12.5px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            font-weight: 700;
            border-bottom: 1px solid #e7e5e4;
            padding: 14px 16px;
        }

        .table tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            font-size: 13.5px;
            color: #292524;
            border-bottom: 1px solid #f5f5f4;
        }

        .table tbody tr:hover {
            background-color: #fdfaf7;
        }

        /* Modals */
        .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .modal-header {
            border-bottom: 1px solid #f5f5f4;
            padding: 20px 24px;
        }

        .modal-footer {
            border-top: 1px solid #f5f5f4;
            padding: 16px 24px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #292524;
            margin-bottom: 6px;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #d6d3d1;
            padding: 9px 14px;
            font-size: 13.5px;
            transition: all 0.2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: #f97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.2);
        }

        .form-check-input:checked {
            background-color: #ea580c;
            border-color: #ea580c;
        }

        .form-check-input:focus {
            border-color: #f97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.2);
        }

        .nav-pills .nav-link.active, .nav-pills .show > .nav-link {
            background: linear-gradient(135deg, #f97316, #ea580c) !important;
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.3) !important;
        }

        .page-item.active .page-link {
            background-color: #ea580c !important;
            border-color: #ea580c !important;
        }
        .page-link {
            color: #ea580c !important;
        }
        .page-link:hover {
            color: #c2410c !important;
        }

        /* Footer */
        .footer-custom {
            padding: 18px 28px;
            background: #ffffff;
            border-top: 1px solid #e7e5e4;
            font-size: 13px;
            color: #78716c;
        }

        /* Select2 Bootstrap 5 Custom Styling */
        .select2-container--bootstrap-5 .select2-selection {
            border-radius: 10px !important;
            border-color: #d6d3d1 !important;
            font-size: 13.5px !important;
            min-height: 42px !important;
            padding: 5px 8px !important;
        }
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            color: #292524 !important;
            padding-left: 6px !important;
            line-height: 30px !important;
        }
        .select2-container--bootstrap-5.select2-container--focus .select2-selection,
        .select2-container--bootstrap-5.select2-container--open .select2-selection {
            border-color: #f97316 !important;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.2) !important;
        }
        .select2-container--bootstrap-5 .select2-dropdown {
            border-radius: 12px !important;
            border: 1px solid #e7e5e4 !important;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
            overflow: hidden;
            z-index: 1055;
        }
        .select2-container--bootstrap-5 .select2-dropdown .select2-search .select2-search__field {
            border-radius: 8px !important;
            border: 1px solid #d6d3d1 !important;
            font-size: 13px !important;
            padding: 8px 12px !important;
        }
        .select2-container--bootstrap-5 .select2-dropdown .select2-results__option {
            font-size: 13px !important;
            padding: 8px 14px !important;
        }
        .select2-container--bootstrap-5 .select2-dropdown .select2-results__option--highlighted[aria-selected] {
            background: linear-gradient(135deg, #f97316, #ea580c) !important;
            color: #ffffff !important;
        }

        /* SweetAlert2 Toast Customization (Top Right) */
        .swal2-container.swal2-top-end {
            top: 20px !important;
            right: 20px !important;
            z-index: 9999 !important;
        }
        .swal2-popup.swal2-toast {
            background: #ffffff !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12), 0 1px 3px rgba(0, 0, 0, 0.08) !important;
            border-radius: 14px !important;
            padding: 12px 16px !important;
            border: 1px solid #e7e5e4 !important;
            display: flex !important;
            align-items: center !important;
        }
        .swal2-popup.swal2-toast .swal2-title {
            font-size: 13.5px !important;
            font-weight: 600 !important;
            color: #1c1917 !important;
            margin: 0 !important;
            padding: 0 !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
        .swal2-popup.swal2-toast .swal2-html-container {
            font-size: 13px !important;
            color: #57534e !important;
            margin: 4px 0 0 0 !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
        .swal2-popup.swal2-toast .swal2-icon {
            margin: 0 12px 0 0 !important;
            transform: scale(0.85);
        }
        .swal2-popup.swal2-toast .swal2-timer-progress-bar {
            background: #ea580c !important;
        }

        /* Mobile responsive toggle */
        @media (max-width: 991.98px) {
            .sidebar-wrapper {
                position: fixed;
                left: -270px;
                top: 0;
                bottom: 0;
            }
            .sidebar-wrapper.show {
                left: 0;
            }
            .sidebar-backdrop {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
            }
            .sidebar-backdrop.show {
                display: block;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <div class="page-wrapper">
        <!-- Sidebar Backdrop (Mobile) -->
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- Sidebar Navigation -->
        @include('layouts.sidebar')

        <!-- Main Wrapper -->
        <div class="main-content-wrapper">
            <!-- Header Top Navigation -->
            @include('layouts.header')

            <!-- Main Content Area -->
            <main class="content-area">
                <!-- Yield Content -->
                @yield('content')
            </main>

            <!-- Footer -->
            @include('layouts.footer')
        </div>
    </div>

    <!-- Core Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Global Helpers & Toggle Script -->
    <script>
        $(document).ready(function() {
            // Sidebar Toggle on Mobile
            $('#sidebarToggle, #sidebarBackdrop').on('click', function() {
                $('#sidebar').toggleClass('show');
                $('#sidebarBackdrop').toggleClass('show');
            });

            // Initialize Select2 dropdowns
            if ($.fn.select2) {
                $('.select2').each(function() {
                    let placeholder = $(this).data('placeholder') || '-- Pilih Data --';
                    let allowClear = $(this).data('allow-clear') !== undefined ? $(this).data('allow-clear') : true;
                    $(this).select2({
                        theme: 'bootstrap-5',
                        width: '100%',
                        placeholder: placeholder,
                        allowClear: allowClear
                    });
                });
            }

            // Suppress DataTables alert popups globally and handle empty states gracefully
            if ($.fn.dataTable) {
                $.fn.dataTable.ext.errMode = 'none';
                $('.datatable').each(function() {
                    if (!$.fn.DataTable.isDataTable(this)) {
                        $(this).DataTable({
                            responsive: true,
                            language: {
                                search: "Cari:",
                                lengthMenu: "Tampilkan _MENU_ data per halaman",
                                zeroRecords: "Tidak ada data ditemukan",
                                emptyTable: "Tidak ada data ditemukan",
                                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ total data",
                                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                                infoFiltered: "(disaring dari _MAX_ total data)",
                                paginate: {
                                    first: "Pertama",
                                    last: "Terakhir",
                                    next: "<i class='fa-solid fa-chevron-right'></i>",
                                    previous: "<i class='fa-solid fa-chevron-left'></i>"
                                }
                            }
                        });
                    }
                });
            }

            // Global SweetAlert Confirm Delete
            $(document).on('click', '.btn-delete-confirm', function(e) {
                e.preventDefault();
                let form = $(this).closest('form');
                let title = $(this).data('title') || 'Data ini';
                
                Swal.fire({
                    title: 'Apakah Anda Yakin?',
                    text: `${title} akan dihapus secara permanen!`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: '<i class="fa-solid fa-trash me-1"></i> Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-4'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Global SweetAlert2 Toast Mixin (Top-Right)
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });
        window.Toast = Toast;

        // Session Flash Notifications via SweetAlert2 Toast (Top-Right)
        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: @json(session('success'))
            });
        @endif

        @if(session('error'))
            Toast.fire({
                icon: 'error',
                title: @json(session('error'))
            });
        @endif

        @if(session('warning'))
            Toast.fire({
                icon: 'warning',
                title: @json(session('warning'))
            });
        @endif

        @if(session('info'))
            Toast.fire({
                icon: 'info',
                title: @json(session('info'))
            });
        @endif

        @if(session('status'))
            Toast.fire({
                icon: 'info',
                title: @json(session('status'))
            });
        @endif

        @if($errors->any())
            Toast.fire({
                icon: 'error',
                html: '<div style="text-align: left; font-size: 13px;">{!! implode("<br>", array_map(function($e) { return "• " . addslashes(e($e)); }, $errors->all())) !!}</div>'
            });
        @endif

        // Helper currency formatting
        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
        }

        // Helper toggle password visibility
        function togglePasswordVisibility(fieldId, btnElement) {
            const input = document.getElementById(fieldId);
            const icon = btnElement ? btnElement.querySelector('i') : null;
            if (input) {
                if (input.type === 'password') {
                    input.type = 'text';
                    if (icon) {
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    }
                } else {
                    input.type = 'password';
                    if (icon) {
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                }
            }
        }
    </script>

    @stack('scripts')
</body>
</html>
