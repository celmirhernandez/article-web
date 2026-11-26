@php
    $admin = auth('admin')->user();

    $sections = [
        'Overview' => [['label' => 'Dashboard', 'icon' => 'bi-grid-1x2-fill', 'route' => 'backoffice.index']],
        'Administration' => [
            [
                'label' => 'Users',
                'icon' => 'bi-people',
                'route' => 'backoffice.users.index',
                'active' => 'backoffice.users.*',
            ],
            [
                'label' => 'Administrators',
                'icon' => 'bi-person-lock',
                'route' => 'backoffice.admins.index',
                'active' => 'backoffice.admins.*',
            ],
        ],
    ];
@endphp



<div class="offcanvas-lg offcanvas-start bo-sidebar d-flex flex-column flex-shrink-0" tabindex="-1" id="backofficeSidebar"
    aria-labelledby="backofficeSidebarLabel">
    <div class="bo-sidebar__header d-flex align-items-center gap-2 px-3 py-3">
        <i class="bi bi-shield-lock-fill bo-sidebar__mark" aria-hidden="true"></i>
        <a class="bo-sidebar__brand" id="backofficeSidebarLabel" href="{{ route('backoffice.index') }}">
            Admin Portal
        </a>
        <button class="btn-close btn-close-white ms-auto d-lg-none" type="button" data-bs-dismiss="offcanvas"
            data-bs-target="#backofficeSidebar" aria-label="Close navigation"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column flex-grow-1 p-3">
        <nav class="flex-grow-1 overflow-y-auto" aria-label="Backoffice navigation">
            @foreach ($sections as $heading => $items)
                <p class="bo-sidebar__heading {{ $loop->first ? '' : 'mt-3' }}">
                    {{ $heading }}
                </p>
                <ul class="nav nav-pills flex-column gap-1">
                    @foreach ($items as $item)
                        @php $isActive = $item['route'] && request()->routeIs($item['active'] ?? $item['route']); @endphp
                        <li class="nav-item">
                            <a class="nav-link bo-nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active' : '' }}"
                                href="{{ $item['route'] ? route($item['route']) : '#' }}"
                                @if ($isActive) aria-current="page" @endif>
                                <i class="bi {{ $item['icon'] }}"></i>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </nav>

        <div class="bo-sidebar__footer pt-3 mt-3">
            @if ($admin)
                <div class="dropup">
                    <button
                        class="bo-nav-link nav-link dropdown-toggle w-100 d-flex align-items-center gap-2 text-start border-0 bg-transparent"
                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="bo-sidebar__avatar">
                            {{ mb_strtoupper(mb_substr($admin->name ?: $admin->username ?: 'A', 0, 1)) }}
                        </span>
                        <span class="overflow-hidden">
                            <span
                                class="bo-sidebar__user-name d-block text-truncate">{{ $admin->name ?: $admin->username }}</span>
                            <span class="bo-sidebar__user-email d-block text-truncate">{{ $admin->email }}</span>
                        </span>
                    </button>
                    <ul class="dropdown-menu w-100 shadow-sm">
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 {{ request()->routeIs('backoffice.profile.*') ? 'active' : '' }}"
                                href="{{ route('backoffice.profile.index') }}">
                                <i class="bi bi-person"></i>
                                Profile
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('backoffice.logout') }}">
                                @csrf
                                <button type="submit"
                                    class="dropdown-item d-flex align-items-center gap-2 text-danger">
                                    <i class="bi bi-box-arrow-right"></i>
                                    Log out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endif
        </div>
    </div>
</div>
