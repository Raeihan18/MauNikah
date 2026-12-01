<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — MauNikah</title>
    
    <!-- Google Fonts: Plus Jakarta Sans & Inter (Modern SaaS & Official Standard) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        :root {
            --mn-primary: #064E3B;         /* Deep Emerald Green (KUA Admin) */
            --mn-primary-dark: #033B30;    /* Dark Emerald */
            --mn-secondary: #0F766E;       /* Forest Teal */
            --mn-gold: #D6A441;            /* Accent Gold */
            --mn-gold-light: #FFF4D6;      /* Light Gold */
            --mn-gold-hover: #C39334;
            --mn-bg: #F5F7F5;              /* Clean soft background */
            --mn-card: #FFFFFF;            /* Pure white card */
            --mn-text-primary: #172B2A;    /* Dark Charcoal Teal */
            --mn-text-secondary: #64748B;  /* Slate Muted */
            --mn-success: #16A34A;         /* Emerald Success */
            --mn-warning: #EAB308;         /* Warm Amber */
            --mn-danger: #DC2626;          /* Crimson Danger */
            --mn-info: #2563EB;            /* Royal Blue Info */
            --mn-border: rgba(6, 78, 59, 0.08);
            --mn-sidebar-width: 270px;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--mn-bg);
            color: var(--mn-text-primary);
            min-height: 100vh;
            letter-spacing: -0.01em;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            font-weight: 700;
            letter-spacing: -0.025em;
            color: var(--mn-text-primary);
        }

        /* Sidebar Styling */
        #sidebar {
            width: var(--mn-sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #063B32 0%, #03251F 100%);
            color: #E6D5B8;
            overflow-y: auto;
            z-index: 1050;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(214, 164, 65, 0.15);
            box-shadow: 4px 0 24px rgba(6, 59, 50, 0.12);
        }

        /* Sidebar Scrollbar */
        #sidebar::-webkit-scrollbar {
            width: 5px;
        }
        #sidebar::-webkit-scrollbar-thumb {
            background: rgba(214, 164, 65, 0.2);
            border-radius: 10px;
        }

        .sidebar-brand-wrapper {
            padding: 1.75rem 1.5rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            text-decoration: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .sidebar-brand-logo {
            width: 44px;
            height: 44px;
            background: radial-gradient(circle at 30% 30%, #FFE8A3 0%, #D6A441 60%, #9E7422 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(214, 164, 65, 0.4);
            color: #063B32;
            flex-shrink: 0;
        }

        .sidebar-brand-text h4 {
            font-size: 1.4rem;
            font-weight: 800;
            color: #FFFFFF;
            margin: 0;
            letter-spacing: -0.03em;
            line-height: 1.1;
        }
        .sidebar-brand-text h4 span {
            color: var(--mn-gold);
        }
        .sidebar-brand-text .tagline {
            font-size: 0.68rem;
            color: var(--mn-gold-light);
            letter-spacing: 0.8px;
            text-transform: uppercase;
            font-weight: 600;
            display: block;
            margin-top: 2px;
            opacity: 0.9;
        }

        .sidebar-nav {
            list-style: none;
            padding: 1rem 0.85rem;
            margin: 0;
            flex-grow: 1;
        }

        .sidebar-header {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: rgba(245, 231, 197, 0.5);
            padding: 0.9rem 1rem 0.4rem;
            font-weight: 700;
        }

        .sidebar-item {
            margin-bottom: 0.35rem;
        }

        .sidebar-item a {
            display: flex;
            align-items: center;
            padding: 0.72rem 1rem;
            color: rgba(245, 231, 197, 0.85);
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            border-radius: 12px;
            transition: all 0.25s ease;
            position: relative;
        }

        .sidebar-item a .sidebar-icon {
            width: 20px;
            height: 20px;
            margin-right: 0.85rem;
            color: rgba(214, 164, 65, 0.9);
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .sidebar-item a:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
            transform: translateX(3px);
        }
        .sidebar-item a:hover .sidebar-icon {
            color: #FFFFFF;
            transform: scale(1.1);
        }

        /* Active Golden Pill (matches reference screenshot) */
        .sidebar-item.active a {
            background: linear-gradient(135deg, #D6A441 0%, #C39334 100%);
            color: #063B32 !important;
            font-weight: 700;
            box-shadow: 0 4px 18px rgba(214, 164, 65, 0.35);
        }
        .sidebar-item.active a .sidebar-icon {
            color: #063B32 !important;
            stroke-width: 2.4;
        }

        .sidebar-item .badge {
            margin-left: auto;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.3rem 0.6rem;
        }

        /* Islamic Silhouette Widget in Sidebar Footer */
        .sidebar-footer-widget {
            padding: 1.25rem 1.25rem 1.5rem;
            margin: 0.75rem 0.85rem 1rem;
            background: radial-gradient(circle at 50% 0%, rgba(214, 164, 65, 0.12) 0%, rgba(6, 59, 50, 0) 80%), rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(214, 164, 65, 0.18);
            border-radius: 14px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .sidebar-footer-widget .mosque-icon {
            color: var(--mn-gold);
            opacity: 0.9;
            margin-bottom: 0.5rem;
        }
        .sidebar-footer-widget p {
            font-size: 0.76rem;
            color: var(--mn-gold-light);
            margin: 0;
            font-style: italic;
            line-height: 1.4;
            font-weight: 500;
        }
        .sidebar-footer-widget .gold-ornament {
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--mn-gold), transparent);
            margin: 0.5rem auto 0;
            width: 70%;
        }

        /* Main Content wrapper */
        #content-wrapper {
            margin-left: var(--mn-sidebar-width);
            min-height: 100vh;
            min-width: 0;
            width: calc(100% - var(--mn-sidebar-width));
            max-width: 100%;
            display: flex;
            flex-direction: column;
            background-color: var(--mn-bg);
            transition: all 0.3s ease;
            overflow-x: hidden;
        }

        /* Topbar */
        .topbar {
            min-height: 72px;
            height: auto;
            background: #FFFFFF;
            border-bottom: 1px solid var(--mn-border);
            padding: 0.65rem 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 14px rgba(6, 59, 50, 0.02);
        }

        .topbar-title {
            min-width: 0;
            overflow: hidden;
        }

        .topbar-title h4 {
            font-size: clamp(1rem, 1.8vw, 1.25rem);
            font-weight: 700;
            color: var(--mn-text-primary);
            margin: 0;
            letter-spacing: -0.02em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .topbar-title p {
            font-size: 0.8rem;
            color: var(--mn-text-secondary);
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Upgrade Premium / Status Button */
        .btn-upgrade-premium {
            background-color: var(--mn-gold-light);
            color: var(--mn-primary);
            border: 1px solid rgba(214, 164, 65, 0.4);
            border-radius: 50px;
            padding: 0.42rem 1rem;
            font-size: 0.82rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            text-decoration: none;
            transition: all 0.25s ease;
            box-shadow: 0 2px 8px rgba(214, 164, 65, 0.15);
            white-space: nowrap;
            flex-shrink: 0;
        }
        .btn-upgrade-premium:hover {
            background-color: #EBD9B0;
            color: var(--mn-primary);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(214, 164, 65, 0.25);
        }

        .btn-bell-notif {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #F8F9FA;
            border: 1px solid var(--mn-border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--mn-text-primary);
            position: relative;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .btn-bell-notif:hover {
            background: #EDF2F0;
            color: var(--mn-primary);
        }
        .btn-bell-notif .notif-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            width: 18px;
            height: 18px;
            background: var(--mn-danger);
            color: #fff;
            border-radius: 50%;
            font-size: 0.65rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
        }

        /* User Profile Pill Dropdown */
        .user-profile-btn {
            background: #FFFFFF;
            border: 1px solid var(--mn-border);
            border-radius: 50px;
            padding: 0.35rem 0.85rem 0.35rem 0.45rem;
            display: flex;
            align-items: center;
            gap: 0.55rem;
            cursor: pointer;
            transition: all 0.2s ease;
            flex-shrink: 0;
            white-space: nowrap;
        }
        .user-profile-name {
            max-width: 155px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .user-profile-btn:hover {
            background: #F8F9FA;
            border-color: rgba(6, 59, 50, 0.18);
        }
        .user-avatar-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #E8F5E9;
            color: var(--mn-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
            border: 2px solid var(--mn-gold);
            overflow: hidden;
            flex-shrink: 0;
        }
        .user-avatar-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Common Utility Classes */
        .text-mn-primary { color: var(--mn-primary) !important; }
        .text-mn-secondary { color: var(--mn-secondary) !important; }
        .text-mn-gold { color: var(--mn-gold) !important; }
        .bg-mn-primary { background-color: var(--mn-primary) !important; color: #FFFFFF !important; }
        .bg-mn-secondary { background-color: var(--mn-secondary) !important; color: #FFFFFF !important; }
        .bg-mn-gold { background-color: var(--mn-gold) !important; color: #063B32 !important; }

        /* Cards & Components */
        .card-custom {
            background: #FFFFFF;
            border: 1px solid var(--mn-border);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(6, 59, 50, 0.04);
            transition: all 0.25s ease;
        }
        .card-custom:hover {
            box-shadow: 0 8px 28px rgba(6, 59, 50, 0.07);
        }

        /* Buttons */
        .btn-mn-primary {
            background-color: var(--mn-primary);
            color: #FFFFFF;
            border: none;
            padding: 0.6rem 1.4rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-mn-primary:hover {
            background-color: var(--mn-secondary);
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(6, 59, 50, 0.2);
        }

        .btn-mn-gold {
            background-color: var(--mn-gold);
            color: #063B32;
            border: none;
            padding: 0.6rem 1.4rem;
            border-radius: 10px;
            font-weight: 700;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-mn-gold:hover {
            background-color: var(--mn-gold-hover);
            color: #063B32;
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(214, 164, 65, 0.3);
        }

        .btn-mn-outline {
            border: 1.5px solid var(--mn-primary);
            color: var(--mn-primary);
            background: transparent;
            padding: 0.55rem 1.3rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.25s ease;
        }
        .btn-mn-outline:hover {
            background-color: var(--mn-primary);
            color: #FFFFFF;
        }

        .role-badge {
            font-size: 0.74rem;
            padding: 0.35rem 0.75rem;
            border-radius: 50px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .role-badge.super_admin { background-color: #4C1D95; color: #EDE9FE; }
        .role-badge.admin { background-color: #1E3A8A; color: #DBEAFE; }
        .role-badge.verifikator { background-color: #065F46; color: #D1FAE5; }
        .role-badge.penghulu { background-color: #854D0E; color: #FEF3C7; }
        .role-badge.calon_pengantin { background-color: #063B32; color: #F5E7C5; border: 1px solid #D6A441; }

        /* MauNikah Standard Responsive Table Architecture */
        .table-responsive {
            width: 100%;
            max-width: 100%;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
            border-radius: 14px;
            border: 1px solid var(--mn-border);
            background: #FFFFFF;
            margin-bottom: 1.25rem;
            position: relative;
        }

        /* Custom smooth thin scrollbar for table scroll */
        .table-responsive::-webkit-scrollbar {
            height: 7px;
        }
        .table-responsive::-webkit-scrollbar-track {
            background: #F1F5F9;
            border-radius: 10px;
        }
        .table-responsive::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 10px;
        }
        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }

        /* Responsive Table Minimum Width Classes */
        .table-mn-responsive {
            min-width: 820px;
            margin-bottom: 0 !important;
            vertical-align: middle;
        }
        .table-mn-responsive-checklist {
            min-width: 840px;
            margin-bottom: 0 !important;
            vertical-align: middle;
        }
        .table-mn-responsive-lg {
            min-width: 980px;
            margin-bottom: 0 !important;
            vertical-align: middle;
        }
        .table-mn-responsive-sm {
            min-width: 680px;
            margin-bottom: 0 !important;
            vertical-align: middle;
        }

        /* Table cells and padding consistency */
        .table th, .table td {
            padding: 0.75rem 0.85rem;
            vertical-align: middle;
        }

        /* Shared Professional Emerald Table & Folder Tabs */
        .mn-table-wrapper {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 0.9rem 1.1rem 1rem;
            box-shadow: 0 4px 16px rgba(6, 59, 50, 0.04);
        }
        .mn-folder-tabs-scroll {
            display: flex;
            align-items: flex-end;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-bottom: 1px solid #E5EAE8;
            margin-bottom: 0.85rem;
            padding: 0;
        }
        .mn-folder-tabs-bar {
            display: flex;
            flex-wrap: nowrap;
            align-items: flex-end;
            gap: 6px;
            min-width: max-content;
        }
        .mn-folder-tab {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.52rem 1.15rem;
            border-radius: 10px 10px 0 0;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            background-color: #F4F6F8;
            color: #334155;
            border: 1px solid #EDF0F3;
            border-bottom: none;
            transition: all 0.18s ease;
            white-space: nowrap;
            cursor: pointer;
            line-height: 1.25;
        }
        .mn-folder-tab:hover {
            background-color: #EAF2EE;
            color: #064E3B;
        }
        .mn-folder-tab.active {
            background-color: #064E3B;
            color: #FFFFFF;
            border-color: #064E3B;
        }
        .mn-emerald-table-box {
            background: #FFFFFF;
            border: 1px solid #E5EAE8;
            border-radius: 10px;
            overflow: hidden;
        }
        .table-mn-emerald thead th {
            background-color: #064E3B !important;
            color: #FFFFFF !important;
            font-size: 0.77rem;
            font-weight: 700;
            letter-spacing: 0.015em;
            padding: 0.8rem 0.65rem !important;
            border: none !important;
            vertical-align: middle;
            white-space: normal;
            line-height: 1.3;
        }
        .table-mn-emerald tbody td {
            padding: 0.8rem 0.65rem !important;
            vertical-align: middle;
            font-size: 0.83rem;
            border-bottom: 1px solid #EEF2F0;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .table-mn-emerald tbody tr:hover {
            background-color: #F8FAF9;
        }

        .th-nowrap, .td-nowrap {
            white-space: nowrap !important;
        }

        /* Column Specific Classes */
        .col-mn-no {
            width: 44px !important;
            min-width: 40px !important;
            max-width: 50px !important;
            text-align: center;
            white-space: nowrap !important;
        }
        .col-mn-doc-name {
            min-width: 220px !important;
        }
        .col-mn-party {
            width: 125px !important;
            min-width: 110px !important;
            white-space: nowrap !important;
            text-align: center;
        }
        .col-mn-status {
            width: 145px !important;
            min-width: 130px !important;
            white-space: nowrap !important;
            text-align: center;
        }
        .col-mn-file {
            width: 165px !important;
            min-width: 140px !important;
        }
        .col-mn-actions {
            width: 210px !important;
            min-width: 175px !important;
            white-space: nowrap !important;
            text-align: center;
        }

        /* Sticky Action Column so upload / action buttons are ALWAYS visible */
        .col-sticky-action {
            position: sticky;
            right: 0;
            background-color: #FFFFFF;
            z-index: 2;
            box-shadow: -4px 0 10px -2px rgba(6, 59, 50, 0.08);
        }
        thead th.col-sticky-action {
            background-color: #064E3B !important;
            color: #FFFFFF !important;
            z-index: 3;
        }
        .table-hover tbody tr:hover td.col-sticky-action {
            background-color: #F8FAFC !important;
        }

        /* MauNikah Professional Designer Stat Summary Cards */
        .mn-stat-summary-card {
            border-radius: 18px;
            padding: 1.2rem 1.3rem;
            height: 100%;
            position: relative;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            border: 1.5px solid transparent;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .mn-stat-summary-card:hover {
            transform: translateY(-3px);
        }

        /* 1. Card Terverifikasi (Emerald Elegance) */
        .mn-stat-summary-card.stat-verified {
            background: linear-gradient(145deg, #F0FDF4 0%, #DCFCE7 100%);
            border-color: #86EFAC;
            box-shadow: 0 4px 16px rgba(16, 185, 129, 0.08);
        }
        .mn-stat-summary-card.stat-verified:hover {
            box-shadow: 0 8px 24px rgba(16, 185, 129, 0.18);
            border-color: #4ADE80;
        }
        .mn-stat-summary-card.stat-verified .stat-summary-icon {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35);
            border: 2px solid rgba(255, 255, 255, 0.6);
        }
        .mn-stat-summary-card.stat-verified .stat-summary-number {
            color: #064E3B;
        }
        .mn-stat-summary-card.stat-verified .stat-summary-label {
            color: #047857;
        }

        /* 2. Card Menunggu Pemeriksaan (Warm Gold Amber) */
        .mn-stat-summary-card.stat-pending {
            background: linear-gradient(145deg, #FFFDF0 0%, #FEF3C7 100%);
            border-color: #FCD34D;
            box-shadow: 0 4px 16px rgba(245, 158, 11, 0.08);
        }
        .mn-stat-summary-card.stat-pending:hover {
            box-shadow: 0 8px 24px rgba(245, 158, 11, 0.18);
            border-color: #FBBF24;
        }
        .mn-stat-summary-card.stat-pending .stat-summary-icon {
            background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
            border: 2px solid rgba(255, 255, 255, 0.6);
        }
        .mn-stat-summary-card.stat-pending .stat-summary-number {
            color: #78350F;
        }
        .mn-stat-summary-card.stat-pending .stat-summary-label {
            color: #92400E;
        }

        /* 3. Card Belum Diunggah (Soft Sky Cobalt - Action Required) */
        .mn-stat-summary-card.stat-unuploaded {
            background: linear-gradient(145deg, #F8FAFC 0%, #EFF6FF 100%);
            border-color: #BFDBFE;
            box-shadow: 0 4px 16px rgba(59, 130, 246, 0.06);
        }
        .mn-stat-summary-card.stat-unuploaded:hover {
            box-shadow: 0 8px 24px rgba(59, 130, 246, 0.16);
            border-color: #93C5FD;
        }
        .mn-stat-summary-card.stat-unuploaded .stat-summary-icon {
            background: linear-gradient(135deg, #3B82F6 0%, #1D4ED8 100%);
            box-shadow: 0 6px 16px rgba(59, 130, 246, 0.32);
            border: 2px solid rgba(255, 255, 255, 0.6);
        }
        .mn-stat-summary-card.stat-unuploaded .stat-summary-number {
            color: #1E3A8A;
        }
        .mn-stat-summary-card.stat-unuploaded .stat-summary-label {
            color: #1D4ED8;
        }

        /* 4. Card Total Dokumen (Royal Emerald Slate - Grand Total) */
        .mn-stat-summary-card.stat-total {
            background: linear-gradient(145deg, #FAFDFB 0%, #F1F5F9 100%);
            border-color: #CBD5E1;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        }
        .mn-stat-summary-card.stat-total:hover {
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.14);
            border-color: #94A3B8;
        }
        .mn-stat-summary-card.stat-total .stat-summary-icon {
            background: linear-gradient(135deg, #064E3B 0%, #033B30 100%);
            box-shadow: 0 6px 16px rgba(6, 78, 59, 0.3);
            border: 2px solid rgba(255, 255, 255, 0.6);
        }
        .mn-stat-summary-card.stat-total .stat-summary-number {
            color: #064E3B;
        }
        .mn-stat-summary-card.stat-total .stat-summary-label {
            color: #334155;
        }

        /* Common Icon Badge & Typography */
        .mn-stat-summary-card .stat-summary-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            flex-shrink: 0;
            transition: transform 0.25s ease;
        }
        .mn-stat-summary-card:hover .stat-summary-icon {
            transform: scale(1.08) rotate(3deg);
        }
        .mn-stat-summary-card .stat-summary-body {
            flex-grow: 1;
            min-width: 0;
            overflow: hidden;
        }
        .mn-stat-summary-card .stat-summary-number {
            font-size: 2.15rem;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.03em;
            margin-bottom: 0.35rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .mn-stat-summary-card .stat-summary-label {
            font-size: 0.85rem;
            font-weight: 700;
            line-height: 1.3;
            white-space: normal;
            word-break: break-word;
            margin: 0;
        }

        /* Action Buttons: Strict horizontal layout that NEVER collapses into vertical stacking */
        .btn-action-group {
            display: inline-flex !important;
            align-items: center;
            gap: 4px;
            flex-wrap: nowrap !important;
            white-space: nowrap !important;
        }
        .btn-action-group .btn {
            white-space: nowrap !important;
            flex-shrink: 0;
            padding: 0.32rem 0.65rem;
            font-size: 0.82rem;
            line-height: 1.4;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        /* Form and Modal Layout Safeguards */
        .form-control, .form-select {
            max-width: 100%;
        }
        .modal-dialog {
            max-width: min(94vw, 560px);
            margin: 1.75rem auto;
        }
        .modal-dialog.modal-lg {
            max-width: min(94vw, 860px);
        }
        .modal-dialog.modal-xl {
            max-width: min(94vw, 1140px);
        }
        .modal-dialog.modal-sm {
            max-width: min(94vw, 400px);
        }

        /* Mobile Overlay */
        #sidebarOverlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(6, 59, 50, 0.55);
            backdrop-filter: blur(4px);
            z-index: 1055;
            display: none;
            transition: opacity 0.3s ease;
        }
        #sidebarOverlay.active {
            display: block;
        }

        /* Responsive Breakpoints & Zoom Adaptations */
        @media (max-width: 992px) {
            #sidebar {
                margin-left: calc(-1 * var(--mn-sidebar-width));
                z-index: 1060;
            }
            #sidebar.active {
                margin-left: 0;
                box-shadow: 4px 0 30px rgba(0, 0, 0, 0.35);
            }
            #content-wrapper {
                margin-left: 0;
                width: 100%;
                max-width: 100%;
            }
            .topbar {
                padding: 0.65rem 1rem;
            }
            .topbar-title p {
                display: none !important;
            }
        }

        @media (max-width: 768px) {
            .topbar {
                padding: 0.5rem 0.85rem;
            }
            .topbar-title h4 {
                font-size: 1.05rem;
            }
            main.container-fluid {
                padding-left: 0.85rem !important;
                padding-right: 0.85rem !important;
                padding-top: 1rem !important;
                padding-bottom: 1rem !important;
            }
            .card-custom {
                padding: 1.25rem !important;
            }
            .modal-dialog {
                margin: 0.75rem auto;
            }
        }

        @media (max-width: 480px) {
            .btn-upgrade-premium {
                display: none !important;
            }
            .user-profile-btn {
                padding: 0.25rem 0.45rem;
            }
            .user-profile-btn span {
                display: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Mobile Sidebar Overlay -->
    <div id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <aside id="sidebar">
        <!-- Logo & Brand Header -->
        <div class="sidebar-brand-wrapper d-flex align-items-center justify-content-between">
            <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <div class="sidebar-brand-logo">
                    <i data-lucide="heart" style="width: 24px; height: 24px; fill: #063B32; stroke: #063B32;"></i>
                </div>
                <div class="sidebar-brand-text">
                    <h4>Mau<span>Nikah</span></h4>
                    <span class="tagline">Mudah · Cepat · Terpercaya</span>
                </div>
            </a>
            <button type="button" class="btn btn-sm btn-link text-white-50 d-lg-none p-1 ms-auto" id="sidebarCloseBtn" aria-label="Tutup Menu">
                <i data-lucide="x" style="width: 22px; height: 22px; color: #F5E7C5;"></i>
            </button>
        </div>

        @php
            $user = Auth::user();
            $role = $user->primary_role;
            $unreadCount = $user->notifications()->where('is_read', false)->count();
        @endphp

        <ul class="sidebar-nav">
            <!-- Calon Pengantin Navigation -->
            @if($user->hasRole('calon_pengantin'))
                <li class="sidebar-header">Menu Utama</li>
                <li class="sidebar-item {{ request()->routeIs('pengantin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('pengantin.dashboard') }}">
                        <i data-lucide="layout-dashboard" class="sidebar-icon"></i>
                        <span>Dashboard Saya</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('pengantin.profile*') ? 'active' : '' }}">
                    <a href="{{ route('pengantin.profile') }}">
                        <i data-lucide="users" class="sidebar-icon"></i>
                        <span>Data Kedua Mempelai</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('pengantin.application*') ? 'active' : '' }}">
                    <a href="{{ route('pengantin.application') }}">
                        <i data-lucide="calendar" class="sidebar-icon"></i>
                        <span>Rencana Akad & Lokasi</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('pengantin.documents*') ? 'active' : '' }}">
                    <a href="{{ route('pengantin.documents') }}">
                        <i data-lucide="clipboard-check" class="sidebar-icon"></i>
                        <span>Checklist & Berkas</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('pengantin.invitation*') ? 'active' : '' }}">
                    <a href="{{ route('pengantin.invitation') }}">
                        <i data-lucide="mail-heart" class="sidebar-icon"></i>
                        <span>Undangan Digital</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('pengantin.notifications') ? 'active' : '' }}">
                    <a href="{{ route('pengantin.notifications') }}">
                        <i data-lucide="bell" class="sidebar-icon"></i>
                        <span>Notifikasi</span>
                        @if($unreadCount > 0)
                            <span class="badge bg-danger rounded-pill">{{ $unreadCount }}</span>
                        @endif
                    </a>
                </li>
            @endif

            <!-- Verifikator Navigation -->
            @if($user->hasRole('verifikator'))
                <li class="sidebar-header">Portal Verifikator</li>
                <li class="sidebar-item {{ request()->routeIs('verifikator.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('verifikator.dashboard') }}">
                        <i data-lucide="layout-dashboard" class="sidebar-icon"></i>
                        <span>Dashboard Verifikasi</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('verifikator.applications*') ? 'active' : '' }}">
                    <a href="{{ route('verifikator.applications') }}">
                        <i data-lucide="folder-check" class="sidebar-icon"></i>
                        <span>Antrean Pengajuan</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('verifikator.history') ? 'active' : '' }}">
                    <a href="{{ route('verifikator.history') }}">
                        <i data-lucide="history" class="sidebar-icon"></i>
                        <span>Riwayat Verifikasi</span>
                    </a>
                </li>
            @endif

            <!-- Penghulu Navigation -->
            @if($user->hasRole('penghulu'))
                <li class="sidebar-header">Portal Penghulu</li>
                <li class="sidebar-item {{ request()->routeIs('penghulu.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('penghulu.dashboard') }}">
                        <i data-lucide="layout-dashboard" class="sidebar-icon"></i>
                        <span>Dashboard Tugas</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('penghulu.schedules*') ? 'active' : '' }}">
                    <a href="{{ route('penghulu.schedules') }}">
                        <i data-lucide="calendar-check-2" class="sidebar-icon"></i>
                        <span>Jadwal Akad Nikah</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('penghulu.reports*') ? 'active' : '' }}">
                    <a href="{{ route('penghulu.reports') }}">
                        <i data-lucide="bar-chart-2" class="sidebar-icon"></i>
                        <span>Laporan Kinerja</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('penghulu.profile*') ? 'active' : '' }}">
                    <a href="{{ route('penghulu.profile') }}">
                        <i data-lucide="user-cog" class="sidebar-icon"></i>
                        <span>Profil Penghulu</span>
                    </a>
                </li>
            @endif

            <!-- Admin KUA Navigation -->
            @if($user->hasRole('admin') || $user->hasRole('super_admin'))
                <li class="sidebar-header">Operasional KUA</li>
                <li class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <i data-lucide="layout-dashboard" class="sidebar-icon"></i>
                        <span>Dashboard Admin</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('admin.couples*') ? 'active' : '' }}">
                    <a href="{{ route('admin.couples') }}">
                        <i data-lucide="users" class="sidebar-icon"></i>
                        <span>Calon Pengantin</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('admin.schedules*') ? 'active' : '' }}">
                    <a href="{{ route('admin.schedules') }}">
                        <i data-lucide="calendar-range" class="sidebar-icon"></i>
                        <span>Jadwal & Penugasan</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('admin.officials*') ? 'active' : '' }}">
                    <a href="{{ route('admin.officials') }}">
                        <i data-lucide="user-check" class="sidebar-icon"></i>
                        <span>Petugas KUA</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('admin.mass_weddings*') ? 'active' : '' }}">
                    <a href="{{ route('admin.mass_weddings') }}">
                        <i data-lucide="award" class="sidebar-icon"></i>
                        <span>Nikah Massal</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('admin.banners*') ? 'active' : '' }}">
                    <a href="{{ route('admin.banners') }}">
                        <i data-lucide="image" class="sidebar-icon"></i>
                        <span>Kelola Banner</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('admin.guides*') ? 'active' : '' }}">
                    <a href="{{ route('admin.guides') }}">
                        <i data-lucide="book-open" class="sidebar-icon"></i>
                        <span>Kelola Panduan</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
                    <a href="{{ route('admin.reports') }}">
                        <i data-lucide="printer" class="sidebar-icon"></i>
                        <span>Laporan Pelayanan</span>
                    </a>
                </li>
            @endif

            <!-- Super Admin Navigation -->
            @if($user->hasRole('super_admin'))
                <li class="sidebar-header">Sistem & Konfigurasi</li>
                <li class="sidebar-item {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('superadmin.dashboard') }}">
                        <i data-lucide="shield-check" class="sidebar-icon"></i>
                        <span>Dashboard Utama</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('superadmin.users*') ? 'active' : '' }}">
                    <a href="{{ route('superadmin.users') }}">
                        <i data-lucide="user-cog" class="sidebar-icon"></i>
                        <span>Seluruh Pengguna</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('superadmin.roles*') ? 'active' : '' }}">
                    <a href="{{ route('superadmin.roles') }}">
                        <i data-lucide="key" class="sidebar-icon"></i>
                        <span>Role & Permissions</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('superadmin.themes*') ? 'active' : '' }}">
                    <a href="{{ route('superadmin.themes') }}">
                        <i data-lucide="palette" class="sidebar-icon"></i>
                        <span>Tema Undangan</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('superadmin.logs*') ? 'active' : '' }}">
                    <a href="{{ route('superadmin.logs') }}">
                        <i data-lucide="activity" class="sidebar-icon"></i>
                        <span>Audit Log Sistem</span>
                    </a>
                </li>
                <li class="sidebar-item {{ (request()->routeIs('superadmin.settings') && !request()->routeIs('superadmin.settings.reset*')) ? 'active' : '' }}">
                    <a href="{{ route('superadmin.settings') }}">
                        <i data-lucide="settings" class="sidebar-icon"></i>
                        <span>Pengaturan Sistem</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('superadmin.settings.reset*') ? 'active' : '' }}">
                    <a href="{{ route('superadmin.settings.reset') }}" style="color: #FCA5A5;">
                        <i data-lucide="refresh-cw" class="sidebar-icon" style="color: #F87171;"></i>
                        <span class="text-danger fw-semibold" style="color: #FCA5A5 !important;">Reset Seluruh Data</span>
                    </a>
                </li>
            @endif

            <li class="sidebar-header mt-2">Lainnya</li>
            <li class="sidebar-item">
                <a href="{{ route('home') }}" target="_blank">
                    <i data-lucide="external-link" class="sidebar-icon"></i>
                    <span>Lihat Website Publik</span>
                </a>
            </li>
        </ul>

        <!-- Bottom Islamic Silhouette Card & Help Widget -->
        <div class="sidebar-footer-widget mb-2">
            <svg class="mosque-icon" width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3c-1.5 1.5-3 3.5-3 6h6c0-2.5-1.5-4.5-3-6z"/>
                <path d="M9 9v12H4v-7l2.5-2.5L9 9z"/>
                <path d="M15 9v12h5v-7l-2.5-2.5L15 9z"/>
                <path d="M9 21h6"/>
                <path d="M12 3V1"/>
                <circle cx="12" cy="1" r="0.5"/>
            </svg>
            <p>Menuju Pernikahan<br>Sakinah, Mawaddah, Warahmah</p>
            <div class="gold-ornament"></div>
        </div>

        <!-- Butuh Bantuan Widget -->
        <button type="button" data-bs-toggle="modal" data-bs-target="#helpCenterModal"
            class="mx-3 mb-3 p-2 rounded-pill d-flex align-items-center justify-content-between border-0 text-start"
            style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(214, 164, 65, 0.3) !important; cursor: pointer; width: calc(100% - 2rem);"
            title="Pusat Bantuan MauNikah">
            <div class="d-flex align-items-center gap-2 ps-2">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; background: rgba(214, 164, 65, 0.2); color: var(--mn-gold);">
                    <i data-lucide="headphones" style="width: 14px; height: 14px;"></i>
                </div>
                <div style="line-height: 1.15;">
                    <span class="d-block text-white" style="font-size: 0.72rem; font-weight: 700;">Butuh Bantuan?</span>
                    <small style="font-size: 0.65rem; color: #F5E7C5;">Hubungi Admin KUA</small>
                </div>
            </div>
            <div class="pe-2" style="color: var(--mn-gold);">
                <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
            </div>
        </button>
    </aside>

    <!-- Content Wrapper -->
    <div id="content-wrapper">
        <!-- Topbar -->
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none p-2 border" id="sidebarToggle" aria-label="Toggle Navigation">
                    <i data-lucide="menu" style="width: 20px; height: 20px;"></i>
                </button>
                <div class="topbar-title">
                    <h4>@yield('page_title', 'Sistem Informasi Pelayanan Nikah')</h4>
                    @hasSection('page_subtitle')
                        <p class="d-none d-md-block text-muted small mb-0">@yield('page_subtitle')</p>
                    @else
                        <p class="d-none d-md-block text-muted small mb-0">Sistem Informasi Layanan Pernikahan &amp; Manajemen KUA Terpadu</p>
                    @endif
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 gap-md-3 flex-shrink-0">
                <!-- Role Status Pill -->
                @if($user->hasRole('calon_pengantin'))
                    <a href="{{ route('pengantin.invitation') }}" class="btn-upgrade-premium d-none d-sm-inline-flex">
                        <i data-lucide="crown" style="width: 15px; height: 15px; color: #D6A441;"></i>
                        <span>Upgrade Premium</span>
                    </a>
                @elseif($user->hasRole('verifikator'))
                    <div class="btn-upgrade-premium d-none d-sm-inline-flex" style="background-color: #D1FAE5; border-color: #10B981; color: #065F46;">
                        <i data-lucide="shield-check" style="width: 15px; height: 15px; color: #159568;"></i>
                        <span>Verifikator KUA</span>
                    </div>
                @elseif($user->hasRole('penghulu'))
                    <div class="btn-upgrade-premium d-none d-sm-inline-flex" style="background-color: #FEF3C7; border-color: #F59E0B; color: #92400E;">
                        <i data-lucide="award" style="width: 15px; height: 15px; color: #D6A441;"></i>
                        <span>Penghulu KUA Resmi</span>
                    </div>
                @elseif($user->hasRole('admin'))
                    <div class="btn-upgrade-premium d-none d-sm-inline-flex" style="background-color: #EFF6FF; border-color: #BFDBFE; color: #1E40AF;">
                        <i data-lucide="landmark" style="width: 15px; height: 15px; color: #2563EB;"></i>
                        <span>Administrator KUA</span>
                    </div>
                @elseif($user->hasRole('super_admin'))
                    <div class="btn-upgrade-premium d-none d-sm-inline-flex" style="background-color: #EDE9FE; border-color: #8B5CF6; color: #5B21B6;">
                        <i data-lucide="shield-alert" style="width: 15px; height: 15px; color: #7C3AED;"></i>
                        <span>Super Administrator</span>
                    </div>
                @endif

                <!-- Profile Dropdown -->
                <div class="dropdown">
                    <div class="user-profile-btn" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-avatar-circle">
                            @if($user->avatar)
                                <img src="{{ $user->avatar }}" alt="{{ $user->name }}">
                            @elseif($user->hasRole('calon_pengantin') && $user->coupleProfile?->groom_photo)
                                <img src="{{ $user->coupleProfile->groom_photo_url }}" alt="{{ $user->name }}">
                            @else
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            @endif
                        </div>
                        <span class="fw-semibold small d-none d-sm-inline-block text-dark user-profile-name">{{ $user->name }}</span>
                        <i data-lucide="chevron-down" style="width: 14px; height: 14px; color: #718096;"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="border-radius: 12px; min-width: 220px;">
                        <li class="px-3 py-2 border-bottom">
                            <span class="fw-bold d-block text-dark text-truncate">{{ $user->name }}</span>
                            <small class="text-muted text-truncate d-block">{{ $user->email }}</small>
                            <span class="badge mt-1" style="background-color: #064E3B; color: #F5E7C5; font-size: 0.68rem;">{{ $user->role_display_name }}</span>
                        </li>
                        @if($user->hasRole('calon_pengantin'))
                            <li>
                                <a class="dropdown-item py-2 mt-1 rounded" href="{{ route('pengantin.profile') }}">
                                    <i data-lucide="user" style="width: 16px; height: 16px; margin-right: 8px;"></i> Profil Mempelai
                                </a>
                            </li>
                        @elseif($user->hasRole('admin'))
                            <li>
                                <a class="dropdown-item py-2 mt-1 rounded" href="{{ route('admin.schedules') }}">
                                    <i data-lucide="calendar" style="width: 16px; height: 16px; margin-right: 8px;"></i> Jadwal &amp; Penugasan
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 rounded" href="{{ route('admin.officials') }}">
                                    <i data-lucide="users" style="width: 16px; height: 16px; margin-right: 8px;"></i> Petugas KUA
                                </a>
                            </li>
                        @elseif($user->hasRole('verifikator'))
                            <li>
                                <a class="dropdown-item py-2 mt-1 rounded" href="{{ route('verifikator.applications') }}">
                                    <i data-lucide="folder-check" style="width: 16px; height: 16px; margin-right: 8px;"></i> Antrean Berkas
                                </a>
                            </li>
                        @elseif($user->hasRole('penghulu'))
                            <li>
                                <a class="dropdown-item py-2 mt-1 rounded" href="{{ route('penghulu.schedules') }}">
                                    <i data-lucide="calendar" style="width: 16px; height: 16px; margin-right: 8px;"></i> Jadwal Tugas
                                </a>
                            </li>
                        @elseif($user->hasRole('super_admin'))
                            <li>
                                <a class="dropdown-item py-2 mt-1 rounded" href="{{ route('superadmin.users') }}">
                                    <i data-lucide="users" style="width: 16px; height: 16px; margin-right: 8px;"></i> Kelola Pengguna
                                </a>
                            </li>
                        @endif
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger py-2 rounded">
                                    <i data-lucide="log-out" style="width: 16px; height: 16px; margin-right: 8px;"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

                <!-- Real-Time Notification Bell with Dropdown Menu (All Roles) -->
                @php
                    $topbarUnreadCount = $user->notifications()->where('is_read', false)->count();
                    $topbarNotifs = $user->notifications()->latest()->take(6)->get();
                    $notifFooterUrl = $user->hasRole('calon_pengantin') ? route('pengantin.notifications') : route('notifications.index');
                @endphp
                <div class="dropdown">
                    <button class="btn-bell-notif" data-bs-toggle="dropdown" aria-expanded="false" title="Pusat Pemberitahuan">
                        <i data-lucide="bell" style="width: 18px; height: 18px;"></i>
                        @if($topbarUnreadCount > 0)
                            <span class="notif-badge">{{ $topbarUnreadCount > 9 ? '9+' : $topbarUnreadCount }}</span>
                        @endif
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-0" style="border-radius: 14px; width: min(340px, 90vw); overflow: hidden;">
                        <li class="p-3 border-bottom d-flex justify-content-between align-items-center" style="background-color: #F8FAF9;">
                            <div>
                                <h6 class="fw-bold mb-0 text-dark small">Pusat Notifikasi</h6>
                                <small class="text-muted" style="font-size: 0.72rem;">
                                    {{ $topbarUnreadCount > 0 ? $topbarUnreadCount . ' pemberitahuan belum dibaca' : 'Semua notifikasi sudah dibaca' }}
                                </small>
                            </div>
                            @if($topbarUnreadCount > 0)
                                <form method="POST" action="{{ route('notifications.mark_read') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="badge border-0" style="background-color: #064E3B; color: #FFF4D6; font-size: 0.68rem; cursor: pointer; padding: 0.35rem 0.6rem;">
                                        Tandai Dibaca
                                    </button>
                                </form>
                            @endif
                        </li>
                        <li>
                            <div class="list-group list-group-flush small" style="max-height: 290px; overflow-y: auto;">
                                @forelse($topbarNotifs as $tn)
                                    @php
                                        $badgeColor = match($tn->type) {
                                            'success' => 'bg-success',
                                            'warning' => 'bg-warning text-dark',
                                            'danger' => 'bg-danger',
                                            default => 'bg-info text-dark',
                                        };
                                        $badgeLabel = match($tn->type) {
                                            'success' => 'Selesai / Valid',
                                            'warning' => 'Perhatian',
                                            'danger' => 'Penting',
                                            default => 'Informasi',
                                        };
                                    @endphp
                                    <a href="{{ $tn->action_url ?: $notifFooterUrl }}" class="list-group-item list-group-item-action p-3 border-bottom {{ !$tn->is_read ? 'bg-light' : '' }}">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="badge {{ $badgeColor }}" style="font-size: 0.65rem;">{{ $badgeLabel }}</span>
                                            @if(!$tn->is_read)
                                                <span class="rounded-circle d-inline-block" style="width: 7px; height: 7px; background-color: #064E3B;" title="Belum dibaca"></span>
                                            @endif
                                            <small class="text-muted ms-auto" style="font-size: 0.68rem;">{{ $tn->created_at->diffForHumans() }}</small>
                                        </div>
                                        <p class="mb-0 text-dark fw-semibold" style="font-size: 0.8rem;">{{ $tn->title }}</p>
                                        <small class="text-muted d-block mt-1" style="line-height: 1.35;">{{ Str::limit($tn->message, 95) }}</small>
                                    </a>
                                @empty
                                    <div class="text-center py-4 text-muted">
                                        <i data-lucide="bell-off" style="width: 24px; height: 24px; color: #CBD5E1; margin-bottom: 0.35rem;"></i>
                                        <p class="mb-0 small">Belum ada pemberitahuan terbaru.</p>
                                    </div>
                                @endforelse
                            </div>
                        </li>
                        <li class="p-2 text-center border-top bg-light">
                            <a href="{{ $notifFooterUrl }}" class="text-decoration-none fw-bold text-dark small" style="font-size: 0.78rem;">
                                Lihat Semua Notifikasi &rarr;
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Main Body Content -->
        <main class="container-fluid px-3 px-md-4 py-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background-color: #ECFDF5; border-left: 4px solid var(--mn-success) !important; border-radius: 12px;">
                    <div class="d-flex align-items-center">
                        <i data-lucide="check-circle" class="text-success me-2" style="width: 20px; height: 20px;"></i>
                        <span class="fw-medium text-dark">{{ session('success') }}</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background-color: #FEF2F2; border-left: 4px solid var(--mn-danger) !important; border-radius: 12px;">
                    <div class="d-flex align-items-center">
                        <i data-lucide="alert-triangle" class="text-danger me-2" style="width: 20px; height: 20px;"></i>
                        <span class="fw-medium text-dark">{{ session('error') }}</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background-color: #EFF6FF; border-left: 4px solid #2563EB !important; border-radius: 12px;">
                    <div class="d-flex align-items-center">
                        <i data-lucide="info" class="text-primary me-2" style="width: 20px; height: 20px;"></i>
                        <span class="fw-medium text-dark">{{ session('info') }}</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Dashboard Footer -->
        <footer class="mt-auto py-3 px-4 border-top bg-white">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small text-muted">
                <div>
                    &copy; {{ date('Y') }} <strong>MauNikah</strong>. Semua hak dilindungi.
                </div>
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('public.guides') }}" class="text-decoration-none text-muted">Syarat & Ketentuan</a>
                    <span>•</span>
                    <a href="{{ route('public.guides') }}" class="text-decoration-none text-muted">Kebijakan Privasi</a>
                    <span>•</span>
                    <button type="button" data-bs-toggle="modal" data-bs-target="#helpCenterModal" class="btn btn-link p-0 text-decoration-none text-muted small">Bantuan</button>
                    <span class="d-none d-sm-inline">•</span>
                    <div class="d-none d-sm-flex gap-2 ms-2">
                        <a href="{{ route('public.guides') }}" class="text-muted" title="Panduan Layanan"><i class="bi bi-book"></i></a>
                        <a href="{{ route('home') }}" class="text-muted" title="Beranda MauNikah"><i class="bi bi-globe"></i></a>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Modal Pusat Bantuan & Kontak Admin KUA -->
    <div class="modal fade" id="helpCenterModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px; border: 1px solid var(--mn-border);">
                <div class="modal-header" style="background-color: #F8FAF9; border-bottom: 1px solid var(--mn-border);">
                    <div class="d-flex align-items-center gap-2">
                        <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #064E3B;">
                            <i data-lucide="headphones" style="width: 18px; height: 18px;"></i>
                        </div>
                        <h5 class="modal-title fw-bold text-dark mb-0">Pusat Bantuan &amp; Layanan KUA</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="small text-muted mb-3">
                        Mengalami kendala pada pendaftaran nikah, verifikasi berkas, atau penjadwalan akad? Hubungi tim operasional KUA atau pelajari panduan resmi berikut:
                    </p>
                    <div class="d-flex flex-column gap-2 mb-3">
                        <div class="p-3 rounded-3 border bg-light small">
                            <div class="fw-bold text-dark mb-1">Jam Operasional KUA</div>
                            <div class="text-secondary">Senin – Jumat, Pukul 08.00 – 16.00 WIB</div>
                        </div>
                        <div class="p-3 rounded-3 border bg-light small">
                            <div class="fw-bold text-dark mb-1">Layanan Bantuan Teknis &amp; Administrasi</div>
                            <div class="text-secondary">Email: layanan@maunikah.test &bull; Telp/WA KUA: 0812-3456-7891</div>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('public.guides') }}" class="btn btn-mn-primary btn-sm flex-fill">
                            <i data-lucide="book-open" style="width: 14px; height: 14px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                            <span>Baca Panduan Layanan</span>
                        </a>
                        <a href="{{ route('notifications.index') }}" class="btn btn-outline-secondary btn-sm flex-fill">
                            <i data-lucide="bell" style="width: 14px; height: 14px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                            <span>Lihat Notifikasi Saya</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Initialize Lucide Icons
        if (window.lucide) {
            lucide.createIcons();
        }

        // Mobile Sidebar Toggle
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function toggleSidebar() {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
        }

        sidebarToggle?.addEventListener('click', toggleSidebar);
        sidebarOverlay?.addEventListener('click', toggleSidebar);

        const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');
        sidebarCloseBtn?.addEventListener('click', toggleSidebar);

        // Auto close drawer when clicking nav link on mobile/tablet
        document.querySelectorAll('#sidebar .sidebar-item a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 992 && sidebar.classList.contains('active')) {
                    toggleSidebar();
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
