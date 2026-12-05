<?php
$currentPath = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$base        = trim(BASE_URL, '/');
if ($base && str_starts_with($currentPath, $base)) {
    $currentPath = trim(substr($currentPath, strlen($base)), '/');
}
$currentPath = $currentPath ?: '/';

$u           = Auth::check() ? Session::get('user') : null;
$role        = $u['role'] ?? '';
$isAdmin     = in_array($role, ['admin', 'superadmin', 'editor']);
$dashUrl     = $role === 'superadmin' ? BASE_URL . '/superadmin/dashboard' : ($isAdmin ? BASE_URL . '/admin/dashboard' : BASE_URL . '/app/home');

$defaultNavLinks = [
    ['href' => '',                                 'label' => 'Beranda',        'target' => '_self'],
    ['href' => 'category/artificial-intelligence', 'label' => 'AI & Software',  'target' => '_self'],
    ['href' => 'category/gadget-smartphone',       'label' => 'Gadget & HP',    'target' => '_self'],
    ['href' => 'category/hardware-pc',             'label' => 'Hardware & PC',  'target' => '_self'],
    ['href' => 'category/games-console',           'label' => 'Games',          'target' => '_self'],
    ['href' => 'category/startup-bisnis',          'label' => 'Bisnis Tekno',   'target' => '_self'],
    ['href' => 'category/tips-tutorial',           'label' => 'Tips & Tutorial','target' => '_self'],
];

$headerMenus = $menusByLocation['header'] ?? [];
$portalNavLinks = [];
if (!empty($headerMenus)) {
    foreach ($headerMenus as $m) {
        $url = trim((string)($m['url'] ?? ''));
        $href = preg_replace('#^' . preg_quote(rtrim(BASE_URL, '/'), '#') . '/#', '', $url);
        $href = ltrim($href, '/');
        $portalNavLinks[] = [
            'href'   => $href,
            'label'  => $m['label'] ?? '',
            'target' => in_array($m['target'] ?? '_self', ['_self','_blank'], true) ? $m['target'] : '_self',
            'raw_url'=> $url,
        ];
    }
} else {
    foreach ($defaultNavLinks as $d) {
        $portalNavLinks[] = $d + ['raw_url' => BASE_URL . '/' . ltrim($d['href'], '/')];
    }
}
?>

