@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

<nav class="main-nav natra-transition" role="navigation">
    <div class="container natra-header-inner">
        <a href="{{ site_url('/') }}" class="nav-brand">
            {{ ucwords(setting('sebutan_desa')) }} {{ $desa['nama_desa'] }}
        </a>

        <div class="nav-links">
            @if (menu_tema())
                @foreach (menu_tema() as $menu)
                    @php $has_dropdown = count($menu['childrens'] ?? []) > 0 @endphp
                    <a href="{{ $has_dropdown ? '#!' : $menu['link_url'] }}"
                       class="{{ $has_dropdown ? 'has-dropdown' : '' }}"
                       data-dropdown="{{ $has_dropdown ? '1' : '0' }}">
                        {{ $menu['nama'] }}
                        @if ($has_dropdown)
                            <i class="fa fa-chevron-down" style="font-size: 10px; margin-left: 4px;"></i>
                        @endif
                    </a>
                    @if ($has_dropdown)
                        <ul class="dropdown-menu natra-dropdown">
                            @foreach ($menu['childrens'] as $child)
                                @php $child_has_dropdown = count($child['childrens'] ?? []) > 0 @endphp
                                <li>
                                    <a href="{{ $child_has_dropdown ? '#!' : $child['link_url'] }}"
                                       class="{{ $child_has_dropdown ? 'has-dropdown' : '' }}">
                                        {{ $child['nama'] }}
                                        @if ($child_has_dropdown)
                                            <i class="fa fa-chevron-right" style="font-size: 10px; margin-left: auto;"></i>
                                        @endif
                                    </a>
                                    @if ($child_has_dropdown)
                                        <ul class="dropdown-menu natra-dropdown natra-dropdown-level2">
                                            @foreach ($child['childrens'] as $grandchild)
                                                @php $grandchild_has_dropdown = count($grandchild['childrens'] ?? []) > 0 @endphp
                                                <li>
                                                    <a href="{{ $grandchild_has_dropdown ? '#!' : $grandchild['link_url'] }}"
                                                       class="{{ $grandchild_has_dropdown ? 'has-dropdown' : '' }}">
                                                        {{ $grandchild['nama'] }}
                                                        @if ($grandchild_has_dropdown)
                                                            <i class="fa fa-chevron-right" style="font-size: 10px; margin-left: auto;"></i>
                                                        @endif
                                                    </a>
                                                    @if ($grandchild_has_dropdown)
                                                        <ul class="dropdown-menu natra-dropdown natra-dropdown-level3">
                                                            @foreach ($grandchild['childrens'] as $greatgrandchild)
                                                                <li>
                                                                    <a href="{{ $greatgrandchild['link_url'] }}">
                                                                        {{ $greatgrandchild['nama'] }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @endforeach
            @endif
        </div>

        <div class="nav-actions">
            @if (setting('layanan_mandiri') == 1)
                <a href="{{ site_url('layanan-mandiri') }}" class="btn btn-outline btn-sm natra-transition">
                    Layanan Mandiri <i class="fa fa-external-link ml-1"></i>
                </a>
            @endif
            <a href="{{ site_url('siteman') }}" class="btn btn-primary btn-sm natra-transition">
                Login Admin <i class="fa fa-external-link ml-1"></i>
            </a>
        </div>
    </div>
</nav>

<style>
.main-nav .nav-links a.has-dropdown {
    padding-right: 1.5rem;
}
.main-nav .dropdown-menu {
    position: absolute;
    top: 100%;
    left: 0;
    min-width: 200px;
    background: #fff;
    border: 1px solid var(--natra-gray-200);
    border-radius: var(--natra-radius);
    box-shadow: var(--natra-shadow-lg);
    display: none;
    z-index: 50;
    padding: 0.5rem 0;
}
.main-nav .dropdown-menu li a {
    padding: 0.625rem 1rem;
    display: block;
    color: var(--natra-gray-700);
    font-size: 0.9rem;
}
.main-nav .dropdown-menu li a:hover {
    background: var(--natra-primary-light);
    color: var(--natra-primary);
}
.main-nav .natra-dropdown-level2 {
    top: 0;
    left: 100%;
}
.main-nav .natra-dropdown-level3 {
    top: 0;
    left: 100%;
}
.main-nav .nav-links > a:hover {
    background: var(--natra-primary-light);
    color: var(--natra-primary);
    border-radius: var(--natra-radius-sm);
}
.main-nav .nav-links > a.active {
    background: var(--natra-primary);
    color: #fff;
    border-radius: var(--natra-radius-sm);
}
</style>
