@php
    use Illuminate\Support\Arr;
    use Illuminate\Support\Facades\Route;

    $icons = [
        'home'      => ['M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        'teacher'   => ['M12 14l9-5-9-5-9 5 9 5z', 'M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z'],
        'users'     => ['M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        'building'  => ['M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
        'book'      => ['M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        'calendar'  => ['M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
        'clipboard' => ['M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
        'chart'     => ['M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
        'settings'  => ['M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z', 'M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
        'logout'    => ['M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1'],
    ];

    $items = collect($menuItems ?? [])
        ->filter(fn ($item) => isset($item['route']) && Route::has($item['route']))
        ->map(function ($item) use ($icons) {
            $iconKey = $item['icon'] ?? 'home';
            return [
                'label'  => $item['label'] ?? 'Menu',
                'url'    => route($item['route']),
                'paths'  => $icons[$iconKey] ?? $icons['home'],
                'active' => Arr::wrap($item['active'] ?? [$item['route']]),
            ];
        });

    $isProfileActive = Route::has('profile.edit') && request()->routeIs('profile.*');
@endphp

@once
<style>
    :root {
        --sidebar-w: 260px;
        --header-h: 64px;
    }

    .app-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(2px);
        z-index: 35;
        opacity: 0;
        pointer-events: none;
        transition: opacity .22s ease;
    }
    .app-backdrop.is-open {
        opacity: 1;
        pointer-events: auto;
    }

    .app-sidebar {
        position: fixed;
        inset: 0 auto 0 0;
        width: var(--sidebar-w);
        background: var(--sidebar-bg, #0b1f44);
        color: #fff;
        display: flex;
        flex-direction: column;
        z-index: 40;
        transform: translateX(-100%);
        transition: transform .25s cubic-bezier(.4, 0, .2, 1);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.25);
    }
    .app-sidebar.is-open {
        transform: translateX(0);
    }

    @media (min-width: 1024px) {
        .app-sidebar {
            transform: translateX(0);
            box-shadow: none;
        }
        .app-backdrop,
        .app-mobile-toggle {
            display: none !important;
        }
        .app-main-shell {
            margin-left: var(--sidebar-w);
        }
    }

    .app-sidebar__brand {
        height: var(--header-h);
        flex-shrink: 0;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 0 20px;
        border-bottom: 1px solid var(--sidebar-border, rgba(255, 255, 255, 0.12));
    }
    .app-sidebar__nav {
        flex: 1;
        overflow-y: auto;
        padding: 20px 16px;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .app-sidebar__label {
        padding: 12px 16px 6px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: var(--sidebar-muted, #94a3b8);
    }
    .nav-link {
        display: flex;
        align-items: center;
        gap: 14px;
        height: 44px;
        padding: 0 16px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 500;
        color: var(--sidebar-text, #e2e8f0);
        text-decoration: none;
        background: transparent;
        border: 0;
        cursor: pointer;
        transition: background-color .15s ease, color .15s ease;
    }
    .nav-link svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }
    .nav-link:hover {
        background: rgba(255, 255, 255, 0.08);
        color: #fff;
    }
    .nav-link.is-active {
        background: var(--sidebar-active, rgba(255, 255, 255, 0.16));
        color: #fff;
        font-weight: 600;
    }
    .nav-link:focus-visible {
        outline: 2px solid #60a5fa;
        outline-offset: 2px;
    }
    .nav-link--danger:hover {
        background: rgba(239, 68, 68, 0.22);
        color: #fecaca;
    }
</style>

<script>
    window.setSidebarOpen = function (open) {
        const sidebar = document.getElementById('appSidebar');
        const backdrop = document.getElementById('appBackdrop');
        const btn = document.getElementById('sidebarToggleBtn');
        if (!sidebar || !backdrop) return;

        sidebar.classList.toggle('is-open', open);
        backdrop.classList.toggle('is-open', open);
        if (btn) btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        document.body.style.overflow = (open && window.innerWidth < 1024) ? 'hidden' : '';
    };

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') window.setSidebarOpen(false);
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 1024) window.setSidebarOpen(false);
    });
</script>
@endonce

<div id="appBackdrop" class="app-backdrop" onclick="window.setSidebarOpen(false)" aria-hidden="true"></div>

<aside id="appSidebar" class="app-sidebar select-none" aria-label="Navigasi utama">
    <div class="app-sidebar__brand">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 shrink-0" fill="none"
             viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
            <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
            <line x1="12" y1="22.08" x2="12" y2="12"/>
        </svg>
        <div class="min-w-0">
            <div class="text-[12px] font-bold leading-snug tracking-wide uppercase">Sistem Informasi Akademik</div>
            <div class="text-[10px] mt-0.5 tracking-wide" style="color: var(--sidebar-muted, #94a3b8);">SIAKAD - Sekolah Menengah</div>
        </div>
    </div>

    <nav class="app-sidebar__nav">
        @if (!empty($roleLabel))
            <div class="app-sidebar__label">Menu {{ $roleLabel }}</div>
        @endif

        @foreach ($items as $item)
            @php $isActive = request()->routeIs(...$item['active']); @endphp
            <a href="{{ $item['url'] }}"
               class="nav-link {{ $isActive ? 'is-active' : '' }}"
               onclick="if (window.innerWidth < 1024) window.setSidebarOpen(false);"
               @if ($isActive) aria-current="page" @endif>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    @foreach ($item['paths'] as $d)
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $d }}"/>
                    @endforeach
                </svg>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach

        <div class="app-sidebar__label mt-3">Akun</div>

        @if (Route::has('profile.edit'))
            <a href="{{ route('profile.edit') }}"
               class="nav-link {{ $isProfileActive ? 'is-active' : '' }}"
               onclick="if (window.innerWidth < 1024) window.setSidebarOpen(false);"
               @if ($isProfileActive) aria-current="page" @endif>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    @foreach ($icons['settings'] as $d)
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $d }}"/>
                    @endforeach
                </svg>
                <span>Pengaturan</span>
            </a>
        @endif
    </nav>

    <div class="p-4 shrink-0" style="border-top: 1px solid var(--sidebar-border, rgba(255, 255, 255, 0.12));">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link nav-link--danger w-full">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['logout'][0] }}"/>
                </svg>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
