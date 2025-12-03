<!DOCTYPE html>
<html lang="en">
<head>
    @php
        use Illuminate\Support\Str;
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JobBridge')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: dark;
            --bridge-purple: #8257e5;
            --bridge-blue: #3a86ff;
            --bridge-orange: #ff8f24;
            --bridge-slate: #0f172a;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Space Grotesk", system-ui, sans-serif;
            background: radial-gradient(circle at top, rgba(58, 134, 255, 0.35), transparent 45%),
                radial-gradient(circle at 20% 20%, rgba(130, 87, 229, 0.35), transparent 35%),
                #050814;
            min-height: 100vh;
            color: #f8fafc;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        header {
            position: sticky;
            top: 0;
            z-index: 20;
            backdrop-filter: blur(16px);
            background: rgba(5, 8, 20, 0.8);
            border-bottom: 1px solid rgba(248, 250, 252, 0.1);
        }

        .nav-shell {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.2rem 5vw;
        }

        .nav-links {
            display: flex;
            gap: 1.4rem;
            font-size: 0.95rem;
            color: #c4d0f2;
            align-items: center;
        }

        .nav-links a:hover {
            color: #ffffff;
        }

        /* Navbar dropdown trigger should look like other nav links */
        .nav-links .bridge-dropdown-trigger {
            background: transparent;
            border: none;
            padding: 0;
            border-radius: 0;
            box-shadow: none;
            color: inherit;
        }

        .nav-links .bridge-dropdown-trigger:hover {
            color: #ffffff;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-weight: 600;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
        }

        .brand-icon img {
            height: 36px;
            width: auto;
            object-fit: contain;
            display: block;
        }

        main {
            padding: 2.5rem 5vw 4rem;
        }

        .section {
            margin-bottom: 4rem;
        }

        .section h2 {
            margin-bottom: 1rem;
            font-size: 2rem;
        }

        .grid {
            display: grid;
            gap: 1.5rem;
        }

        .grid-3 {
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        }

        .glass {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(148, 163, 184, 0.15);
            border-radius: 18px;
            padding: 1.75rem;
            position: relative;
            overflow: visible;
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
            font-size: 0.85rem;
            background: rgba(255, 255, 255, 0.08);
            color: #e2e8f0;
        }

        .primary-btn {
            background: linear-gradient(135deg, var(--bridge-orange), var(--bridge-purple));
            border: none;
            color: white;
            padding: 0.85rem 1.5rem;
            border-radius: 999px;
            font-size: 0.95rem;
            cursor: pointer;
            font-weight: 600;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .primary-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 15px 35px rgba(130, 87, 229, 0.3);
        }

        .muted {
            color: #94a3b8;
            font-size: 0.95rem;
        }

        footer {
            padding: 2rem 5vw;
            text-align: center;
            color: #94a3b8;
            border-top: 1px solid rgba(148, 163, 184, 0.2);
            background: rgba(5, 8, 20, 0.75);
        }

        .status-toast {
            position: fixed;
            right: 2rem;
            bottom: 2rem;
            background: rgba(15, 118, 110, 0.9);
            padding: 1rem 1.25rem;
            border-radius: 16px;
            backdrop-filter: blur(12px);
            font-weight: 500;
            box-shadow: 0 15px 35px rgba(13, 148, 136, 0.35);
            animation: fadeIn 0.35s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Dropdown system */
        .bridge-dropdown {
            position: relative;
            display: inline-flex;
            align-items: center;
            overflow: visible;
        }

        .bridge-dropdown-trigger {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            cursor: pointer;
            border: 1px solid rgba(148, 163, 184, 0.35);
            background: rgba(15, 23, 42, 0.9);
            color: #e2e8f0;
            padding: 0.55rem 0.75rem;
            border-radius: 12px;
            font: inherit;
        }

        .bridge-dropdown-trigger:focus-visible {
            outline: 2px solid rgba(130, 87, 229, 0.5);
            outline-offset: 2px;
        }

        .bridge-dropdown-menu {
            position: absolute;
            inset-inline-start: 0;
            inset-block-start: calc(100% + 0.4rem);
            min-width: 200px;
            background: rgba(15, 23, 42, 0.95);
            border: 1px solid rgba(148, 163, 184, 0.25);
            border-radius: 14px;
            padding: 0.75rem;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
            z-index: 80;
            display: grid;
            gap: 0.35rem;
            opacity: 0;
            visibility: hidden;
            transform: translateY(6px);
            pointer-events: none;
            transition: opacity 150ms ease, transform 150ms ease, visibility 150ms ease;
        }

        .bridge-dropdown.open > .bridge-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
        }

        .bridge-dropdown-menu a,
        .bridge-dropdown-menu button {
            display: inline-flex;
            width: 100%;
            align-items: center;
            justify-content: flex-start;
            gap: 0.4rem;
            padding: 0.55rem 0.65rem;
            border-radius: 10px;
            border: none;
            background: transparent;
            color: #e2e8f0;
            cursor: pointer;
            font: inherit;
            text-align: left;
        }

        .bridge-dropdown-menu a:hover,
        .bridge-dropdown-menu button:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            font-weight: 600;
        }

        /* Native select styling */
        .bridge-select-wrapper {
            position: relative;
            display: inline-block;
            min-width: 180px;
        }

        .bridge-select {
            width: 100%;
            padding: 0.55rem 2.25rem 0.55rem 0.85rem;
            border-radius: 0.75rem;
            border: 1px solid rgba(148, 163, 184, 0.35);
            background: #0b1220;
            color: #e2e8f0;
            font: inherit;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            line-height: 1.3;
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.25);
        }

        .bridge-select:focus {
            outline: 2px solid rgba(130, 87, 229, 0.5);
            outline-offset: 2px;
        }

        .bridge-select-wrapper::after {
            content: "";
            pointer-events: none;
            position: absolute;
            inset-inline-end: 0.85rem;
            inset-block-start: 50%;
            width: 0.65rem;
            height: 0.65rem;
            transform: translateY(-50%);
            mask: url("data:image/svg+xml,%3Csvg width='12' height='8' viewBox='0 0 12 8' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.41.59 6 5.17 10.59.59 12 2l-6 6-6-6L1.41.59Z' fill='%23ffffff'/%3E%3C/svg%3E") center/contain no-repeat;
            background: #cbd5f5;
        }

        /* Sidebar menus */
        .sidebar-menu {
            background: rgba(20, 24, 38, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.08);
            padding: 20px 24px;
            border-radius: 16px;
            width: 100%;
            max-width: 260px;
            backdrop-filter: blur(8px);
        }

        .menu-title {
            color: #ffffff;
            font-size: 1.05rem;
            font-weight: 600;
            margin-bottom: 18px;
            opacity: 0.9;
        }

        .menu-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: 10px;
        }

        .menu-list li {
            margin: 0;
        }

        .menu-link {
            display: block;
            padding: 10px 14px;
            color: #d1d5db;
            text-decoration: none;
            font-size: 0.9rem;
            border-radius: 12px;
            transition: all 0.2s ease-in-out;
            border: 1px solid transparent;
        }

        .menu-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            transform: translateX(4px);
        }

        .menu-link.active {
            background: linear-gradient(135deg, var(--bridge-orange), var(--bridge-blue));
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.16);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
        }

        @media (max-width: 768px) {
            .nav-shell {
                flex-direction: column;
                gap: 1rem;
            }

            main {
                padding: 2.5rem 1.25rem 4rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <header>
        <div class="nav-shell">
            <a href="{{ url('/') }}" class="brand" style="display:flex;align-items:center;gap:0.75rem;line-height:1;">
                <span class="brand-icon">
                    <img src="{{ asset('images/jobbridge-logo.png') }}" alt="JobBridge logo" class="brand-logo" style="height:42px;width:auto;object-fit:contain;display:block;">
                </span>
                <span style="font-size:1.05rem;font-weight:600;letter-spacing:-0.01em;color:#f8fafc;">JobBridge</span>
            </a>
            <nav class="nav-links">
                <a href="{{ route('features') }}">Features</a>
                <a href="{{ route('jobs.live') }}">Live Jobs</a>
                <a href="{{ route('skills.graph') }}">Skill Graph</a>
                <a href="{{ route('talents') }}">Talent Directory</a>
                <div class="bridge-dropdown">
                    <a href="{{ route('support.qa') }}" class="bridge-dropdown-trigger" tabindex="0">Support</a>
                    <div class="bridge-dropdown-menu">
                        <a href="{{ route('support.qa') }}">Q&A</a>
                        <a href="{{ route('support.help') }}">Help Center</a>
                    </div>
                </div>
            </nav>
            <div class="nav-links">
                @auth
                    @php
                        $user = auth()->user();
                        $workspaceRoute = null;
                        $workspaceLabel = null;

                        if ($user->hasRole('admin')) {
                            $workspaceRoute = route('admin.dashboard');
                            $workspaceLabel = 'Admin workspace';
                        } elseif ($user->isEmployer()) {
                            $workspaceRoute = route('employer.dashboard');
                            $workspaceLabel = 'Employer workspace';
                        } elseif ($user->isEmployee()) {
                            $workspaceRoute = route('dashboard');
                            $workspaceLabel = 'Employee workspace';
                        }
                    @endphp

                    @if ($user->needsRoleSelection())
                        <a class="chip" href="{{ route('account.select') }}">Choose account</a>
                    @elseif ($workspaceRoute)
                        <a class="chip" href="{{ $workspaceRoute }}" style="background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;">
                            {{ Str::limit($user->name, 12) }} — {{ $workspaceLabel }}
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="chip" style="border:none;background:rgba(248,250,252,0.1);cursor:pointer;">
                            Logout
                        </button>
                    </form>
                @else
                    <a class="chip" href="{{ url('/login') }}">Login</a>
                    <a class="chip" href="{{ url('/register') }}">Create account</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        JobBridge • Empowering Filipino talent & employers • {{ now()->year }}
    </footer>

    @if (session('status'))
        <div class="status-toast">
            {{ session('status') }}
        </div>
    @endif

    @stack('scripts')
    @once
        <script>
            (() => {
                let docListenersBound = false;

                const closeAllDropdowns = () => {
                    document.querySelectorAll('.bridge-dropdown.open').forEach((el) => el.classList.remove('open'));
                };

                const bindDocumentGuards = () => {
                    if (docListenersBound) return;
                    docListenersBound = true;

                    document.addEventListener('click', (e) => {
                        if (!e.target.closest('.bridge-dropdown')) {
                            closeAllDropdowns();
                        }
                    });

                    document.addEventListener('keydown', (e) => {
                        if (e.key === 'Escape') {
                            closeAllDropdowns();
                        }
                    });

                    window.addEventListener('popstate', closeAllDropdowns);
                };

                const bindDropdown = (dropdown) => {
                    if (!dropdown || dropdown.dataset.bound === 'true') return;
                    dropdown.dataset.bound = 'true';
                    bindDocumentGuards();

                    const trigger = dropdown.querySelector('.bridge-dropdown-trigger');
                    const menu = dropdown.querySelector('.bridge-dropdown-menu');

                    const toggle = () => {
                        const isOpen = dropdown.classList.contains('open');
                        closeAllDropdowns();
                        if (!isOpen) {
                            dropdown.classList.add('open');
                            menu?.querySelector('button, a, [tabindex]')?.focus?.();
                        }
                    };

                    trigger?.addEventListener('click', (e) => {
                        e.preventDefault();
                        toggle();
                    });

                    trigger?.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            toggle();
                        }
                    });

                    menu?.addEventListener('keydown', (e) => {
                        if (e.key === 'Escape') {
                            closeAllDropdowns();
                            trigger?.focus();
                        }
                    });
                };

                const initDropdowns = () => {
                    closeAllDropdowns();
                    document.querySelectorAll('.bridge-dropdown').forEach(bindDropdown);
                };

                document.addEventListener('DOMContentLoaded', initDropdowns);
            })();
        </script>
    @endonce
</body>
</html>
