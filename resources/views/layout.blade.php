<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Portal')</title>
    <script>
        (() => {
            const storedTheme = localStorage.getItem('dentech-theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const shouldUseDark = storedTheme ? storedTheme === 'dark' : prefersDark;

            if (shouldUseDark) {
                document.documentElement.classList.add('dark-theme');
            }
        })();
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-deep: #123f3c;
            --brand: #1f6f69;
            --brand-soft: #e8f7f2;
            --accent: #c89b3c;
            --ink: #0f2523;
            --paper: #f6faf8;
            --danger-soft: #feecec;
            --danger-ink: #b53737;
            --ok-soft: #e9f7ec;
            --ok-ink: #166534;
        }

        body {
            font-family: 'Manrope', sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 0% 0%, rgba(200, 155, 60, 0.12), transparent 32%),
                radial-gradient(circle at 100% 0%, rgba(31, 111, 105, 0.16), transparent 30%),
                linear-gradient(180deg, #fdfefe 0%, var(--paper) 100%);
            min-height: 100vh;
        }

        html.dark-theme body {
            --ink: #d7ebe8;
            --paper: #0f1718;
            background:
                radial-gradient(circle at 0% 0%, rgba(200, 155, 60, 0.08), transparent 30%),
                radial-gradient(circle at 100% 0%, rgba(31, 111, 105, 0.14), transparent 28%),
                linear-gradient(180deg, #11191a 0%, #0b1112 100%);
        }

        h1, h2, h3, .brand-serif {
            font-family: 'Cormorant Garamond', serif;
            letter-spacing: 0.01em;
        }

        .glass-nav {
            background: linear-gradient(135deg, rgba(18, 63, 60, 0.92), rgba(25, 95, 89, 0.88));
            backdrop-filter: blur(6px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow: 0 10px 26px rgba(12, 48, 45, 0.18);
        }

        .topbar {
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: rgba(255, 255, 255, 0.06);
            border-radius: 0.95rem;
            padding: 0.52rem 0.75rem;
        }

        .brand-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: rgba(255, 255, 255, 0.16);
            color: #e6fff8;
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 999px;
            font-size: 0.66rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 0.22rem 0.58rem;
            font-weight: 700;
        }

        .shell {
            border-radius: 1.2rem;
            border: 1px solid #d9ebe5;
            background: rgba(255, 255, 255, 0.92);
            box-shadow: 0 28px 45px -34px rgba(10, 56, 53, 0.52);
        }

        html.dark-theme .shell {
            border-color: #2b3f40;
            background: rgba(18, 27, 28, 0.94);
            box-shadow: 0 28px 45px -34px rgba(3, 14, 15, 0.85);
        }

        .nav-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.34rem 0.68rem;
            border-radius: 0.58rem;
            transition: all 150ms ease;
            min-height: 2rem;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.13);
            color: #ecfdf5;
        }

        .theme-toggle {
            width: 2.15rem;
            min-height: 2.15rem;
            padding: 0;
        }

        .theme-icon {
            width: 1rem;
            height: 1rem;
        }

        .admin-table-container {
            border: 1px solid #c7f0d0;
            background: #ffffff;
        }

        html.dark-theme .admin-table-container {
            border-color: #33504a;
            background: #152122;
            color: #d5e8e4;
        }

        .admin-table-container table {
            width: 100%;
            border-collapse: collapse;
        }
        .admin-table-container thead th {
            position: sticky;
            top: 0;
            z-index: 20;
            background: #f8fafc;
        }

        html.dark-theme .admin-table-container thead th {
            background: #1a2a2b;
        }
        .admin-table-container tbody.table-scroll-body {
            display: block;
            max-height: 500px;
            overflow-y: auto;
        }
        .admin-table-container table th, .admin-table-container table td {
            padding: 0.85rem 1rem;
        }
        .admin-table-container {
            border-radius: 0.9rem;
        }
        .admin-table-container thead,
        .admin-table-container tbody.table-scroll-body tr {
            display: table;
            width: 100%;
            table-layout: fixed;
        }
        .admin-table-container tbody.table-scroll-body tr {
            margin: 0;
        }

        .appointment-history-scroll {
            max-height: 440px;
            overflow-y: auto;
            padding-right: 8px;
        }
        .appointment-history-compact {
            max-height: 700px;
            min-height: 400px;
            overflow-y: auto;
            padding-right: 6px;
        }
        .admin-table-container tbody.treatments-scroll {
            display: block;
            max-height: 560px;
            overflow-y: auto;
        }
        .admin-table-container tbody.patients-scroll {
            display: block;
            max-height: 560px;
            overflow-y: auto;
        }
        .admin-table-container thead tr,
        .admin-table-container tbody tr {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        .flash-success {
            background: var(--ok-soft);
            border: 1px solid #b8ebc7;
            color: var(--ok-ink);
        }

        .flash-error {
            background: var(--danger-soft);
            border: 1px solid #f7c8c8;
            color: var(--danger-ink);
        }

        .flash-warning {
            background: #fff7e7;
            border: 1px solid #f0d7a8;
            color: #8c6414;
        }

        .admin-hero {
            border: 1px solid #d5ebe3;
            border-radius: 1rem;
            background: linear-gradient(135deg, #ffffff 0%, #ecfaf4 58%, #fff7e8 100%);
            box-shadow: 0 24px 42px -34px rgba(13, 66, 63, 0.55);
        }

        html.dark-theme .admin-hero {
            border-color: #2f4a4b;
            background: linear-gradient(135deg, #1a292a 0%, #153231 58%, #31291d 100%);
            box-shadow: 0 24px 42px -34px rgba(3, 14, 15, 0.9);
        }

        .admin-card {
            border: 1px solid #dceee8;
            border-radius: 0.9rem;
            background: #ffffff;
            box-shadow: 0 14px 24px -24px rgba(13, 69, 65, 0.52);
        }

        html.dark-theme .admin-card {
            border-color: #2f4a4b;
            background: #152122;
            box-shadow: 0 14px 24px -24px rgba(3, 14, 15, 0.9);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            border-radius: 0.65rem;
            padding: 0.56rem 0.9rem;
            font-weight: 700;
            font-size: 0.86rem;
            transition: all 160ms ease;
            white-space: nowrap;
        }

        .btn:active {
            transform: translateY(1px) scale(0.99);
        }

        .btn-primary {
            color: #ffffff;
            background: linear-gradient(135deg, #1f6f69, #145b56);
        }

        .btn-primary:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
        }

        .btn-cta {
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 18px -14px rgba(17, 79, 74, 0.58);
        }

        .btn-cta::after {
            content: '';
            position: absolute;
            inset: 0;
            transform: translateX(-110%);
            background: linear-gradient(115deg, transparent 20%, rgba(255, 255, 255, 0.28) 48%, transparent 76%);
            transition: transform 260ms ease;
        }

        .btn-cta:hover::after {
            transform: translateX(115%);
        }

        .btn-secondary {
            color: #154b47;
            background: #e8f7f2;
            border: 1px solid #cdebe1;
        }

        .btn-secondary:hover {
            background: #dcf3eb;
        }

        html.dark-theme .btn-secondary {
            color: #d3efe8;
            background: #1f3a39;
            border-color: #3a5d5a;
        }

        html.dark-theme .btn-secondary:hover {
            background: #274746;
        }

        .btn-danger {
            color: #ffffff;
            background: linear-gradient(135deg, #e05555, #c53f3f);
        }

        .btn-danger:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
        }

        .input-polished {
            border: 1px solid #cfe4dd;
            border-radius: 0.62rem;
            padding: 0.58rem 0.7rem;
            background: #ffffff;
        }

        .input-polished:focus {
            outline: none;
            border-color: #23908a;
            box-shadow: 0 0 0 3px rgba(35, 144, 138, 0.14);
        }

        html.dark-theme .input-polished {
            border-color: #33504a;
            background: #132223;
            color: #d7ebe8;
        }

        html.dark-theme .input-polished:focus {
            border-color: #3bb9b1;
            box-shadow: 0 0 0 3px rgba(59, 185, 177, 0.2);
        }

        .fade-up {
            animation: fadeUp 0.45s ease both;
        }

        .fade-up-fast {
            animation: fadeUp 0.32s ease both;
        }

        .fade-up-soft {
            animation: fadeUp 0.58s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .stagger-1 { animation-delay: 60ms; }
        .stagger-2 { animation-delay: 120ms; }
        .stagger-3 { animation-delay: 180ms; }
        .stagger-4 { animation-delay: 240ms; }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mobile-cards {
            display: grid;
            gap: 0.75rem;
        }

        .empty-state {
            border: 1px dashed #c9e5dc;
            border-radius: 0.95rem;
            padding: 1rem;
            background: linear-gradient(135deg, #f8fdfb, #eef9f5);
            color: #345c58;
        }

        html.dark-theme .empty-state {
            border-color: #3a5853;
            background: linear-gradient(135deg, #172425, #102021);
            color: #b9d7d1;
        }

        .empty-state svg {
            width: 2.1rem;
            height: 2.1rem;
            color: #1f6f69;
            margin-bottom: 0.5rem;
        }

        .break-anywhere {
            overflow-wrap: anywhere;
        }

        .prompt-overlay {
            position: fixed;
            inset: 0;
            z-index: 120;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: rgba(7, 29, 27, 0.56);
            backdrop-filter: blur(6px);
        }

        html.dark-theme .prompt-overlay {
            background: rgba(2, 8, 9, 0.74);
        }

        .prompt-card {
            width: 100%;
            max-width: 28rem;
            border-radius: 1rem;
            border: 1px solid #d4ebe3;
            background: linear-gradient(145deg, #ffffff, #f4fbf8);
            box-shadow: 0 28px 44px -26px rgba(6, 57, 53, 0.75);
            padding: 1rem;
            animation: fadeUp 0.2s ease both;
        }

        html.dark-theme .prompt-card {
            border-color: #2f4a4b;
            background: linear-gradient(145deg, #192829, #132122);
            color: #d7ebe8;
            box-shadow: 0 28px 44px -26px rgba(0, 0, 0, 0.92);
        }

        html.dark-theme .prompt-card h3 {
            color: #d2efe8;
        }

        html.dark-theme .prompt-card p {
            color: #b7d5ce;
        }

        .prompt-card[data-variant="danger"] {
            border-color: #f3c3c3;
            background: linear-gradient(145deg, #fff8f8, #fff1f1);
        }

        .prompt-card[data-variant="warning"] {
            border-color: #edd8a8;
            background: linear-gradient(145deg, #fffdf5, #fff8e8);
        }

        .prompt-card[data-variant="info"] {
            border-color: #cbe3dc;
            background: linear-gradient(145deg, #f7fdfb, #eef9f5);
        }

        .prompt-chip {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 0.2rem 0.6rem;
            font-size: 0.66rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            background: #e8f7f2;
            color: #155a54;
            border: 1px solid #c9e8de;
        }

        .prompt-chip[data-variant="danger"] {
            background: #feecec;
            color: #9f2f2f;
            border-color: #f2c4c4;
        }

        .prompt-chip[data-variant="warning"] {
            background: #fff7e7;
            color: #8c6414;
            border-color: #f0d7a8;
        }

        .prompt-icon-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 2.1rem;
            width: 2.1rem;
            border-radius: 999px;
            border: 1px solid #cce7df;
            background: #ebf8f3;
            color: #1f6f69;
        }

        .prompt-icon-wrap[data-variant="danger"] {
            border-color: #f2c4c4;
            background: #feecec;
            color: #b53737;
        }

        .prompt-icon-wrap[data-variant="warning"] {
            border-color: #edd4a2;
            background: #fff7e7;
            color: #8c6414;
        }

        .prompt-icon-wrap svg {
            width: 1.05rem;
            height: 1.05rem;
        }

        @media (min-width: 768px) {
            .mobile-cards {
                display: none;
            }
        }

        html.dark-theme .text-slate-900,
        html.dark-theme .text-slate-800,
        html.dark-theme .text-slate-700,
        html.dark-theme .text-slate-600,
        html.dark-theme .text-slate-500 {
            color: #d1e4e0 !important;
        }

        html.dark-theme .bg-white,
        html.dark-theme .bg-slate-50,
        html.dark-theme .bg-slate-100,
        html.dark-theme .bg-emerald-50,
        html.dark-theme .bg-white\/80 {
            background-color: #182526 !important;
        }

        html.dark-theme .bg-amber-50,
        html.dark-theme .bg-amber-50\/70,
        html.dark-theme .via-emerald-50\/60,
        html.dark-theme .from-white {
            background-color: #1d2d2f !important;
            --tw-gradient-from: #1d2d2f var(--tw-gradient-from-position) !important;
            --tw-gradient-to: rgb(29 45 47 / 0) var(--tw-gradient-to-position) !important;
        }

        html.dark-theme .to-amber-50\/70 {
            --tw-gradient-to: rgb(42 54 41 / 0.7) var(--tw-gradient-to-position) !important;
        }

        html.dark-theme .bg-emerald-50\/60 {
            background-color: #1a2e2f !important;
        }

        html.dark-theme .hover\:bg-slate-50:hover {
            background-color: #213233 !important;
        }

        html.dark-theme .bg-slate-200 {
            background-color: #2b3f41 !important;
        }

        html.dark-theme .hover\:bg-slate-300:hover {
            background-color: #365153 !important;
        }

        html.dark-theme .text-emerald-900 {
            color: #76dec6 !important;
        }

        html.dark-theme .text-emerald-800 {
            color: #6ad5bc !important;
        }

        html.dark-theme .text-emerald-700 {
            color: #59c8af !important;
        }

        html.dark-theme select {
            background-color: #1a2a2b !important;
            color: #e1f0ec !important;
            border-color: #3a5956 !important;
        }

        html.dark-theme select option {
            color: #0f2523;
            background-color: #ffffff;
        }

        html.dark-theme input,
        html.dark-theme textarea {
            background-color: #1a2a2b !important;
            color: #e1f0ec !important;
            border-color: #3a5956 !important;
        }

        html.dark-theme input::placeholder,
        html.dark-theme textarea::placeholder {
            color: #9ec2bc !important;
        }

        html.dark-theme .border-slate-200,
        html.dark-theme .border-slate-300,
        html.dark-theme .border-emerald-100,
        html.dark-theme .border-emerald-200 {
            border-color: #355353 !important;
        }

        @media (max-width: 767px) {
            .desktop-table {
                display: none;
            }

            .btn {
                font-size: 0.8rem;
                padding: 0.5rem 0.72rem;
            }

            .topbar {
                padding: 0.48rem 0.56rem;
            }

            .brand-chip {
                font-size: 0.6rem;
                letter-spacing: 0.1em;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .fade-up,
            .fade-up-fast,
            .fade-up-soft {
                animation: none !important;
            }

            .btn,
            .btn-primary:hover,
            .btn-danger:hover,
            .btn-cta::after {
                transition: none !important;
                transform: none !important;
            }
        }
    </style>
</head>
<body class="text-base min-h-screen flex flex-col">
    <nav class="glass-nav p-4 text-white">
        <div class="container mx-auto">
            <div class="topbar flex flex-wrap justify-between items-center gap-3">
                <div class="flex items-center gap-3">
                    <a href="/home" class="brand-serif font-bold text-3xl tracking-wide leading-none">Dentech</a>
                    <span class="brand-chip">Dental Booking</span>
                </div>

                <div class="text-sm font-medium flex flex-wrap items-center gap-x-2 gap-y-2">
                    <button id="themeToggle" type="button" class="nav-link theme-toggle border border-white/30 bg-white/10" aria-live="polite" title="Switch to dark mode" aria-label="Switch to dark mode">
                        <svg id="themeIconMoon" class="theme-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1 1 11.21 3a7 7 0 0 0 9.79 9.79z"></path>
                        </svg>
                        <svg id="themeIconSun" class="theme-icon hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="5"></circle>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72 1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42m12.72-12.72 1.42-1.42"></path>
                        </svg>
                    </button>

                    @php $role = session('role'); @endphp
                    @if($role === 'admin')
                        <a href="/admin/dashboard" class="nav-link">Dashboard</a>
                        <a href="/admin/reviews" class="nav-link">Reviews</a>
                        <a href="/admin/treatments" class="nav-link">Treatments</a>
                        <a href="/admin/patients" class="nav-link">Patients</a>
                        <a href="/auth/logout" onclick="event.preventDefault(); document.getElementById('logout-form').requestSubmit();" class="nav-link">Logout</a>
                    @elseif($role === 'patient')
                        <a href="/home" class="nav-link">Home</a>
                        <a href="/home#about" class="nav-link">About</a>
                        <a href="/home#contact" class="nav-link">Contact</a>
                        <a href="/members" class="nav-link">Members</a>
                        <a href="/patient/dashboard" class="nav-link">My Dashboard</a>
                        <a href="/patient/profile" class="nav-link">My Profile</a>
                        <a href="/auth/logout" onclick="event.preventDefault(); document.getElementById('logout-form').requestSubmit();" class="nav-link">Logout</a>
                    @else
                        <a href="/home" class="nav-link">Home</a>
                        <a href="/home#about" class="nav-link">About</a>
                        <a href="/home#contact" class="nav-link">Contact</a>
                        <a href="/members" class="nav-link">Members</a>
                        <a href="/treatments" class="nav-link">Book as Guest</a>
                        <a href="/appointments/track" class="nav-link">Track</a>
                        <a href="/auth/login" class="nav-link">Login</a>
                        <a href="/auth/register" class="nav-link">Register</a>
                    @endif
                </div>
            </div>
            <form id="logout-form" action="/auth/logout" method="POST" class="hidden" data-confirm="Log out of your account now?" data-confirm-title="Logout" data-confirm-ok="Logout">
                @csrf
            </form>
        </div>
    </nav>

    <main class="container mx-auto mt-5 mb-6 p-4 md:p-6 shell flex-1">
        @yield('content')
    </main>

    <footer class="container mx-auto mt-auto mb-6 px-4 md:px-6">
        <div class="border border-emerald-100 rounded-xl bg-white/80 backdrop-blur-sm px-4 py-4 grid gap-3 text-sm text-slate-600 md:grid-cols-[1.6fr_1fr_auto_1fr] md:items-center">
            <div class="max-w-md">
                <p class="break-anywhere font-semibold text-slate-700">Dentech Clinic Booking System</p>
                <p class="text-xs text-slate-500 mt-0.5">Serving Davao City with patient-first dental care, clear booking updates, and flexible payment options.</p>
            </div>
            <p class="text-center">Open Hours: 8:00 AM - 8:00 PM</p>
            <div class="flex items-center justify-center gap-2">
                <a href="https://www.facebook.com" target="_blank" rel="noopener noreferrer" class="p-1.5 rounded-md border border-emerald-100 hover:bg-emerald-50" aria-label="Facebook">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 21v-7h2.3l.4-3h-2.7V9.1c0-.9.3-1.6 1.6-1.6h1.2V4.8c-.2 0-1-.1-2-.1-2 0-3.3 1.2-3.3 3.5V11H8.8v3H11v7h2.5z"/></svg>
                </a>
                <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer" class="p-1.5 rounded-md border border-emerald-100 hover:bg-emerald-50" aria-label="Instagram">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zm9.5 2A1.5 1.5 0 1 0 18 5.5 1.5 1.5 0 0 0 16.5 4zM12 7a5 5 0 1 0 5 5 5 5 0 0 0-5-5zm0 2a3 3 0 1 1-3 3 3 3 0 0 1 3-3z"/></svg>
                </a>
                <a href="https://www.x.com" target="_blank" rel="noopener noreferrer" class="p-1.5 rounded-md border border-emerald-100 hover:bg-emerald-50" aria-label="X">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.9 2H22l-6.8 7.8L23 22h-6.2l-4.8-6.3L6.6 22H3.5l7.2-8.2L1 2h6.3l4.3 5.8L18.9 2zm-1.1 18h1.7L6.4 3.9H4.6L17.8 20z"/></svg>
                </a>
                <a href="https://www.tiktok.com" target="_blank" rel="noopener noreferrer" class="p-1.5 rounded-md border border-emerald-100 hover:bg-emerald-50" aria-label="TikTok">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.5 2h2.7c.2 1.8 1.2 3.5 2.8 4.4v2.8c-1.6-.1-3.2-.7-4.5-1.6v7.3c0 3.9-3.1 7-7 7s-7-3.1-7-7 3.1-7 7-7c.3 0 .6 0 .9.1v2.8c-.3-.1-.6-.1-.9-.1-2.3 0-4.2 1.9-4.2 4.2S8.2 19 10.5 19s4.2-1.9 4.2-4.2V2z"/></svg>
                </a>
            </div>
            <p class="text-center">&copy; {{ date('Y') }} Dentech. All rights reserved.</p>
        </div>
    </footer>

    <div id="appPrompt" class="prompt-overlay hidden" aria-hidden="true">
        <div id="appPromptCard" class="prompt-card" data-variant="confirm">
            <div class="flex items-center justify-between gap-2">
                <span id="appPromptChip" class="prompt-chip" data-variant="confirm">Please Confirm</span>
                <span id="appPromptIcon" class="prompt-icon-wrap" data-variant="confirm" aria-hidden="true"></span>
            </div>
            <h3 id="appPromptTitle" class="text-2xl font-bold text-emerald-900 mt-3">Confirm Action</h3>
            <p id="appPromptMessage" class="text-slate-600 mt-2">Are you sure you want to continue?</p>
            <div class="mt-5 flex flex-wrap justify-end gap-2">
                <button id="appPromptCancel" type="button" class="btn btn-secondary">Cancel</button>
                <button id="appPromptOk" type="button" class="btn btn-primary btn-cta">Confirm</button>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const themeToggle = document.getElementById('themeToggle');
            const themeIconMoon = document.getElementById('themeIconMoon');
            const themeIconSun = document.getElementById('themeIconSun');
            const root = document.documentElement;

            function applyTheme(theme) {
                const isDark = theme === 'dark';
                root.classList.toggle('dark-theme', isDark);

                if (themeIconMoon && themeIconSun) {
                    themeIconMoon.classList.toggle('hidden', isDark);
                    themeIconSun.classList.toggle('hidden', !isDark);
                }

                if (themeToggle) {
                    const toggleText = isDark ? 'Switch to light mode' : 'Switch to dark mode';
                    themeToggle.setAttribute('title', toggleText);
                    themeToggle.setAttribute('aria-label', toggleText);
                }
            }

            const storedTheme = localStorage.getItem('dentech-theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const initialTheme = storedTheme || (prefersDark ? 'dark' : 'light');
            applyTheme(initialTheme);

            themeToggle?.addEventListener('click', () => {
                const nextTheme = root.classList.contains('dark-theme') ? 'light' : 'dark';
                localStorage.setItem('dentech-theme', nextTheme);
                applyTheme(nextTheme);
            });
        })();

        (() => {
            const modal = document.getElementById('appPrompt');
            const card = document.getElementById('appPromptCard');
            const chip = document.getElementById('appPromptChip');
            const iconNode = document.getElementById('appPromptIcon');
            const titleNode = document.getElementById('appPromptTitle');
            const messageNode = document.getElementById('appPromptMessage');
            const okBtn = document.getElementById('appPromptOk');
            const cancelBtn = document.getElementById('appPromptCancel');

            if (!modal || !okBtn || !cancelBtn) {
                return;
            }

            const promptIcons = {
                confirm: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>',
                danger: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 6L6 18M6 6l12 12"/></svg>',
                warning: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>',
                info: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8h.01M11 12h1v4h1m9-4a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>',
            };

            let resolver = null;

            function inferVariant(title, message, kind, variant) {
                if (variant) return variant;
                const text = `${title} ${message}`.toLowerCase();

                if (text.includes('delete') || text.includes('permanently')) {
                    return 'danger';
                }
                if (text.includes('cancel') || text.includes('past') || text.includes('invalid') || text.includes('not allowed')) {
                    return 'warning';
                }
                if (kind === 'alert') {
                    return 'info';
                }

                return 'confirm';
            }

            function close(result) {
                modal.classList.add('hidden');
                modal.setAttribute('aria-hidden', 'true');
                if (resolver) {
                    resolver(result);
                    resolver = null;
                }
            }

            function openPrompt({
                title = 'Confirm Action',
                message = 'Are you sure you want to continue?',
                kind = 'confirm',
                confirmText = 'Confirm',
                cancelText = 'Cancel',
                variant,
            }) {
                const promptVariant = inferVariant(title, message, kind, variant);
                titleNode.textContent = title;
                messageNode.textContent = message;
                chip.textContent = kind === 'alert' ? 'Notice' : 'Please Confirm';
                chip.dataset.variant = promptVariant;
                card.dataset.variant = promptVariant;
                iconNode.dataset.variant = promptVariant;
                iconNode.innerHTML = promptIcons[promptVariant] || promptIcons.confirm;
                okBtn.textContent = confirmText;
                cancelBtn.textContent = cancelText;
                cancelBtn.style.display = kind === 'alert' ? 'none' : 'inline-flex';
                okBtn.classList.remove('btn-primary', 'btn-danger');
                okBtn.classList.add(promptVariant === 'danger' ? 'btn-danger' : 'btn-primary');
                modal.classList.remove('hidden');
                modal.setAttribute('aria-hidden', 'false');

                return new Promise((resolve) => {
                    resolver = resolve;
                });
            }

            okBtn.addEventListener('click', () => close(true));
            cancelBtn.addEventListener('click', () => close(false));
            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    close(false);
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                    close(false);
                }
            });

            window.AppPrompt = {
                confirm(message, options = {}) {
                    return openPrompt({
                        kind: 'confirm',
                        message,
                        ...options,
                    });
                },
                alert(message, options = {}) {
                    return openPrompt({
                        kind: 'alert',
                        message,
                        confirmText: options.confirmText || 'OK',
                        ...options,
                    });
                },
            };

            document.addEventListener('submit', (event) => {
                const form = event.target;
                if (!(form instanceof HTMLFormElement)) return;

                const message = form.dataset.confirm;
                if (!message) return;

                if (form.dataset.confirmApproved === '1') {
                    form.dataset.confirmApproved = '0';
                    return;
                }

                event.preventDefault();

                window.AppPrompt.confirm(message, {
                    title: form.dataset.confirmTitle || 'Confirm Action',
                    confirmText: form.dataset.confirmOk || 'Confirm',
                    cancelText: form.dataset.confirmCancel || 'Cancel',
                }).then((approved) => {
                    if (!approved) return;
                    form.dataset.confirmApproved = '1';
                    form.submit();
                });
            }, true);
        })();
    </script>
</body>
</html>