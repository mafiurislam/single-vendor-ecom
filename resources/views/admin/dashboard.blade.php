<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <meta name="theme-color" content="#1e1b4b">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="manifest" href="/manifest.json">
    <title>Aachho Jaipur — Modern Admin Dashboard &amp; Storefront CMS</title>
    <link rel="icon" type="image/png" href="{{ $settings['favicon_url'] ?? 'https://www.aachho.com/cdn/shop/files/unit-logo_32x32.png?v=1684735724' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Tenor+Sans&display=swap" rel="stylesheet">
    <style>
        :root {
            --rose: #e11d48;
            --rose-soft: #ffe4e6;
            --coral: #d97676;
            --indigo: #4f46e5;
            --indigo-soft: #e0e7ff;
            --emerald: #059669;
            --emerald-soft: #d1fae5;
            --amber: #d97706;
            --amber-soft: #fef3c7;
            --sky: #0284c7;
            --sky-soft: #e0f2fe;
            --violet: #7c3aed;
            --violet-soft: #ede9fe;
            --slate-900: #0f172a;
            --slate-800: #1e293b;
            --slate-700: #334155;
            --slate-500: #64748b;
            --slate-200: #e2e8f0;
            --slate-100: #f1f5f9;
            --bg: #f8fafc;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg);
            color: var(--slate-800);
            font-size: 14.5px;
            line-height: 1.5;
        }

        h1, h2, h3, h4, .tenor {
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* Layout Shell */
        .admin-layout {
            display: grid;
            grid-template-columns: 260px 1fr;
            min-height: 100vh;
        }

        /* Colorful Modern Sidebar */
        .sidebar {
            background: linear-gradient(180deg, #1e1b4b 0%, #0f172a 100%);
            color: #f8fafc;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.08);
        }

        .sidebar-header {
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-header img {
            height: 36px;
            filter: brightness(0) invert(1);
        }

        .brand-pill {
            font-size: 10.5px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 20px;
            background: linear-gradient(135deg, #f43f5e, #fb923c);
            color: #fff;
            letter-spacing: 0.06em;
        }

        .sidebar-menu {
            padding: 16px 12px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .menu-category {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #94a3b8;
            padding: 12px 12px 4px;
        }

        .nav-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 11px 14px;
            border-radius: 10px;
            border: none;
            background: transparent;
            color: #cbd5e1;
            font-family: 'Outfit', sans-serif;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: left;
        }

        .nav-btn:hover {
            background: rgba(255,255,255,0.08);
            color: #ffffff;
            transform: translateX(2px);
        }

        .nav-btn.active {
            background: linear-gradient(135deg, #e11d48 0%, #f97316 100%);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 6px 16px rgba(225, 29, 72, 0.32);
        }

        .nav-btn-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-count {
            font-size: 11.5px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 20px;
            background: rgba(255,255,255,0.15);
            color: #fff;
        }

        /* Main Area */
        .main-panel {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--slate-200);
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .content-area {
            padding: 26px 28px 64px;
            max-width: 1500px;
            width: 100%;
            margin: 0 auto;
        }

        /* Modern Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 8px;
            font-family: 'Outfit', sans-serif;
            font-size: 13.5px;
            font-weight: 600;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.18s ease;
            white-space: nowrap;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12.5px;
            border-radius: 6px;
        }

        .btn-rose {
            background: linear-gradient(135deg, #e11d48 0%, #f43f5e 100%);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(225, 29, 72, 0.22);
        }
        .btn-rose:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(225, 29, 72, 0.32);
        }

        .btn-indigo {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.22);
        }
        .btn-indigo:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.32);
        }

        .btn-emerald {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.22);
        }

        .btn-soft {
            background: #ffffff;
            border-color: var(--slate-200);
            color: var(--slate-700);
        }
        .btn-soft:hover {
            border-color: var(--indigo);
            color: var(--indigo);
            background: #f8fafc;
        }

        .btn-danger-soft {
            background: #fff1f2;
            border-color: #fecdd3;
            color: #e11d48;
        }
        .btn-danger-soft:hover {
            background: #e11d48;
            color: #ffffff;
        }

        /* Colorful KPI Cards */
        .kpi-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 24px;
        }

        .kpi-box {
            border-radius: 14px;
            padding: 20px;
            color: #ffffff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .kpi-box.grad-rose { background: linear-gradient(135deg, #e11d48 0%, #fb7185 100%); }
        .kpi-box.grad-indigo { background: linear-gradient(135deg, #4f46e5 0%, #818cf8 100%); }
        .kpi-box.grad-emerald { background: linear-gradient(135deg, #059669 0%, #34d399 100%); }
        .kpi-box.grad-amber { background: linear-gradient(135deg, #d97706 0%, #fbbf24 100%); }

        .kpi-box-light {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 14px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }

        .kpi-icon-circle {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        /* Section Cards Grid (For Section-Wise Product Management) */
        .section-pills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .sec-filter-card {
            background: #ffffff;
            border: 2px solid var(--slate-200);
            border-radius: 12px;
            padding: 14px;
            transition: all 0.2s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
            cursor: pointer;
        }

        .sec-filter-card:hover,
        .sec-filter-card.active {
            border-color: var(--rose);
            background: #fff1f2;
            box-shadow: 0 6px 16px rgba(225, 29, 72, 0.1);
        }

        .sec-filter-top {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sec-filter-top img {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            object-fit: cover;
            flex-shrink: 0;
        }

        /* Clean White Cards */
        .white-card {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);
        }

        .card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding-bottom: 16px;
            margin-bottom: 18px;
            border-bottom: 1px solid var(--slate-100);
        }

        .card-title {
            font-size: 17px;
            font-weight: 700;
            color: var(--slate-900);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Filter Pill Bar */
        .filter-pills {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .filter-pill {
            padding: 6px 13px;
            border-radius: 20px;
            border: 1px solid var(--slate-200);
            background: #ffffff;
            color: var(--slate-700);
            font-size: 12.5px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s;
        }

        .filter-pill:hover,
        .filter-pill.active {
            background: var(--indigo);
            border-color: var(--indigo);
            color: #ffffff;
        }

        /* Clean Tables */
        .table-responsive {
            overflow-x: auto;
        }

        table.modern-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        table.modern-table th {
            background: #f8fafc;
            color: var(--slate-500);
            font-weight: 600;
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 12px 14px;
            border-bottom: 1px solid var(--slate-200);
            text-align: left;
        }

        table.modern-table td {
            padding: 13px 14px;
            border-bottom: 1px solid var(--slate-100);
            vertical-align: middle;
        }

        table.modern-table tr:hover td {
            background: #f8fafc;
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 600;
        }

        .badge-emerald { background: var(--emerald-soft); color: var(--emerald); }
        .badge-rose { background: var(--rose-soft); color: var(--rose); }
        .badge-indigo { background: var(--indigo-soft); color: var(--indigo); }
        .badge-amber { background: var(--amber-soft); color: var(--amber); }
        .badge-sky { background: var(--sky-soft); color: var(--sky); }

        /* Modals */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
            z-index: 3000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-backdrop.active {
            display: flex;
        }

        .modal-dialog {
            background: #ffffff;
            width: 100%;
            max-width: 780px;
            max-height: 90vh;
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.25);
            animation: modalPop 0.2s ease-out;
        }

        @keyframes modalPop {
            from { opacity: 0; transform: scale(0.96) translateY(8px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .modal-header {
            padding: 18px 24px;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-body {
            padding: 24px;
            overflow-y: auto;
            flex: 1;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .form-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .field-group label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--slate-700);
            margin-bottom: 5px;
        }

        .input-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--slate-200);
            border-radius: 8px;
            font-family: 'Outfit', sans-serif;
            font-size: 13.5px;
            color: var(--slate-800);
            background: #ffffff;
            transition: border-color 0.15s;
        }

        .input-control:focus {
            border-color: var(--indigo);
            outline: none;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }

        /* Slide-Out Universal Menu Drawer */
        .slide-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 2500;
            display: none;
        }
        .slide-backdrop.active { display: block; }

        .slide-drawer {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            width: 360px;
            max-width: 90vw;
            background: #ffffff;
            z-index: 2600;
            transform: translateX(100%);
            transition: transform 0.28s ease;
            display: flex;
            flex-direction: column;
            box-shadow: -10px 0 30px rgba(15, 23, 42, 0.15);
        }
        .slide-drawer.active { transform: translateX(0); }

        .admin-tab-pane { display: none; }
        .admin-tab-pane.active { display: block; }

        /* Mobile Bottom Bar for Admin Dashboard */
        .admin-mobile-bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: #ffffff;
            border-top: 1px solid var(--slate-200);
            box-shadow: 0 -4px 16px rgba(15, 23, 42, 0.08);
            z-index: 2000;
            grid-template-columns: repeat(5, 1fr);
            align-items: center;
        }

        .admin-mob-nav-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            border: none;
            background: none;
            font-family: 'Outfit', sans-serif;
            font-size: 10.5px;
            font-weight: 600;
            color: var(--slate-700);
            cursor: pointer;
            height: 100%;
        }

        .admin-mob-nav-btn:hover,
        .admin-mob-nav-btn.active {
            color: var(--rose);
        }

        .admin-mobile-tab-strip {
            display: none;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            background: #ffffff;
            border-bottom: 1px solid var(--slate-200);
            overflow-x: auto;
            white-space: nowrap;
            scrollbar-width: none;
            -webkit-overflow-scrolling: touch;
        }

        .admin-mobile-tab-strip::-webkit-scrollbar {
            display: none;
        }

        .admin-mob-tab-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 13px;
            border-radius: 20px;
            border: 1px solid var(--slate-200);
            background: #f8fafc;
            color: var(--slate-700);
            font-family: 'Outfit', sans-serif;
            font-size: 12.5px;
            font-weight: 600;
            flex-shrink: 0;
            cursor: pointer;
        }

        .admin-mob-tab-pill.active {
            background: linear-gradient(135deg, #e11d48 0%, #f97316 100%);
            border-color: transparent;
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(225, 29, 72, 0.25);
        }

        @media (max-width: 1024px) {
            html, body {
                -webkit-tap-highlight-color: transparent;
                overscroll-behavior-y: contain;
            }
            body { padding-bottom: calc(70px + env(safe-area-inset-bottom, 0px)); }
            .admin-layout { grid-template-columns: 1fr; }
            .sidebar { display: none; }
            .admin-mobile-bottom-nav {
                display: grid;
                height: calc(60px + env(safe-area-inset-bottom, 0px));
                padding-bottom: env(safe-area-inset-bottom, 0px);
            }
            .admin-mobile-tab-strip { display: flex; }
            .topbar { padding: 12px 14px; }
            .content-area { padding: 16px 12px 48px; }
            .kpi-row { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .form-grid-3, .form-grid-2 { grid-template-columns: 1fr; }
            #tab-overview > div[style*="grid-template-columns"],
            #tab-payments > div[style*="grid-template-columns"] {
                grid-template-columns: 1fr !important;
            }
            input, select, textarea {
                font-size: 16px !important;
            }
            .modal-backdrop {
                align-items: flex-end;
                padding: 0;
            }
            .modal-dialog {
                max-width: 100%;
                max-height: 92vh;
                border-radius: 18px 18px 0 0;
            }
        }
        @media (max-width: 540px) {
            .kpi-row { grid-template-columns: 1fr; }
            .topbar-actions .btn {
                padding: 7px 11px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>

    <div class="admin-layout">
        <!-- Colorful Modern Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('home') }}">
                    <img src="{{ $settings['logo_url'] ?? 'https://www.aachho.com/cdn/shop/files/aachho-logo-min.png?v=1748840123&width=440' }}" alt="Aachho">
                </a>
                <span class="brand-pill">ADMIN PRO</span>
            </div>

            <div class="sidebar-menu">
                <div class="menu-category">Dashboard &amp; KPI</div>
                <button type="button" class="nav-btn {{ $activeTab === 'overview' ? 'active' : '' }}" data-tab="overview" onclick="switchAdminTab('overview')">
                    <span class="nav-btn-left"><span>📊</span> <span>Overview &amp; KPIs</span></span>
                    <span class="nav-count">Live</span>
                </button>

                <div class="menu-category">Store Management</div>
                <button type="button" class="nav-btn {{ $activeTab === 'products' ? 'active' : '' }}" data-tab="products" onclick="switchAdminTab('products')">
                    <span class="nav-btn-left"><span>👗</span> <span>Products (Section-wise)</span></span>
                    <span class="nav-count">{{ $kpis['total_products'] }}</span>
                </button>
                <button type="button" class="nav-btn {{ $activeTab === 'orders' ? 'active' : '' }}" data-tab="orders" onclick="switchAdminTab('orders')">
                    <span class="nav-btn-left"><span>📦</span> <span>Orders &amp; Tracking</span></span>
                    <span class="nav-count">{{ $kpis['total_orders'] }}</span>
                </button>
                <button type="button" class="nav-btn {{ $activeTab === 'categories' ? 'active' : '' }}" data-tab="categories" onclick="switchAdminTab('categories')">
                    <span class="nav-btn-left"><span>🗂</span> <span>Categories &amp; Menus</span></span>
                    <span class="nav-count">{{ $kpis['total_categories'] }}</span>
                </button>
                <button type="button" class="nav-btn {{ $activeTab === 'sections' ? 'active' : '' }}" data-tab="sections" onclick="switchAdminTab('sections')">
                    <span class="nav-btn-left"><span>🖼</span> <span>Homepage Banners</span></span>
                    <span class="nav-count">{{ $kpis['active_sections'] }}</span>
                </button>

                <div class="menu-category">Delivery, Payment &amp; Config</div>
                <button type="button" class="nav-btn {{ $activeTab === 'delivery' ? 'active' : '' }}" data-tab="delivery" onclick="switchAdminTab('delivery')">
                    <span class="nav-btn-left"><span>🚚</span> <span>Delivery &amp; Couriers</span></span>
                    <span class="nav-count">{{ count($deliveryMethods) }}</span>
                </button>
                <button type="button" class="nav-btn {{ $activeTab === 'payments' ? 'active' : '' }}" data-tab="payments" onclick="switchAdminTab('payments')">
                    <span class="nav-btn-left"><span>💳</span> <span>Payments &amp; Coupons</span></span>
                    <span class="nav-count">{{ count($paymentMethods) }}</span>
                </button>
                <button type="button" class="nav-btn {{ $activeTab === 'settings' ? 'active' : '' }}" data-tab="settings" onclick="switchAdminTab('settings')">
                    <span class="nav-btn-left"><span>⚙</span> <span>Theme &amp; Site Settings</span></span>
                </button>

                <div class="menu-category">Quick Actions</div>
                <button type="button" class="nav-btn" onclick="openProductModal()" style="background:rgba(16, 185, 129, 0.18);color:#6ee7b7;">
                    <span class="nav-btn-left"><span>➕</span> <span>Add New Product</span></span>
                </button>
                <button type="button" class="nav-btn" onclick="toggleAdminSlideMenu(true)" style="background:rgba(99, 102, 241, 0.18);color:#c7d2fe;">
                    <span class="nav-btn-left"><span>☰</span> <span>Website Slide Menus</span></span>
                </button>
                <a href="{{ route('home') }}" class="nav-btn" style="background:rgba(255,255,255,0.06);">
                    <span class="nav-btn-left"><span>🌐</span> <span>Visit Live Website</span></span>
                    <span>↗</span>
                </a>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="main-panel">
            <!-- Sleek Topbar with Direct Quick-Action Buttons -->
            <header class="topbar">
                <div>
                    <h1 style="font-size:19px;color:var(--slate-900);">Aachho Jaipur — Smart Storefront &amp; Order Control</h1>
                    <div style="font-size:12.5px;color:var(--slate-500);">Simple, colorful, section-wise product &amp; order management powered by SQLite</div>
                </div>

                <div class="topbar-actions">
                    <button type="button" class="btn btn-indigo" onclick="switchAdminTab('payments')">
                        ⚡ Razorpay &amp; Courier API
                    </button>
                    <button type="button" class="btn btn-soft" onclick="switchAdminTab('products')">
                        📋 Product List ({{ $kpis['total_products'] }})
                    </button>
                    <button type="button" class="btn btn-rose" onclick="openProductModal()">
                        ➕ Add Product
                    </button>
                    <button type="button" class="btn btn-soft" onclick="switchAdminTab('orders')">
                        📦 Orders ({{ $kpis['total_orders'] }})
                    </button>
                    <button type="button" class="btn btn-soft" onclick="toggleAdminSlideMenu(true)">
                        ☰ Slide Menu
                    </button>
                    <a href="{{ route('home') }}" class="btn btn-emerald">
                        🌐 Live Store ↗
                    </a>
                </div>
            </header>

            <!-- Mobile App Horizontal All-Tabs Strip -->
            <nav class="admin-mobile-tab-strip" aria-label="Mobile Admin Tabs">
                <button type="button" class="admin-mob-tab-pill {{ $activeTab === 'overview' ? 'active' : '' }}" data-tab="overview" onclick="switchAdminTab('overview')">📊 Overview</button>
                <button type="button" class="admin-mob-tab-pill {{ $activeTab === 'products' ? 'active' : '' }}" data-tab="products" onclick="switchAdminTab('products')">👗 Products ({{ $kpis['total_products'] }})</button>
                <button type="button" class="admin-mob-tab-pill {{ $activeTab === 'orders' ? 'active' : '' }}" data-tab="orders" onclick="switchAdminTab('orders')">📦 Orders ({{ $kpis['total_orders'] }})</button>
                <button type="button" class="admin-mob-tab-pill {{ $activeTab === 'categories' ? 'active' : '' }}" data-tab="categories" onclick="switchAdminTab('categories')">🗂 Categories</button>
                <button type="button" class="admin-mob-tab-pill {{ $activeTab === 'sections' ? 'active' : '' }}" data-tab="sections" onclick="switchAdminTab('sections')">🖼 Banners</button>
                <button type="button" class="admin-mob-tab-pill {{ $activeTab === 'delivery' ? 'active' : '' }}" data-tab="delivery" onclick="switchAdminTab('delivery')">🚚 Delivery</button>
                <button type="button" class="admin-mob-tab-pill {{ $activeTab === 'payments' ? 'active' : '' }}" data-tab="payments" onclick="switchAdminTab('payments')">💳 Payments &amp; API</button>
                <button type="button" class="admin-mob-tab-pill {{ $activeTab === 'settings' ? 'active' : '' }}" data-tab="settings" onclick="switchAdminTab('settings')">⚙ Settings</button>
            </nav>

            <div class="content-area">
                @if(session('status'))
                    <div style="background:linear-gradient(135deg,#059669,#10b981);color:#fff;padding:13px 20px;border-radius:10px;margin-bottom:22px;font-weight:600;display:flex;align-items:center;justify-content:space-between;box-shadow:0 6px 16px rgba(5,150,105,0.2);">
                        <span>✓ {{ session('status') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;color:#fff;font-size:18px;cursor:pointer;">&times;</button>
                    </div>
                @endif

                @if($errors->any())
                    <div style="background:#fff1f2;border:1px solid #fecdd3;color:#be123c;padding:14px 20px;border-radius:10px;margin-bottom:22px;">
                        <strong>Please check the form inputs:</strong>
                        <ul style="margin-left:18px;margin-top:4px;">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- ========================================================= -->
                <!-- TAB 1: OVERVIEW, KPI CARDS & SECTION-WISE QUICK ACTIONS   -->
                <!-- ========================================================= -->
                <div id="tab-overview" class="admin-tab-pane {{ $activeTab === 'overview' ? 'active' : '' }}">
                    <!-- 4 Vibrant Gradient KPI Cards -->
                    <div class="kpi-row">
                        <div class="kpi-box grad-rose">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <span style="font-size:12.5px;font-weight:600;text-transform:uppercase;opacity:0.9;">Net Order Revenue</span>
                                <span style="font-size:22px;">💰</span>
                            </div>
                            <div style="font-size:28px;font-weight:700;margin:8px 0 4px;">₹ {{ number_format($kpis['net_revenue']) }}</div>
                            <div style="font-size:12.5px;opacity:0.9;">Gross: ₹{{ number_format($kpis['gross_revenue']) }} · Saved: ₹{{ number_format($kpis['total_discount']) }}</div>
                        </div>

                        <div class="kpi-box grad-indigo">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <span style="font-size:12.5px;font-weight:600;text-transform:uppercase;opacity:0.9;">Total Orders &amp; AOV</span>
                                <span style="font-size:22px;">📦</span>
                            </div>
                            <div style="font-size:28px;font-weight:700;margin:8px 0 4px;">{{ $kpis['total_orders'] }} Orders</div>
                            <div style="font-size:12.5px;opacity:0.9;">Avg Order Value: ₹{{ number_format($kpis['aov']) }}</div>
                        </div>

                        <div class="kpi-box grad-emerald">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <span style="font-size:12.5px;font-weight:600;text-transform:uppercase;opacity:0.9;">Prepaid vs COD Split</span>
                                <span style="font-size:22px;">💳</span>
                            </div>
                            <div style="font-size:28px;font-weight:700;margin:8px 0 4px;">{{ $kpis['prepaid_ratio'] }}% Prepaid</div>
                            <div style="font-size:12.5px;opacity:0.9;">{{ $kpis['prepaid_orders'] }} Prepaid · {{ $kpis['cod_orders'] }} COD Orders</div>
                        </div>

                        <div class="kpi-box grad-amber">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <span style="font-size:12.5px;font-weight:600;text-transform:uppercase;opacity:0.9;">Ready to Ship (⚡ 24H)</span>
                                <span style="font-size:22px;">⚡</span>
                            </div>
                            <div style="font-size:28px;font-weight:700;margin:8px 0 4px;">{{ $kpis['rts_coverage'] }}% Styles</div>
                            <div style="font-size:12.5px;opacity:0.9;">{{ $kpis['rts_products'] }} of {{ $kpis['total_products'] }} Products Ready</div>
                        </div>
                    </div>

                    <!-- 4 Secondary Clean KPI Cards -->
                    <div class="kpi-row">
                        <div class="kpi-box-light">
                            <div class="kpi-icon-circle" style="background:var(--emerald-soft);color:var(--emerald);">🚚</div>
                            <div>
                                <div style="font-size:12px;color:var(--slate-500);font-weight:600;text-transform:uppercase;">Delivered Orders</div>
                                <div style="font-size:21px;font-weight:700;">{{ $kpis['delivered_orders'] }} Completed</div>
                                <div style="font-size:12px;color:var(--slate-500);">{{ $kpis['in_transit_orders'] }} In Transit</div>
                            </div>
                        </div>
                        <div class="kpi-box-light">
                            <div class="kpi-icon-circle" style="background:var(--rose-soft);color:var(--rose);">👗</div>
                            <div>
                                <div style="font-size:12px;color:var(--slate-500);font-weight:600;text-transform:uppercase;">Catalog &amp; Stock</div>
                                <div style="font-size:21px;font-weight:700;">{{ $kpis['total_products'] }} Products</div>
                                <div style="font-size:12px;color:var(--slate-500);">{{ number_format($kpis['total_stock']) }} Units in Stock</div>
                            </div>
                        </div>
                        <div class="kpi-box-light">
                            <div class="kpi-icon-circle" style="background:var(--indigo-soft);color:var(--indigo);">🖼</div>
                            <div>
                                <div style="font-size:12px;color:var(--slate-500);font-weight:600;text-transform:uppercase;">Menus &amp; Sections</div>
                                <div style="font-size:21px;font-weight:700;">{{ $kpis['total_categories'] }} Categories</div>
                                <div style="font-size:12px;color:var(--slate-500);">{{ $kpis['active_sections'] }} Homepage Sections</div>
                            </div>
                        </div>
                        <div class="kpi-box-light">
                            <div class="kpi-icon-circle" style="background:var(--amber-soft);color:var(--amber);">⭐</div>
                            <div>
                                <div style="font-size:12px;color:var(--slate-500);font-weight:600;text-transform:uppercase;">Customer Rating</div>
                                <div style="font-size:21px;font-weight:700;">★ {{ $kpis['avg_rating'] }} / 5.0</div>
                                <div style="font-size:12px;color:var(--slate-500);">{{ number_format($kpis['total_reviews']) }} Reviews</div>
                            </div>
                        </div>
                    </div>

                    <!-- Section-Wise Quick Product Creator & Explorer -->
                    <div class="white-card">
                        <div class="card-head">
                            <div>
                                <div class="card-title">✨ Section-Wise Product Management (Create or View Products by Section)</div>
                                <div style="font-size:13px;color:var(--slate-500);">Click any section below to view its products or click "+ Add Here" to add a product directly to that section</div>
                            </div>
                            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                <button type="button" class="btn btn-indigo" onclick="switchAdminTab('categories')">🗂 Manage Categories (Create / Edit / Delete)</button>
                                <button type="button" class="btn btn-soft" onclick="switchAdminTab('products')">📋 Full Product List</button>
                                <button type="button" class="btn btn-rose" onclick="openProductModal()">➕ Add New Product</button>
                            </div>
                        </div>

                        <div class="section-pills-grid">
                            @php
                                $featuredCats = $categories->whereIn('slug', [
                                    'suit-sets', 'lehenga-set', 'luxe-sarees', 'kurta-set',
                                    'mens-kurta', 'dresses', 'footwear', 'bags', 'jewellery', 'home-furnishing'
                                ])->values();
                            @endphp
                            @foreach($featuredCats as $fCat)
                                <div class="sec-filter-card" onclick="openSectionProducts('{{ $fCat->id }}', '{{ e($fCat->name) }}')">
                                    <div class="sec-filter-top">
                                        <img
                                            src="{{ $fCat->image_url ?: 'https://www.aachho.com/cdn/shop/files/1_beadaa65-c2a1-4f83-b7c4-45ceb0ba1c9f.jpg?v=1791445148&width=1080' }}"
                                            alt="{{ $fCat->name }}"
                                            onerror="this.onerror=null;this.src='https://www.aachho.com/cdn/shop/files/1_beadaa65-c2a1-4f83-b7c4-45ceb0ba1c9f.jpg?v=1791445148&width=1080';"
                                        >
                                        <div>
                                            <div style="font-weight:700;font-size:14.5px;color:var(--slate-900);">{{ $fCat->name }}</div>
                                            <div style="font-size:12px;color:var(--slate-500);">{{ $fCat->products->count() }} Products</div>
                                        </div>
                                    </div>
                                    <div style="display:flex;align-items:center;justify-content:space-between;gap:6px;padding-top:8px;border-top:1px dashed var(--slate-200);">
                                        <span style="font-size:12px;color:var(--indigo);font-weight:600;">View List →</span>
                                        <button type="button" class="btn btn-sm btn-rose" onclick="event.stopPropagation(); openProductModal(null, '{{ $fCat->id }}', '{{ e($fCat->name) }}')">
                                            + Add Here
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Recent Orders + Order Lifecycle Pipeline -->
                    <div style="display:grid;grid-template-columns:1.35fr 1fr;gap:22px;">
                        <div class="white-card">
                            <div class="card-head">
                                <div class="card-title">📦 Recent Customer Orders</div>
                                <button type="button" class="btn btn-sm btn-indigo" onclick="switchAdminTab('orders')">View All Orders →</button>
                            </div>
                            <div class="table-responsive">
                                <table class="modern-table">
                                    <thead>
                                        <tr>
                                            <th>Order #</th>
                                            <th>Customer</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($orders->take(5) as $ord)
                                            <tr>
                                                <td><strong style="color:var(--rose);">{{ $ord->order_number }}</strong></td>
                                                <td>
                                                    <strong>{{ $ord->customer_name }}</strong><br>
                                                    <small style="color:var(--slate-500);">{{ $ord->city }}</small>
                                                </td>
                                                <td><strong>₹{{ number_format($ord->total_amount) }}</strong></td>
                                                <td>
                                                    <span class="badge {{ $ord->order_status === 'delivered' ? 'badge-emerald' : 'badge-amber' }}">
                                                        {{ strtoupper(str_replace('_', ' ', $ord->order_status)) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div style="display:flex;gap:6px;">
                                                        <button type="button" class="btn btn-sm btn-soft" onclick='openOrderModal(@json($ord))'>👁 View / Edit</button>
                                                        <form action="{{ route('admin.orders.delete', $ord) }}" method="POST" onsubmit="return confirm('Delete order {{ $ord->order_number }}?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger-soft">🗑</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="white-card">
                            <div class="card-head">
                                <div class="card-title">📈 Order Metrics &amp; Payment Share</div>
                            </div>
                            <div style="display:grid;gap:12px;">
                                @foreach($paymentBreakdown as $pb)
                                    <div style="padding:10px 14px;border:1px solid var(--slate-200);border-radius:10px;">
                                        <div style="display:flex;justify-content:space-between;font-size:13.5px;margin-bottom:4px;">
                                            <strong>{{ $pb['name'] }}</strong>
                                            <span style="color:var(--indigo);font-weight:700;">₹{{ number_format($pb['revenue']) }} ({{ $pb['share_percent'] }}%)</span>
                                        </div>
                                        <div style="height:6px;background:var(--slate-100);border-radius:4px;overflow:hidden;">
                                            <div style="height:100%;width:{{ max(6, $pb['share_percent']) }}%;background:linear-gradient(90deg,#4f46e5,#e11d48);"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========================================================= -->
                <!-- TAB 2: PRODUCTS CATALOG (SECTION-WISE FILTER + MODAL ADD) -->
                <!-- ========================================================= -->
                <div id="tab-products" class="admin-tab-pane {{ $activeTab === 'products' ? 'active' : '' }}">
                    <!-- Top Action Bar with Product List Button & Add Product Button -->
                    <div class="white-card" style="background:linear-gradient(135deg,#fff1f2 0%,#eef2ff 100%);border-color:#fecdd3;">
                        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
                            <div>
                                <h2 style="font-size:20px;color:var(--slate-900);">👗 Section-Wise Products Catalog</h2>
                                <p style="font-size:13.5px;color:var(--slate-700);">Select any section below to filter products, or click <strong>"+ Add Product"</strong> to create a product in any section.</p>
                            </div>
                            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                                <button type="button" class="btn btn-soft" onclick="filterAdminProductsBySection('all', 'All Sections')">
                                    📋 All Product List ({{ count($products) }})
                                </button>
                                <button type="button" class="btn btn-rose" onclick="openProductModal()">
                                    ➕ Add New Product
                                </button>
                            </div>
                        </div>

                        <!-- Section-Wise Filter & Quick-Add Bar -->
                        <div style="display:flex;align-items:center;flex-wrap:wrap;gap:8px;margin-top:16px;padding-top:14px;border-top:1px solid rgba(225,29,72,0.15);">
                            <button type="button" class="filter-pill active" data-sec-pill="all" onclick="filterAdminProductsBySection('all', 'All Sections', this)">
                                All Products ({{ count($products) }})
                            </button>
                            <button type="button" class="filter-pill" data-sec-pill="new" onclick="filterAdminProductsBySection('new', 'New Arrivals', this)">
                                ✨ New Arrivals ({{ $products->where('is_new_arrival', true)->count() }})
                            </button>
                            <button type="button" class="filter-pill" data-sec-pill="rts" onclick="filterAdminProductsBySection('rts', 'Ready to Ship ⚡', this)">
                                ⚡ Ready to Ship ({{ $products->where('is_ready_to_ship', true)->count() }})
                            </button>
                            <button type="button" class="filter-pill" data-sec-pill="best" onclick="filterAdminProductsBySection('best', 'Bestsellers', this)">
                                🔥 Bestsellers ({{ $products->where('is_bestseller', true)->count() }})
                            </button>
                            @foreach($featuredCats as $fCat)
                                <button type="button" class="filter-pill" data-sec-pill="{{ $fCat->id }}" onclick="filterAdminProductsBySection('{{ $fCat->id }}', '{{ e($fCat->name) }}', this)">
                                    {{ $fCat->name }} ({{ $fCat->products->count() }})
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="white-card">
                        <div class="card-head">
                            <div>
                                <div class="card-title">
                                    <span id="currentProductSectionTitle">All Sections — Product List</span>
                                </div>
                            </div>
                            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                                <input type="text" id="adminProductSearch" class="input-control" placeholder="Search product title, SKU, color..." style="width:260px;" oninput="filterAdminProductsTable()">
                                <button type="button" id="addProductInCurrentSectionBtn" class="btn btn-rose" onclick="openProductModalForCurrentSection()">
                                    ➕ Add Product to This Section
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="modern-table" id="adminProductsTable">
                                <thead>
                                    <tr>
                                        <th>Photo</th>
                                        <th>Product Name &amp; SKU</th>
                                        <th>Section / Category</th>
                                        <th>Sale Price &amp; MRP</th>
                                        <th>Tags &amp; RTS ⚡</th>
                                        <th>Stock</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($products as $prod)
                                        <tr
                                            class="admin-product-row"
                                            data-cat-id="{{ $prod->category_id }}"
                                            data-is-new="{{ $prod->is_new_arrival ? '1' : '0' }}"
                                            data-is-rts="{{ $prod->is_ready_to_ship ? '1' : '0' }}"
                                            data-is-best="{{ $prod->is_bestseller ? '1' : '0' }}"
                                            data-search="{{ strtolower($prod->title . ' ' . $prod->sku . ' ' . $prod->color . ' ' . ($prod->category?->name ?? '')) }}"
                                        >
                                            <td>
                                                <img src="{{ $prod->primary_image }}" alt="{{ $prod->title }}" style="width:52px;height:66px;object-fit:cover;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.08);">
                                            </td>
                                            <td>
                                                <div style="font-weight:700;color:var(--slate-900);max-width:300px;">{{ $prod->title }}</div>
                                                <div style="font-size:12px;color:var(--slate-500);">SKU: {{ $prod->sku }} · Color: {{ $prod->color }} · {{ $prod->fabric }}</div>
                                            </td>
                                            <td>
                                                <span class="badge badge-indigo">{{ $prod->category?->name ?? 'General' }}</span>
                                                <div style="font-size:12px;color:var(--slate-500);margin-top:3px;">Label: {{ $prod->vendor }}</div>
                                            </td>
                                            <td>
                                                <div style="font-size:15px;font-weight:700;color:var(--slate-900);">₹{{ number_format($prod->price) }}</div>
                                                @if($prod->compare_at_price > $prod->price)
                                                    <span style="font-size:12px;text-decoration:line-through;color:var(--slate-500);">₹{{ number_format($prod->compare_at_price) }}</span>
                                                    <span class="badge badge-rose">{{ $prod->discount_percent }}% OFF</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div style="display:flex;flex-wrap:wrap;gap:4px;">
                                                    @if($prod->is_ready_to_ship)
                                                        <span class="badge badge-amber">⚡ 24H RTS</span>
                                                    @endif
                                                    @if($prod->is_new_arrival)
                                                        <span class="badge badge-emerald">NEW</span>
                                                    @endif
                                                    @if($prod->is_bestseller)
                                                        <span class="badge badge-sky">BESTSELLER</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <strong style="color:{{ $prod->stock_quantity > 10 ? 'var(--emerald)' : 'var(--rose)' }};">{{ $prod->stock_quantity }} pcs</strong>
                                            </td>
                                            <td>
                                                <div style="display:flex;gap:6px;">
                                                    <button type="button" class="btn btn-sm btn-soft" onclick='openProductModal(@json($prod))'>✏ Edit</button>
                                                    <form action="{{ route('admin.products.delete', $prod) }}" method="POST" onsubmit="return confirm('Delete product {{ e($prod->title) }}?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger-soft">🗑 Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ========================================================= -->
                <!-- TAB 3: ORDERS MANAGEMENT (VIEW, UPDATE STATUS, DELETE)    -->
                <!-- ========================================================= -->
                <div id="tab-orders" class="admin-tab-pane {{ $activeTab === 'orders' ? 'active' : '' }}">
                    <div class="white-card">
                        <div class="card-head">
                            <div>
                                <div class="card-title">📦 Customer Orders, Live AWB Fulfillment &amp; Order Delete</div>
                                <div style="font-size:13px;color:var(--slate-500);">Filter orders by status, inspect full order details, update courier AWB, or delete orders</div>
                            </div>
                            <div class="filter-pills">
                                <button type="button" class="filter-pill active" onclick="filterOrdersByStatus('all', this)">All ({{ count($orders) }})</button>
                                <button type="button" class="filter-pill" onclick="filterOrdersByStatus('confirmed', this)">Confirmed ({{ $statusBreakdown['confirmed'] ?? 0 }})</button>
                                <button type="button" class="filter-pill" onclick="filterOrdersByStatus('ready_to_ship', this)">Ready to Ship ({{ $statusBreakdown['ready_to_ship'] ?? 0 }})</button>
                                <button type="button" class="filter-pill" onclick="filterOrdersByStatus('dispatched', this)">Dispatched ({{ $statusBreakdown['dispatched'] ?? 0 }})</button>
                                <button type="button" class="filter-pill" onclick="filterOrdersByStatus('out_for_delivery', this)">Out for Delivery ({{ $statusBreakdown['out_for_delivery'] ?? 0 }})</button>
                                <button type="button" class="filter-pill" onclick="filterOrdersByStatus('delivered', this)">Delivered ({{ $statusBreakdown['delivered'] ?? 0 }})</button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="modern-table">
                                <thead>
                                    <tr>
                                        <th>Order # &amp; Date</th>
                                        <th>Customer &amp; City</th>
                                        <th>Ordered Items</th>
                                        <th>Amount &amp; Payment</th>
                                        <th>Courier &amp; AWB</th>
                                        <th>Order Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $ord)
                                        <tr class="admin-order-row" data-status="{{ $ord->order_status }}">
                                            <td>
                                                <strong style="color:var(--rose);font-size:14.5px;">{{ $ord->order_number }}</strong><br>
                                                <small style="color:var(--slate-500);">{{ $ord->created_at?->format('d M Y, h:i A') }}</small>
                                            </td>
                                            <td>
                                                <strong>{{ $ord->customer_name }}</strong><br>
                                                <small style="color:var(--slate-500);">{{ $ord->customer_phone }} · {{ $ord->city }}, {{ $ord->state }}</small>
                                            </td>
                                            <td>
                                                @foreach($ord->items as $it)
                                                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                                                        <img src="{{ $it->product_image }}" alt="" style="width:34px;height:42px;object-fit:cover;border-radius:4px;">
                                                        <div>
                                                            <div style="font-size:12.5px;font-weight:600;">{{ $it->product_title }}</div>
                                                            <small style="color:var(--slate-500);">Size: {{ $it->size }} × {{ $it->quantity }}</small>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </td>
                                            <td>
                                                <div style="font-size:15px;font-weight:700;">₹{{ number_format($ord->total_amount) }}</div>
                                                <span class="badge {{ $ord->payment_status === 'paid' ? 'badge-emerald' : 'badge-amber' }}">
                                                    {{ strtoupper($ord->payment_method) }} · {{ strtoupper($ord->payment_status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div style="font-weight:600;font-size:13px;">{{ $ord->courier_name ?: 'BlueDart Priority' }}</div>
                                                <small style="color:var(--indigo);font-weight:600;">AWB: {{ $ord->awb_number ?: 'Pending' }}</small>
                                            </td>
                                            <td>
                                                <span class="badge {{ $ord->order_status === 'delivered' ? 'badge-emerald' : ($ord->order_status === 'cancelled' ? 'badge-rose' : 'badge-indigo') }}">
                                                    {{ strtoupper(str_replace('_', ' ', $ord->order_status)) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div style="display:flex;gap:6px;">
                                                    <button type="button" class="btn btn-sm btn-indigo" onclick='openOrderModal(@json($ord))'>
                                                        👁 View / Update
                                                    </button>
                                                    <form action="{{ route('admin.orders.delete', $ord) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete Order {{ $ord->order_number }}?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger-soft">🗑 Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ========================================================= -->
                <!-- TAB 4: CATEGORIES & SLIDE MENU MANAGER                    -->
                <!-- ========================================================= -->
                <div id="tab-categories" class="admin-tab-pane {{ $activeTab === 'categories' ? 'active' : '' }}">
                    <!-- Live Circular Categories Preview & Quick CRUD Strip -->
                    <div class="white-card" style="border:2px solid #e11d48;background:linear-gradient(180deg,#fff1f2 0%,#ffffff 100%);">
                        <div class="card-head" style="border-bottom-color:#fecdd3;">
                            <div>
                                <div class="card-title" style="color:#be123c;">🟢 Live Storefront Circular Categories (Dynamic Create, Edit &amp; Delete)</div>
                                <div style="font-size:13px;color:var(--slate-700);">Every category below appears in the One-Row Circular Category Bar on Desktop &amp; Mobile App. Click any category to edit its image, name, or badge, or create a new category.</div>
                            </div>
                            <button type="button" class="btn btn-rose" onclick="openCategoryModal()">➕ Create New Category</button>
                        </div>

                        <div style="display:flex;gap:14px;overflow-x:auto;padding:8px 4px 12px;scrollbar-width:thin;">
                            @foreach($categories as $previewCat)
                                <div style="flex:0 0 130px;background:#ffffff;border:1px solid #fecdd3;border-radius:14px;padding:12px 10px;display:flex;flex-direction:column;align-items:center;text-align:center;gap:6px;box-shadow:0 4px 12px rgba(225,29,72,0.06);">
                                    <div style="position:relative;width:68px;height:68px;border-radius:50%;padding:2.5px;background:linear-gradient(135deg,#e11d48,#f59e0b);cursor:pointer;" onclick='openCategoryModal(@json($previewCat))'>
                                        <img
                                            src="{{ $previewCat->image_url ?: 'https://www.aachho.com/cdn/shop/files/1_beadaa65-c2a1-4f83-b7c4-45ceb0ba1c9f.jpg?v=1791445148&width=1080' }}"
                                            alt="{{ $previewCat->name }}"
                                            style="width:100%;height:100%;border-radius:50%;object-fit:cover;object-position:top center;border:2px solid #ffffff;background:#fff;"
                                            onerror="this.onerror=null;this.src='https://www.aachho.com/cdn/shop/files/1_beadaa65-c2a1-4f83-b7c4-45ceb0ba1c9f.jpg?v=1791445148&width=1080';"
                                        >
                                        @if($previewCat->badge_text)
                                            <span style="position:absolute;bottom:-4px;left:50%;transform:translateX(-50%);background:#e11d48;color:#fff;font-size:8.5px;font-weight:700;padding:1px 6px;border-radius:10px;white-space:nowrap;border:1.5px solid #fff;">
                                                {{ $previewCat->badge_text }}
                                            </span>
                                        @endif
                                    </div>
                                    <div style="font-size:12.5px;font-weight:700;color:var(--slate-900);line-height:1.2;margin-top:3px;">{{ $previewCat->name }}</div>
                                    <div style="font-size:10.5px;color:var(--slate-500);">Order #{{ $previewCat->sort_order }} · {{ $previewCat->products->count() }} items</div>
                                    <div style="display:flex;gap:5px;width:100%;justify-content:center;margin-top:2px;">
                                        <button type="button" class="btn btn-sm btn-soft" style="padding:4px 8px;font-size:11px;" onclick='openCategoryModal(@json($previewCat))'>✏ Edit</button>
                                        <form action="{{ route('admin.categories.delete', $previewCat) }}" method="POST" onsubmit="return confirm('Delete category {{ e($previewCat->name) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger-soft" style="padding:4px 7px;font-size:11px;">🗑</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="white-card">
                        <div class="card-head">
                            <div>
                                <div class="card-title">🗂 All Categories, Sub-Categories &amp; Navigation Manager ({{ $categories->count() }} Total)</div>
                                <div style="font-size:13px;color:var(--slate-500);">Create, edit, reorder, or delete any category and upload products directly into any category</div>
                            </div>
                            <button type="button" class="btn btn-rose" onclick="openCategoryModal()">➕ Add Category / Menu</button>
                        </div>

                        <!-- Category Search & Filter Bar -->
                        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
                            <div style="display:flex;gap:8px;flex-wrap:wrap;" id="adminCatFilterPills">
                                <button type="button" class="filter-pill active" onclick="filterAdminCategories('all', this)">All Categories ({{ $categories->count() }})</button>
                                <button type="button" class="filter-pill" onclick="filterAdminCategories('top', this)">Top-Level ({{ $categories->whereNull('parent_id')->count() }})</button>
                                <button type="button" class="filter-pill" onclick="filterAdminCategories('sub', this)">Sub-Categories ({{ $categories->whereNotNull('parent_id')->count() }})</button>
                            </div>
                            <input
                                type="text"
                                id="adminCategorySearchInput"
                                class="input-control"
                                style="max-width:300px;"
                                placeholder="🔍 Search category by name or slug..."
                                oninput="filterAdminCategories()"
                            >
                        </div>

                        <div class="table-responsive">
                            <table class="modern-table">
                                <thead>
                                    <tr>
                                        <th>Order</th>
                                        <th>Circle Image</th>
                                        <th>Category Name &amp; Slug</th>
                                        <th>Parent &amp; Group</th>
                                        <th>Products</th>
                                        <th>Placement &amp; Status</th>
                                        <th>Actions (Add Product / Edit / Delete)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($categories as $cat)
                                        <tr
                                            class="admin-category-row"
                                            data-cat-type="{{ $cat->parent_id ? 'sub' : 'top' }}"
                                            data-cat-search="{{ strtolower($cat->name . ' ' . $cat->slug . ' ' . ($cat->menu_group ?? '')) }}"
                                        >
                                            <td><span class="badge badge-indigo">#{{ $cat->sort_order }}</span></td>
                                            <td>
                                                <img
                                                    src="{{ $cat->image_url ?: 'https://www.aachho.com/cdn/shop/files/1_beadaa65-c2a1-4f83-b7c4-45ceb0ba1c9f.jpg?v=1791445148&width=1080' }}"
                                                    alt="{{ $cat->name }}"
                                                    style="width:50px;height:50px;border-radius:50%;object-fit:cover;object-position:top center;border:2px solid #f43f5e;background:#fff;"
                                                    onerror="this.onerror=null;this.src='https://www.aachho.com/cdn/shop/files/1_beadaa65-c2a1-4f83-b7c4-45ceb0ba1c9f.jpg?v=1791445148&width=1080';"
                                                >
                                            </td>
                                            <td>
                                                <strong style="font-size:14.5px;color:var(--slate-900);">{{ $cat->name }}</strong>
                                                @if($cat->badge_text)
                                                    <span class="badge badge-rose">{{ $cat->badge_text }}</span>
                                                @endif
                                                <br><small style="color:var(--slate-500);">/collections/{{ $cat->slug }}</small>
                                            </td>
                                            <td>
                                                {{ $cat->parent?->name ?? 'Top-Level Category' }}
                                                @if($cat->menu_group)
                                                    <br><small style="color:var(--indigo);font-weight:600;">Group: {{ $cat->menu_group }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-sky">{{ $cat->products->count() }} Products</span>
                                            </td>
                                            <td>
                                                @if($cat->is_active)
                                                    <span class="badge badge-emerald">Active</span>
                                                @else
                                                    <span class="badge badge-amber">Hidden</span>
                                                @endif
                                                @if($cat->show_in_top_nav) <span class="badge badge-indigo">Top Nav</span> @endif
                                            </td>
                                            <td>
                                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                                    <button type="button" class="btn btn-sm btn-rose" onclick="openProductModal(null, '{{ $cat->id }}', '{{ e($cat->name) }}')">
                                                        + Add Product
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-indigo" onclick='openCategoryModal(@json($cat))'>✏ Edit</button>
                                                    <form action="{{ route('admin.categories.delete', $cat) }}" method="POST" onsubmit="return confirm('Delete category {{ e($cat->name) }}?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger-soft">🗑 Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ========================================================= -->
                <!-- TAB 5: HOMEPAGE 22+ BANNER & COLLECTION SECTIONS          -->
                <!-- ========================================================= -->
                <div id="tab-sections" class="admin-tab-pane {{ $activeTab === 'sections' ? 'active' : '' }}">
                    <!-- Dedicated Top Sliding Hero Banners Manager Card -->
                    <div class="white-card" style="border:2px solid #f43f5e;background:linear-gradient(180deg,#fff1f2 0%,#ffffff 100%);">
                        <div class="card-head" style="border-bottom-color:#fecdd3;">
                            <div>
                                <div class="card-title" style="color:#be123c;">🎠 Top Sliding Hero Banners (Auto-Sliding Carousel below Categories)</div>
                                <div style="font-size:13px;color:var(--slate-700);">Manage the full-width auto-sliding banners right below the Circular Categories Row on Desktop &amp; Mobile App</div>
                            </div>
                            <button type="button" class="btn btn-rose" onclick="openSectionModal(null, 'hero_slide')">➕ Add New Sliding Banner</button>
                        </div>

                        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px;">
                            @foreach($sections->where('section_type', 'hero_slide') as $heroSlide)
                                <div style="background:#fff;border:1px solid var(--slate-200);border-radius:12px;overflow:hidden;box-shadow:0 4px 12px rgba(15,23,42,0.05);display:flex;flex-direction:column;">
                                    <div style="position:relative;height:140px;background:#1e293b;">
                                        <img src="{{ $heroSlide->banner_image_url }}" alt="{{ $heroSlide->title }}" style="width:100%;height:100%;object-fit:cover;">
                                        @if(!empty($heroSlide->items_json['badge']))
                                            <span style="position:absolute;top:10px;left:10px;background:#e11d48;color:#fff;font-size:10.5px;font-weight:700;padding:3px 9px;border-radius:20px;">
                                                {{ $heroSlide->items_json['badge'] }}
                                            </span>
                                        @endif
                                    </div>
                                    <div style="padding:14px;flex:1;display:flex;flex-direction:column;justify-content:space-between;gap:10px;">
                                        <div>
                                            <strong style="font-size:14.5px;color:var(--slate-900);display:block;margin-bottom:3px;">{{ $heroSlide->title }}</strong>
                                            @if(!empty($heroSlide->items_json['subtitle']))
                                                <div style="font-size:12px;color:var(--slate-500);margin-bottom:4px;">{{ $heroSlide->items_json['subtitle'] }}</div>
                                            @endif
                                            <div style="font-size:11.5px;color:var(--indigo);font-weight:600;">Link: {{ $heroSlide->target_link }}</div>
                                        </div>
                                        <div style="display:flex;gap:8px;">
                                            <button type="button" class="btn btn-sm btn-indigo" style="flex:1;" onclick='openSectionModal(@json($heroSlide))'>✏ Change Image &amp; Branding</button>
                                            <form action="{{ route('admin.sections.delete', $heroSlide) }}" method="POST" onsubmit="return confirm('Delete this sliding banner?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger-soft">🗑</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="white-card">
                        <div class="card-head">
                            <div>
                                <div class="card-title">🖼 All Homepage Sections &amp; Section-Wise Product Creator</div>
                                <div style="font-size:13px;color:var(--slate-500);">Control every banner and product grid on the homepage in exact top-to-bottom order</div>
                            </div>
                            <button type="button" class="btn btn-rose" onclick="openSectionModal()">➕ Add Homepage Section</button>
                        </div>

                        <div class="table-responsive">
                            <table class="modern-table">
                                <thead>
                                    <tr>
                                        <th>Order</th>
                                        <th>Visual Preview</th>
                                        <th>Section Title</th>
                                        <th>Layout Type</th>
                                        <th>Linked Collection</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sections as $sec)
                                        @php
                                            $linkedCat = $sec->collection_slug ? $categories->firstWhere('slug', $sec->collection_slug) : null;
                                        @endphp
                                        <tr>
                                            <td><span class="badge badge-indigo">#{{ $sec->sort_order }}</span></td>
                                            <td>
                                                @if($sec->banner_image_url)
                                                    <img src="{{ $sec->banner_image_url }}" alt="" style="width:120px;height:48px;object-fit:cover;border-radius:6px;">
                                                @elseif($sec->header_image_url)
                                                    <img src="{{ $sec->header_image_url }}" alt="" style="width:120px;height:38px;object-fit:contain;">
                                                @else
                                                    <span class="badge badge-amber">{{ $sec->grid_columns }}-Column Grid</span>
                                                @endif
                                            </td>
                                            <td>
                                                <strong>{{ $sec->title }}</strong><br>
                                                <small style="color:var(--slate-500);">Key: {{ $sec->section_key }} · BG: {{ $sec->bg_color }}</small>
                                            </td>
                                            <td><span class="badge badge-rose">{{ $sec->section_type }}</span></td>
                                            <td>{{ $sec->target_link ?: $sec->collection_slug }}</td>
                                            <td>
                                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                                    @if($linkedCat)
                                                        <button type="button" class="btn btn-sm btn-emerald" onclick="openProductModal(null, '{{ $linkedCat->id }}', '{{ e($linkedCat->name) }}')">
                                                            + Add Product Here
                                                        </button>
                                                    @endif
                                                    <button type="button" class="btn btn-sm btn-soft" onclick='openSectionModal(@json($sec))'>✏ Edit</button>
                                                    <form action="{{ route('admin.sections.delete', $sec) }}" method="POST" onsubmit="return confirm('Delete this homepage section?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger-soft">🗑</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ========================================================= -->
                <!-- TAB 6: DELIVERY & COURIER METHODS                         -->
                <!-- ========================================================= -->
                <div id="tab-delivery" class="admin-tab-pane {{ $activeTab === 'delivery' ? 'active' : '' }}">
                    <div class="white-card">
                        <div class="card-head">
                            <div>
                                <div class="card-title">🚚 Delivery Methods &amp; Courier Partners (API Integrated)</div>
                                <div style="font-size:13px;color:var(--slate-500);">Configure BlueDart, Delhivery, Shiprocket, Artisanal Couture &amp; DHL Express shipping rules and API keys</div>
                            </div>
                            <div style="display:flex;gap:8px;">
                                <button type="button" class="btn btn-indigo" onclick="switchAdminTab('payments')">⚡ Open Courier API Hub</button>
                                <button type="button" class="btn btn-rose" onclick="openDeliveryModal()">➕ Add Delivery Method / API</button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="modern-table">
                                <thead>
                                    <tr>
                                        <th>Method Name</th>
                                        <th>Courier Partner</th>
                                        <th>API Connection Status</th>
                                        <th>Delivery Timeline</th>
                                        <th>Shipping Fee</th>
                                        <th>Features</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($deliveryMethods as $dm)
                                        <tr>
                                            <td>
                                                <strong>{{ $dm->name }}</strong><br>
                                                <small style="color:var(--slate-500);">{{ $dm->zones_covered }}</small>
                                            </td>
                                            <td><span class="badge badge-indigo">{{ $dm->courier_partner }}</span></td>
                                            <td>
                                                @if($dm->is_api_connected && $dm->api_key)
                                                    <span class="badge badge-emerald">🔌 API Connected ({{ strtoupper($dm->environment ?: 'LIVE') }})</span>
                                                    <div style="font-size:11.5px;color:var(--slate-500);margin-top:3px;">
                                                        Key: {{ \Illuminate\Support\Str::mask($dm->api_key, '*', 4) }} · Hub: {{ $dm->warehouse_code }}
                                                    </div>
                                                @else
                                                    <span class="badge badge-amber">⚡ Ready for API Key</span>
                                                @endif
                                            </td>
                                            <td>{{ $dm->estimated_days }}</td>
                                            <td><strong>{{ $dm->charge > 0 ? '₹'.number_format($dm->charge) : 'FREE' }}</strong></td>
                                            <td>
                                                @if($dm->is_rts_eligible) <span class="badge badge-amber">⚡ 24H RTS</span> @endif
                                                @if($dm->is_cod_supported) <span class="badge badge-emerald">COD</span> @endif
                                            </td>
                                            <td>
                                                <div style="display:flex;gap:6px;">
                                                    <button type="button" class="btn btn-sm btn-indigo" onclick='openDeliveryModal(@json($dm))'>🔑 Set API / Edit</button>
                                                    <form action="{{ route('admin.delivery.delete', $dm) }}" method="POST" onsubmit="return confirm('Delete delivery method?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger-soft">🗑</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ========================================================= -->
                <!-- TAB 7: RAZORPAY API, DELIVERY PARTNER API & PAYMENTS HUB  -->
                <!-- ========================================================= -->
                <div id="tab-payments" class="admin-tab-pane {{ $activeTab === 'payments' ? 'active' : '' }}">
                    <!-- 1-CLICK RAZORPAY & DELIVERY PARTNER API INTEGRATION HUB -->
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:22px;margin-bottom:24px;">
                        <!-- Card A: 1-Click Razorpay Global Website API Integration -->
                        <div class="white-card" style="border:2px solid #6366f1;background:linear-gradient(180deg,#eef2ff 0%,#ffffff 100%);margin-bottom:0;">
                            <div class="card-head" style="border-bottom-color:#c7d2fe;">
                                <div>
                                    <div class="card-title" style="color:#312e81;">
                                        <span>⚡ 1-Click Razorpay Global API Integration</span>
                                    </div>
                                    <div style="font-size:12.5px;color:#4338ca;margin-top:2px;">
                                        Sign in to Razorpay with Google → Copy Key ID &amp; Secret → Paste below to connect your entire website!
                                    </div>
                                </div>
                                @if(!empty($settings['razorpay_key_id']))
                                    <span class="badge badge-emerald" style="font-size:12.5px;padding:5px 12px;">
                                        ✓ Connected ({{ strtoupper($settings['razorpay_environment'] ?? 'TEST') }})
                                    </span>
                                @else
                                    <span class="badge badge-amber" style="font-size:12.5px;padding:5px 12px;">
                                        Waiting for API Key
                                    </span>
                                @endif
                            </div>

                            <form action="{{ route('admin.integrations.razorpay') }}" method="POST">
                                @csrf
                                <div class="form-grid-2">
                                    <div class="field-group">
                                        <label>Razorpay Key ID (rzp_test_... or rzp_live_...) *</label>
                                        <input
                                            type="text"
                                            name="razorpay_key_id"
                                            value="{{ $settings['razorpay_key_id'] ?? '' }}"
                                            required
                                            class="input-control"
                                            placeholder="rzp_test_1DP5mmOlF5G5ag"
                                        >
                                    </div>
                                    <div class="field-group">
                                        <label>Razorpay Key Secret *</label>
                                        <input
                                            type="password"
                                            name="razorpay_key_secret"
                                            value="{{ $settings['razorpay_key_secret'] ?? '' }}"
                                            class="input-control"
                                            placeholder="Enter Razorpay Key Secret"
                                        >
                                    </div>
                                    <div class="field-group">
                                        <label>Environment Mode</label>
                                        <select name="razorpay_environment" class="input-control">
                                            <option value="test" {{ ($settings['razorpay_environment'] ?? 'test') === 'test' ? 'selected' : '' }}>Test / Sandbox Mode (rzp_test_)</option>
                                            <option value="live" {{ ($settings['razorpay_environment'] ?? '') === 'live' ? 'selected' : '' }}>Live Production Mode (rzp_live_)</option>
                                        </select>
                                    </div>
                                    <div class="field-group">
                                        <label>Merchant ID &amp; Prepaid Discount (%)</label>
                                        <div style="display:flex;gap:8px;">
                                            <input type="text" name="razorpay_merchant_id" value="{{ $settings['razorpay_merchant_id'] ?? '' }}" class="input-control" placeholder="Merchant ID">
                                            <input type="number" step="0.5" name="extra_discount_percent" value="{{ $settings['prepaid_discount_percent'] ?? '5' }}" class="input-control" placeholder="5% Off" style="width:95px;">
                                        </div>
                                    </div>
                                    <div class="field-group" style="grid-column:span 2;">
                                        <label>Webhook Secret (Optional — for instant payment capture verification)</label>
                                        <input type="text" name="razorpay_webhook_secret" value="{{ $settings['razorpay_webhook_secret'] ?? '' }}" class="input-control" placeholder="whsec_...">
                                    </div>
                                </div>
                                <div style="margin-top:16px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
                                    <span style="font-size:12px;color:#4338ca;font-weight:500;">
                                        ✓ Automatically enables UPI (GPay/PhonePe/Paytm), Cards, Netbanking &amp; EMI
                                    </span>
                                    <button type="submit" class="btn btn-indigo">
                                        🔌 Connect Razorpay to Entire Website
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Card B: 1-Click Delivery Partner / Courier Broker API Integration -->
                        <div class="white-card" style="border:2px solid #059669;background:linear-gradient(180deg,#ecfdf5 0%,#ffffff 100%);margin-bottom:0;">
                            <div class="card-head" style="border-bottom-color:#a7f3d0;">
                                <div>
                                    <div class="card-title" style="color:#065f46;">
                                        <span>🚚 1-Click Delivery Partner &amp; Courier API Integration</span>
                                    </div>
                                    <div style="font-size:12.5px;color:#047857;margin-top:2px;">
                                        Paste your Courier / Broker API Key (BlueDart, Delhivery, Shiprocket, DHL) to auto-generate AWB on orders!
                                    </div>
                                </div>
                                <span class="badge badge-emerald" style="font-size:12.5px;padding:5px 12px;">
                                    {{ $kpis['connected_delivery_apis'] ?? 0 }} Courier API(s) Active
                                </span>
                            </div>

                            <form action="{{ route('admin.integrations.delivery') }}" method="POST">
                                @csrf
                                <div class="form-grid-2">
                                    <div class="field-group">
                                        <label>Select Delivery Partner / Broker *</label>
                                        <select name="courier_partner" class="input-control">
                                            <option value="BlueDart Priority Air">BlueDart Priority Air</option>
                                            <option value="Delhivery Express">Delhivery Express</option>
                                            <option value="Shiprocket Aggregator">Shiprocket Multi-Courier Broker</option>
                                            <option value="Ecom Express">Ecom Express</option>
                                            <option value="DHL Express International">DHL Express International</option>
                                        </select>
                                    </div>
                                    <div class="field-group">
                                        <label>Display Name on Checkout</label>
                                        <input type="text" name="name" class="input-control" placeholder="e.g. Ready to Ship (24H Express API)">
                                    </div>
                                    <div class="field-group">
                                        <label>Courier API Key / Bearer Token *</label>
                                        <input type="text" name="api_key" required class="input-control" placeholder="Paste Courier API Key / Token">
                                    </div>
                                    <div class="field-group">
                                        <label>API Secret / License Key</label>
                                        <input type="password" name="api_secret" class="input-control" placeholder="API Secret / Client Secret">
                                    </div>
                                    <div class="field-group">
                                        <label>Origin Pickup Pincode &amp; Warehouse</label>
                                        <div style="display:flex;gap:8px;">
                                            <input type="text" name="pickup_pincode" value="302022" class="input-control" placeholder="302022">
                                            <input type="text" name="warehouse_code" value="AACHHO-JPR-01" class="input-control" placeholder="AACHHO-JPR-01">
                                        </div>
                                    </div>
                                    <div class="field-group">
                                        <label>API Endpoint &amp; Mode</label>
                                        <div style="display:flex;gap:8px;">
                                            <input type="text" name="api_endpoint" value="https://apiv2.shiprocket.in/v1/external" class="input-control">
                                            <select name="environment" class="input-control" style="width:95px;">
                                                <option value="live">LIVE</option>
                                                <option value="test">TEST</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div style="margin-top:16px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
                                    <label style="display:flex;align-items:center;gap:6px;font-size:12.5px;color:#065f46;font-weight:600;cursor:pointer;">
                                        <input type="checkbox" name="auto_create_shipment" value="1" checked>
                                        <span>Auto-Create Shipment &amp; Assign Live AWB on Checkout</span>
                                    </label>
                                    <button type="submit" class="btn btn-emerald">
                                        🚚 Connect Delivery Partner API
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:1.25fr 1fr;gap:22px;">
                        <div class="white-card">
                            <div class="card-head">
                                <div>
                                    <div class="card-title">💳 All Payment Gateways &amp; API Keys</div>
                                    <div style="font-size:12.5px;color:var(--slate-500);">Click "🔑 Set API / Edit" on any gateway or add a new payment gateway with its API key</div>
                                </div>
                                <button type="button" class="btn btn-sm btn-rose" onclick="openPaymentModal()">➕ Add Gateway / API</button>
                            </div>
                            <div class="table-responsive">
                                <table class="modern-table">
                                    <thead>
                                        <tr>
                                            <th>Gateway &amp; Provider</th>
                                            <th>API Connection</th>
                                            <th>Prepaid Disc</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($paymentMethods as $pm)
                                            <tr>
                                                <td>
                                                    <strong>{{ $pm->name }}</strong><br>
                                                    <small style="color:var(--slate-500);">{{ $pm->provider }}</small>
                                                </td>
                                                <td>
                                                    @if($pm->is_api_connected && $pm->api_key)
                                                        <span class="badge badge-emerald">🔌 API Live ({{ strtoupper($pm->environment ?: 'TEST') }})</span>
                                                        <div style="font-size:11px;color:var(--slate-500);margin-top:2px;">
                                                            Key: {{ \Illuminate\Support\Str::mask($pm->api_key, '*', 6) }}
                                                        </div>
                                                    @elseif($pm->code === 'cod')
                                                        <span class="badge badge-sky">In-House COD</span>
                                                    @else
                                                        <span class="badge badge-amber">Ready for API Key</span>
                                                    @endif
                                                </td>
                                                <td><span class="badge badge-emerald">{{ $pm->extra_discount_percent }}% OFF</span></td>
                                                <td><span class="badge {{ $pm->is_active ? 'badge-emerald' : 'badge-rose' }}">{{ $pm->is_active ? 'Active' : 'Disabled' }}</span></td>
                                                <td>
                                                    <div style="display:flex;gap:5px;">
                                                        <button type="button" class="btn btn-sm btn-indigo" onclick='openPaymentModal(@json($pm))'>🔑 API / Edit</button>
                                                        <form action="{{ route('admin.payments.delete', $pm) }}" method="POST" onsubmit="return confirm('Delete payment method?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger-soft">🗑</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="white-card">
                            <div class="card-head">
                                <div class="card-title">🎟 Discount Coupons</div>
                                <button type="button" class="btn btn-sm btn-indigo" onclick="openCouponModal()">➕ Add Coupon</button>
                            </div>
                            <div class="table-responsive">
                                <table class="modern-table">
                                    <thead>
                                        <tr>
                                            <th>Code</th>
                                            <th>Offer</th>
                                            <th>Min Order</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($coupons as $cp)
                                            <tr>
                                                <td><span class="badge badge-rose" style="font-size:13px;">{{ $cp->code }}</span></td>
                                                <td>
                                                    <strong>{{ $cp->title }}</strong><br>
                                                    <small style="color:var(--slate-500);">{{ $cp->discount_type === 'percentage' ? $cp->discount_value.'% OFF' : '₹'.$cp->discount_value.' OFF' }}</small>
                                                </td>
                                                <td>₹{{ number_format($cp->min_order_amount) }}</td>
                                                <td>
                                                    <div style="display:flex;gap:5px;">
                                                        <button type="button" class="btn btn-sm btn-soft" onclick='openCouponModal(@json($cp))'>✏</button>
                                                        <form action="{{ route('admin.coupons.delete', $cp) }}" method="POST" onsubmit="return confirm('Delete coupon {{ $cp->code }}?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger-soft">🗑</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========================================================= -->
                <!-- TAB 8: SITE SETTINGS, THEME COLORS & JAIPUR INFO          -->
                <!-- ========================================================= -->
                <div id="tab-settings" class="admin-tab-pane {{ $activeTab === 'settings' ? 'active' : '' }}">
                    <div class="white-card">
                        <div class="card-head">
                            <div class="card-title">⚙ Brand Assets, Theme Colors, Header Announcement &amp; Jaipur Contact Info</div>
                        </div>
                        <form action="{{ route('admin.settings.save') }}" method="POST">
                            @csrf
                            <div class="form-grid-3">
                                @foreach($allSettings as $st)
                                    @if($st->type !== 'textarea')
                                        <div class="field-group">
                                            <label>{{ $st->label ?: $st->key }}</label>
                                            @if($st->type === 'boolean')
                                                <select name="{{ $st->key }}" class="input-control">
                                                    <option value="1" {{ $st->value === '1' ? 'selected' : '' }}>Enabled (Visible)</option>
                                                    <option value="0" {{ $st->value !== '1' ? 'selected' : '' }}>Hidden</option>
                                                </select>
                                            @else
                                                <input type="text" name="{{ $st->key }}" value="{{ $st->value }}" class="input-control">
                                            @endif
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            <div class="form-grid-2" style="margin-top:16px;">
                                @foreach($allSettings->where('type', 'textarea') as $st)
                                    <div class="field-group">
                                        <label>{{ $st->label ?: $st->key }}</label>
                                        <textarea name="{{ $st->key }}" rows="4" class="input-control">{{ $st->value }}</textarea>
                                    </div>
                                @endforeach
                            </div>
                            <div style="margin-top:20px;">
                                <button type="submit" class="btn btn-rose">💾 Save All Website Settings</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL 1: ADD / EDIT PRODUCT MODAL (Clean Popup Dialog)                -->
    <!-- ===================================================================== -->
    <div id="productModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('productModal')">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 id="productModalTitle" style="font-size:17px;">➕ Add New Product to Catalog</h3>
                <button type="button" onclick="closeModal('productModal')" style="background:none;border:none;color:#fff;font-size:24px;cursor:pointer;">&times;</button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.products.save') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="product_id" id="pf_id">
                    <input type="hidden" name="redirect_tab" id="pf_redirect_tab" value="products">
                    <div class="form-grid-3">
                        <div class="field-group" style="grid-column:span 2;">
                            <label>Product Title *</label>
                            <input type="text" name="title" id="pf_title" required class="input-control" placeholder="e.g. Maroon Blush Embroidered Georgette Suit Set">
                        </div>
                        <div class="field-group">
                            <label>Section / Category *</label>
                            <select name="category_id" id="pf_category_id" class="input-control">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field-group">
                            <label>Sale Price (₹) *</label>
                            <input type="number" step="0.01" name="price" id="pf_price" required class="input-control" placeholder="3425">
                        </div>
                        <div class="field-group">
                            <label>Original MRP (₹)</label>
                            <input type="number" step="0.01" name="compare_at_price" id="pf_compare" class="input-control" placeholder="13700">
                        </div>
                        <div class="field-group">
                            <label>Discount (%) &amp; Badge</label>
                            <div style="display:flex;gap:6px;">
                                <input type="number" name="discount_percent" id="pf_discount" class="input-control" placeholder="75">
                                <input type="text" name="badge" id="pf_badge" class="input-control" placeholder="NEW / LUXE">
                            </div>
                        </div>
                        <div class="field-group">
                            <label>Primary Image URL</label>
                            <input type="text" name="primary_image" id="pf_image" class="input-control" value="https://www.aachho.com/cdn/shop/files/IMG_2195.jpg?v=1768794733&width=1080">
                        </div>
                        <div class="field-group">
                            <label>Or Upload Image File</label>
                            <input type="file" name="primary_image_file" accept="image/*" class="input-control" style="padding:7px;">
                        </div>
                        <div class="field-group">
                            <label>Vendor / Brand Label *</label>
                            <input type="text" name="vendor" id="pf_vendor" value="Aachho" required class="input-control">
                        </div>
                        <div class="field-group">
                            <label>Available Sizes</label>
                            <input type="text" name="sizes_text" id="pf_sizes" value="XS, S, M, L, XL, 2XL, 3XL, 4XL, 5XL" class="input-control">
                        </div>
                        <div class="field-group">
                            <label>Ready-to-Ship ⚡ Sizes</label>
                            <input type="text" name="rts_sizes_text" id="pf_rts_sizes" value="XS, S, M, L, XL, 2XL, 3XL, 4XL" class="input-control">
                        </div>
                        <div class="field-group">
                            <label>Stock Quantity &amp; SKU</label>
                            <div style="display:flex;gap:6px;">
                                <input type="number" name="stock_quantity" id="pf_stock" value="50" required class="input-control">
                                <input type="text" name="sku" id="pf_sku" class="input-control" placeholder="Auto SKU">
                            </div>
                        </div>
                        <div class="field-group">
                            <label>Fabric</label>
                            <input type="text" name="fabric" id="pf_fabric" value="Chanderi" class="input-control">
                        </div>
                        <div class="field-group">
                            <label>Technique</label>
                            <input type="text" name="technique" id="pf_technique" value="Embroidered" class="input-control">
                        </div>
                        <div class="field-group">
                            <label>Color &amp; Occasion</label>
                            <div style="display:flex;gap:6px;">
                                <input type="text" name="color" id="pf_color" value="Pink" class="input-control">
                                <input type="text" name="occasion" id="pf_occasion" value="Wedding & Festive" class="input-control">
                            </div>
                        </div>
                    </div>

                    <div style="display:flex;flex-wrap:wrap;gap:18px;margin:16px 0;padding:12px;background:var(--slate-100);border-radius:8px;">
                        <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-weight:600;">
                            <input type="checkbox" name="is_ready_to_ship" id="pf_rts" value="1" checked>
                            <span>⚡ Ready to Ship (24H)</span>
                        </label>
                        <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-weight:600;">
                            <input type="checkbox" name="is_new_arrival" id="pf_new" value="1" checked>
                            <span>✨ New Arrival Section</span>
                        </label>
                        <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-weight:600;">
                            <input type="checkbox" name="is_bestseller" id="pf_best" value="1">
                            <span>🔥 Bestseller Section</span>
                        </label>
                        <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-weight:600;">
                            <input type="checkbox" name="is_active" id="pf_active" value="1" checked>
                            <span>✅ Active on Store</span>
                        </label>
                    </div>

                    <div style="display:flex;justify-content:flex-end;gap:10px;">
                        <button type="button" class="btn btn-soft" onclick="closeModal('productModal')">Cancel</button>
                        <button type="submit" class="btn btn-rose">💾 Save Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL 2: VIEW / UPDATE / DELETE ORDER MODAL                           -->
    <!-- ===================================================================== -->
    <div id="orderModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('orderModal')">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 id="orderModalTitle" style="font-size:17px;">📦 Order Details &amp; Fulfillment</h3>
                <button type="button" onclick="closeModal('orderModal')" style="background:none;border:none;color:#fff;font-size:24px;cursor:pointer;">&times;</button>
            </div>
            <div class="modal-body">
                <div id="orderModalSummary" style="margin-bottom:18px;padding:14px;background:var(--slate-100);border-radius:10px;"></div>
                <form id="orderUpdateForm" method="POST">
                    @csrf
                    <div class="form-grid-2">
                        <div class="field-group">
                            <label>Order Status</label>
                            <select name="order_status" id="of_status" class="input-control">
                                @foreach(['confirmed','processing','ready_to_ship','dispatched','out_for_delivery','delivered','exchange_requested','cancelled'] as $st)
                                    <option value="{{ $st }}">{{ strtoupper(str_replace('_', ' ', $st)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field-group">
                            <label>Payment Status</label>
                            <select name="payment_status" id="of_pay_status" class="input-control">
                                @foreach(['paid','cod_pending','pending','refunded','failed'] as $pst)
                                    <option value="{{ $pst }}">{{ strtoupper($pst) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field-group">
                            <label>Courier Partner</label>
                            <input type="text" name="courier_name" id="of_courier" class="input-control" placeholder="BlueDart Priority Air">
                        </div>
                        <div class="field-group">
                            <label>AWB Tracking Number</label>
                            <input type="text" name="awb_number" id="of_awb" class="input-control" placeholder="BD782941023IN">
                        </div>
                    </div>
                    <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px;">
                        <button type="button" class="btn btn-soft" onclick="closeModal('orderModal')">Close</button>
                        <button type="submit" class="btn btn-indigo">💾 Update Order &amp; Tracking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL 3: ADD / EDIT CATEGORY MODAL                                    -->
    <!-- ===================================================================== -->
    <div id="categoryModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('categoryModal')">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 id="categoryModalTitle" style="font-size:17px;">🗂 Create / Edit Category</h3>
                <button type="button" onclick="closeModal('categoryModal')" style="background:none;border:none;color:#fff;font-size:24px;cursor:pointer;">&times;</button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.categories.save') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="category_id" id="cf_id">

                    <!-- Live Circular Category Preview Box -->
                    <div style="display:flex;align-items:center;gap:14px;background:#fff1f2;border:1px solid #fecdd3;border-radius:12px;padding:12px 16px;margin-bottom:16px;">
                        <img
                            id="cf_image_preview"
                            src="https://www.aachho.com/cdn/shop/files/1_beadaa65-c2a1-4f83-b7c4-45ceb0ba1c9f.jpg?v=1791445148&width=1080"
                            alt="Category Preview"
                            style="width:62px;height:62px;border-radius:50%;object-fit:cover;object-position:top center;border:2.5px solid #e11d48;background:#fff;flex-shrink:0;"
                            onerror="this.onerror=null;this.src='https://www.aachho.com/cdn/shop/files/1_beadaa65-c2a1-4f83-b7c4-45ceb0ba1c9f.jpg?v=1791445148&width=1080';"
                        >
                        <div>
                            <div style="font-size:13.5px;font-weight:700;color:#be123c;">Live Circular Category Preview</div>
                            <div style="font-size:12px;color:var(--slate-600);">Upload an image file or paste an Image URL below to update the circular category thumbnail immediately across Desktop &amp; Mobile App.</div>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="field-group">
                            <label>Category Name *</label>
                            <input type="text" name="name" id="cf_name" required class="input-control" placeholder="e.g. Smart Watches / Silk Sarees / Cosmetics">
                        </div>
                        <div class="field-group">
                            <label>URL Slug (Auto-generated if blank)</label>
                            <input type="text" name="slug" id="cf_slug" class="input-control" placeholder="e.g. smart-watches">
                        </div>
                        <div class="field-group">
                            <label>Parent Category</label>
                            <select name="parent_id" id="cf_parent" class="input-control">
                                <option value="">— Top-Level Category —</option>
                                @foreach($categories->whereNull('parent_id') as $topC)
                                    <option value="{{ $topC->id }}">{{ $topC->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field-group">
                            <label>Mega-Menu Group (Optional)</label>
                            <input type="text" name="menu_group" id="cf_group" class="input-control" placeholder="Ethnic Wear / Western Wear">
                        </div>
                        <div class="field-group">
                            <label>Category Circle Image URL</label>
                            <input
                                type="text"
                                name="image_url"
                                id="cf_image"
                                class="input-control"
                                placeholder="https://..."
                                oninput="if(this.value.trim()) document.getElementById('cf_image_preview').src = this.value.trim();"
                            >
                        </div>
                        <div class="field-group">
                            <label>Or Upload Category Circle Image File</label>
                            <input
                                type="file"
                                name="image_file"
                                id="cf_image_file"
                                accept="image/*"
                                class="input-control"
                                style="padding:7px;"
                                onchange="previewCategoryFileUpload(this)"
                            >
                        </div>
                        <div class="field-group">
                            <label>Badge &amp; Sort Order</label>
                            <div style="display:flex;gap:6px;">
                                <input type="text" name="badge_text" id="cf_badge" class="input-control" placeholder="NEW / 80% OFF / HOT">
                                <input type="number" name="sort_order" id="cf_sort" value="1" class="input-control" title="Display Order">
                            </div>
                        </div>
                        <div class="field-group">
                            <label>Category Description (Optional)</label>
                            <input type="text" name="description" id="cf_desc" class="input-control" placeholder="Short description for collection header">
                        </div>
                    </div>
                    <div style="display:flex;gap:18px;margin:16px 0;flex-wrap:wrap;">
                        <label><input type="checkbox" name="show_in_top_nav" id="cf_top" value="1" checked> Show in Top Navbar &amp; Circle Row</label>
                        <label><input type="checkbox" name="show_in_slide_menu" id="cf_slide" value="1" checked> Show in Slide Menu</label>
                        <label><input type="checkbox" name="is_active" id="cf_active" value="1" checked> Active on Website</label>
                    </div>
                    <div style="display:flex;justify-content:flex-end;gap:10px;">
                        <button type="button" class="btn btn-soft" onclick="closeModal('categoryModal')">Cancel</button>
                        <button type="submit" class="btn btn-rose">💾 Save Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL 4: ADD / EDIT HOMEPAGE SECTION MODAL                            -->
    <!-- ===================================================================== -->
    <div id="sectionModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('sectionModal')">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 style="font-size:17px;">🖼 Add / Edit Homepage Banner Section</h3>
                <button type="button" onclick="closeModal('sectionModal')" style="background:none;border:none;color:#fff;font-size:24px;cursor:pointer;">&times;</button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.sections.save') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="section_id" id="sf_id">
                    <div class="form-grid-2">
                        <div class="field-group">
                            <label>Banner / Section Title (Branding Heading) *</label>
                            <input type="text" name="title" id="sf_title" required class="input-control" placeholder="e.g. New Arrivals — Handcrafted Jaipur Couture">
                        </div>
                        <div class="field-group">
                            <label>Section Type *</label>
                            <select name="section_type" id="sf_type" class="input-control">
                                <option value="hero_slide">🎠 Top Sliding Hero Banner (Auto-Slider)</option>
                                <option value="single_banner">Single Full-Width Banner</option>
                                <option value="featured_collection">Featured Collection Product Grid</option>
                                <option value="multi_banner_grid">Multi-Banner Grid (2, 3, 4 Cols)</option>
                            </select>
                        </div>
                        <div class="field-group">
                            <label>Main Banner Image URL</label>
                            <input type="text" name="banner_image_url" id="sf_banner_img" class="input-control" placeholder="https://...">
                        </div>
                        <div class="field-group">
                            <label>Or Upload Banner Image File</label>
                            <input type="file" name="banner_image_file" accept="image/*" class="input-control" style="padding:7px;">
                        </div>
                        <div class="field-group">
                            <label>Branding Badge Text (For Hero Slider)</label>
                            <input type="text" name="slide_badge" id="sf_slide_badge" class="input-control" placeholder="e.g. NEW ARRIVALS / ⚡ 24H DISPATCH">
                        </div>
                        <div class="field-group">
                            <label>Branding Subtitle (For Hero Slider)</label>
                            <input type="text" name="slide_subtitle" id="sf_slide_subtitle" class="input-control" placeholder="e.g. Shop our all-new styles in ethnic and contemporary fashion">
                        </div>
                        <div class="field-group">
                            <label>Button CTA Text &amp; Target Link</label>
                            <div style="display:flex;gap:6px;">
                                <input type="text" name="slide_cta" id="sf_slide_cta" class="input-control" placeholder="Explore Collection →">
                                <input type="text" name="target_link" id="sf_link" class="input-control" placeholder="/collections/new-arrivals">
                            </div>
                        </div>
                        <div class="field-group">
                            <label>Collection Slug &amp; Header Graphic URL</label>
                            <div style="display:flex;gap:6px;">
                                <input type="text" name="collection_slug" id="sf_col_slug" class="input-control" placeholder="new-arrivals">
                                <input type="text" name="header_image_url" id="sf_header_img" class="input-control" placeholder="Header graphic URL (Optional)">
                            </div>
                        </div>
                        <div class="field-group">
                            <label>Order, Columns &amp; BG Color</label>
                            <div style="display:flex;gap:6px;">
                                <input type="number" name="sort_order" id="sf_sort" value="1" class="input-control">
                                <input type="number" name="grid_columns" id="sf_cols" value="1" class="input-control">
                                <input type="text" name="bg_color" id="sf_bg" value="#ffffff" class="input-control">
                            </div>
                        </div>
                        <div class="field-group">
                            <label>Grid Items JSON</label>
                            <input type="text" name="items_json_text" id="sf_json" class="input-control">
                        </div>
                    </div>
                    <div style="margin:14px 0;">
                        <label><input type="checkbox" name="is_active" id="sf_active" value="1" checked> Active on Homepage</label>
                    </div>
                    <div style="display:flex;justify-content:flex-end;gap:10px;">
                        <button type="button" class="btn btn-soft" onclick="closeModal('sectionModal')">Cancel</button>
                        <button type="submit" class="btn btn-rose">💾 Save Banner / Section</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL 5: ADD / EDIT DELIVERY METHOD & COURIER API MODAL               -->
    <!-- ===================================================================== -->
    <div id="deliveryModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('deliveryModal')">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 style="font-size:17px;">🚚 Configure Delivery Partner &amp; Courier API</h3>
                <button type="button" onclick="closeModal('deliveryModal')" style="background:none;border:none;color:#fff;font-size:24px;cursor:pointer;">&times;</button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.delivery.save') }}" method="POST">
                    @csrf
                    <input type="hidden" name="delivery_id" id="df_id">
                    <div class="form-grid-2">
                        <div class="field-group">
                            <label>Delivery Method Name *</label>
                            <input type="text" name="name" id="df_name" required class="input-control" placeholder="Ready to Ship (24H Express)">
                        </div>
                        <div class="field-group">
                            <label>Courier Partner / Broker *</label>
                            <input type="text" name="courier_partner" id="df_courier" required class="input-control" placeholder="BlueDart / Delhivery / Shiprocket">
                        </div>
                        <div class="field-group">
                            <label>Estimated Delivery Timeline *</label>
                            <input type="text" name="estimated_days" id="df_days" required class="input-control" placeholder="2–4 Working Days">
                        </div>
                        <div class="field-group">
                            <label>Shipping Charge (₹)</label>
                            <input type="number" step="0.01" name="charge" id="df_charge" value="0" required class="input-control">
                        </div>
                        <div class="field-group">
                            <label>Courier API Key / Bearer Token</label>
                            <input type="text" name="api_key" id="df_api_key" class="input-control" placeholder="Paste Courier API Key to enable Auto-AWB">
                        </div>
                        <div class="field-group">
                            <label>Courier API Secret / License Key</label>
                            <input type="password" name="api_secret" id="df_api_secret" class="input-control" placeholder="API Secret">
                        </div>
                        <div class="field-group">
                            <label>Pickup Pincode &amp; Warehouse Code</label>
                            <div style="display:flex;gap:6px;">
                                <input type="text" name="pickup_pincode" id="df_pincode" value="302022" class="input-control" placeholder="302022">
                                <input type="text" name="warehouse_code" id="df_warehouse" value="AACHHO-JPR-01" class="input-control" placeholder="AACHHO-JPR-01">
                            </div>
                        </div>
                        <div class="field-group">
                            <label>API Endpoint &amp; Environment</label>
                            <div style="display:flex;gap:6px;">
                                <input type="text" name="api_endpoint" id="df_endpoint" value="https://apiv2.shiprocket.in/v1/external" class="input-control">
                                <select name="environment" id="df_env" class="input-control" style="width:95px;">
                                    <option value="live">LIVE</option>
                                    <option value="test">TEST</option>
                                </select>
                            </div>
                        </div>
                        <div class="field-group" style="grid-column:span 2;">
                            <label>Serviceable Zones</label>
                            <input type="text" name="zones_covered" id="df_zones" value="All India (29,000+ Pincodes)" class="input-control">
                        </div>
                    </div>
                    <div style="display:flex;flex-wrap:wrap;gap:18px;margin:14px 0;padding:10px;background:var(--slate-100);border-radius:8px;">
                        <label><input type="checkbox" name="auto_create_shipment" id="df_auto_ship" value="1" checked> Auto-Generate AWB via API</label>
                        <label><input type="checkbox" name="is_rts_eligible" id="df_rts" value="1" checked> ⚡ Ready-to-Ship Eligible</label>
                        <label><input type="checkbox" name="is_cod_supported" id="df_cod" value="1" checked> COD Supported</label>
                        <label><input type="checkbox" name="is_active" id="df_active" value="1" checked> Active</label>
                    </div>
                    <div style="display:flex;justify-content:flex-end;gap:10px;">
                        <button type="button" class="btn btn-soft" onclick="closeModal('deliveryModal')">Cancel</button>
                        <button type="submit" class="btn btn-rose">💾 Save Delivery &amp; API</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL 6: ADD / EDIT PAYMENT METHOD & RAZORPAY API MODAL               -->
    <!-- ===================================================================== -->
    <div id="paymentModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('paymentModal')">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 style="font-size:17px;">💳 Configure Payment Gateway &amp; API Keys</h3>
                <button type="button" onclick="closeModal('paymentModal')" style="background:none;border:none;color:#fff;font-size:24px;cursor:pointer;">&times;</button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.payments.save') }}" method="POST">
                    @csrf
                    <input type="hidden" name="payment_id" id="pmf_id">
                    <div class="form-grid-2">
                        <div class="field-group">
                            <label>Payment Method Name *</label>
                            <input type="text" name="name" id="pmf_name" required class="input-control" placeholder="e.g. Razorpay UPI & Cards">
                        </div>
                        <div class="field-group">
                            <label>Gateway Provider *</label>
                            <input type="text" name="provider" id="pmf_provider" required class="input-control" placeholder="Razorpay / GoKwik / PayU">
                        </div>
                        <div class="field-group">
                            <label>API Key ID (e.g. rzp_test_... or rzp_live_...)</label>
                            <input type="text" name="api_key" id="pmf_api_key" class="input-control" placeholder="Paste Razorpay Key ID or Gateway API Key">
                        </div>
                        <div class="field-group">
                            <label>API Key Secret</label>
                            <input type="password" name="api_secret" id="pmf_api_secret" class="input-control" placeholder="Paste API Secret">
                        </div>
                        <div class="field-group">
                            <label>Webhook Secret &amp; Merchant ID</label>
                            <div style="display:flex;gap:6px;">
                                <input type="text" name="webhook_secret" id="pmf_webhook" class="input-control" placeholder="Webhook Secret">
                                <input type="text" name="merchant_id" id="pmf_merchant" class="input-control" placeholder="Merchant ID">
                            </div>
                        </div>
                        <div class="field-group">
                            <label>Mode &amp; Extra Prepaid Discount (%)</label>
                            <div style="display:flex;gap:6px;">
                                <select name="environment" id="pmf_env" class="input-control">
                                    <option value="test">Test Mode</option>
                                    <option value="live">Live Mode</option>
                                </select>
                                <input type="number" step="0.1" name="extra_discount_percent" id="pmf_disc" value="5" class="input-control" placeholder="5%">
                            </div>
                        </div>
                        <div class="field-group">
                            <label>Badge Text</label>
                            <input type="text" name="badge_text" id="pmf_badge" class="input-control" placeholder="EXTRA 5% OFF">
                        </div>
                        <div class="field-group">
                            <label>API Endpoint URL</label>
                            <input type="text" name="api_endpoint" id="pmf_endpoint" value="https://api.razorpay.com/v1" class="input-control">
                        </div>
                        <div class="field-group" style="grid-column:span 2;">
                            <label>Description shown on Checkout</label>
                            <input type="text" name="description" id="pmf_desc" class="input-control">
                        </div>
                    </div>
                    <div style="margin:14px 0;">
                        <label><input type="checkbox" name="is_active" id="pmf_active" value="1" checked> Active on Website Checkout</label>
                    </div>
                    <div style="display:flex;justify-content:flex-end;gap:10px;">
                        <button type="button" class="btn btn-soft" onclick="closeModal('paymentModal')">Cancel</button>
                        <button type="submit" class="btn btn-rose">💾 Save Gateway &amp; Connect API</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL 7: ADD / EDIT COUPON MODAL                                      -->
    <!-- ===================================================================== -->
    <div id="couponModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('couponModal')">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 style="font-size:17px;">🎟 Add / Edit Discount Coupon</h3>
                <button type="button" onclick="closeModal('couponModal')" style="background:none;border:none;color:#fff;font-size:24px;cursor:pointer;">&times;</button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.coupons.save') }}" method="POST">
                    @csrf
                    <input type="hidden" name="coupon_id" id="cpf_id">
                    <div class="form-grid-2">
                        <div class="field-group">
                            <label>Coupon Code *</label>
                            <input type="text" name="code" id="cpf_code" required class="input-control">
                        </div>
                        <div class="field-group">
                            <label>Offer Headline *</label>
                            <input type="text" name="title" id="cpf_title" required class="input-control">
                        </div>
                        <div class="field-group">
                            <label>Discount Type</label>
                            <select name="discount_type" id="cpf_type" class="input-control">
                                <option value="percentage">Percentage (%)</option>
                                <option value="fixed">Flat Amount (₹)</option>
                            </select>
                        </div>
                        <div class="field-group">
                            <label>Discount Value *</label>
                            <input type="number" step="0.01" name="discount_value" id="cpf_val" required class="input-control">
                        </div>
                        <div class="field-group">
                            <label>Minimum Order (₹)</label>
                            <input type="number" name="min_order_amount" id="cpf_min" value="0" class="input-control">
                        </div>
                        <div class="field-group">
                            <label>Max Discount Cap (₹)</label>
                            <input type="number" name="max_discount_amount" id="cpf_max" value="3000" class="input-control">
                        </div>
                    </div>
                    <div style="margin:14px 0;">
                        <label><input type="checkbox" name="is_active" id="cpf_active" value="1" checked> Active in Cart Drawer</label>
                    </div>
                    <div style="display:flex;justify-content:flex-end;gap:10px;">
                        <button type="button" class="btn btn-soft" onclick="closeModal('couponModal')">Cancel</button>
                        <button type="submit" class="btn btn-indigo">💾 Save Coupon</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Universal Slide-Out Menu Drawer -->
    <div id="adminSlideBackdrop" class="slide-backdrop" onclick="toggleAdminSlideMenu(false)"></div>
    <aside id="adminSlideDrawer" class="slide-drawer">
        <div style="padding:18px 20px;background:linear-gradient(135deg,#1e1b4b,#312e81);color:#fff;display:flex;align-items:center;justify-content:space-between;">
            <strong>☰ Quick Slide Menu</strong>
            <button type="button" onclick="toggleAdminSlideMenu(false)" style="background:none;border:none;color:#fff;font-size:22px;cursor:pointer;">&times;</button>
        </div>
        <div style="padding:18px;overflow-y:auto;flex:1;display:grid;gap:8px;">
            <button type="button" class="btn btn-rose" style="justify-content:flex-start;" onclick="toggleAdminSlideMenu(false); openProductModal();">➕ Add New Product</button>
            <button type="button" class="btn btn-soft" style="justify-content:flex-start;" onclick="toggleAdminSlideMenu(false); switchAdminTab('overview')">📊 Overview &amp; KPIs</button>
            <button type="button" class="btn btn-soft" style="justify-content:flex-start;" onclick="toggleAdminSlideMenu(false); switchAdminTab('products')">👗 Section-Wise Products</button>
            <button type="button" class="btn btn-soft" style="justify-content:flex-start;" onclick="toggleAdminSlideMenu(false); switchAdminTab('orders')">📦 Orders &amp; Tracking</button>
            <button type="button" class="btn btn-soft" style="justify-content:flex-start;" onclick="toggleAdminSlideMenu(false); switchAdminTab('categories')">🗂 Categories &amp; Menus</button>
            <button type="button" class="btn btn-soft" style="justify-content:flex-start;" onclick="toggleAdminSlideMenu(false); switchAdminTab('sections')">🖼 Homepage 22+ Banners</button>
            <button type="button" class="btn btn-soft" style="justify-content:flex-start;" onclick="toggleAdminSlideMenu(false); switchAdminTab('delivery')">🚚 Delivery &amp; Couriers</button>
            <button type="button" class="btn btn-soft" style="justify-content:flex-start;" onclick="toggleAdminSlideMenu(false); switchAdminTab('payments')">💳 Payments &amp; Coupons</button>
            <button type="button" class="btn btn-soft" style="justify-content:flex-start;" onclick="toggleAdminSlideMenu(false); switchAdminTab('settings')">⚙ Site Settings</button>
            <hr style="border:none;border-top:1px solid var(--slate-200);margin:6px 0;">
            <a href="{{ route('home') }}" class="btn btn-emerald" style="justify-content:space-between;"><span>🌐 Live Aachho Homepage</span><span>↗</span></a>
            <a href="/collections/suit-sets" class="btn btn-soft" style="justify-content:space-between;"><span>👗 Suit Sets Page</span><span>↗</span></a>
            <a href="/collections/dresses" class="btn btn-soft" style="justify-content:space-between;"><span>🌸 Dresses Page</span><span>↗</span></a>
            <a href="/checkout" class="btn btn-soft" style="justify-content:space-between;"><span>💳 Checkout Page</span><span>↗</span></a>
            <a href="/orders" class="btn btn-soft" style="justify-content:space-between;"><span>📦 Customer Order Tracking</span><span>↗</span></a>
        </div>
    </aside>

    <!-- Mobile Bottom Navigation Bar for Admin Dashboard -->
    <nav class="admin-mobile-bottom-nav" aria-label="Admin Mobile Navigation">
        <button type="button" class="admin-mob-nav-btn" onclick="switchAdminTab('overview')">
            <span style="font-size:18px;">📊</span>
            <span>KPIs</span>
        </button>
        <button type="button" class="admin-mob-nav-btn" onclick="switchAdminTab('products')">
            <span style="font-size:18px;">👗</span>
            <span>Products</span>
        </button>
        <button type="button" class="admin-mob-nav-btn" onclick="openProductModal()" style="color:var(--rose);">
            <span style="font-size:20px;">➕</span>
            <span>Add New</span>
        </button>
        <button type="button" class="admin-mob-nav-btn" onclick="switchAdminTab('orders')">
            <span style="font-size:18px;">📦</span>
            <span>Orders</span>
        </button>
        <button type="button" class="admin-mob-nav-btn" onclick="switchAdminTab('payments')">
            <span style="font-size:18px;">⚡</span>
            <span>API Hub</span>
        </button>
    </nav>

    <script>
        let currentFilteredSectionId = 'all';
        let currentFilteredSectionName = 'All Sections';

        function switchAdminTab(tabName) {
            document.querySelectorAll('.admin-tab-pane').forEach(p => p.classList.remove('active'));
            const target = document.getElementById('tab-' + tabName);
            if (target) target.classList.add('active');

            document.querySelectorAll('.sidebar .nav-btn, .admin-mob-tab-pill').forEach(b => {
                b.classList.toggle('active', b.getAttribute('data-tab') === tabName);
            });

            const url = new URL(window.location.href);
            url.searchParams.set('tab', tabName);
            window.history.replaceState({}, '', url);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function toggleAdminSlideMenu(open) {
            document.getElementById('adminSlideBackdrop').classList.toggle('active', open);
            document.getElementById('adminSlideDrawer').classList.toggle('active', open);
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
        }

        // Open Section-Wise Products directly from Overview Cards
        function openSectionProducts(catId, catName) {
            switchAdminTab('products');
            const pill = document.querySelector(`[data-sec-pill="${catId}"]`);
            filterAdminProductsBySection(catId, catName, pill);
        }

        function filterAdminProductsBySection(secKey, secName, btnEl) {
            currentFilteredSectionId = String(secKey);
            currentFilteredSectionName = secName || 'Selected Section';

            document.querySelectorAll('[data-sec-pill]').forEach(b => b.classList.remove('active'));
            if (btnEl) {
                btnEl.classList.add('active');
            } else {
                const match = document.querySelector(`[data-sec-pill="${secKey}"]`);
                if (match) match.classList.add('active');
            }

            document.getElementById('currentProductSectionTitle').textContent = `${currentFilteredSectionName} — Product List`;
            const addBtn = document.getElementById('addProductInCurrentSectionBtn');
            if (addBtn) {
                addBtn.textContent = secKey === 'all' ? '➕ Add New Product' : `➕ Add Product to ${currentFilteredSectionName}`;
            }

            filterAdminProductsTable();
        }

        function filterAdminProductsTable() {
            const q = (document.getElementById('adminProductSearch')?.value || '').trim().toLowerCase();
            document.querySelectorAll('.admin-product-row').forEach(row => {
                const catId = row.getAttribute('data-cat-id');
                const isNew = row.getAttribute('data-is-new') === '1';
                const isRts = row.getAttribute('data-is-rts') === '1';
                const isBest = row.getAttribute('data-is-best') === '1';
                const searchStr = row.getAttribute('data-search') || '';

                let matchSection = true;
                if (currentFilteredSectionId === 'new') matchSection = isNew;
                else if (currentFilteredSectionId === 'rts') matchSection = isRts;
                else if (currentFilteredSectionId === 'best') matchSection = isBest;
                else if (currentFilteredSectionId !== 'all') matchSection = (catId === currentFilteredSectionId);

                const matchQuery = !q || searchStr.includes(q);
                row.style.display = (matchSection && matchQuery) ? '' : 'none';
            });
        }

        function openProductModalForCurrentSection() {
            if (!['all', 'new', 'rts', 'best'].includes(currentFilteredSectionId)) {
                openProductModal(null, currentFilteredSectionId, currentFilteredSectionName);
            } else {
                openProductModal(null);
            }
        }

        function openProductModal(prod = null, presetCategoryId = null, presetCategoryName = null) {
            if (prod) {
                document.getElementById('productModalTitle').textContent = '✏ Edit Product: ' + prod.title;
                document.getElementById('pf_id').value = prod.id;
                document.getElementById('pf_title').value = prod.title || '';
                document.getElementById('pf_category_id').value = prod.category_id || '';
                document.getElementById('pf_vendor').value = prod.vendor || 'Aachho';
                document.getElementById('pf_price').value = prod.price || '';
                document.getElementById('pf_compare').value = prod.compare_at_price || '';
                document.getElementById('pf_discount').value = prod.discount_percent || '';
                document.getElementById('pf_badge').value = prod.badge || '';
                document.getElementById('pf_image').value = prod.primary_image || '';
                document.getElementById('pf_sizes').value = Array.isArray(prod.sizes) ? prod.sizes.join(', ') : 'XS, S, M, L, XL, 2XL';
                document.getElementById('pf_rts_sizes').value = Array.isArray(prod.rts_sizes) ? prod.rts_sizes.join(', ') : 'XS, S, M, L, XL';
                document.getElementById('pf_fabric').value = prod.fabric || 'Chanderi';
                document.getElementById('pf_technique').value = prod.technique || 'Embroidered';
                document.getElementById('pf_color').value = prod.color || 'Pink';
                document.getElementById('pf_occasion').value = prod.occasion || 'Festive';
                document.getElementById('pf_stock').value = prod.stock_quantity || 50;
                document.getElementById('pf_sku').value = prod.sku || '';
                document.getElementById('pf_rts').checked = !!prod.is_ready_to_ship;
                document.getElementById('pf_new').checked = !!prod.is_new_arrival;
                document.getElementById('pf_best').checked = !!prod.is_bestseller;
                document.getElementById('pf_active').checked = !!prod.is_active;
            } else {
                document.getElementById('productModalTitle').textContent = presetCategoryName
                    ? `➕ Add New Product to "${presetCategoryName}"`
                    : '➕ Add New Product to Catalog';
                document.getElementById('pf_id').value = '';
                document.getElementById('pf_title').value = '';
                if (presetCategoryId) {
                    document.getElementById('pf_category_id').value = presetCategoryId;
                }
                document.getElementById('pf_price').value = '';
                document.getElementById('pf_compare').value = '';
                document.getElementById('pf_discount').value = '60';
                document.getElementById('pf_badge').value = 'NEW';
                document.getElementById('pf_sku').value = '';
                document.getElementById('pf_rts').checked = true;
                document.getElementById('pf_new').checked = true;
                document.getElementById('pf_best').checked = false;
                document.getElementById('pf_active').checked = true;
            }
            document.getElementById('productModal').classList.add('active');
        }

        function openOrderModal(ord) {
            document.getElementById('orderModalTitle').textContent = '📦 Order ' + ord.order_number + ' — ' + ord.customer_name;
            document.getElementById('orderUpdateForm').action = '/admin/orders/' + ord.id;
            document.getElementById('of_status').value = ord.order_status || 'confirmed';
            document.getElementById('of_pay_status').value = ord.payment_status || 'paid';
            document.getElementById('of_courier').value = ord.courier_name || 'BlueDart Priority Air';
            document.getElementById('of_awb').value = ord.awb_number || '';

            const itemsHtml = (ord.items || []).map(it => `
                <div style="display:flex;align-items:center;justify-content:space-between;padding:6px 0;border-bottom:1px dashed #cbd5e1;">
                    <span><strong>${it.product_title}</strong> (Size: ${it.size} × ${it.quantity})</span>
                    <strong>₹${Number(it.line_total).toLocaleString('en-IN')}</strong>
                </div>
            `).join('');

            document.getElementById('orderModalSummary').innerHTML = `
                <div style="font-size:13.5px;margin-bottom:8px;">
                    <strong>Customer:</strong> ${ord.customer_name} · ${ord.customer_phone} · ${ord.customer_email}<br>
                    <strong>Shipping Address:</strong> ${ord.shipping_address}, ${ord.city}, ${ord.state} – ${ord.pincode}
                </div>
                <div style="margin-top:8px;">${itemsHtml}</div>
                <div style="display:flex;justify-content:space-between;margin-top:10px;font-size:15px;font-weight:700;color:var(--rose);">
                    <span>Total Amount (${(ord.payment_method || 'UPI').toUpperCase()})</span>
                    <span>₹${Number(ord.total_amount).toLocaleString('en-IN')}</span>
                </div>
            `;
            document.getElementById('orderModal').classList.add('active');
        }

        function filterOrdersByStatus(status, btnEl) {
            document.querySelectorAll('#tab-orders .filter-pill').forEach(b => b.classList.remove('active'));
            if (btnEl) btnEl.classList.add('active');

            document.querySelectorAll('.admin-order-row').forEach(row => {
                const st = row.getAttribute('data-status');
                row.style.display = (status === 'all' || st === status) ? '' : 'none';
            });
        }

        let currentAdminCatTypeFilter = 'all';

        function filterAdminCategories(typeFilter = null, btnEl = null) {
            if (typeFilter) {
                currentAdminCatTypeFilter = typeFilter;
                document.querySelectorAll('#adminCatFilterPills .filter-pill').forEach(b => b.classList.remove('active'));
                if (btnEl) btnEl.classList.add('active');
            }
            const q = (document.getElementById('adminCategorySearchInput')?.value || '').trim().toLowerCase();
            document.querySelectorAll('.admin-category-row').forEach(row => {
                const rowType = row.getAttribute('data-cat-type') || 'top';
                const rowText = row.getAttribute('data-cat-search') || '';
                const typeMatch = currentAdminCatTypeFilter === 'all' || rowType === currentAdminCatTypeFilter;
                const searchMatch = !q || rowText.includes(q);
                row.style.display = (typeMatch && searchMatch) ? '' : 'none';
            });
        }

        function previewCategoryFileUpload(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const prev = document.getElementById('cf_image_preview');
                    if (prev) prev.src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function openCategoryModal(cat = null) {
            const defaultImg = 'https://www.aachho.com/cdn/shop/files/1_beadaa65-c2a1-4f83-b7c4-45ceb0ba1c9f.jpg?v=1791445148&width=1080';
            document.getElementById('categoryModalTitle').textContent = cat
                ? ('✏ Edit Category: ' + cat.name)
                : '➕ Create New Category';
            document.getElementById('cf_id').value = cat ? cat.id : '';
            document.getElementById('cf_name').value = cat ? cat.name : '';
            document.getElementById('cf_slug').value = cat ? cat.slug : '';
            document.getElementById('cf_parent').value = cat ? (cat.parent_id || '') : '';
            document.getElementById('cf_group').value = cat ? (cat.menu_group || '') : '';
            document.getElementById('cf_image').value = cat ? (cat.image_url || '') : '';
            const fileInp = document.getElementById('cf_image_file');
            if (fileInp) fileInp.value = '';
            const previewEl = document.getElementById('cf_image_preview');
            if (previewEl) {
                previewEl.src = (cat && cat.image_url) ? cat.image_url : defaultImg;
            }
            document.getElementById('cf_badge').value = cat ? (cat.badge_text || '') : '';
            document.getElementById('cf_sort').value = cat ? (cat.sort_order || 1) : 1;
            const descInp = document.getElementById('cf_desc');
            if (descInp) descInp.value = cat ? (cat.description || '') : '';
            document.getElementById('cf_top').checked = cat ? !!cat.show_in_top_nav : true;
            document.getElementById('cf_slide').checked = cat ? !!cat.show_in_slide_menu : true;
            document.getElementById('cf_active').checked = cat ? !!cat.is_active : true;
            document.getElementById('categoryModal').classList.add('active');
        }

        function openSectionModal(sec = null, presetType = null) {
            document.getElementById('sf_id').value = sec ? sec.id : '';
            document.getElementById('sf_title').value = sec ? sec.title : '';
            document.getElementById('sf_type').value = sec ? sec.section_type : (presetType || 'hero_slide');
            document.getElementById('sf_sort').value = sec ? sec.sort_order : 1;
            document.getElementById('sf_cols').value = sec ? sec.grid_columns : 1;
            document.getElementById('sf_header_img').value = sec ? (sec.header_image_url || '') : '';
            document.getElementById('sf_banner_img').value = sec ? (sec.banner_image_url || '') : '';
            document.getElementById('sf_link').value = sec ? (sec.target_link || '') : '/collections/new-arrivals';
            document.getElementById('sf_col_slug').value = sec ? (sec.collection_slug || '') : '';
            document.getElementById('sf_bg').value = sec ? (sec.bg_color || '#ffffff') : '#ffffff';
            document.getElementById('sf_slide_badge').value = (sec && sec.items_json && sec.items_json.badge) ? sec.items_json.badge : 'NEW ARRIVALS';
            document.getElementById('sf_slide_subtitle').value = (sec && sec.items_json && sec.items_json.subtitle) ? sec.items_json.subtitle : '';
            document.getElementById('sf_slide_cta').value = (sec && sec.items_json && sec.items_json.cta_text) ? sec.items_json.cta_text : 'Explore Collection →';
            document.getElementById('sf_json').value = sec && sec.items_json ? JSON.stringify(sec.items_json) : '';
            document.getElementById('sf_active').checked = sec ? !!sec.is_active : true;
            document.getElementById('sectionModal').classList.add('active');
        }

        function openDeliveryModal(dm = null) {
            document.getElementById('df_id').value = dm ? dm.id : '';
            document.getElementById('df_name').value = dm ? dm.name : '';
            document.getElementById('df_courier').value = dm ? dm.courier_partner : '';
            document.getElementById('df_days').value = dm ? dm.estimated_days : '';
            document.getElementById('df_charge').value = dm ? dm.charge : 0;
            document.getElementById('df_api_key').value = dm ? (dm.api_key || '') : '';
            document.getElementById('df_api_secret').value = dm ? (dm.api_secret || '') : '';
            document.getElementById('df_pincode').value = dm ? (dm.pickup_pincode || '302022') : '302022';
            document.getElementById('df_warehouse').value = dm ? (dm.warehouse_code || 'AACHHO-JPR-01') : 'AACHHO-JPR-01';
            document.getElementById('df_endpoint').value = dm ? (dm.api_endpoint || 'https://apiv2.shiprocket.in/v1/external') : 'https://apiv2.shiprocket.in/v1/external';
            document.getElementById('df_env').value = dm ? (dm.environment || 'live') : 'live';
            document.getElementById('df_zones').value = dm ? dm.zones_covered : 'All India (29,000+ Pincodes)';
            document.getElementById('df_auto_ship').checked = dm ? !!dm.auto_create_shipment : true;
            document.getElementById('df_rts').checked = dm ? !!dm.is_rts_eligible : true;
            document.getElementById('df_cod').checked = dm ? !!dm.is_cod_supported : true;
            document.getElementById('df_active').checked = dm ? !!dm.is_active : true;
            document.getElementById('deliveryModal').classList.add('active');
        }

        function openPaymentModal(pm = null) {
            document.getElementById('pmf_id').value = pm ? pm.id : '';
            document.getElementById('pmf_name').value = pm ? pm.name : '';
            document.getElementById('pmf_provider').value = pm ? pm.provider : 'Razorpay';
            document.getElementById('pmf_api_key').value = pm ? (pm.api_key || '') : '';
            document.getElementById('pmf_api_secret').value = pm ? (pm.api_secret || '') : '';
            document.getElementById('pmf_webhook').value = pm ? (pm.webhook_secret || '') : '';
            document.getElementById('pmf_merchant').value = pm ? (pm.merchant_id || '') : '';
            document.getElementById('pmf_env').value = pm ? (pm.environment || 'test') : 'test';
            document.getElementById('pmf_endpoint').value = pm ? (pm.api_endpoint || 'https://api.razorpay.com/v1') : 'https://api.razorpay.com/v1';
            document.getElementById('pmf_disc').value = pm ? pm.extra_discount_percent : 5;
            document.getElementById('pmf_badge').value = pm ? (pm.badge_text || '') : 'EXTRA 5% OFF';
            document.getElementById('pmf_desc').value = pm ? (pm.description || '') : '';
            document.getElementById('pmf_active').checked = pm ? !!pm.is_active : true;
            document.getElementById('paymentModal').classList.add('active');
        }

        function openCouponModal(cp = null) {
            document.getElementById('cpf_id').value = cp ? cp.id : '';
            document.getElementById('cpf_code').value = cp ? cp.code : '';
            document.getElementById('cpf_title').value = cp ? cp.title : '';
            document.getElementById('cpf_type').value = cp ? cp.discount_type : 'percentage';
            document.getElementById('cpf_val').value = cp ? cp.discount_value : 10;
            document.getElementById('cpf_min').value = cp ? cp.min_order_amount : 0;
            document.getElementById('cpf_max').value = cp ? (cp.max_discount_amount || '') : 3000;
            document.getElementById('cpf_active').checked = cp ? !!cp.is_active : true;
            document.getElementById('couponModal').classList.add('active');
        }
    </script>
</body>
</html>
