<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Admin')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
        :root {
            --bg: #0b1220;
            --panel: #0f172a;
            --card: #111b31;
            --text: #e5e7eb;
            --muted: #94a3b8;
            --border: rgba(255, 255, 255, .08);
            --primary: #4f46e5;
            --danger: #ef4444;
            --success: #22c55e;
        }

        /* Dark/Light ready structure: toggling class on <body> */
        body.light {
            --bg: #f8fafc;
            --panel: #ffffff;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #475569;
            --border: rgba(15, 23, 42, .12);
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: var(--panel);
            border-right: 1px solid var(--border);
            padding: 16px;
        }

        .brand {
            font-weight: 900;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 10px 18px;
        }

        .brand i {
            color: var(--primary);
        }

        .nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .nav a {
            color: var(--text);
            text-decoration: none;
            padding: 10px 12px;
            border-radius: 12px;
            border: 1px solid transparent;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav a:hover {
            background: rgba(255, 255, 255, .03);
            border-color: var(--border);
        }

        .nav a.active {
            background: rgba(79, 70, 229, .15);
            border-color: rgba(79, 70, 229, .35);
        }

        /* Main */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            padding: 14px 18px;
            border-bottom: 1px solid var(--border);
            background: var(--panel);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .crumbs {
            color: var(--muted);
            font-size: 13px;
        }

        .topbar .actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn {
            border: 1px solid var(--border);
            background: rgba(255, 255, 255, .03);
            color: var(--text);
            border-radius: 12px;
            padding: 10px 12px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn.primary {
            background: var(--primary);
            border-color: rgba(79, 70, 229, .5);
            color: #fff;
        }

        .btn.danger {
            background: rgba(239, 68, 68, .12);
            border-color: rgba(239, 68, 68, .35);
            color: #fecaca;
        }

        .content {
            padding: 20px;
        }

        /* Cards + stats */
        .grid {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 14px;
        }

        .col-4 {
            grid-column: span 4;
        }

        .col-6 {
            grid-column: span 6;
        }

        .col-8 {
            grid-column: span 8;
        }

        .col-12 {
            grid-column: span 12;
        }

        @media (max-width: 1050px) {
            .sidebar {
                width: 220px;
            }
            .col-4 {
                grid-column: span 6;
            }
        }

        @media (max-width: 860px) {
            .app {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid var(--border);
            }

            .col-4 {
                grid-column: span 12;
            }
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 16px;
        }

        .k {
            color: var(--muted);
            font-size: 12px;
        }

        .v {
            font-size: 26px;
            font-weight: 900;
            margin-top: 8px;
        }

        .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }

        /* Table */
        .table-wrap {
            overflow: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 820px;
        }

        th,
        td {
            padding: 12px 10px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            text-align: left;
        }

        th {
            color: var(--muted);
            font-weight: 700;
            background: rgba(255, 255, 255, .02);
        }

        .badge {
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            border: 1px solid var(--border);
            display: inline-block;
        }

        .badge.pending {
            background: rgba(245, 158, 11, .14);
            border-color: rgba(245, 158, 11, .35);
            color: #fbbf24;
        }

        .badge.completed {
            background: rgba(34, 197, 94, .14);
            border-color: rgba(34, 197, 94, .35);
            color: #86efac;
        }

        .badge.cancelled {
            background: rgba(239, 68, 68, .14);
            border-color: rgba(239, 68, 68, .35);
            color: #fecaca;
        }

        .badge.processing {
            background: rgba(59, 130, 246, .14);
            border-color: rgba(59, 130, 246, .35);
            color: #93c5fd;
        }

        .badge.shipping {
            background: rgba(167, 139, 250, .14);
            border-color: rgba(167, 139, 250, .35);
            color: #ddd6fe;
        }

        /* Forms */
        label {
            display: block;
            margin: 8px 0 6px;
            color: var(--muted);
            font-size: 13px;
        }

        input,
        textarea,
        select {
            width: 100%;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: rgba(255, 255, 255, .02);
            color: var(--text);
            padding: 12px;
            box-sizing: border-box;
            outline: none;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .row {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 14px;
        }

        .row .col-6 {
            grid-column: span 6;
        }

        .row .col-12 {
            grid-column: span 12;
        }

        .help {
            margin-top: 8px;
            color: var(--muted);
            font-size: 12px;
        }

        .error {
            margin-top: 8px;
            color: #fecaca;
            font-size: 12px;
        }

        /* Pagination */
        .pagination {
            margin-top: 14px;
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 8px 12px;
            border-radius: 12px;
            border: 1px solid var(--border);
            text-decoration: none;
            color: var(--text);
            background: rgba(255, 255, 255, .02);
        }

        .pagination .active {
            background: rgba(79, 70, 229, .15);
            border-color: rgba(79, 70, 229, .35);
        }

        /* Toast */
        .toast {
            position: fixed;
            right: 18px;
            top: 18px;
            background: rgba(17, 27, 49, .95);
            border: 1px solid var(--border);
            padding: 12px 14px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .35);
            display: none;
            z-index: 999;
            max-width: 420px;
        }

        .toast.show {
            display: block;
            animation: popIn .25s ease-out;
        }

        @keyframes popIn {
            from {
                transform: translateY(-6px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .toast .title {
            font-weight: 800;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .toast .title i {
            color: var(--success);
        }

        .toast .msg {
            margin-top: 6px;
            color: var(--muted);
            font-size: 13px;
        }

        /* Modal (basic) */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .55);
            display: none;
            z-index: 998;
        }

        .modal-backdrop.show {
            display: block;
        }

        .modal {
            position: fixed;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: min(560px, calc(100vw - 28px));
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 16px;
            display: none;
            z-index: 999;
        }

        .modal.show {
            display: block;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 14px;
        }
    </style>

    @yield('styles')
</head>

<body class="dark">
    @php
        $adminName = session('admin_name');
    @endphp

    {{-- Toast from session flash --}}
    @if (session('success'))
        <div id="toast" class="toast show">
            <div class="title"><i class="fa-solid fa-circle-check"></i><span>Success</span></div>
            <div class="msg">{{ session('success') }}</div>
        </div>
    @elseif (session('error'))
        <div id="toast" class="toast show">
            <div class="title"><i class="fa-solid fa-circle-xmark" style="color: var(--danger)"></i><span>Error</span></div>
            <div class="msg">{{ session('error') }}</div>
        </div>
    @endif

    <div class="app">
        <aside class="sidebar">
            <div class="brand">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Admin</span>
            </div>

            <nav class="nav">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>Categories</span>
                </a>
                <a href="/admin/products" class="{{ request()->is('admin/products*') ? 'active' : '' }}">
                    <i class="fa-solid fa-box"></i>
                    <span>Products</span>
                </a>
                <a href="/admin/orders" class="{{ request()->is('admin/orders*') ? 'active' : '' }}">
                    <i class="fa-solid fa-receipt"></i>
                    <span>Orders</span>
                </a>
                <a href="/admin/users" class="{{ request()->is('admin/users*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i>
                    <span>Users</span>
                </a>
            </nav>

            <div style="margin-top: 18px; padding: 10px; border-top: 1px solid var(--border); color: var(--muted); font-size: 12px;">
                <div><i class="fa-regular fa-user" style="margin-right: 8px;"></i>{{ $adminName }}</div>
                <div style="margin-top: 8px;">
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="btn" type="submit" style="width: 100%; justify-content:center;"> <i class="fa-solid fa-right-from-bracket"></i> Logout</button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="main">
            <header class="topbar">
                <div>
                    <div class="crumbs">
                        @yield('breadcrumbs', 'Admin')
                    </div>
                </div>

                <div class="actions">
                    <a class="btn" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-rotate-right"></i> Refresh</a>
                    <button class="btn" type="button" onclick="toggleTheme()"><i class="fa-solid fa-moon"></i> Theme</button>
                </div>
            </header>


            <section class="content">
                @yield('content')
            </section>
        </main>
    </div>

    <script>
        function toggleTheme() {
            const body = document.body;
            body.classList.toggle('light');
        }

        // Auto-hide toast
        (function () {
            const toast = document.getElementById('toast');
            if (!toast) return;
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3500);
        })();
    </script>

    @yield('scripts')
</body>

</html>

