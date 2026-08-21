<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('admin.dashboard') }}" class="brand-link">
        <img src="{{ asset('admin-assets/dist/img/logo.png') }}" alt="MS Associates" class="brand-image img-circle elevation-3">
        <span class="brand-text font-weight-light">Admin Panel</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="image"><i class="fas fa-user-shield fa-2x text-white"></i></div>
            <div class="info"><span class="d-block text-white">{{ auth()->user()->name }}</span></div>
        </div>

        <nav class="mt-2" aria-label="Admin navigation">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.banners.index') }}" class="nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
                        <i class="nav-icon far fa-image"></i><p>Banners</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.about.edit') }}" class="nav-link {{ request()->routeIs('admin.about.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-info-circle"></i><p>About</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-briefcase"></i><p>Services</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.team.index') }}" class="nav-link {{ request()->routeIs('admin.team.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users"></i><p>Team</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.contact.edit') }}" class="nav-link {{ request()->routeIs('admin.contact.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-address-book"></i><p>Contact</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.meta_data.index') }}" class="nav-link {{ request()->routeIs('admin.meta_data.*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-code"></i>
                        <p>Meta Data</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
