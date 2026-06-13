<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - PixoraCo Admin</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Toastr CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --header-height: 70px;
            --navbar-height: 50px;
            --total-header-height: 120px;
            --primary-color: #0f172a;
            --primary-hover: #1e293b;
            --accent-color: #3b82f6;
            --accent-hover: #2563eb;
            --accent-light: rgba(59, 130, 246, 0.1);
            --secondary-color: #64748b;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --info-color: #06b6d4;
            --body-bg: #f8fafc;
            --text-color: #1e293b;
            --text-muted: #64748b;
            --text-light: #94a3b8;
            --card-bg: #ffffff;
            --border-color: #e2e8f0;
            --input-bg: #ffffff;
            --input-border: #cbd5e1;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --transition-fast: 0.15s ease;
            --transition-normal: 0.25s ease;
            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 14px;
            --radius-xl: 20px;
        }

        [data-theme="dark"] {
            --body-bg: #0f172a;
            --text-color: #f1f5f9;
            --text-muted: #94a3b8;
            --text-light: #64748b;
            --card-bg: #1e293b;
            --border-color: #334155;
            --input-bg: #1e293b;
            --input-border: #475569;
            --primary-color: #1e293b;
            --primary-hover: #334155;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--body-bg);
            color: var(--text-color);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* ==================== TOP HEADER BAR ==================== */
        .admin-top-bar {
            height: var(--header-height);
            background: var(--primary-color);
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1050;
        }

        .admin-top-bar .brand {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .admin-top-bar .brand img {
            height: 32px;
            filter: brightness(0) invert(1);
        }

        .admin-top-bar .brand-text {
            color: rgba(255, 255, 255, 0.6);
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .admin-top-bar .search-box {
            position: relative;
            width: 400px;
            margin-left: 40px;
        }

        .admin-top-bar .search-box input {
            width: 100%;
            padding: 10px 16px 10px 44px;
            border: none;
            background: rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-lg);
            font-size: 14px;
            color: #fff;
            transition: all var(--transition-fast);
        }

        .admin-top-bar .search-box input:focus {
            background: rgba(255, 255, 255, 0.15);
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
        }

        .admin-top-bar .search-box input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .admin-top-bar .search-box i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.5);
        }

        .admin-top-bar .header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .admin-top-bar .btn-icon {
            width: 42px;
            height: 42px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.7);
            background: transparent;
            border: none;
            position: relative;
            cursor: pointer;
            transition: all var(--transition-fast);
        }

        .admin-top-bar .btn-icon:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .admin-top-bar .btn-icon i {
            font-size: 20px;
        }

        .admin-top-bar .badge-notification {
            position: absolute;
            top: 6px;
            right: 6px;
            min-width: 18px;
            height: 18px;
            background: var(--danger-color);
            border-radius: 9px;
            font-size: 10px;
            font-weight: 600;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 5px;
        }

        .admin-top-bar .user-menu {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 6px 12px 6px 6px;
            border-radius: var(--radius-lg);
            cursor: pointer;
            transition: background var(--transition-fast);
            margin-left: 8px;
            text-decoration: none;
        }

        .admin-top-bar .user-menu:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .admin-top-bar .user-menu .avatar {
            width: 38px;
            height: 38px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, var(--accent-color), #8b5cf6);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
        }

        .admin-top-bar .user-menu .user-info {
            text-align: left;
        }

        .admin-top-bar .user-menu .user-name {
            color: #fff;
            font-weight: 600;
            font-size: 14px;
            line-height: 1.2;
        }

        .admin-top-bar .user-menu .user-role {
            color: rgba(255, 255, 255, 0.5);
            font-size: 12px;
        }

        .admin-top-bar .user-menu .dropdown-toggle::after {
            display: none;
        }

        /* ==================== NOTIFICATION BELL ANIMATION ==================== */
        @keyframes bellRing {
            0% { transform: rotate(0); }
            10% { transform: rotate(15deg); }
            20% { transform: rotate(-15deg); }
            30% { transform: rotate(10deg); }
            40% { transform: rotate(-10deg); }
            50% { transform: rotate(5deg); }
            60% { transform: rotate(-5deg); }
            70% { transform: rotate(2deg); }
            80% { transform: rotate(-2deg); }
            90% { transform: rotate(0); }
            100% { transform: rotate(0); }
        }

        .bell-ringing {
            animation: bellRing 0.8s ease-in-out;
        }

        @keyframes bellPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }

        .bell-pulse {
            animation: bellPulse 0.5s ease-in-out 3;
        }

        /* ==================== NOTIFICATION DROPDOWN ==================== */
        .notification-dropdown {
            padding: 0 !important;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-xl);
            border-radius: var(--radius-lg) !important;
        }

        .notification-dropdown .dropdown-header {
            background: linear-gradient(135deg, var(--card-bg), var(--body-bg));
        }

        .notification-dropdown .notification-item {
            transition: all var(--transition-fast);
        }

        .notification-dropdown .notification-item:hover {
            background: var(--accent-light) !important;
        }

        .notification-dropdown .notification-item.new-order {
            background: rgba(16, 185, 129, 0.08);
            border-left: 3px solid var(--success-color);
        }

        .notification-dropdown .icon-circle {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .notification-dropdown .dropdown-footer {
            background: var(--body-bg);
        }

        .bg-success-subtle {
            background-color: rgba(16, 185, 129, 0.15) !important;
        }

        .bg-secondary-subtle {
            background-color: rgba(100, 116, 139, 0.15) !important;
        }

        /* ==================== HORIZONTAL NAVBAR ==================== */
        .admin-navbar {
            height: var(--navbar-height);
            background: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            position: fixed;
            top: var(--header-height);
            left: 0;
            right: 0;
            z-index: 1040;
            display: flex;
            align-items: center;
            padding: 0 24px;
            box-shadow: var(--shadow-sm);
        }

        .admin-navbar .nav-menu {
            display: flex;
            align-items: center;
            gap: 4px;
            list-style: none;
            margin: 0;
            padding: 0;
            height: 100%;
        }

        .admin-navbar .nav-item {
            height: 100%;
            position: relative;
        }

        .admin-navbar .nav-link {
            display: flex;
            align-items: center;
            gap: 8px;
            height: 100%;
            padding: 0 16px;
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all var(--transition-fast);
            position: relative;
            white-space: nowrap;
        }

        .admin-navbar .nav-link i {
            font-size: 16px;
            transition: all var(--transition-fast);
        }

        /* Navigation Icon Colors */
        .nav-icon-primary { color: #3b82f6 !important; }
        .nav-icon-purple { color: #8b5cf6 !important; }
        .nav-icon-orange { color: #f97316 !important; }
        .nav-icon-success { color: #10b981 !important; }
        .nav-icon-cyan { color: #06b6d4 !important; }
        .nav-icon-indigo { color: #6366f1 !important; }
        .nav-icon-teal { color: #14b8a6 !important; }
        .nav-icon-info { color: #0ea5e9 !important; }
        .nav-icon-secondary { color: #6b7280 !important; }

        .admin-navbar .nav-link:hover i,
        .admin-navbar .nav-link.active i {
            transform: scale(1.1);
        }

        .admin-navbar .nav-link:hover {
            color: var(--accent-color);
            background: var(--accent-light);
        }

        .admin-navbar .nav-link.active {
            color: var(--accent-color);
        }

        .admin-navbar .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 16px;
            right: 16px;
            height: 2px;
            background: var(--accent-color);
            border-radius: 2px 2px 0 0;
        }

        .admin-navbar .nav-link .badge {
            font-size: 10px;
            padding: 3px 6px;
            border-radius: 10px;
            font-weight: 700;
            margin-left: 4px;
        }

        /* Mega Menu Dropdown */
        .admin-navbar .dropdown-menu {
            min-width: 220px;
            padding: 8px;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xl);
            background: var(--card-bg);
            animation: dropdownFade 0.2s ease;
            margin-top: 0 !important;
        }

        @keyframes dropdownFade {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .admin-navbar .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            color: var(--text-color);
            font-size: 13px;
            font-weight: 500;
            border-radius: var(--radius-md);
            transition: all var(--transition-fast);
        }

        .admin-navbar .dropdown-item i {
            font-size: 16px;
            color: var(--text-muted);
            width: 20px;
            text-align: center;
        }

        .admin-navbar .dropdown-item:hover {
            background: var(--accent-light);
            color: var(--accent-color);
        }

        .admin-navbar .dropdown-item:hover i {
            color: var(--accent-color);
        }

        .admin-navbar .dropdown-item.active {
            background: var(--accent-light);
            color: var(--accent-color);
        }

        .admin-navbar .dropdown-item.active i {
            color: var(--accent-color);
        }

        .admin-navbar .dropdown-divider {
            margin: 6px 0;
            border-color: var(--border-color);
        }

        /* Quick Actions on Right */
        .admin-navbar .nav-actions {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-navbar .btn-view-site {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: var(--primary-color);
            color: #fff;
            border-radius: var(--radius-md);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all var(--transition-fast);
        }

        .admin-navbar .btn-view-site:hover {
            background: var(--primary-hover);
            color: #fff;
            transform: translateY(-1px);
        }

        /* ==================== MAIN CONTENT ==================== */
        .admin-main {
            margin-top: var(--total-header-height);
            min-height: calc(100vh - var(--total-header-height));
            display: flex;
            flex-direction: column;
        }

        .admin-content {
            flex: 1 0 auto;
            padding: 28px;
            max-width: 1600px;
            margin: 0 auto;
            width: 100%;
        }

        /* ==================== GLASSMORPHISM CARDS ==================== */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            transition: transform var(--transition-normal), box-shadow var(--transition-normal);
        }

        .card:hover {
            box-shadow: var(--shadow-md);
        }

        .card-header {
            border-bottom: 1px solid var(--border-color);
            background: transparent !important;
            padding: 16px 20px;
            font-weight: 600;
        }

        .card-footer {
            border-top: 1px solid var(--border-color);
            background: transparent !important;
            padding: 16px 20px;
        }

        /* ==================== PAGE HEADER ==================== */
        .page-header {
            margin-bottom: 24px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .page-header h1 {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
            color: var(--text-color);
        }

        .page-header .breadcrumb {
            margin: 6px 0 0 0;
            font-size: 13px;
        }

        .page-header .breadcrumb-item a {
            color: var(--text-muted);
            text-decoration: none;
            transition: color var(--transition-fast);
        }

        .page-header .breadcrumb-item a:hover {
            color: var(--accent-color);
        }

        .page-header .breadcrumb-item.active {
            color: var(--text-light);
        }

        /* ==================== STAT CARDS ==================== */
        .stat-card {
            padding: 24px;
            position: relative;
            overflow: hidden;
            border-radius: var(--radius-lg);
        }

        .stat-card .stat-icon {
            width: 52px;
            height: 52px;
            min-width: 52px;
            border-radius: var(--radius-md);
            display: flex !important;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: transform var(--transition-normal);
        }

        .stat-card .stat-icon i {
            font-size: 24px !important;
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.1);
        }

        .stat-card .stat-value {
            font-size: 28px;
            font-weight: 800;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .stat-card .stat-label {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 500;
        }

        .stat-card.gradient-primary { background: linear-gradient(135deg, rgba(59, 130, 246, 0.08) 0%, rgba(59, 130, 246, 0.02) 100%); }
        .stat-card.gradient-success { background: linear-gradient(135deg, rgba(16, 185, 129, 0.08) 0%, rgba(16, 185, 129, 0.02) 100%); }
        .stat-card.gradient-warning { background: linear-gradient(135deg, rgba(245, 158, 11, 0.08) 0%, rgba(245, 158, 11, 0.02) 100%); }
        .stat-card.gradient-danger { background: linear-gradient(135deg, rgba(239, 68, 68, 0.08) 0%, rgba(239, 68, 68, 0.02) 100%); }
        .stat-card.gradient-info { background: linear-gradient(135deg, rgba(6, 182, 212, 0.08) 0%, rgba(6, 182, 212, 0.02) 100%); }

        /* Stat Icon Color Overrides - Daha belirgin arka plan */
        .stat-icon.bg-primary.bg-opacity-15 {
            background-color: rgba(59, 130, 246, 0.2) !important;
        }
        .stat-icon.bg-success.bg-opacity-15 {
            background-color: rgba(16, 185, 129, 0.2) !important;
        }
        .stat-icon.bg-warning.bg-opacity-15 {
            background-color: rgba(245, 158, 11, 0.2) !important;
        }
        .stat-icon.bg-danger.bg-opacity-15 {
            background-color: rgba(239, 68, 68, 0.2) !important;
        }
        .stat-icon.bg-info.bg-opacity-15 {
            background-color: rgba(6, 182, 212, 0.2) !important;
        }

        /* Stat Icon Text Colors - Daha koyu/belirgin */
        .stat-icon.text-primary {
            color: #2563eb !important;
        }
        .stat-icon.text-success {
            color: #059669 !important;
        }
        .stat-icon.text-warning {
            color: #d97706 !important;
        }
        .stat-icon.text-danger {
            color: #dc2626 !important;
        }
        .stat-icon.text-info {
            color: #0891b2 !important;
        }

        /* ==================== AVATAR ==================== */
        .avatar {
            width: 40px;
            height: 40px;
            min-width: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }

        .avatar-lg {
            width: 52px;
            height: 52px;
            min-width: 52px;
            font-size: 18px;
        }

        .avatar-xl {
            width: 72px;
            height: 72px;
            min-width: 72px;
            font-size: 24px;
        }

        /* ==================== ICON CIRCLE HELPER ==================== */
        .icon-circle-wrapper {
            width: 52px;
            height: 52px;
            min-width: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* ==================== MODERN TABLES ==================== */
        .table {
            margin: 0;
            color: var(--text-color);
        }

        .table thead th {
            border-bottom: 2px solid var(--border-color);
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            padding: 14px 16px;
            background: transparent;
        }

        .table tbody tr {
            transition: all var(--transition-fast);
        }

        .table tbody tr:hover {
            background: var(--accent-light) !important;
        }

        .table tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-color);
        }

        /* Sortable Table */
        .admin-sortable-table thead th.sortable {
            cursor: pointer;
            user-select: none;
            transition: all var(--transition-fast);
        }

        .admin-sortable-table thead th.sortable:hover {
            background: var(--accent-light);
            color: var(--accent-color);
        }

        .admin-sortable-table thead th.sortable a {
            color: inherit;
            white-space: nowrap;
        }

        .admin-sortable-table thead th.sortable a:hover {
            color: var(--accent-color);
        }

        .admin-sortable-table thead th.sortable.sorted {
            background: var(--accent-light);
            color: var(--accent-color);
        }

        .admin-sortable-table thead th.sortable.sorted a {
            color: var(--accent-color);
        }

        /* ==================== MODERN FORMS ==================== */
        .form-control,
        .form-select {
            background-color: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: var(--radius-md);
            color: var(--text-color);
            padding: 10px 14px;
            font-size: 14px;
            transition: all var(--transition-fast);
        }

        .form-control:focus,
        .form-select:focus {
            background-color: var(--input-bg);
            color: var(--text-color);
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px var(--accent-light);
            outline: none;
        }

        .form-control::placeholder {
            color: var(--text-light);
        }

        .form-label {
            font-weight: 600;
            font-size: 13px;
            color: var(--text-color);
            margin-bottom: 8px;
        }

        /* Form Check */
        .form-check-input {
            width: 18px;
            height: 18px;
            border: 2px solid var(--input-border);
            border-radius: 4px;
            transition: all var(--transition-fast);
        }

        .form-check-input:checked {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
        }

        .form-check-input:focus {
            box-shadow: 0 0 0 3px var(--accent-light);
        }

        /* ==================== MODERN BUTTONS ==================== */
        .btn {
            font-weight: 600;
            padding: 10px 20px;
            border-radius: var(--radius-md);
            transition: all var(--transition-fast);
            font-size: 14px;
        }

        .btn-primary {
            background: var(--accent-color);
            border-color: var(--accent-color);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
            border-color: var(--accent-hover);
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }

        .btn-outline-primary {
            border: 1px solid var(--accent-color);
            color: var(--accent-color);
        }

        .btn-outline-primary:hover {
            background: var(--accent-color);
            border-color: var(--accent-color);
            color: #fff;
        }

        .btn-success {
            background: var(--success-color);
            border-color: var(--success-color);
        }

        .btn-success:hover {
            background: #059669;
            border-color: #059669;
        }

        .btn-danger {
            background: var(--danger-color);
            border-color: var(--danger-color);
        }

        .btn-danger:hover {
            background: #dc2626;
            border-color: #dc2626;
        }

        .btn-warning {
            background: var(--warning-color);
            border-color: var(--warning-color);
            color: #fff;
        }

        .btn-warning:hover {
            background: #d97706;
            border-color: #d97706;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }

        .btn-lg {
            padding: 14px 28px;
            font-size: 16px;
        }

        /* ==================== BADGES ==================== */
        .badge {
            font-weight: 600;
            padding: 5px 10px;
            border-radius: var(--radius-sm);
            font-size: 11px;
            letter-spacing: 0.3px;
        }

        .badge-status {
            padding: 6px 12px;
            border-radius: var(--radius-sm);
            font-size: 12px;
            font-weight: 600;
        }

        /* ==================== MODERN FOOTER ==================== */
        .admin-footer {
            flex-shrink: 0;
            padding: 20px 28px;
            background: var(--card-bg);
            border-top: 1px solid var(--border-color);
            font-size: 13px;
            color: var(--text-muted);
            margin-top: auto;
        }

        .admin-footer a {
            color: var(--accent-color);
            text-decoration: none;
        }

        .admin-footer a:hover {
            color: var(--accent-hover);
        }

        /* ==================== DROPDOWN ==================== */
        .dropdown-menu {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-lg);
            padding: 8px;
        }

        .dropdown-item {
            color: var(--text-color);
            padding: 10px 14px;
            border-radius: var(--radius-sm);
            font-size: 14px;
            transition: all var(--transition-fast);
        }

        .dropdown-item:hover {
            background: var(--accent-light);
            color: var(--accent-color);
        }

        .dropdown-item i {
            margin-right: 10px;
            width: 18px;
            text-align: center;
        }

        /* ==================== MODAL ==================== */
        .modal-content {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
        }

        .modal-header {
            border-bottom: 1px solid var(--border-color);
            padding: 20px 24px;
        }

        .modal-body {
            padding: 24px;
        }

        .modal-footer {
            border-top: 1px solid var(--border-color);
            padding: 16px 24px;
        }

        /* ==================== ALERTS ==================== */
        .alert {
            border: none;
            border-radius: var(--radius-md);
            padding: 14px 18px;
            font-size: 14px;
        }

        .alert-success { background: rgba(16, 185, 129, 0.1); color: #059669; }
        .alert-danger { background: rgba(239, 68, 68, 0.1); color: #dc2626; }
        .alert-warning { background: rgba(245, 158, 11, 0.1); color: #d97706; }
        .alert-info { background: rgba(6, 182, 212, 0.1); color: #0891b2; }

        /* ==================== PAGINATION ==================== */
        .pagination {
            gap: 4px;
        }

        .page-link {
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md) !important;
            color: var(--text-color);
            padding: 8px 14px;
            font-weight: 500;
            font-size: 0.875rem;
            transition: all var(--transition-fast);
            white-space: nowrap;
        }

        .page-link:hover {
            background: var(--accent-light);
            border-color: var(--accent-color);
            color: var(--accent-color);
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
        }

        .page-item.active .page-link {
            background: var(--accent-color);
            border-color: var(--accent-color);
            box-shadow: 0 2px 6px rgba(var(--accent-color-rgb, 59, 130, 246), 0.3);
        }

        .page-item.disabled .page-link {
            background: var(--body-bg);
            color: var(--text-light);
            opacity: 0.5;
            cursor: not-allowed;
        }

        .page-link i {
            font-size: 0.75rem;
        }

        /* ==================== ANIMATIONS ==================== */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.4s ease forwards;
        }

        .animate-slideInRight {
            animation: slideInRight 0.4s ease forwards;
        }

        .stagger-1 { animation-delay: 0.05s; }
        .stagger-2 { animation-delay: 0.1s; }
        .stagger-3 { animation-delay: 0.15s; }
        .stagger-4 { animation-delay: 0.2s; }

        /* ==================== DARK MODE - COMPREHENSIVE ==================== */
        [data-theme="dark"] {
            --body-bg: #0f172a;
            --text-color: #f1f5f9;
            --text-muted: #94a3b8;
            --text-light: #64748b;
            --card-bg: #1e293b;
            --border-color: #334155;
            --input-bg: #1e293b;
            --input-border: #475569;
        }

        [data-theme="dark"] .admin-top-bar {
            background: #0f172a;
        }

        [data-theme="dark"] .admin-navbar {
            background: #1e293b;
            border-color: #334155;
        }

        [data-theme="dark"] .admin-navbar .nav-link {
            color: #94a3b8;
        }

        [data-theme="dark"] .admin-navbar .nav-link:hover {
            color: #3b82f6;
            background: rgba(59, 130, 246, 0.1);
        }

        [data-theme="dark"] .admin-navbar .nav-link.active {
            color: #3b82f6;
        }

        [data-theme="dark"] .admin-navbar .dropdown-menu {
            background: #1e293b;
            border-color: #334155;
        }

        [data-theme="dark"] .admin-navbar .dropdown-item {
            color: #f1f5f9;
        }

        [data-theme="dark"] .admin-navbar .dropdown-item i {
            color: #94a3b8;
        }

        [data-theme="dark"] .admin-navbar .dropdown-item:hover {
            background: rgba(59, 130, 246, 0.15);
            color: #3b82f6;
        }

        [data-theme="dark"] .admin-navbar .dropdown-item:hover i {
            color: #3b82f6;
        }

        /* Cards */
        [data-theme="dark"] .card {
            background: #1e293b !important;
            border-color: #334155 !important;
            color: #f1f5f9;
        }

        [data-theme="dark"] .card-header {
            background: #1e293b !important;
            border-color: #334155 !important;
            color: #f1f5f9;
        }

        [data-theme="dark"] .card-footer {
            background: #1e293b !important;
            border-color: #334155 !important;
        }

        [data-theme="dark"] .card-body {
            color: #f1f5f9;
        }

        [data-theme="dark"] .card-title {
            color: #f1f5f9 !important;
        }

        /* Tables - Comprehensive Fix */
        [data-theme="dark"] .table {
            color: #f1f5f9 !important;
            --bs-table-bg: transparent;
            --bs-table-color: #f1f5f9;
            --bs-table-border-color: #334155;
            --bs-table-striped-bg: rgba(255, 255, 255, 0.05);
            --bs-table-striped-color: #f1f5f9;
            --bs-table-hover-bg: rgba(59, 130, 246, 0.1);
            --bs-table-hover-color: #f1f5f9;
        }

        [data-theme="dark"] .table thead {
            background: #1e293b !important;
        }

        [data-theme="dark"] .table thead th {
            color: #94a3b8 !important;
            background: transparent !important;
            border-color: #334155 !important;
        }

        [data-theme="dark"] .table tbody {
            background: transparent !important;
        }

        [data-theme="dark"] .table tbody tr {
            background: transparent !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .table tbody tr:hover {
            background: rgba(59, 130, 246, 0.1) !important;
        }

        [data-theme="dark"] .table tbody td {
            color: #f1f5f9 !important;
            border-color: #334155 !important;
            background: transparent !important;
        }

        [data-theme="dark"] .table-light,
        [data-theme="dark"] .table-light td,
        [data-theme="dark"] .table-light th {
            background: #1e293b !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .table-striped > tbody > tr:nth-of-type(odd) > * {
            background: rgba(255, 255, 255, 0.03) !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .table-bordered {
            border-color: #334155 !important;
        }

        [data-theme="dark"] .table-bordered td,
        [data-theme="dark"] .table-bordered th {
            border-color: #334155 !important;
        }

        /* Forms */
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            background: #1e293b !important;
            border-color: #475569 !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus {
            background: #1e293b !important;
            border-color: #3b82f6 !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .form-control::placeholder {
            color: #64748b !important;
        }

        [data-theme="dark"] .form-control:disabled,
        [data-theme="dark"] .form-control[readonly] {
            background: #334155 !important;
            color: #94a3b8 !important;
        }

        [data-theme="dark"] .form-label {
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .form-text {
            color: #94a3b8 !important;
        }

        [data-theme="dark"] .form-check-label {
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .input-group-text {
            background: #334155 !important;
            border-color: #475569 !important;
            color: #f1f5f9 !important;
        }

        /* Footer */
        [data-theme="dark"] .admin-footer {
            background: #1e293b;
            border-color: #334155;
            color: #94a3b8;
        }

        [data-theme="dark"] .admin-footer img {
            filter: brightness(0) invert(1);
        }

        /* Page Header */
        [data-theme="dark"] .page-header {
            border-color: #334155;
        }

        [data-theme="dark"] .page-header h1 {
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .page-header .breadcrumb-item {
            color: #94a3b8;
        }

        [data-theme="dark"] .page-header .breadcrumb-item a {
            color: #94a3b8;
        }

        [data-theme="dark"] .page-header .breadcrumb-item.active {
            color: #64748b;
        }

        /* Modals */
        [data-theme="dark"] .modal-content {
            background: #1e293b !important;
            border-color: #334155 !important;
            color: #f1f5f9;
        }

        [data-theme="dark"] .modal-header {
            border-color: #334155 !important;
            color: #f1f5f9;
        }

        [data-theme="dark"] .modal-header .modal-title {
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .modal-header .btn-close {
            filter: invert(1);
        }

        [data-theme="dark"] .modal-body {
            color: #f1f5f9;
        }

        [data-theme="dark"] .modal-footer {
            border-color: #334155 !important;
        }

        /* Pagination */
        [data-theme="dark"] .page-link {
            background: #1e293b !important;
            border-color: #334155 !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .page-link:hover {
            background: rgba(59, 130, 246, 0.1) !important;
            border-color: #3b82f6 !important;
            color: #3b82f6 !important;
        }

        [data-theme="dark"] .page-item.active .page-link {
            background: #3b82f6 !important;
            border-color: #3b82f6 !important;
            color: #fff !important;
        }

        [data-theme="dark"] .page-item.disabled .page-link {
            background: #334155 !important;
            border-color: #334155 !important;
            color: #64748b !important;
        }

        /* Dropdowns */
        [data-theme="dark"] .dropdown-menu {
            background: #1e293b !important;
            border-color: #334155 !important;
        }

        [data-theme="dark"] .dropdown-item {
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .dropdown-item:hover,
        [data-theme="dark"] .dropdown-item:focus {
            background: rgba(59, 130, 246, 0.15) !important;
            color: #3b82f6 !important;
        }

        [data-theme="dark"] .dropdown-divider {
            border-color: #334155 !important;
        }

        /* Alerts - Dark Mode */
        [data-theme="dark"] .alert-success { 
            background: rgba(16, 185, 129, 0.15) !important; 
            color: #34d399 !important;
            border-color: rgba(16, 185, 129, 0.3) !important;
        }
        [data-theme="dark"] .alert-danger { 
            background: rgba(239, 68, 68, 0.15) !important; 
            color: #f87171 !important;
            border-color: rgba(239, 68, 68, 0.3) !important;
        }
        [data-theme="dark"] .alert-warning { 
            background: rgba(245, 158, 11, 0.15) !important; 
            color: #fbbf24 !important;
            border-color: rgba(245, 158, 11, 0.3) !important;
        }
        [data-theme="dark"] .alert-info { 
            background: rgba(6, 182, 212, 0.15) !important; 
            color: #22d3ee !important;
            border-color: rgba(6, 182, 212, 0.3) !important;
        }

        /* Background Classes */
        [data-theme="dark"] .bg-light {
            background: #334155 !important;
        }

        [data-theme="dark"] .bg-white {
            background: #1e293b !important;
        }

        [data-theme="dark"] .bg-body {
            background: #0f172a !important;
        }

        [data-theme="dark"] .bg-secondary {
            background: #475569 !important;
        }

        /* Text Classes */
        [data-theme="dark"] .text-dark {
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .text-body {
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .text-muted {
            color: #94a3b8 !important;
        }

        [data-theme="dark"] .text-secondary {
            color: #94a3b8 !important;
        }

        [data-theme="dark"] .text-black-50 {
            color: rgba(241, 245, 249, 0.5) !important;
        }

        /* Headings */
        [data-theme="dark"] h1, [data-theme="dark"] .h1,
        [data-theme="dark"] h2, [data-theme="dark"] .h2,
        [data-theme="dark"] h3, [data-theme="dark"] .h3,
        [data-theme="dark"] h4, [data-theme="dark"] .h4,
        [data-theme="dark"] h5, [data-theme="dark"] .h5,
        [data-theme="dark"] h6, [data-theme="dark"] .h6 {
            color: #f1f5f9 !important;
        }

        /* Links */
        [data-theme="dark"] a:not(.btn):not(.nav-link):not(.dropdown-item) {
            color: #60a5fa;
        }

        [data-theme="dark"] a:not(.btn):not(.nav-link):not(.dropdown-item):hover {
            color: #93c5fd;
        }

        /* Border Classes */
        [data-theme="dark"] .border {
            border-color: #334155 !important;
        }

        [data-theme="dark"] .border-top,
        [data-theme="dark"] .border-bottom,
        [data-theme="dark"] .border-start,
        [data-theme="dark"] .border-end {
            border-color: #334155 !important;
        }

        /* List Groups */
        [data-theme="dark"] .list-group-item {
            background: #1e293b !important;
            border-color: #334155 !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .list-group-item:hover {
            background: #334155 !important;
        }

        [data-theme="dark"] .list-group-item.active {
            background: #3b82f6 !important;
            border-color: #3b82f6 !important;
        }

        /* Nav Tabs & Pills */
        [data-theme="dark"] .nav-tabs {
            border-color: #334155 !important;
        }

        [data-theme="dark"] .nav-tabs .nav-link {
            color: #94a3b8 !important;
        }

        [data-theme="dark"] .nav-tabs .nav-link:hover {
            border-color: #475569 !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .nav-tabs .nav-link.active {
            background: #1e293b !important;
            border-color: #334155 #334155 #1e293b !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .nav-pills .nav-link {
            color: #94a3b8 !important;
        }

        [data-theme="dark"] .nav-pills .nav-link.active {
            background: #3b82f6 !important;
            color: #fff !important;
        }

        /* Accordion */
        [data-theme="dark"] .accordion-item {
            background: #1e293b !important;
            border-color: #334155 !important;
        }

        [data-theme="dark"] .accordion-button {
            background: #1e293b !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .accordion-button:not(.collapsed) {
            background: #334155 !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .accordion-button::after {
            filter: invert(1);
        }

        [data-theme="dark"] .accordion-body {
            background: #1e293b !important;
            color: #f1f5f9 !important;
        }

        /* Badges - ensure visibility */
        [data-theme="dark"] .badge.bg-light {
            background: #475569 !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .badge.bg-secondary {
            background: #475569 !important;
        }

        /* Stat Cards */
        [data-theme="dark"] .stat-card {
            background: #1e293b !important;
        }

        [data-theme="dark"] .stat-card.gradient-primary { 
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(59, 130, 246, 0.05) 100%) !important; 
        }
        [data-theme="dark"] .stat-card.gradient-success { 
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(16, 185, 129, 0.05) 100%) !important; 
        }
        [data-theme="dark"] .stat-card.gradient-warning { 
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(245, 158, 11, 0.05) 100%) !important; 
        }
        [data-theme="dark"] .stat-card.gradient-danger { 
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(239, 68, 68, 0.05) 100%) !important; 
        }
        [data-theme="dark"] .stat-card.gradient-info { 
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.15) 0%, rgba(6, 182, 212, 0.05) 100%) !important; 
        }

        [data-theme="dark"] .stat-card .stat-value {
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .stat-card .stat-label {
            color: #94a3b8 !important;
        }

        /* Dark Mode Stat Icon Colors - Daha belirgin */
        [data-theme="dark"] .stat-icon.bg-primary.bg-opacity-15 {
            background-color: rgba(59, 130, 246, 0.25) !important;
        }
        [data-theme="dark"] .stat-icon.bg-success.bg-opacity-15 {
            background-color: rgba(16, 185, 129, 0.25) !important;
        }
        [data-theme="dark"] .stat-icon.bg-warning.bg-opacity-15 {
            background-color: rgba(245, 158, 11, 0.25) !important;
        }
        [data-theme="dark"] .stat-icon.bg-danger.bg-opacity-15 {
            background-color: rgba(239, 68, 68, 0.25) !important;
        }
        [data-theme="dark"] .stat-icon.bg-info.bg-opacity-15 {
            background-color: rgba(6, 182, 212, 0.25) !important;
        }

        /* Dark Mode Stat Icon Text Colors */
        [data-theme="dark"] .stat-icon.text-primary {
            color: #60a5fa !important;
        }
        [data-theme="dark"] .stat-icon.text-success {
            color: #34d399 !important;
        }
        [data-theme="dark"] .stat-icon.text-warning {
            color: #fbbf24 !important;
        }
        [data-theme="dark"] .stat-icon.text-danger {
            color: #f87171 !important;
        }
        [data-theme="dark"] .stat-icon.text-info {
            color: #22d3ee !important;
        }

        /* TinyMCE Editor (dark theme handled via skin in partial) */

        /* Select2 */
        [data-theme="dark"] .select2-container--default .select2-selection--single,
        [data-theme="dark"] .select2-container--default .select2-selection--multiple {
            background: #1e293b !important;
            border-color: #475569 !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .select2-dropdown {
            background: #1e293b !important;
            border-color: #475569 !important;
        }

        [data-theme="dark"] .select2-results__option {
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .select2-results__option--highlighted {
            background: #3b82f6 !important;
        }

        /* DataTables */
        [data-theme="dark"] .dataTables_wrapper {
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .dataTables_filter input,
        [data-theme="dark"] .dataTables_length select {
            background: #1e293b !important;
            border-color: #475569 !important;
            color: #f1f5f9 !important;
        }

        /* Progress Bars */
        [data-theme="dark"] .progress {
            background: #334155 !important;
        }

        /* Tooltips */
        [data-theme="dark"] .tooltip-inner {
            background: #1e293b !important;
            color: #f1f5f9 !important;
        }

        /* Popovers */
        [data-theme="dark"] .popover {
            background: #1e293b !important;
            border-color: #334155 !important;
        }

        [data-theme="dark"] .popover-header {
            background: #334155 !important;
            border-color: #475569 !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .popover-body {
            color: #f1f5f9 !important;
        }

        /* Offcanvas */
        [data-theme="dark"] .offcanvas {
            background: #1e293b !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .offcanvas-header {
            border-color: #334155 !important;
        }

        [data-theme="dark"] .offcanvas-header .btn-close {
            filter: invert(1);
        }

        /* Toastr Notifications */
        #toast-container {
            z-index: 999999 !important;
        }
        #toast-container > div {
            opacity: 1 !important;
            min-width: 320px !important;
            max-width: 400px !important;
            padding: 16px 16px 16px 56px !important;
            border-radius: 8px !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
            background-position: 18px center !important;
            background-size: 24px !important;
            background-repeat: no-repeat !important;
        }
        #toast-container > .toast-success {
            background-color: #10b981 !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M22 11.08V12a10 10 0 1 1-5.93-9.14'/%3E%3Cpolyline points='22 4 12 14.01 9 11.01'/%3E%3C/svg%3E") !important;
        }
        #toast-container > .toast-error {
            background-color: #ef4444 !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='12' r='10'/%3E%3Cline x1='15' y1='9' x2='9' y2='15'/%3E%3Cline x1='9' y1='9' x2='15' y2='15'/%3E%3C/svg%3E") !important;
        }
        #toast-container > .toast-warning {
            background-color: #f59e0b !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z'/%3E%3Cline x1='12' y1='9' x2='12' y2='13'/%3E%3Cline x1='12' y1='17' x2='12.01' y2='17'/%3E%3C/svg%3E") !important;
        }
        #toast-container > .toast-info {
            background-color: #3b82f6 !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='12' r='10'/%3E%3Cline x1='12' y1='16' x2='12' y2='12'/%3E%3Cline x1='12' y1='8' x2='12.01' y2='8'/%3E%3C/svg%3E") !important;
        }
        #toast-container .toast-title {
            font-weight: 700 !important;
            font-size: 14px !important;
            margin-bottom: 4px !important;
            display: block !important;
        }
        #toast-container .toast-message {
            font-size: 13px !important;
            font-weight: 500 !important;
            line-height: 1.4 !important;
            display: block !important;
            word-wrap: break-word !important;
        }
        #toast-container .toast-close-button {
            font-size: 20px !important;
            font-weight: 400 !important;
            color: rgba(255,255,255,0.8) !important;
            opacity: 1 !important;
            text-shadow: none !important;
        }
        #toast-container .toast-close-button:hover {
            color: #fff !important;
        }

        /* Toast */
        [data-theme="dark"] .toast {
            background: #1e293b !important;
            border-color: #334155 !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .toast-header {
            background: #334155 !important;
            border-color: #475569 !important;
            color: #f1f5f9 !important;
        }

        /* Scrollbar Dark Mode */
        [data-theme="dark"] ::-webkit-scrollbar-track {
            background: #0f172a;
        }

        [data-theme="dark"] ::-webkit-scrollbar-thumb {
            background: #475569;
        }

        [data-theme="dark"] ::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }

        /* Close Button */
        [data-theme="dark"] .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        /* HR */
        [data-theme="dark"] hr {
            border-color: #334155 !important;
            opacity: 1;
        }

        /* Code */
        [data-theme="dark"] code {
            background: #334155 !important;
            color: #f472b6 !important;
        }

        [data-theme="dark"] pre {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }

        /* Blockquote */
        [data-theme="dark"] blockquote {
            border-color: #3b82f6 !important;
            color: #94a3b8 !important;
        }

        /* Rounded Pills / Date Display */
        [data-theme="dark"] .rounded-pill.bg-white,
        [data-theme="dark"] .bg-white.rounded-pill {
            background: #1e293b !important;
            border: 1px solid #334155;
        }

        /* Dashboard Specific */
        [data-theme="dark"] .hover-shadow,
        [data-theme="dark"] .transition-base {
            background: #1e293b !important;
            border-color: #334155 !important;
        }

        [data-theme="dark"] .border.rounded-3,
        [data-theme="dark"] .border.rounded {
            border-color: #334155 !important;
            background: #1e293b !important;
        }

        [data-theme="dark"] .bg-opacity-10 {
            --bs-bg-opacity: 0.15 !important;
        }

        /* Low Stock Card */
        [data-theme="dark"] .bg-danger.bg-opacity-10 {
            background-color: rgba(239, 68, 68, 0.15) !important;
        }

        [data-theme="dark"] .btn-light {
            background: #334155 !important;
            border-color: #475569 !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .btn-light:hover {
            background: #475569 !important;
            color: #f1f5f9 !important;
        }

        /* Image Placeholders */
        [data-theme="dark"] .bg-light.rounded-3,
        [data-theme="dark"] .bg-light.rounded {
            background: #334155 !important;
        }

        /* Stretched Links */
        [data-theme="dark"] a.text-dark.stretched-link,
        [data-theme="dark"] .text-dark a {
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] a.text-dark:hover {
            color: #3b82f6 !important;
        }

        /* Chart/Graph Containers */
        [data-theme="dark"] .chart-container,
        [data-theme="dark"] [class*="chart"] {
            background: transparent !important;
        }

        /* Status Badges Text Visibility */
        [data-theme="dark"] .badge.bg-warning {
            color: #1e293b !important;
        }

        [data-theme="dark"] .badge.bg-light {
            background: #475569 !important;
            color: #f1f5f9 !important;
        }

        /* Table Action Buttons */
        [data-theme="dark"] .btn-outline-secondary {
            border-color: #475569 !important;
            color: #94a3b8 !important;
        }

        [data-theme="dark"] .btn-outline-secondary:hover {
            background: #475569 !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .btn-outline-danger {
            border-color: #ef4444 !important;
            color: #f87171 !important;
        }

        [data-theme="dark"] .btn-outline-danger:hover {
            background: #ef4444 !important;
            color: #fff !important;
        }

        [data-theme="dark"] .btn-outline-success {
            border-color: #10b981 !important;
            color: #34d399 !important;
        }

        [data-theme="dark"] .btn-outline-success:hover {
            background: #10b981 !important;
            color: #fff !important;
        }

        [data-theme="dark"] .btn-outline-info {
            border-color: #06b6d4 !important;
            color: #22d3ee !important;
        }

        [data-theme="dark"] .btn-outline-info:hover {
            background: #06b6d4 !important;
            color: #fff !important;
        }

        [data-theme="dark"] .btn-outline-warning {
            border-color: #f59e0b !important;
            color: #fbbf24 !important;
        }

        [data-theme="dark"] .btn-outline-warning:hover {
            background: #f59e0b !important;
            color: #1e293b !important;
        }

        /* Secondary Background */
        [data-theme="dark"] .bg-secondary.bg-opacity-10,
        [data-theme="dark"] .bg-secondary.bg-opacity-15 {
            background-color: rgba(100, 116, 139, 0.2) !important;
        }

        /* Small text and labels */
        [data-theme="dark"] small,
        [data-theme="dark"] .small {
            color: #94a3b8 !important;
        }

        [data-theme="dark"] .fw-semibold,
        [data-theme="dark"] .fw-bold,
        [data-theme="dark"] .fw-medium {
            color: inherit;
        }

        /* Product/Order Cards in Dashboard */
        [data-theme="dark"] .position-relative.bg-white {
            background: #1e293b !important;
        }

        /* Shadow adjustments */
        [data-theme="dark"] .shadow,
        [data-theme="dark"] .shadow-sm,
        [data-theme="dark"] .shadow-lg {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -1px rgba(0, 0, 0, 0.2) !important;
        }

        /* Recent Orders/Products Table in Dashboard */
        [data-theme="dark"] .card-body .table-responsive {
            background: transparent !important;
        }

        /* Filter Cards */
        [data-theme="dark"] .card.mb-4 .card-body {
            background: transparent !important;
        }

        /* Empty State */
        [data-theme="dark"] .text-center.py-5 {
            color: #94a3b8 !important;
        }

        /* Quick Stats Numbers */
        [data-theme="dark"] .text-primary { color: #3b82f6 !important; }
        [data-theme="dark"] .text-success { color: #10b981 !important; }
        [data-theme="dark"] .text-warning { color: #f59e0b !important; }
        [data-theme="dark"] .text-danger { color: #ef4444 !important; }
        [data-theme="dark"] .text-info { color: #06b6d4 !important; }

        /* Image objects */
        [data-theme="dark"] .object-fit-cover {
            border: 1px solid #334155;
        }

        /* Width/Height helpers with background */
        [data-theme="dark"] .w-50px.h-50px.bg-light,
        [data-theme="dark"] [class*="w-"][class*="h-"].bg-light {
            background: #334155 !important;
        }

        /* Figure/Caption */
        [data-theme="dark"] figure,
        [data-theme="dark"] figcaption {
            color: #94a3b8 !important;
        }

        /* Definition Lists */
        [data-theme="dark"] dt {
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] dd {
            color: #94a3b8 !important;
        }

        /* Mark/Highlight */
        [data-theme="dark"] mark {
            background: rgba(251, 191, 36, 0.3) !important;
            color: #fbbf24 !important;
        }

        /* Keyboard shortcuts */
        [data-theme="dark"] kbd {
            background: #475569 !important;
            color: #f1f5f9 !important;
        }

        /* Abbreviations */
        [data-theme="dark"] abbr[title] {
            border-color: #64748b !important;
        }

        /* ==================== UTILITIES ==================== */
        .hover-lift {
            transition: transform var(--transition-fast), box-shadow var(--transition-fast);
        }

        .hover-lift:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        /* Custom Color Utilities */
        .text-purple { color: #8b5cf6 !important; }
        .text-indigo { color: #6366f1 !important; }
        .text-teal { color: #14b8a6 !important; }
        .text-cyan { color: #06b6d4 !important; }
        .text-orange { color: #f97316 !important; }

        .text-xs { font-size: 11px; }
        .text-sm { font-size: 13px; }

        .bg-primary-light { background: var(--accent-light); }
        .bg-success-light { background: rgba(16, 185, 129, 0.1); }
        .bg-warning-light { background: rgba(245, 158, 11, 0.1); }
        .bg-danger-light { background: rgba(239, 68, 68, 0.1); }
        .bg-info-light { background: rgba(6, 182, 212, 0.1); }

        /* ==================== PAGE HEADER ==================== */
        .admin-page-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .admin-page-header .page-title-section h1 {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-color);
            margin-bottom: 4px;
        }

        .admin-page-header .page-subtitle {
            font-size: 14px;
            color: var(--text-muted);
            margin: 0;
        }

        .admin-page-header .breadcrumb {
            font-size: 13px;
            margin-bottom: 8px;
            background: none;
            padding: 0;
        }

        .admin-page-header .breadcrumb-item a {
            color: var(--accent-color);
            text-decoration: none;
        }

        .admin-page-header .breadcrumb-item.active {
            color: var(--text-muted);
        }

        .admin-page-header .page-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* ==================== ENHANCED TABLES ==================== */
        .admin-table {
            margin: 0;
        }

        .admin-table thead {
            background: linear-gradient(135deg, var(--body-bg) 0%, rgba(var(--accent-rgb), 0.05) 100%);
        }

        .admin-table thead th {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            padding: 14px 16px;
            border-bottom: 2px solid var(--border-color);
            white-space: nowrap;
        }

        .admin-table tbody tr {
            transition: all var(--transition-fast);
        }

        .admin-table tbody tr:hover {
            background: var(--accent-light);
        }

        .admin-table tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-color);
        }

        .admin-table .table-img {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            object-fit: cover;
            box-shadow: var(--shadow-sm);
        }

        .admin-table .table-img-placeholder {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            background: var(--body-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
        }

        .admin-table .action-btns {
            display: flex;
            gap: 6px;
        }

        .admin-table .action-btns .btn {
            padding: 6px 10px;
            font-size: 13px;
        }

        /* Row highlight states */
        .admin-table tbody tr.row-warning {
            background: rgba(245, 158, 11, 0.08);
        }

        .admin-table tbody tr.row-danger {
            background: rgba(239, 68, 68, 0.08);
        }

        .admin-table tbody tr.row-success {
            background: rgba(16, 185, 129, 0.08);
        }

        /* ==================== EMPTY STATES ==================== */
        .empty-state {
            padding: 60px 20px;
            text-align: center;
        }

        .empty-state-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-light) 0%, rgba(var(--accent-rgb), 0.15) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 32px;
            color: var(--accent-color);
        }

        .empty-state-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 8px;
        }

        .empty-state-description {
            font-size: 14px;
            color: var(--text-muted);
            max-width: 400px;
            margin: 0 auto 20px;
        }

        /* ==================== ENHANCED CARDS ==================== */
        .stat-card-enhanced {
            position: relative;
            border-radius: var(--radius-lg);
            overflow: hidden;
            transition: all var(--transition-base);
        }

        .stat-card-enhanced::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--card-accent-color, var(--accent-color));
        }

        .stat-card-enhanced:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .stat-card-enhanced .stat-icon-lg {
            width: 56px;
            height: 56px;
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-card-enhanced.card-primary { --card-accent-color: #3b82f6; }
        .stat-card-enhanced.card-success { --card-accent-color: #10b981; }
        .stat-card-enhanced.card-warning { --card-accent-color: #f59e0b; }
        .stat-card-enhanced.card-danger { --card-accent-color: #ef4444; }
        .stat-card-enhanced.card-info { --card-accent-color: #06b6d4; }
        .stat-card-enhanced.card-purple { --card-accent-color: #8b5cf6; }

        /* ==================== FILTER CARDS ==================== */
        .filter-card {
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            background: var(--card-bg);
            margin-bottom: 20px;
        }

        .filter-card .card-body {
            padding: 16px 20px;
        }

        .filter-card .form-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        /* ==================== STATUS BADGES ==================== */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-badge i {
            font-size: 10px;
        }

        .status-badge.status-active {
            background: rgba(16, 185, 129, 0.12);
            color: #059669;
        }

        .status-badge.status-inactive {
            background: rgba(107, 114, 128, 0.12);
            color: #6b7280;
        }

        .status-badge.status-pending {
            background: rgba(245, 158, 11, 0.12);
            color: #d97706;
        }

        .status-badge.status-danger {
            background: rgba(239, 68, 68, 0.12);
            color: #dc2626;
        }

        /* ==================== QUICK ACTIONS ==================== */
        .quick-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-color);
            background: var(--card-bg);
            color: var(--text-muted);
            transition: all var(--transition-fast);
            cursor: pointer;
        }

        .quick-action-btn:hover {
            background: var(--accent-light);
            color: var(--accent-color);
            border-color: var(--accent-color);
        }

        .quick-action-btn.btn-view:hover { color: #3b82f6; border-color: #3b82f6; }
        .quick-action-btn.btn-edit:hover { color: #f59e0b; border-color: #f59e0b; }
        .quick-action-btn.btn-delete:hover { color: #ef4444; border-color: #ef4444; background: rgba(239, 68, 68, 0.08); }

        /* ==================== SCROLLBAR ==================== */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--body-bg);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--text-muted);
        }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 1199.98px) {
            .admin-top-bar .search-box {
                width: 280px;
            }
        }

        @media (max-width: 991.98px) {
            .admin-top-bar .search-box {
                display: none;
            }

            .admin-navbar {
                overflow-x: auto;
                padding: 0 12px;
            }

            .admin-navbar::-webkit-scrollbar {
                height: 0;
            }

            .admin-navbar .nav-menu {
                flex-wrap: nowrap;
            }

            .admin-navbar .nav-actions {
                display: none;
            }

            .admin-content {
                padding: 20px 16px;
            }
        }

        @media (max-width: 767.98px) {
            :root {
                --header-height: 60px;
                --navbar-height: 50px;
                --total-header-height: 110px;
            }

            .admin-top-bar .brand-text {
                display: none;
            }

            .admin-top-bar .user-menu .user-info {
                display: none;
            }

            .admin-navbar .nav-link {
                padding: 0 12px;
                font-size: 12px;
            }

            .admin-navbar .nav-link span {
                display: none;
            }

            .page-header h1 {
                font-size: 20px;
            }

            .stat-card {
                padding: 18px;
            }

            .stat-card .stat-value {
                font-size: 24px;
            }
        }

        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            color: rgba(255, 255, 255, 0.7);
            font-size: 24px;
            cursor: pointer;
            padding: 8px;
        }

        @media (max-width: 991.98px) {
            .mobile-menu-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <!-- Top Header Bar -->
    <header class="admin-top-bar">
        <div class="d-flex align-items-center">
            <button class="mobile-menu-toggle me-3" id="mobileMenuToggle">
                <i class="bi bi-list"></i>
            </button>
            <div class="brand">
                <a href="#">
                    <img src="{{ asset('pixoralogo.svg') }}" alt="PixoraCo">
                </a>
                <span class="brand-text">px-Eticaret Yönetim Paneli</span>
            </div>
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Ürün, sipariş veya kullanıcı ara...">
            </div>
        </div>

        <div class="header-actions">
            <!-- Theme Toggle -->
            <button class="btn-icon" onclick="toggleTheme()" id="themeToggleBtn" title="Tema Değiştir">
                <i class="bi bi-moon"></i>
            </button>

            <!-- Notifications Dropdown -->
            <div class="dropdown" id="notificationDropdown">
                <button class="btn-icon dropdown-toggle" data-bs-toggle="dropdown" id="notificationBell" title="Bildirimler">
                    <i class="bi bi-bell" id="bellIcon"></i>
                    @php 
                        $pendingOrders = 0;
                        $processingOrders = 0;
                        $unreadMessages = 0;
                        $totalNotifications = $pendingOrders + $processingOrders;
                    @endphp
                    <span class="badge-notification" id="notificationBadge" style="{{ $totalNotifications > 0 ? '' : 'display: none;' }}">{{ $totalNotifications }}</span>
                </button>
                <div class="dropdown-menu dropdown-menu-end notification-dropdown" style="width: 380px; max-height: 480px; overflow-y: auto;">
                    <div class="dropdown-header d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-bell me-2"></i>Bildirimler</h6>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" onclick="window.testNotificationSound && window.testNotificationSound()" class="btn btn-sm btn-outline-secondary" title="Bildirim sesini test et" style="padding: 2px 8px; font-size: 11px;">
                                <i class="bi bi-volume-up"></i>
                            </button>
                            <a href="#" class="text-decoration-none small">Tümünü Gör</a>
                        </div>
                    </div>
                    <div id="notificationList">
                        @php
                            $recentOrders = collect([]);
                        @endphp
                        @forelse($recentOrders as $order)
                            <a href="#" class="dropdown-item notification-item d-flex align-items-start py-3 px-3 border-bottom">
                                <div class="notification-icon me-3">
                                    @if($order->status == 'pending' || $order->status == 'processing')
                                        <div class="icon-circle bg-success-subtle text-success">
                                            <i class="bi bi-bag-check"></i>
                                        </div>
                                    @else
                                        <div class="icon-circle bg-secondary-subtle text-secondary">
                                            <i class="bi bi-bag"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="notification-content flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong class="text-dark">{{ $order->order_number }}</strong>
                                        <span class="badge 
                                            @if($order->status == 'pending') bg-warning text-dark
                                            @elseif($order->status == 'processing') bg-info
                                            @elseif($order->status == 'shipped') bg-primary
                                            @elseif($order->status == 'delivered') bg-success
                                            @else bg-secondary @endif" style="font-size: 10px;">
                                            {{ __('orders.status.' . $order->status) }}
                                        </span>
                                    </div>
                                    <div class="text-muted small">{{ $order->shipping_first_name }} {{ $order->shipping_last_name }}</div>
                                    <div class="d-flex justify-content-between align-items-center mt-1">
                                        <span class="fw-semibold text-success">{{ number_format($order->total, 2) }} ₺</span>
                                        <span class="text-muted" style="font-size: 11px;">{{ $order->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                <span>Henüz sipariş yok</span>
                            </div>
                        @endforelse
                    </div>
                    <div class="dropdown-footer text-center py-2 border-top">
                        <a href="#" class="text-decoration-none small fw-semibold">
                            <i class="bi bi-arrow-right me-1"></i>Tüm Siparişleri Görüntüle
                        </a>
                    </div>
                </div>
            </div>

            <!-- User Menu -->
            <div class="dropdown">
                <a href="#" class="user-menu dropdown-toggle" data-bs-toggle="dropdown">
                    <div class="avatar">{{ strtoupper(substr('GM', 0, 1)) }}</div>
                    <div class="user-info d-none d-md-block">
                        <div class="user-name">GM</div>
                        <div class="user-role">Yönetici</div>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#"><i class="bi bi-gear"></i> Ayarlar</a></li>
                    <li><a class="dropdown-item" href="#"><i class="bi bi-question-circle"></i> Yardım</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="#" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right"></i> Çıkış Yap
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Horizontal Navigation -->
    <nav class="admin-navbar">
        <ul class="nav-menu">
            <!-- Dashboard -->
            <li class="nav-item">
                <a href="#" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 nav-icon-primary"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Mağaza Dropdown -->
            <li class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle {{ request()->routeIs('admin.products.*', 'admin.categories.*', 'admin.brands.*', 'admin.yorumlar.*', 'admin.store.*', 'admin.customizations.*') ? 'active' : '' }}" data-bs-toggle="dropdown">
                    <i class="bi bi-bag-fill nav-icon-purple"></i>
                    <span>Mağaza</span>
                </a>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-box-seam-fill text-purple"></i> Ürünler
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-folder-fill text-warning"></i> Kategoriler
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-award-fill text-primary"></i> Markalar
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.customizations.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-palette-fill text-danger"></i> Efsane Hatıra
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.store.bulk-price.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-percent text-success"></i> Toplu Fiyat Güncelleme
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.yorumlar.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-chat-dots-fill text-info"></i> Yorumlar
                            @php $pendingReviews = 0; @endphp
                            @if($pendingReviews > 0)
                                <span class="badge bg-warning text-dark ms-auto">{{ $pendingReviews }}</span>
                            @endif
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Kampanyalar -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.campaigns.*') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">
                    <i class="bi bi-megaphone-fill nav-icon-orange"></i>
                    <span>Kampanyalar</span>
                </a>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.campaigns.flash-sales.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-lightning-fill text-danger"></i> Flash Sale
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.campaigns.hot-deals.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-clock-history text-warning"></i> Hot Deals
                            <small class="text-muted d-block ps-4">Sınırlı süre kampanyası</small>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.campaigns.bundles.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-box-seam text-purple"></i> Ürün Paketleri
                            <small class="text-muted d-block ps-4">Ürün setleri oluştur</small>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.campaigns.promotions.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-gift text-success"></i> Promosyonlar
                            <small class="text-muted d-block ps-4">3 Al 2 Öde vb.</small>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-ticket-perforated text-primary"></i> Kuponlar
                            <small class="text-muted d-block ps-4">İndirim kodları</small>
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.campaigns.referrals.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-people-fill text-info"></i> Referans Programı
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Siparişler -->
            <li class="nav-item">
                <a href="#" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt nav-icon-success"></i>
                    <span>Siparişler</span>
                    @php $pendingOrders = 0; @endphp
                    @if($pendingOrders > 0)
                        <span class="badge bg-danger">{{ $pendingOrders }}</span>
                    @endif
                </a>
            </li>

            <!-- Kullanıcılar -->
            <li class="nav-item">
                <a href="#" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill nav-icon-cyan"></i>
                    <span>Kullanıcılar</span>
                </a>
            </li>

            <!-- İçerik Dropdown -->
            <li class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle {{ request()->routeIs('admin.pages.*', 'admin.posts.*', 'admin.blog-categories.*', 'admin.sliders.*', 'admin.faqs.*') ? 'active' : '' }}" data-bs-toggle="dropdown">
                    <i class="bi bi-pencil-square nav-icon-indigo"></i>
                    <span>İçerik</span>
                </a>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-file-richtext-fill text-indigo"></i> Sayfalar
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-journal-richtext text-success"></i> Blog Yazıları
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.blog-categories.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-tags-fill text-success"></i> Blog Kategorileri
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-images text-primary"></i> Slider
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-question-circle-fill text-warning"></i> SSS
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Mesajlar -->
            <li class="nav-item">
                <a href="#" class="nav-link {{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}">
                    <i class="bi bi-envelope-fill nav-icon-teal"></i>
                    <span>Mesajlar</span>
                    @php $unreadMessages = 0; @endphp
                    @if($unreadMessages > 0)
                        <span class="badge bg-danger">{{ $unreadMessages }}</span>
                    @endif
                </a>
            </li>

            <!-- Raporlar -->
            <li class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle {{ request()->routeIs('admin.reports.*', 'admin.carts.*', 'admin.visitors.*') ? 'active' : '' }}" data-bs-toggle="dropdown">
                    <i class="bi bi-bar-chart-fill nav-icon-info"></i>
                    <span>Raporlar</span>
                </a>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}" href="#">
                            <i class="bi bi-graph-up-arrow text-success"></i> Satış Raporları
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.reports.payment-errors.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-credit-card-2-front-fill text-danger"></i> Ödeme Hata Raporları
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.carts.index') ? 'active' : '' }}" href="#">
                            <i class="bi bi-basket-fill text-purple"></i> Sepet Analizi
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.carts.abandoned*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-cart-x-fill text-danger"></i> Terk Edilmiş Sepetler
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.visitors.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-people-fill text-info"></i> Ziyaretçi Analitikleri
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Yazdırma Dropdown -->
            <li class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle {{ request()->routeIs('admin.print-settings.*') ? 'active' : '' }}" data-bs-toggle="dropdown">
                    <i class="bi bi-printer-fill nav-icon-secondary"></i>
                    <span>Yazdırma</span>
                </a>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.print-settings.index') ? 'active' : '' }}" href="#">
                            <i class="bi bi-box-seam text-primary"></i> Sipariş Çıktısı
                        </a>
                    </li>
                </ul>
            </li>

            <!-- AI Asistan Dropdown -->
            <li class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle {{ request()->routeIs('admin.ai-assistant.*') ? 'active' : '' }}" data-bs-toggle="dropdown">
                    <i class="bi bi-robot nav-icon-purple"></i>
                    <span>AI Asistan</span>
                </a>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.ai-assistant.index') ? 'active' : '' }}" href="#">
                            <i class="bi bi-speedometer2 text-primary"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.ai-assistant.conversations*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-chat-dots text-info"></i> Sohbetler
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.ai-assistant.settings') ? 'active' : '' }}" href="#">
                            <i class="bi bi-gear text-muted"></i> Ayarlar
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Trendyol Dropdown -->
            <li class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle {{ request()->routeIs('admin.trendyol.*') ? 'active' : '' }}" data-bs-toggle="dropdown">
                    <i class="bi bi-shop nav-icon-orange"></i>
                    <span>Trendyol</span>
                </a>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.trendyol.index') ? 'active' : '' }}" href="#">
                            <i class="bi bi-speedometer2 text-primary"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.trendyol.products*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-box-seam text-success"></i> Ürünler
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.trendyol.price-stock*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-currency-exchange text-warning"></i> Fiyat & Stok
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.trendyol.categories*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-diagram-3 text-info"></i> Kategoriler
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.trendyol.orders*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-bag-check text-danger"></i> Siparişler
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.trendyol.batches*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-list-check text-secondary"></i> İşlem Takibi
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.trendyol.settings') ? 'active' : '' }}" href="#">
                            <i class="bi bi-gear text-muted"></i> Ayarlar
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Ayarlar Dropdown -->
            <li class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle {{ request()->routeIs('admin.settings.*', 'admin.shipping.*', 'admin.payment-settings.*', 'admin.design.*', 'admin.media.*', 'admin.backups.*') ? 'active' : '' }}" data-bs-toggle="dropdown">
                    <i class="bi bi-gear-fill nav-icon-secondary"></i>
                    <span>Ayarlar</span>
                </a>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-sliders text-secondary"></i> Genel Ayarlar
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.payment-settings.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-credit-card-fill text-success"></i> Ödeme Ayarları
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.shipping.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-truck text-warning"></i> Kargo Entegrasyonları
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.settings.popup*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-window-stack text-info"></i> Popup Ayarları
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.design.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-palette-fill text-primary"></i> Tasarım
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.media.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-collection-fill text-purple"></i> Medya Kütüphanesi
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.backups.*') ? 'active' : '' }}" href="#">
                            <i class="bi bi-shield-check text-danger"></i> Yedekleme
                        </a>
                    </li>
                </ul>
            </li>
        </ul>

        <!-- Right Side Actions -->
        <div class="nav-actions">
            <a href="#" target="_blank" class="btn-view-site">
                <i class="bi bi-box-arrow-up-right"></i>
                Siteyi Görüntüle
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="admin-main">
        <div class="admin-content">
            @yield('content')
        </div>

        <!-- New Order Modal -->
        <div class="modal fade" id="newOrderModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-success text-white border-0">
                        <h5 class="modal-title">
                            <i class="bi bi-bag-check-fill me-2 fs-4"></i>
                            🎉 Yeni Sipariş Alındı!
                        </h5>
                    </div>
                    <div class="modal-body text-center py-4" id="newOrderModalBody">
                        <!-- Sipariş detayları buraya gelecek -->
                    </div>
                    <div class="modal-footer border-0 justify-content-center">
                        <button type="button" class="btn btn-success btn-lg px-5" id="confirmOrderBtn">
                            <i class="bi bi-check2-circle me-2"></i>Tamam, Anladım
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="admin-footer">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    © {{ date('Y') }}
                    <a href="https://pixoraco.com" target="_blank" class="d-inline-flex align-items-center gap-1">
                        <img src="{{ asset('pixoralogo.svg') }}" alt="PixoraCo" height="16">
                    </a>
                    Tüm hakları saklıdır.
                </div>
                <div>
                    <span class="me-3 text-muted">px-Eticaret v1.0</span>
                    <a href="#">Destek</a>
                </div>
            </div>
        </footer>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>

    <script>
        // Toastr Config
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "5000",
            "preventDuplicates": true,
            "newestOnTop": true,
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };

        // Clear previous toasts
        toastr.clear();

        @if(session('success'))
            toastr.success(@json(session('success')), 'Başarılı');
        @endif
        @if(session('error'))
            toastr.error(@json(session('error')), 'Hata');
        @endif
        @if(session('warning'))
            toastr.warning(@json(session('warning')), 'Uyarı');
        @endif
        @if(session('info'))
            toastr.info(@json(session('info')), 'Bilgi');
        @endif

        // Theme Toggle
        document.addEventListener('DOMContentLoaded', function() {
            const themeState = localStorage.getItem('themeState');
            if (themeState === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
                document.getElementById('themeToggleBtn').innerHTML = '<i class="bi bi-sun"></i>';
            }
        });

        function toggleTheme() {
            const html = document.documentElement;
            const btn = document.getElementById('themeToggleBtn');
            
            if (html.getAttribute('data-theme') === 'dark') {
                html.removeAttribute('data-theme');
                btn.innerHTML = '<i class="bi bi-moon"></i>';
                localStorage.setItem('themeState', 'light');
            } else {
                html.setAttribute('data-theme', 'dark');
                btn.innerHTML = '<i class="bi bi-sun"></i>';
                localStorage.setItem('themeState', 'dark');
            }
        }

        // Mobile Menu Toggle
        document.getElementById('mobileMenuToggle')?.addEventListener('click', function() {
            const navbar = document.querySelector('.admin-navbar');
            navbar.style.display = navbar.style.display === 'none' ? 'flex' : 'none';
        });

        // ==================== REAL-TIME ORDER NOTIFICATIONS ====================
        (function() {
            // Ses dosyası
            const notificationSound = new Audio('{{ asset("sounds/order-notification.wav") }}');
            notificationSound.volume = 1.0;
            
            // Ses tekrarlama için değişkenler
            let soundInterval = null;
            let pendingNewOrders = [];
            let newOrderModal = null;
            
            // Sesi çal
            function playNotificationSound() {
                try {
                    notificationSound.currentTime = 0;
                    notificationSound.play().catch(e => console.log('Ses çalınamadı:', e));
                } catch(e) {
                    console.log('Ses hatası:', e);
                }
            }
            
            // Sesi tekrarlı çal (3 saniyede bir)
            function startRepeatingSound() {
                if (soundInterval) return; // Zaten çalıyorsa tekrar başlatma
                
                playNotificationSound(); // İlk çalma
                soundInterval = setInterval(playNotificationSound, 3000); // 3 saniyede bir tekrarla
            }
            
            // Sesi durdur
            function stopRepeatingSound() {
                if (soundInterval) {
                    clearInterval(soundInterval);
                    soundInterval = null;
                }
                notificationSound.pause();
                notificationSound.currentTime = 0;
            }
            
            // Modal'ı göster
            function showNewOrderModal(orders) {
                const modalBody = document.getElementById('newOrderModalBody');
                
                let html = '';
                orders.forEach(order => {
                    html += `
                        <div class="mb-3 p-3 bg-light rounded-3">
                            <div class="fs-3 fw-bold text-success mb-2">${order.order_number}</div>
                            <div class="fs-5 mb-2">${order.shipping_first_name || ''} ${order.shipping_last_name || ''}</div>
                            <div class="fs-2 fw-bold text-primary">${parseFloat(order.total).toLocaleString('tr-TR', {minimumFractionDigits: 2})} ₺</div>
                            <div class="text-muted small mt-2">${new Date(order.created_at).toLocaleString('tr-TR')}</div>
                        </div>
                    `;
                });
                
                if (orders.length > 1) {
                    html = `<div class="alert alert-success mb-3"><strong>${orders.length} yeni sipariş var!</strong></div>` + html;
                }
                
                modalBody.innerHTML = html;
                
                if (!newOrderModal) {
                    newOrderModal = new bootstrap.Modal(document.getElementById('newOrderModal'));
                }
                newOrderModal.show();
                
                // Sesi tekrarlı çalmaya başla
                startRepeatingSound();
            }
            
            // Global test fonksiyonu
            window.testNotificationSound = playNotificationSound;
            
            // Modal onay butonu
            document.getElementById('confirmOrderBtn')?.addEventListener('click', function() {
                stopRepeatingSound();
                newOrderModal.hide();
                pendingNewOrders = [];
            });
            
            // Modal kapatıldığında da sesi durdur
            document.getElementById('newOrderModal')?.addEventListener('hidden.bs.modal', function() {
                stopRepeatingSound();
            });
            
            let lastCheckTime = null;
            let knownOrderIds = new Set();
            let isFirstCheck = true;
            let isChecking = false; // Eşzamanlı istekleri engelle
            const POLL_INTERVAL = 10000; // 10 saniye

            // Sayfa yüklendiğinde mevcut siparişleri kaydet
            function initKnownOrders() {
                document.querySelectorAll('.notification-item').forEach(item => {
                    const href = item.getAttribute('href');
                    if (href) {
                        const match = href.match(/siparisler\/(\d+)/);
                        if (match) {
                            knownOrderIds.add(parseInt(match[1]));
                        }
                    }
                });
            }

            // Zil animasyonu
            function ringBell() {
                const bellIcon = document.getElementById('bellIcon');
                if (bellIcon) {
                    bellIcon.classList.remove('bell-ringing', 'bell-pulse');
                    void bellIcon.offsetWidth; // Reflow trigger
                    bellIcon.classList.add('bell-ringing');
                    
                    setTimeout(() => {
                        bellIcon.classList.add('bell-pulse');
                    }, 800);
                }
            }

            // Badge güncelle
            function updateBadge(count) {
                const badge = document.getElementById('notificationBadge');
                if (badge) {
                    if (count > 0) {
                        badge.textContent = count > 99 ? '99+' : count;
                        badge.style.display = 'flex';
                    } else {
                        badge.style.display = 'none';
                    }
                }
            }

            // Bildirim listesini güncelle
            function updateNotificationList(orders) {
                const list = document.getElementById('notificationList');
                if (!list || orders.length === 0) return;

                const statusLabels = {
                    'pending': 'Beklemede',
                    'processing': 'Hazırlanıyor',
                    'shipped': 'Kargoda',
                    'delivered': 'Teslim Edildi',
                    'cancelled': 'İptal'
                };

                const statusClasses = {
                    'pending': 'bg-warning text-dark',
                    'processing': 'bg-info',
                    'shipped': 'bg-primary',
                    'delivered': 'bg-success',
                    'cancelled': 'bg-secondary'
                };

                let html = '';
                orders.forEach(order => {
                    const isNew = order.status === 'pending' || order.status === 'processing';
                    const iconClass = isNew ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary';
                    const createdAt = new Date(order.created_at);
                    const timeAgo = getTimeAgo(createdAt);
                    
                    html += `
                        <a href="{{ url('pxadmin/siparisler') }}/${order.id}" class="dropdown-item notification-item d-flex align-items-start py-3 px-3 border-bottom ${isNew && !knownOrderIds.has(order.id) ? 'new-order' : ''}">
                            <div class="notification-icon me-3">
                                <div class="icon-circle ${iconClass}">
                                    <i class="bi bi-bag${isNew ? '-check' : ''}"></i>
                                </div>
                            </div>
                            <div class="notification-content flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong class="text-dark">${order.order_number}</strong>
                                    <span class="badge ${statusClasses[order.status] || 'bg-secondary'}" style="font-size: 10px;">
                                        ${statusLabels[order.status] || order.status}
                                    </span>
                                </div>
                                <div class="text-muted small">${order.shipping_first_name || ''} ${order.shipping_last_name || ''}</div>
                                <div class="d-flex justify-content-between align-items-center mt-1">
                                    <span class="fw-semibold text-success">${parseFloat(order.total).toLocaleString('tr-TR', {minimumFractionDigits: 2})} ₺</span>
                                    <span class="text-muted" style="font-size: 11px;">${timeAgo}</span>
                                </div>
                            </div>
                        </a>
                    `;
                });

                if (html) {
                    list.innerHTML = html;
                }
            }

            // Zaman farkını hesapla
            function getTimeAgo(date) {
                const now = new Date();
                const diff = Math.floor((now - date) / 1000);
                
                if (diff < 60) return 'Az önce';
                if (diff < 3600) return Math.floor(diff / 60) + ' dk önce';
                if (diff < 86400) return Math.floor(diff / 3600) + ' saat önce';
                return Math.floor(diff / 86400) + ' gün önce';
            }

            // Yeni siparişleri kontrol et
            async function checkNewOrders() {
                // Eşzamanlı istekleri engelle
                if (isChecking) return;
                isChecking = true;
                
                try {
                    const url = new URL('#');
                    if (lastCheckTime) {
                        url.searchParams.append('last_check', lastCheckTime);
                    }

                    const response = await fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });

                    if (!response.ok) return;

                    const data = await response.json();
                    
                    // Badge'i güncelle
                    updateBadge(data.total_count);

                    // Son kontrol zamanını HEMEN güncelle (sonraki isteklerin aynı aralığı sorgulamasını önle)
                    if (data.server_time) {
                        lastCheckTime = data.server_time;
                    }

                    // Yeni sipariş varsa
                    if (!isFirstCheck && data.new_orders && data.new_orders.length > 0) {
                        // Gerçekten yeni olan siparişleri kontrol et
                        const reallyNewOrders = data.new_orders.filter(order => !knownOrderIds.has(order.id));
                        
                        if (reallyNewOrders.length > 0) {
                            // Zil animasyonu
                            ringBell();
                            
                            // Modal'ı göster ve sesi tekrarlı çalmaya başla
                            showNewOrderModal(reallyNewOrders);
                            
                            // ID'leri kaydet
                            reallyNewOrders.forEach(order => {
                                knownOrderIds.add(order.id);
                            });
                        }
                    }

                    // İlk kontrolde mevcut sipariş ID'lerini kaydet (false notification önlemek için)
                    if (isFirstCheck && data.recent_orders) {
                        data.recent_orders.forEach(order => {
                            knownOrderIds.add(order.id);
                        });
                    }

                    // Dropdown listesini güncelle
                    if (data.recent_orders) {
                        updateNotificationList(data.recent_orders);
                    }

                    isFirstCheck = false;

                } catch (error) {
                    console.log('Notification check failed:', error);
                } finally {
                    isChecking = false;
                }
            }

            // Sayfa yüklendiğinde başlat
            document.addEventListener('DOMContentLoaded', function() {
                initKnownOrders();
                
                // İlk kontrol
                setTimeout(checkNewOrders, 2000);
                
                // Periyodik kontrol
                setInterval(checkNewOrders, POLL_INTERVAL);
            });

            // Sayfa görünür olduğunda kontrol et (sekme değişikliği)
            document.addEventListener('visibilitychange', function() {
                if (!document.hidden) {
                    checkNewOrders();
                }
            });
        })();
    </script>

    @stack('scripts')
</body>

</html>
