<?php
$currentUrl = $_GET['url'] ?? '';
$currentUrl = trim($currentUrl, '/');

$currentController = ucfirst(explode('/', $currentUrl)[0] ?? '');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand: #dc3545;
            --brand-soft: #fef2f2;
            --text: #555;
            --text-dark: #1e1e1e;
            --border: #eee;
            --sidebar-bg: #ffffff;
            --sidebar-w: 260px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            background: #fafafa;
            color: var(--text-dark);
            margin: 0;
        }

        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            transition: transform 0.3s ease;
            z-index: 1040;
            flex-shrink: 0;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #e5e5e5;
            border-radius: 10px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #d0d0d0;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 22px 20px;
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 700;
            font-size: 1.15rem;
            letter-spacing: -0.5px;
            border-bottom: 1px solid var(--border);
        }

        .sidebar-brand .dot {
            color: var(--brand);
        }

        .sidebar-section {
            padding: 18px 20px 8px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #aaa;
        }

        .sidebar-nav {
            list-style: none;
            padding: 0 12px;
            margin: 0;
            flex: 1;
        }

        .sidebar-nav .nav-item {
            margin-bottom: 2px;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            color: var(--text);
            font-size: 14px;
            font-weight: 500;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.2s ease;
            position: relative;
        }

        .sidebar-nav .nav-link i,
        .sidebar-nav .nav-link svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            color: #888;
            transition: color 0.2s ease;
        }

        .sidebar-nav .nav-link:hover {
            color: var(--brand);
            background: var(--brand-soft);
        }

        .sidebar-nav .nav-link:hover i,
        .sidebar-nav .nav-link:hover svg {
            color: var(--brand);
        }

        .sidebar-nav .nav-link.active {
            color: var(--brand);
            background: var(--brand-soft);
            font-weight: 600;
        }

        .sidebar-nav .nav-link.active i,
        .sidebar-nav .nav-link.active svg {
            color: var(--brand);
        }

        .sidebar-nav .nav-link.active::before {
            content: "";
            position: absolute;
            left: -12px;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 22px;
            background: var(--brand);
            border-radius: 0 4px 4px 0;
        }

        .sidebar-nav .nav-link.disabled {
            color: #bbb !important;
            background: transparent;
            pointer-events: none;
        }

        .sidebar-nav .nav-link.disabled i,
        .sidebar-nav .nav-link.disabled svg {
            color: #ccc;
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--border);
            font-size: 12px;
            color: #aaa;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.35);
            z-index: 1035;
        }

        .sidebar-backdrop.show {
            display: block;
        }

        .mobile-toggle {
            display: none;
            position: fixed;
            top: 14px;
            left: 14px;
            z-index: 1050;
            background: #fff;
            border: 1px solid var(--border);
            padding: 8px 10px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            cursor: pointer;
        }

        .mobile-toggle:hover {
            background: var(--brand-soft);
            border-color: var(--brand);
        }

        @media (max-width: 991.98px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                transform: translateX(-100%);
                box-shadow: 4px 0 24px rgba(0, 0, 0, 0.08);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .mobile-toggle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle sidebar">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1e1e1e" stroke-width="2"
            stroke-linecap="round">
            <line x1="3" y1="6" x2="21" y2="6" />
            <line x1="3" y1="12" x2="21" y2="12" />
            <line x1="3" y1="18" x2="21" y2="18" />
        </svg>
    </button>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="app-wrapper">

        <aside class="sidebar" id="sidebar">

            <a class="sidebar-brand" href="<?= url('sliders') ?>">
                <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="13" cy="13" r="11" fill="#DC3545" fill-opacity="0.12" stroke="#DC3545"
                        stroke-width="1.8" />
                    <path d="M8 13L11.5 16.5L18 9.5" stroke="#DC3545" stroke-width="2.2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>

                Acme<span class="dot">·</span>Studio
            </a>

            <div class="sidebar-section">Main Menu</div>

            <ul class="sidebar-nav">

                <!-- Sliders -->
                <li class="nav-item">
                    <a class="nav-link <?= $currentController === 'Sliders' ? 'active' : '' ?>"
                        href="<?= url('sliders') ?>">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            <polyline points="9 22 9 12 15 12 15 22" />
                        </svg>

                        Sliders
                    </a>
                </li>

                <!-- Menu -->
                <li class="nav-item">
                    <a class="nav-link <?= $currentController === 'MenuCart' ? 'active' : '' ?>"
                        href="<?= url('MenuCart') ?>">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>

                        Menu
                    </a>
                </li>

                <!-- Testimonials -->
                <li class="nav-item">
                    <a class="nav-link <?= $currentController === 'Testimonials' ? 'active' : '' ?>"
                        href="<?= url('Testimonials') ?>">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>

                        Testimonials
                    </a>
                </li>

                <!-- Users -->
                <li class="nav-item">
                    <a class="nav-link <?= $currentController === 'Users' ? 'active' : '' ?>"
                        href="<?= url('Users') ?>">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="10" cy="7" r="4" />
                            <path d="M20 8v6M23 11h-6" />
                        </svg>

                        Users
                    </a>
                </li>

                <!-- Settings -->
                <li class="nav-item">
                    <a class="nav-link" href="<?php url('Bookings') ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3" />
                            <path
                                d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0l.06.06a2 2 0 0 1-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                        </svg>

                        bookings
                    </a>
                </li>

                <!-- Soon -->
                <li class="nav-item">
                    <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>

                        Soon
                    </a>
                </li>

            </ul>

            <div class="sidebar-footer">
                v1.0 · © 2025
            </div>

        </aside>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const sidebar = document.getElementById('sidebar');
        const toggle = document.getElementById('mobileToggle');
        const backdrop = document.getElementById('sidebarBackdrop');

        function closeSidebar() {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
        }

        if (toggle) {
            toggle.addEventListener('click', () => {
                sidebar.classList.toggle('show');
                backdrop.classList.toggle('show');
            });
        }

        if (backdrop) {
            backdrop.addEventListener('click', closeSidebar);
        }

        // إغلاق القائمة بعد الانتقال إلى صفحة أخرى على الهاتف
        document.querySelectorAll('.sidebar-nav .nav-link:not(.disabled)').forEach(link => {
            link.addEventListener('click', closeSidebar);
        });
    </script>

</body>

</html>