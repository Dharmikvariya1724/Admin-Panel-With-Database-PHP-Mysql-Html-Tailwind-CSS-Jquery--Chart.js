<aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-72 -translate-x-full lg:translate-x-0 transition-transform duration-300 bg-white/90 border-r border-slate-200 shadow-soft backdrop-blur-sm">
    <div class="h-[4.8rem] px-6 flex items-center border-b border-slate-100">
        <div>
            <p class="text-[11px] uppercase tracking-[0.18em] text-slate-400">Control Center</p>
            <h1 class="text-[1.35rem] font-extrabold surface-title text-slate-800"><?= e(APP_NAME); ?></h1>
        </div>
    </div>
    <nav class="p-4 space-y-1.5">
        <?php
        $navItems = [
            ['label' => 'Dashboard', 'href' => base_url('admin/index.php'), 'icon' => 'M3 12h18M3 6h18M3 18h18'],
            ['label' => 'Users', 'href' => base_url('admin/users.php'), 'icon' => 'M16 14a4 4 0 10-8 0m8 0a4 4 0 018 0m-8 0v6m0-6H8m8 0h8'],
            ['label' => 'Products', 'href' => base_url('admin/products.php'), 'icon' => 'M20 13V7a2 2 0 00-2-2h-3V4a2 2 0 10-4 0v1H8a2 2 0 00-2 2v6m14 0v5a2 2 0 01-2 2H8a2 2 0 01-2-2v-5m14 0H6'],
            ['label' => 'Orders', 'href' => base_url('admin/orders.php'), 'icon' => 'M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2'],
            ['label' => 'Admin Profile', 'href' => base_url('admin/profile.php'), 'icon' => 'M5.121 17.804A9 9 0 1118.88 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z'],
        ];

        $currentPath = strtok($_SERVER['REQUEST_URI'] ?? '', '?') ?: '';
        foreach ($navItems as $item):
            $itemPath = parse_url($item['href'], PHP_URL_PATH) ?? '';
            $isActive = str_contains($currentPath, $itemPath);
            ?>
            <a href="<?= e($item['href']); ?>"
               class="group flex items-center gap-3 rounded-xl px-4 py-3 transition-all duration-200 border <?= $isActive ? 'bg-brand-50 text-brand-600 border-brand-100 shadow-sm' : 'text-slate-600 border-transparent hover:bg-slate-50 hover:text-slate-800'; ?>">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg <?= $isActive ? 'bg-brand-100 text-brand-600' : 'bg-slate-100 text-slate-500 group-hover:bg-slate-200'; ?>">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="<?= e($item['icon']); ?>"></path>
                    </svg>
                </span>
                <span class="font-semibold"><?= e($item['label']); ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="px-4 mt-4">
        <div class="rounded-2xl bg-gradient-to-br from-brand-50 via-sky-50 to-cyan-50 border border-brand-100 p-4">
            <p class="text-xs text-slate-500">Design Focus</p>
            <p class="mt-1 text-sm font-semibold text-slate-700">Light, clean and user-friendly experience</p>
        </div>
    </div>
</aside>
<div id="sidebarBackdrop" class="hidden fixed inset-0 bg-slate-900/40 z-30 lg:hidden"></div>
