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
    @livewireStyles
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

        .nav-dropdown {
            position: relative;
            display: flex;
            align-items: center;
        }

        .nav-dropdown-menu {
            position: absolute;
            top: 120%;
            left: 0;
            min-width: 220px;
            background: rgba(15, 23, 42, 0.95);
            border: 1px solid rgba(148, 163, 184, 0.25);
            border-radius: 12px;
            padding: 0.75rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
            z-index: 25;
            display: grid;
            gap: 0.35rem;
            opacity: 0;
            visibility: hidden;
            transform: translateY(6px);
            pointer-events: none;
            transition: opacity 150ms ease, transform 150ms ease, visibility 150ms ease;
        }

        .nav-dropdown:hover .nav-dropdown-menu,
        .nav-dropdown:focus-within .nav-dropdown-menu,
        .nav-dropdown.open .nav-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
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
            border-radius: 50%;
            background: linear-gradient(135deg, var(--bridge-purple), var(--bridge-blue));
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 1rem;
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
            overflow: hidden;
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
            <a wire:navigate href="{{ route('home') }}" class="brand">
                <span class="brand-icon">JB</span>
                <span>JobBridge</span>
            </a>
            <nav class="nav-links">
                <a wire:navigate href="{{ route('features') }}">Features</a>
                <a wire:navigate href="{{ route('jobs.live') }}">Live Jobs</a>
                <a wire:navigate href="{{ route('skills.graph') }}">Skill Graph</a>
                <a wire:navigate href="{{ route('talents') }}">Talent Directory</a>
                <div class="nav-dropdown">
                    <a wire:navigate href="{{ route('support.qa') }}" class="nav-dropdown-trigger" tabindex="0">Support</a>
                    <div class="nav-dropdown-menu">
                        <a wire:navigate href="{{ route('support.qa') }}">Q&A</a>
                        <a wire:navigate href="{{ route('support.contact') }}">Send Message to Us</a>
                        <a wire:navigate href="{{ route('support.report') }}">Report an Issue</a>
                        <a wire:navigate href="{{ route('support.help') }}">Help Center</a>
                    </div>
                </div>
                @auth
                    @php
                        $user = auth()->user();
                        $dashboardRoute = null;
                        $dashboardLabel = null;

                        if ($user->hasRole('admin')) {
                            $dashboardRoute = route('admin.dashboard');
                            $dashboardLabel = 'Admin';
                        } elseif ($user->isEmployer()) {
                            $dashboardRoute = route('employer.dashboard');
                            $dashboardLabel = 'Employer';
                        } elseif ($user->isEmployee()) {
                            $dashboardRoute = route('dashboard');
                            $dashboardLabel = 'Employee';
                        }
                    @endphp

                    @if ($dashboardRoute)
                        <a wire:navigate href="{{ $dashboardRoute }}">{{ $dashboardLabel }}</a>
                    @endif
                @endauth
            </nav>
            <div class="nav-links">
                @auth
                    <span class="chip">Hi, {{ Str::limit(auth()->user()->name, 14) }}</span>
                    @if (auth()->user()->needsRoleSelection())
                        <a class="chip" wire:navigate href="{{ route('account.select') }}">Choose account</a>
                    @elseif(auth()->user()->isEmployer())
                        <a class="chip" wire:navigate href="{{ route('employer.dashboard') }}">Dashboard</a>
                    @elseif(auth()->user()->isEmployee())
                        <a class="chip" wire:navigate href="{{ route('dashboard') }}">Dashboard</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="chip" style="border:none;background:rgba(248,250,252,0.1);cursor:pointer;">
                            Logout
                        </button>
                    </form>
                @else
                    <a class="chip" wire:navigate href="{{ url('/login') }}">Login</a>
                    <a class="chip" wire:navigate href="{{ url('/register') }}">Create account</a>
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

    @livewireScripts
    @stack('scripts')
    @once
        <script>
            (() => {
                const CLOSE_DELAY = 180;
                let docListenersBound = false;

                const closeAllDropdowns = () => {
                    document.querySelectorAll('.nav-dropdown.open').forEach((el) => el.classList.remove('open'));
                };

                const bindDocumentGuards = () => {
                    if (docListenersBound) return;
                    docListenersBound = true;

                    document.addEventListener('click', (e) => {
                        if (!e.target.closest('.nav-dropdown')) {
                            closeAllDropdowns();
                        }
                    });

                    document.addEventListener('keydown', (e) => {
                        if (e.key === 'Escape') {
                            closeAllDropdowns();
                        }
                    });
                };

                const initSupportDropdown = () => {
                    const dropdown = document.querySelector('.nav-dropdown');
                    if (!dropdown || dropdown.dataset.bound === 'true') return;
                    dropdown.dataset.bound = 'true';
                    bindDocumentGuards();

                    const trigger = dropdown.querySelector('.nav-dropdown-trigger');
                    const menu = dropdown.querySelector('.nav-dropdown-menu');
                    let closeTimer = null;

                    const open = () => {
                        clearTimeout(closeTimer);
                        dropdown.classList.add('open');
                    };

                    const close = () => {
                        clearTimeout(closeTimer);
                        dropdown.classList.remove('open');
                    };

                    const scheduleClose = () => {
                        clearTimeout(closeTimer);
                        closeTimer = setTimeout(() => {
                            const hasPointer = dropdown.matches(':hover');
                            const hasFocus = dropdown.contains(document.activeElement);
                            if (!hasPointer && !hasFocus) {
                                close();
                            }
                        }, CLOSE_DELAY);
                    };

                    dropdown.addEventListener('pointerenter', open);
                    dropdown.addEventListener('pointerleave', scheduleClose);

                    dropdown.addEventListener('focusin', open);
                    dropdown.addEventListener('focusout', () => {
                        requestAnimationFrame(() => {
                            if (!dropdown.contains(document.activeElement)) {
                                scheduleClose();
                            }
                        });
                    });

                    trigger?.addEventListener('click', (e) => {
                        e.preventDefault();
                        dropdown.classList.contains('open') ? close() : open();
                    });

                    menu?.addEventListener('pointerover', () => clearTimeout(closeTimer));
                    menu?.addEventListener('pointermove', () => clearTimeout(closeTimer));
                };

                document.addEventListener('DOMContentLoaded', initSupportDropdown);
                document.addEventListener('livewire:navigated', initSupportDropdown);
            })();
        </script>
    @endonce
</body>
</html>
