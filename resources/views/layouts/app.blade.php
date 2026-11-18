<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Pengajuan Barang')</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ==================== RESET & BASE STYLE ==================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .layout-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* ==================== SIDEBAR ==================== */
        .sidebar {
            width: 260px;
            background: #1e293b;
            color: #f1f5f9;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            transition: all 0.3s ease;
            border-right: 1px solid #334155;
        }

        .sidebar-brand {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo-img {
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
            object-fit: contain;
            display: block;
            object-position: center;
            border: none;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
            outline: none;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-title {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.05em;
            color: #ffffff;
            line-height: 1.25;
            text-transform: uppercase;
        }

        .brand-subtitle {
            font-size: 11px;
            font-weight: 500;
            color: #94a3b8;
            margin-top: 2px;
        }

        .sidebar-nav {
            padding: 20px 14px;
            flex: 1;
        }

        .nav-section-title {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #64748b;
            padding: 8px 12px;
            margin-bottom: 6px;
        }

        .nav-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #94a3b8;
            transition: all 0.2s ease;
        }

        .nav-link svg {
            width: 19px;
            height: 19px;
            stroke-width: 2;
            transition: stroke 0.2s;
            flex-shrink: 0;
        }

        .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.06);
        }

        .nav-link.active {
            color: #ffffff;
            background-color: #2563eb;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);
        }

        .nav-link.active svg {
            stroke: #ffffff;
        }

        .sidebar-footer {
            padding: 16px 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            background: #1d4ed8;
            font-size: 12px;
            color: #dbeafe;
        }

        .sidebar-footer form {
            width: 100%;
        }

        .sidebar-logout {
            width: 100%;
            min-height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            font: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .sidebar-logout:hover {
            background: rgba(255, 255, 255, 0.22);
        }

        .sidebar-logout svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .sidebar-overlay {
            display: none;
        }

        /* ==================== MAIN CONTENT ==================== */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* Top Bar & Header */
        .top-header {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 20px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .header-title-box h1 {
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.02em;
        }

        .header-title-box p {
            font-size: 13.5px;
            color: #64748b;
            margin-top: 3px;
        }

        .user-profile-badge {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f8fafc;
            padding: 8px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 30px;
        }

        .avatar-box {
            width: 36px;
            height: 36px;
            background: #e0e7ff;
            color: #3730a3;
            font-weight: 700;
            font-size: 13px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .guest-profile-link {
            padding: 8px;
        }

        .guest-profile-link .avatar-box svg {
            width: 20px;
            height: 20px;
        }

        .guest-profile-link:focus-visible {
            outline: 3px solid #93c5fd;
            outline-offset: 2px;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            text-align: right;
        }

        /* ==================== NOTIFIKASI ADMIN ==================== */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .notif-dropdown-wrapper {
            position: relative;
        }

        .btn-notif-bell {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .btn-notif-bell:hover,
        .btn-notif-bell[aria-expanded="true"] {
            background: #f8fafc;
            color: #1e293b;
            border-color: #cbd5e1;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.06);
        }

        .btn-notif-bell svg {
            width: 20px;
            height: 20px;
        }

        .notif-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background-color: #ef4444;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            min-width: 19px;
            height: 19px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 5px;
            box-shadow: 0 2px 5px rgba(239, 68, 68, 0.45);
            border: 2px solid #ffffff;
            line-height: 1;
            animation: pulseNotif 2s infinite;
        }

        @keyframes pulseNotif {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.08);
            }
            100% {
                transform: scale(1);
            }
        }

        .notif-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 360px;
            max-width: 90vw;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 12px 30px -4px rgba(15, 23, 42, 0.12), 0 4px 12px -2px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            z-index: 1000;
            display: none;
            flex-direction: column;
            overflow: hidden;
            animation: fadeInDown 0.18s ease-out;
        }

        .notif-dropdown.show {
            display: flex;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .notif-dropdown-header {
            padding: 14px 18px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fafbfc;
        }

        .notif-header-title {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .notif-header-title h3 {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .notif-count-pill {
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 10px;
        }

        .btn-mark-all-read {
            background: none;
            border: none;
            font-size: 12px;
            font-weight: 600;
            color: #2563eb;
            cursor: pointer;
            padding: 4px 6px;
            border-radius: 4px;
            transition: all 0.15s ease;
        }

        .btn-mark-all-read:hover {
            color: #1d4ed8;
            background: #eff6ff;
            text-decoration: underline;
        }

        .notif-dropdown-body {
            max-height: 380px;
            overflow-y: auto;
            overscroll-behavior: contain;
        }

        .notif-row {
            display: flex;
            align-items: stretch;
            border-bottom: 1px solid #f1f5f9;
        }

        .notif-row .notif-item {
            flex: 1;
            min-width: 0;
            border-bottom: 0;
        }

        .notif-row form {
            display: flex;
            align-items: center;
            margin: 0;
        }

        .btn-notif-delete {
            align-self: center;
            flex-shrink: 0;
            margin: 0 10px 0 0;
            padding: 6px;
            border: 0;
            border-radius: 6px;
            background: transparent;
            color: #94a3b8;
            cursor: pointer;
            line-height: 0;
        }

        .btn-notif-delete:hover {
            background: #fef2f2;
            color: #dc2626;
        }

        .btn-notif-delete svg {
            width: 16px;
            height: 16px;
        }

        .notif-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 13px 18px;
            border-bottom: 1px solid #f1f5f9;
            transition: background-color 0.15s ease;
            text-decoration: none;
            position: relative;
        }

        .notif-item:last-child {
            border-bottom: none;
        }

        .notif-item:hover {
            background-color: #f8fafc;
        }

        .notif-item.unread {
            background-color: #f0f7ff;
            border-left: 3px solid #2563eb;
        }

        .notif-item.unread:hover {
            background-color: #e5f0fe;
        }

        .notif-item.read {
            background-color: #ffffff;
            opacity: 0.88;
        }

        .notif-item-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: #e0f2fe;
            color: #0284c7;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .notif-item.read .notif-item-icon {
            background: #f1f5f9;
            color: #64748b;
        }

        .notif-item-icon svg {
            width: 17px;
            height: 17px;
        }

        .notif-item-content {
            flex: 1;
            min-width: 0;
        }

        .notif-item-top {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 8px;
            margin-bottom: 3px;
        }

        .notif-item-staff {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .notif-item-time {
            font-size: 11px;
            color: #94a3b8;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .notif-item-desc {
            font-size: 12.5px;
            color: #475569;
            line-height: 1.4;
            margin: 0;
            word-break: break-word;
        }

        .notif-unread-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #2563eb;
            flex-shrink: 0;
            margin-top: 6px;
        }

        .notif-empty-state {
            padding: 36px 20px;
            text-align: center;
            color: #94a3b8;
        }

        .notif-empty-icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            color: #94a3b8;
        }

        .notif-empty-icon svg {
            width: 22px;
            height: 22px;
        }

        .notif-empty-text {
            font-size: 13px;
            font-weight: 500;
            margin: 0;
        }

        .notif-dropdown-footer {
            padding: 10px 16px;
            text-align: center;
            background: #fafbfc;
            border-top: 1px solid #f1f5f9;
        }

        .notif-view-all-link {
            font-size: 12px;
            font-weight: 600;
            color: #2563eb;
            text-decoration: none;
        }

        .notif-view-all-link:hover {
            text-decoration: underline;
        }

        .alert-info {
            padding: 12px 16px;
            margin-bottom: 20px;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            background: #eff6ff;
            color: #1e40af;
            font-size: 13px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin: 20px 0;
        }

        .detail-grid div {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 12px;
            background: #f8fafc;
            border-radius: 8px;
        }

        .detail-grid strong {
            color: #64748b;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            .detail-grid { grid-template-columns: 1fr; }
        }

        .user-name {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
            line-height: 1.2;
        }

        .user-role {
            font-size: 11.5px;
            color: #64748b;
            margin-top: 2px;
        }

        /* Content Body Area */
        .content-body {
            padding: 32px;
            flex: 1;
        }

        /* Alert Banner */
        .alert-success {
            display: flex;
            align-items: center;
            gap: 12px;
            background-color: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-success svg {
            width: 20px;
            height: 20px;
            color: #059669;
            flex-shrink: 0;
        }

        .alert-danger {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background-color: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 24px;
            font-size: 14px;
        }

        .alert-danger ul {
            margin-left: 20px;
            margin-top: 4px;
        }

        /* Section Title on Pages */
        .section-lead-title {
            font-size: 15px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-lead-title svg {
            width: 18px;
            height: 18px;
            color: #2563eb;
        }

        /* ==================== STATS CARDS ==================== */
        .stats-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 28px;
        }

        .stats-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 22px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        }

        .stat-content {
            display: flex;
            flex-direction: column;
        }

        .stat-label {
            font-size: 13px;
            font-weight: 500;
            color: #64748b;
            margin-bottom: 6px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.1;
    
        }

        /* Card Colors */
        .stat-blue .stat-icon-wrapper {
            background-color: #eff6ff;
            color: #2563eb;
        }

        .stat-amber .stat-icon-wrapper {
            background-color: #fffbeb;
            color: #d97706;
        }

        .stat-cyan .stat-icon-wrapper {
            background-color: #f0fdf4;
            color: #0284c7;
        }

        .stat-emerald .stat-icon-wrapper {
            background-color: #ecfdf5;
            color: #059669;
        }

        .stat-purple .stat-icon-wrapper {
            background-color: #f5f3ff;
            color: #7c3aed;
        }

        .stat-indigo .stat-icon-wrapper {
            background-color: #eef2ff;
            color: #4f46e5;
        }

        .stat-teal .stat-icon-wrapper {
            background-color: #f0fdfa;
            color: #0d9488;
        }

        /* ==================== WHITE CARDS & PANELS ==================== */
        .section-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .section-header {
            padding: 20px 24px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .section-header-title {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-header-title h2 {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
        }

        .badge-count {
            background-color: #f1f5f9;
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 20px;
        }

        /* ==================== BUTTONS ==================== */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: #2563eb;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            padding: 10px 18px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(37, 99, 235, 0.2);
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: #f1f5f9;
            color: #475569;
            font-size: 13.5px;
            font-weight: 600;
            padding: 10px 18px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-secondary:hover {
            background-color: #e2e8f0;
            color: #1e293b;
        }

        .btn-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #2563eb;
            transition: color 0.2s;
        }

        .btn-link:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }

        .btn-action-view {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 12px;
            font-size: 12.5px;
            font-weight: 500;
            color: #2563eb;
            background: #eff6ff;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-action-view:hover {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .btn-action-delete {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 10px;
            font-size: 12.5px;
            font-weight: 500;
            color: #dc2626;
            background: #fef2f2;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-action-delete:hover {
            background: #fee2e2;
            color: #b91c1c;
        }

        /* ==================== DATA TABLE ==================== */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13.5px;
        }

        .data-table th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            padding: 13px 20px;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
            letter-spacing: 0.01em;
        }

        .data-table td {
            padding: 15px 20px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            vertical-align: middle;
        }

        .data-table tbody tr:last-child td {
            border-bottom: none;
        }

        .data-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .item-name-cell {
            font-weight: 600;
            color: #0f172a;
        }

        .item-staff-subtitle {
            font-size: 12px;
            color: #64748b;
            font-weight: normal;
            margin-top: 2px;
        }

        .qty-badge {
            display: inline-block;
            font-weight: 600;
            color: #1e293b;
            background: #f1f5f9;
            padding: 3px 9px;
            border-radius: 6px;
            font-size: 13px;
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1;
            white-space: nowrap;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .status-badge.menunggu {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-badge.menunggu .status-dot {
            background-color: #f59e0b;
        }

        .status-badge.proses {
            background-color: #e0f2fe;
            color: #0369a1;
        }
        .status-badge.proses .status-dot {
            background-color: #0284c7;
        }

        .status-badge.selesai {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-badge.selesai .status-dot {
            background-color: #10b981;
        }

        .status-badge.ditolak {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .status-badge.ditolak .status-dot {
            background-color: #ef4444;
        }

        /* Empty State */
        .empty-state {
            padding: 48px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 54px;
            height: 54px;
            color: #94a3b8;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            border-radius: 50%;
        }

        .empty-icon svg {
            width: 28px;
            height: 28px;
        }

        .empty-state h3 {
            font-size: 15px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 4px;
        }

        .empty-state p {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 16px;
        }

        /* ==================== FORMS ==================== */
        .form-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            padding: 28px;
            max-width: 760px;
        }

        .form-card-title {
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 22px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        .form-label .required-mark {
            color: #ef4444;
            margin-left: 2px;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            color: #1e293b;
            background-color: #ffffff;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .form-input::placeholder,
        .form-textarea::placeholder {
            color: #94a3b8;
        }

        .form-input.is-invalid,
        .form-select.is-invalid,
        .form-textarea.is-invalid {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.12);
        }

        .invalid-feedback {
            font-size: 12.5px;
            color: #ef4444;
            margin-top: 5px;
            font-weight: 500;
        }

        .form-help {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
        }

        /* ==================== TABS & PERIOD BREAKDOWN ==================== */
        .period-tabs-nav {
            display: inline-flex;
            background: #f1f5f9;
            padding: 4px;
            border-radius: 9px;
            gap: 4px;
            border: 1px solid #e2e8f0;
        }

        .period-tab-btn {
            padding: 8px 18px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            border: none;
            background: transparent;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .period-tab-btn:hover {
            color: #1e293b;
        }

        .period-tab-btn.active {
            background: #ffffff;
            color: #2563eb;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }

        .period-tab-content {
            display: none;
        }

        .period-tab-content.active {
            display: block;
        }

        .data-table tfoot td {
            background: #f8fafc;
            font-weight: 700;
            color: #0f172a;
            border-top: 2px solid #cbd5e1;
            padding: 16px 20px;
        }

        .text-right {
            text-align: right !important;
        }

        .text-center {
            text-align: center !important;
        }

        .stat-subvalue {
            font-size: 13px;
            color: #64748b;
            margin-top: 5px;
            font-weight: 500;
        }

        .stat-nominal-highlight {
            font-size: 19px;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.01em;
            line-height: 1.2;
        }

        /* ==================== MONTHLY REKAP & FILTER ==================== */
        .main-tab-nav {
            display: inline-flex;
            background: #e2e8f0;
            padding: 5px;
            border-radius: 10px;
            gap: 6px;
            margin-bottom: 24px;
        }

        .main-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 600;
            color: #475569;
            border: none;
            background: transparent;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .main-tab-btn svg {
            width: 17px;
            height: 17px;
        }

        .main-tab-btn:hover {
            color: #0f172a;
        }

        .main-tab-btn.active {
            background: #ffffff;
            color: #2563eb;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
        }

        .main-tab-pane {
            display: none;
        }

        .main-tab-pane.active {
            display: block;
        }

        .filter-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px 22px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .filter-form-group {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .filter-select {
            padding: 9px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13.5px;
            color: #1e293b;
            background-color: #ffffff;
            font-family: inherit;
            outline: none;
            cursor: pointer;
            transition: border-color 0.2s;
        }

        .filter-select:focus {
            border-color: #2563eb;
        }

        /* 12 Bulan Grid */
        .monthly-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .month-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-decoration: none;
            color: inherit;
            position: relative;
        }

        .month-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.07);
            border-color: #93c5fd;
        }

        .month-card.active {
            border-color: #2563eb;
            background: #eff6ff;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.25);
        }

        .month-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .month-name {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }

        .month-badge-pill {
            font-size: 11px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 12px;
            background: #f1f5f9;
            color: #64748b;
        }

        .month-card.active .month-badge-pill {
            background: #dbeafe;
            color: #1e40af;
        }

        .month-nominal {
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.2;
            margin-bottom: 4px;
        }

        .month-tx-count {
            font-size: 12.5px;
            color: #64748b;
            font-weight: 500;
        }

        /* Mobile Menu Toggle */
        .mobile-toggle-btn {
            display: none;
            background: none;
            border: none;
            padding: 6px 10px;A
            border-radius: 6px;
            cursor: pointer;
            color: #1e293b;
        }

        /* ==================== RESPONSIVE DESIGN ==================== */
        @media (max-width: 1024px) {
            .stats-grid-4 {
                grid-template-columns: repeat(2, 1fr);
            }
            .stats-grid-3 {
                grid-template-columns: repeat(3, 1fr);
            }
            .monthly-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .mobile-toggle-btn {
                position: relative;
                z-index: 101;
                width: 44px;
                height: 44px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex: 0 0 44px;
                padding: 0;
            }

            .monthly-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                bottom: 0;
                width: min(280px, 85vw);
                max-height: 100vh;
                max-height: 100dvh;
                overflow-y: auto;
                overscroll-behavior: contain;
                box-shadow: 4px 0 15px rgba(0, 0, 0, 0.15);
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                z-index: 100;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            body.sidebar-open .sidebar-brand {
                padding-right: 64px;
            }

            .sidebar-overlay {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 99;
                border: 0;
                background: rgba(15, 23, 42, 0.55);
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
                transition: opacity 0.3s ease, visibility 0.3s ease;
            }

            .sidebar-overlay.show {
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
            }

            body.sidebar-open {
                overflow: hidden;
            }

            .top-header {
                align-items: flex-start;
                gap: 10px;
                padding: 14px 16px;
            }

            .top-header > div:first-child {
                flex: 1;
                min-width: 0;
                align-items: flex-start !important;
                gap: 10px !important;
            }

            .header-title-box {
                min-width: 0;
            }

            .header-title-box h1 {
                font-size: 18px;
                line-height: 1.3;
                overflow-wrap: anywhere;
            }

            .header-title-box p {
                font-size: 12px;
                line-height: 1.45;
            }

            .header-actions {
                gap: 8px;
            }

            .btn-notif-bell {
                width: 36px;
                height: 36px;
            }

            .btn-notif-bell svg {
                width: 18px;
                height: 18px;
            }

            .notif-dropdown {
                position: fixed;
                top: 60px;
                right: 12px;
                left: 12px;
                width: auto;
                max-width: none;
                border-radius: 12px;
            }

            .user-profile-badge {
                flex: 0 0 auto;
                gap: 0;
                padding: 4px;
                border: 0;
                background: transparent;
            }

            .content-body {
                min-width: 0;
                padding: 20px 14px;
            }

            .stats-grid-4,
            .stats-grid-3 {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .user-info {
                display: none;
            }

            .section-card,
            .form-card,
            .stat-card,
            .filter-card,
            .month-card {
                min-width: 0;
                max-width: 100%;
            }

            .form-card {
                width: 100%;
                padding: 20px 16px;
            }

            .form-input,
            .form-select,
            .form-textarea {
                min-height: 44px;
                font-size: 16px;
            }

            .form-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .form-actions > .btn-primary,
            .form-actions > .btn-secondary {
                min-height: 44px;
                justify-content: center;
            }

            .section-header {
                align-items: stretch;
                padding: 16px;
            }

            .section-header-title {
                min-width: 0;
                flex-wrap: wrap;
            }

            .section-header > .btn-primary {
                min-height: 44px;
                justify-content: center;
            }

            .table-responsive {
                max-width: 100%;
                overscroll-behavior-x: contain;
                -webkit-overflow-scrolling: touch;
            }

            .data-table {
                min-width: 700px;
            }

            .filter-card {
                align-items: stretch;
                padding: 16px;
            }

            .filter-form-group {
                width: 100%;
                align-items: stretch;
            }

            .filter-select {
                max-width: 100%;
                min-height: 44px;
            }

            .main-tab-nav,
            .period-tabs-nav {
                max-width: 100%;
                overflow-x: auto;
                overscroll-behavior-x: contain;
            }

            .month-card,
            .stat-card {
                overflow-wrap: anywhere;
            }
        }
    </style>
</head>
<body>

<div class="layout-wrapper">

    <!-- Sidebar persisten di semua halaman -->
    <aside class="sidebar" id="sidebar">
        <!-- Logo sama header sidebar -->
        <div class="sidebar-brand">
            <img src="{{ asset('images/logo.png') }}" alt="logo" class="brand-logo-img">
            <div class="brand-text">
                <span class="brand-title">Sistem Pengajuan</span>
                <span class="brand-subtitle">Pengadaan Barang Kantor</span>
            </div>
        </div>

        <!-- Menu Navigasi -->
        <nav class="sidebar-nav">
            <div class="nav-section-title">Menu Utama</div>
            <ul class="nav-list">
                @auth
                <li>
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') || request()->is('/') ? 'active' : '' }}">
                        <!-- Ikon Dashboard -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('pengajuan.index') }}" class="nav-link {{ (request()->routeIs('pengajuan.index') || request()->is('pengajuan')) && !request()->is('pengajuan/create') ? 'active' : '' }}">
                        <!-- Ikon Data Pengajuan -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                        <span>Data Pengajuan</span>
                    </a>
                </li>
                @endauth
                <li>
                    <a href="{{ route('pengajuan.create') }}" class="nav-link {{ request()->routeIs('pengajuan.create') || request()->is('pengajuan/create') ? 'active' : '' }}">
                        <!-- Ikon Tambah Pengajuan -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Tambah Pengajuan</span>
                    </a>
                </li>
                @auth
                @if(auth()->user()->isAdmin())
                <li>
                    <a href="{{ route('rekap.index') }}" class="nav-link {{ request()->routeIs('rekap*') || request()->is('rekap*') ? 'active' : '' }}">
                        <!-- Ikon Rekap Pengajuan -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>Rekap Pengajuan</span>
                    </a>
                </li>
                @endif
                @endauth
            </ul>
        </nav>

        <div class="sidebar-footer">
            @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-logout">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3-3H9m0 0l3-3m-3 3l3 3" />
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
            @endauth
            <span>&copy; 2026 Pengajuan Barang</span>
        </div>
    </aside>

    <button type="button" class="sidebar-overlay" id="sidebar-overlay" aria-label="Tutup menu" onclick="closeSidebar()"></button>

    <!-- MAIN CONTENT -->
    <div class="main-wrapper">

        <!-- TOP HEADER PUTIH PERSISTEN -->
        <header class="top-header">
            <div style="display: flex; align-items: center; gap: 14px;">
                <!-- Tombol menu untuk layar mobile -->
                <button type="button" class="mobile-toggle-btn" onclick="toggleSidebar()" aria-label="Buka Menu" aria-controls="sidebar" aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div class="header-title-box">
                    <h1>@yield('header-title', 'Dashboard')</h1>
                    <p>@yield('header-subtitle', 'Ringkasan data pengajuan barang.')</p>
                </div>
            </div>

            <!-- Informasi Pengguna / Bagian Akuntansi dam Notifikasi -->
            @auth
            <div class="header-actions">
                @php
                    $unreadCount = auth()->user()->unreadNotifications->count();
                    $notifications = auth()->user()->notifications()->latest()->take(10)->get();
                @endphp
                <div class="notif-dropdown-wrapper" id="notifDropdownWrapper">
                    <button type="button" class="btn-notif-bell" id="notifBellBtn" aria-label="Notifikasi Pengajuan" aria-expanded="false" onclick="toggleNotifDropdown(event)">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                        </svg>
                        @if(auth()->user()->isAdmin() && $unreadCount > 0)
                            <span class="notif-badge" id="notifBadge">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                        @endif
                    </button>

                    <!-- Dropdown Notifikasi -->
                    <div class="notif-dropdown" id="notifDropdown">
                        <div class="notif-dropdown-header">
                            <div class="notif-header-title">
                                <h3>Notifikasi</h3>
                                @if(auth()->user()->isAdmin() && $unreadCount > 0)
                                    <span class="notif-count-pill">{{ $unreadCount }} baru</span>
                                @endif
                            </div>
                            @if($unreadCount > 0)
                            <form action="{{ route('admin.notifications.markAllRead') }}" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit" class="btn-mark-all-read">Tandai semua dibaca</button>
                            </form>
                            @endif
                        </div>

                        <div class="notif-dropdown-body">
                            @forelse($notifications as $notif)
                                @php
                                    $isUnread = is_null($notif->read_at);
                                    $data = $notif->data;
                                    $namaPengaju = $data['nama_staff'] ?? 'Staff';
                                    $namaBarang = $data['nama_barang'] ?? 'Barang';
                                    $jumlahBarang = $data['jumlah'] ?? 0;
                                    $isStatusNotification = ($data['tipe'] ?? null) === 'status_diubah';
                                    $waktu = $notif->created_at ? $notif->created_at->diffForHumans() : ($data['waktu_pengajuan'] ?? '-');
                                @endphp
                                <div class="notif-row">
                                    <a href="{{ route('admin.notifications.read', $notif->id) }}" class="notif-item {{ $isUnread ? 'unread' : 'read' }}">
                                        <div class="notif-item-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                        </div>
                                        <div class="notif-item-content">
                                            <div class="notif-item-top">
                                                <span class="notif-item-staff">{{ $namaPengaju }}</span>
                                                <span class="notif-item-time">{{ $waktu }}</span>
                                            </div>
                                            <p class="notif-item-desc">
                                                @if($isStatusNotification)
                                                    {{ $data['pesan'] ?? 'Status pengajuan Anda telah diperbarui.' }}
                                                    @if(!empty($data['pesan_admin']))
                                                        <br><strong>Pesan dari admin:</strong> {{ $data['pesan_admin'] }}
                                                    @endif
                                                @else
                                                    Pengajuan: <strong>{{ $namaBarang }}</strong> ({{ number_format($jumlahBarang) }} unit)
                                                @endif
                                            </p>
                                        </div>
                                        @if($isUnread)
                                            <span class="notif-unread-dot" title="Belum dibaca"></span>
                                        @endif
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                        <form action="{{ route('admin.notifications.destroy', $notif->id) }}" method="POST" onsubmit="return confirm('Hapus notifikasi ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-notif-delete" aria-label="Hapus notifikasi" title="Hapus notifikasi">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 7h12m-10 0V5a1 1 0 011-1h6a1 1 0 011 1v2m2 0-.8 13H6.8L6 7m4 4v5m4-5v5" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @empty
                                <div class="notif-empty-state">
                                    <div class="notif-empty-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                        </svg>
                                    </div>
                                    <p class="notif-empty-text">Belum ada notifikasi pengajuan baru</p>
                                </div>
                            @endforelse
                        </div>

                        @if(auth()->user()->isAdmin() && $notifications->isNotEmpty())
                        <div class="notif-dropdown-footer">
                            <a href="{{ route('pengajuan.index') }}" class="notif-view-all-link">Lihat Semua Data Pengajuan &rarr;</a>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="user-profile-badge">
                    <div class="user-info">
                        <span class="user-name">{{ auth()->user()->name }}</span>
                        <span class="user-role">{{ auth()->user()->isAdmin() ? 'Admin' : 'Pengguna' }}</span>
                    </div>
                    <div class="avatar-box" title="{{ auth()->user()->name }}">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                </div>
            </div>
            @endauth
            @guest
            <a href="{{ route('login') }}" class="user-profile-badge guest-profile-link" aria-label="Login Admin" title="Login Admin">
                <span class="avatar-box" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.1a7.5 7.5 0 0115 0A17.9 17.9 0 0112 22.5a17.9 17.9 0 01-7.5-2.4z" />
                    </svg>
                </span>
            </a>
            @endguest
        </header>

        <!-- CONTENT BODY -->
        <main class="content-body">
            <!-- Flash Message Notification -->
            @if(session('success'))
                <div class="alert-success">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert-danger">
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>

    </div>

</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        if (!sidebar) return;

        if (sidebar.classList.contains('show')) {
            closeSidebar();
            return;
        }

        sidebar.classList.add('show');
        document.getElementById('sidebar-overlay')?.classList.add('show');
        document.body.classList.add('sidebar-open');
        const toggleButton = document.querySelector('.mobile-toggle-btn');
        toggleButton?.setAttribute('aria-expanded', 'true');
        toggleButton?.setAttribute('aria-label', 'Tutup Menu');
    }

    function closeSidebar() {
        document.getElementById('sidebar')?.classList.remove('show');
        document.getElementById('sidebar-overlay')?.classList.remove('show');
        document.body.classList.remove('sidebar-open');
        const toggleButton = document.querySelector('.mobile-toggle-btn');
        toggleButton?.setAttribute('aria-expanded', 'false');
        toggleButton?.setAttribute('aria-label', 'Buka Menu');
    }

    function toggleNotifDropdown(event) {
        if (event) event.stopPropagation();
        const dropdown = document.getElementById('notifDropdown');
        const button = document.getElementById('notifBellBtn');
        if (!dropdown) return;

        const isShown = dropdown.classList.contains('show');
        if (isShown) {
            dropdown.classList.remove('show');
            button?.setAttribute('aria-expanded', 'false');
        } else {
            dropdown.classList.add('show');
            button?.setAttribute('aria-expanded', 'true');
        }
    }

    document.addEventListener('click', function (event) {
        const wrapper = document.getElementById('notifDropdownWrapper');
        if (wrapper && !wrapper.contains(event.target)) {
            const dropdown = document.getElementById('notifDropdown');
            const button = document.getElementById('notifBellBtn');
            dropdown?.classList.remove('show');
            button?.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeSidebar();
            const dropdown = document.getElementById('notifDropdown');
            const button = document.getElementById('notifBellBtn');
            dropdown?.classList.remove('show');
            button?.setAttribute('aria-expanded', 'false');
        }
    });
</script>

</body>
</html>
