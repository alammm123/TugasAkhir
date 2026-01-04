<div id="sidebar-wrapper">
    <a href="/dashboard" class="sidebar-brand">
        <i class="fas fa-home me-2"></i> DesaKu
    </a>
    <div class="list-group list-group-flush mt-3">
        @php
            $roleId = auth()->user()->role_id ?? 2; // Default to user if not logged in or role not set
            // Define menus structure clearly
            $menus = [
                1 => [ // Admin
                    (object) ['title' => 'Dashboard', 'path' => 'dashboard', 'icon' => 'fas fa-tachometer-alt'],
                    (object) ['title' => 'Data Penduduk', 'path' => 'resident', 'icon' => 'fas fa-users'],
                    (object) ['title' => 'Kelola Aduan', 'path' => 'admin/complaint', 'icon' => 'fas fa-tasks'],
                    (object) ['title' => 'Profil Saya', 'path' => 'profile', 'icon' => 'fas fa-user-circle'],
                ],
                2 => [ // User
                    (object) ['title' => 'Dashboard', 'path' => 'dashboard', 'icon' => 'fas fa-tachometer-alt'],
                    (object) ['title' => 'Aduan Saya', 'path' => 'complaint', 'icon' => 'fas fa-bullhorn'],
                    (object) ['title' => 'Profil Saya', 'path' => 'profile', 'icon' => 'fas fa-user-circle'],
                ]
            ];

            // Get menu for current role, default to empty array if role doesn't exist in map
            $currentMenus = $menus[$roleId] ?? [];
        @endphp

        @foreach ($currentMenus as $menu)
            <a href="/{{ $menu->path }}"
                class="list-group-item list-group-item-action {{ request()->is($menu->path . '*') || request()->is($menu->path) ? 'active' : '' }}">
                <i class="{{ $menu->icon }}"></i> {{ $menu->title }}
            </a>
        @endforeach

        <div class="mt-auto mb-3 px-3">
            <!-- Spacer or bottom content -->
        </div>
    </div>
</div>