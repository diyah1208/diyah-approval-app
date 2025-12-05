<aside id="sidebar" class="sidebar">

    <style>
        /* ---- FIX AGAR NAV TIDAK BERWARNA SAAT TIDAK DIKLIK ---- */
        .sidebar .nav-link {
            background: transparent !important;
            color: #012970;
            padding: 10px 15px;
            border-radius: 4px;
        }

        .sidebar .nav-link:hover {
            background: #f6f9ff;
            color: #4154f1;
        }

        /* ---- WARNA JIKA ACTIVE ---- */
        .sidebar .nav-link.active {
            background: #f6f9ff !important;
            color: #4154f1 !important;
        }

        .sidebar .nav-link i {
            font-size: 18px;
            margin-right: 10px;
        }
    </style>

    <ul class="sidebar-nav" id="sidebar-nav">

        {{-- Dashboard --}}
        <li class="nav-item">
            <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li>

        {{-- Request --}}
        <li class="nav-item">
            <a class="nav-link {{ request()->is('request*') ? 'active' : '' }}" href="/request">
                <i class="bi bi-list-check"></i>
                <span>Request</span>
            </a>
        </li>

        {{-- Item --}}
        <li class="nav-item">
            <a class="nav-link {{ request()->is('master-item*') ? 'active' : '' }}" href="/master-item">
                <i class="bi bi-box"></i>
                <span>Item</span>
            </a>
        </li>

        <li class="nav-heading mt-3">Master Data</li>

        {{-- Request Type --}}
        <li class="nav-item">
            <a class="nav-link {{ request()->is('request-types*') ? 'active' : '' }}" href="{{ route('request-types.index') }}">
                <i class="bi bi-diagram-3"></i>
                <span>Request Type</span>
            </a>
        </li>

         {{-- Request Type --}}
        <li class="nav-item">
            <a class="nav-link {{ request()->is('approval-paths*') ? 'active' : '' }}" href="{{ route('approval-paths.index') }}">
                <i class="bi bi-diagram-3"></i>
                <span>Approval Path</span>
            </a>
        </li>
    </ul>
</aside>
