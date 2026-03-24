<header class="sticky top-0 z-20 h-[4.8rem] bg-white/76 backdrop-blur border-b border-slate-200 px-4 md:px-8 flex items-center justify-between">
    <div class="flex items-center gap-3">
        <button id="sidebarToggle" class="lg:hidden inline-flex items-center justify-center rounded-lg border border-slate-200 w-10 h-10 text-slate-600 hover:bg-slate-100" type="button">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
        <div>
            <p class="text-xs text-slate-400">Current Workspace</p>
            <p class="font-bold surface-title text-slate-800"><?= e($pageTitle ?? 'Dashboard'); ?></p>
        </div>
    </div>
    <div class="flex items-center gap-2 md:gap-3">
        <button id="themeToggle" class="btn-ghost theme-toggle-btn" type="button" aria-label="Toggle theme">
            <span id="themeToggleIcon" class="theme-icon">LT</span>
            <span id="themeToggleText" class="hidden sm:inline">Light</span>
        </button>
        <a href="<?= e(base_url('admin/profile.php')); ?>" class="btn-ghost hidden md:inline-flex">Profile</a>
        <div class="hidden lg:flex items-center gap-2 rounded-full bg-brand-50 text-brand-600 px-3 py-1.5 text-xs font-semibold border border-brand-100">
            <span class="w-1.5 h-1.5 rounded-full bg-brand-500"></span>
            <?= e($admin['name'] ?? 'Admin'); ?>
        </div>
        <a href="<?= e(base_url('admin/logout.php')); ?>" class="btn-secondary">Logout</a>
    </div>
</header>