<!-- Top Announcement & Trending Bar -->
<div class="border-b border-zinc-200 dark:border-zinc-800/80 bg-zinc-50 dark:bg-zinc-900/60 text-xs py-2 hidden md:block">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-rose-500/10 text-rose-600 dark:text-rose-400 font-semibold text-[11px] tracking-wide uppercase">
                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                Trending
            </span>
            <div class="flex items-center gap-3 text-zinc-500 dark:text-zinc-400">
                <a href="<?= BASE_URL ?>/tag/ai" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">#AI</a>
                <span class="text-zinc-300 dark:text-zinc-700">&bull;</span>
                <a href="<?= BASE_URL ?>/tag/chatgpt" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">#ChatGPT</a>
                <span class="text-zinc-300 dark:text-zinc-700">&bull;</span>
                <a href="<?= BASE_URL ?>/tag/apple" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">#Apple</a>
                <span class="text-zinc-300 dark:text-zinc-700">&bull;</span>
                <a href="<?= BASE_URL ?>/tag/android" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">#Android</a>
                <span class="text-zinc-300 dark:text-zinc-700">&bull;</span>
                <a href="<?= BASE_URL ?>/tag/nvidia" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">#NVIDIA</a>
            </div>
        </div>

        <div class="flex items-center gap-4 text-zinc-500 dark:text-zinc-400">
            <span><?= date('l, d F Y') ?></span>
            <div class="w-px h-3 bg-zinc-200 dark:bg-zinc-700"></div>
            <?php if ($u): ?>
            <a href="<?= $dashUrl ?>" class="text-blue-600 dark:text-blue-400 font-medium hover:underline inline-flex items-center gap-1">
                <span>Panel <?= $isAdmin ? 'Admin' : 'Akun' ?></span> &rarr;
            </a>
            <?php else: ?>
            <a href="<?= BASE_URL ?>/login" class="hover:text-zinc-900 dark:hover:text-zinc-100 transition-colors">
                Redaksi Login
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Main Tech Navbar -->
<header class="sticky top-0 z-40 bg-white/95 dark:bg-zinc-950/95 backdrop-blur-md border-b border-zinc-200 dark:border-zinc-800"
    x-data="{ mobileOpen: false, searchOpen: false }">

    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between h-16 gap-4">

            <!-- Logo Branding -->
            <a href="<?= BASE_URL ?>/" class="flex items-center gap-2.5 shrink-0 group">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center shadow-md shadow-blue-500/20 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div class="flex flex-col">
                    <span class="text-xl font-extrabold font-heading tracking-tight text-zinc-900 dark:text-white leading-none">
                        Trending<span class="text-blue-600 dark:text-blue-400">Tekno</span>
                    </span>
                    <span class="text-[9px] uppercase tracking-widest text-zinc-400 font-semibold mt-0.5">Portal Berita Teknologi</span>
                </div>
            </a>

            <!-- Desktop Category Nav -->
            <nav class="hidden lg:flex items-center gap-1 flex-1 justify-center">
                <?php foreach ($portalNavLinks as $item): 
                    $href = trim((string)($item['href'] ?? ''), '/');
                    $active = ($currentPath === $href || ($href === '' && $currentPath === '/'));
                    $isExternal = preg_match('#^https?://#i', $item['raw_url'] ?? '') || str_starts_with($item['raw_url'] ?? '', '#');
                    $linkUrl = $isExternal ? ($item['raw_url'] ?? '#') : BASE_URL . '/' . $href;
                    $targetAttr = ($item['target'] ?? '_self') === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : '';
                ?>
                <a href="<?= htmlspecialchars($linkUrl) ?>"<?= $targetAttr ?>
                    class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors <?= $active ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/40' : 'text-zinc-600 dark:text-zinc-300 hover:text-zinc-900 dark:hover:text-white hover:bg-zinc-100 dark:hover:bg-zinc-900' ?>">
                    <?= htmlspecialchars($item['label']) ?>
                </a>
                <?php endforeach; ?>
            </nav>

            <!-- Search, Dark Mode, & Actions -->
            <div class="flex items-center gap-2">
                <!-- Search Form (Quick Input) -->
                <form action="<?= BASE_URL ?>/search" method="GET" class="relative hidden sm:block w-48 xl:w-60">
                    <input type="text" name="q" placeholder="Cari berita teknologi..."
                        class="w-full h-8 pl-8 pr-3 text-xs bg-zinc-100 dark:bg-zinc-900 border border-transparent dark:border-zinc-800 rounded-lg placeholder-zinc-400 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:border-blue-500 focus:bg-white dark:focus:bg-zinc-900 transition">
                    <svg class="absolute left-2.5 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-zinc-400 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                    </svg>
                </form>

                <!-- Search button for mobile -->
                <a href="<?= BASE_URL ?>/search" class="sm:hidden p-2 text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                    </svg>
                </a>

                <!-- Theme Toggle Button -->
                <button onclick="Theme.toggle()" title="Toggle Dark/Light Mode"
                    class="p-2 text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition">
                    <svg id="theme-icon-dark" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                    </svg>
                    <svg id="theme-icon-light" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>

                <!-- Mobile menu button -->
                <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileOpen" x-transition class="lg:hidden py-4 border-t border-zinc-200 dark:border-zinc-800 space-y-1" style="display:none">
            <form action="<?= BASE_URL ?>/search" method="GET" class="relative mb-3">
                <input type="text" name="q" placeholder="Cari berita..."
                    class="w-full h-9 pl-9 pr-3 text-xs bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg text-zinc-900 dark:text-zinc-100">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                </svg>
            </form>

            <?php foreach ($portalNavLinks as $item):
                $href = trim((string)($item['href'] ?? ''), '/');
                $isExternal = preg_match('#^https?://#i', $item['raw_url'] ?? '') || str_starts_with($item['raw_url'] ?? '', '#');
                $linkUrl = $isExternal ? ($item['raw_url'] ?? '#') : BASE_URL . '/' . $href;
                $targetAttr = ($item['target'] ?? '_self') === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : '';
            ?>
            <a href="<?= htmlspecialchars($linkUrl) ?>"<?= $targetAttr ?>
                class="block px-3 py-2 text-sm font-medium rounded-lg text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-900">
                <?= htmlspecialchars($item['label']) ?>
            </a>
            <?php endforeach; ?>

            <div class="pt-3 border-t border-zinc-100 dark:border-zinc-800 flex items-center justify-between px-3 text-xs text-zinc-500">
                <?php if ($u): ?>
                <a href="<?= $dashUrl ?>" class="text-blue-600 font-semibold">Buka Dashboard (<?= htmlspecialchars($u['name']) ?>)</a>
                <a href="<?= BASE_URL ?>/logout" class="text-rose-500 font-semibold">Logout</a>
                <?php else: ?>
                <a href="<?= BASE_URL ?>/login" class="text-blue-600 font-semibold">Login Redaksi</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>
