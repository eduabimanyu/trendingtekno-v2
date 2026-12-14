<?php
// ── Metrik portal berita (dari DashboardController) ─────────────
$totalPosts      = $totalPosts      ?? 0;
$publishedPosts  = $publishedPosts  ?? 0;
$draftPosts      = $draftPosts      ?? 0;
$archivedPosts   = $archivedPosts   ?? 0;
$totalViews      = $totalViews      ?? 0;
$avgViews        = $avgViews        ?? 0;
$newThisMonth    = $newThisMonth    ?? 0;
$totalCategories = $totalCategories ?? 0;
$totalComments   = $totalComments   ?? 0;
$pendingComments = $pendingComments ?? 0;
$publishTrend    = $publishTrend    ?? ['datasets' => [], 'active' => 'year', 'from' => null, 'to' => null];
$categoryStats   = $categoryStats   ?? [];
$topPosts        = $topPosts        ?? [];
$recentPosts     = $recentPosts     ?? [];
$recentActivity  = $recentActivity  ?? [];
$sparklines      = $sparklines      ?? [];
$sparklines += ['postsMonthly' => [], 'postsWeekly' => [], 'viewsRecent' => [], 'commentsMonthly' => []];

// ── Util ───────────────────────────────────────────────────────
if (!function_exists('dashTimeAgo')) {
    function dashTimeAgo(string $datetime): string
    {
        $diff = time() - strtotime($datetime);
        if ($diff < 60)    return 'baru saja';
        if ($diff < 3600)  return floor($diff / 60) . ' menit lalu';
        if ($diff < 86400) return floor($diff / 3600) . ' jam lalu';
        if ($diff < 604800) return floor($diff / 86400) . ' hari lalu';
        return date('d M Y', strtotime($datetime));
    }
}

// ── Kartu statistik (sparkline memakai data nyata) ──────────────
$statsCards = [
    [
        'label' => 'Total Berita',
        'value' => number_format($totalPosts),
        'change' => '↑ +' . number_format($newThisMonth) . ' bulan ini',
        'up'     => true,
        'color'  => 'indigo',
        'icon'   => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        'spark'  => $sparklines['postsMonthly'],
    ],
    [
        'label' => 'Total Views',
        'value' => number_format($totalViews),
        'change' => '≈ ' . number_format($avgViews) . '/berita',
        'up'     => true,
        'color'  => 'blue',
        'icon'   => 'M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z',
        'spark'  => $sparklines['viewsRecent'],
    ],
    [
        'label' => 'Komentar Menunggu',
        'value' => number_format($pendingComments),
        'change' => $pendingComments > 0 ? '⚠ ' . number_format($pendingComments) . ' perlu moderasi' : '✓ semua bersih',
        'up'     => $pendingComments === 0,
        'color'  => 'amber',
        'icon'   => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
        'spark'  => $sparklines['commentsMonthly'],
    ],
    [
        'label' => 'Berita Bulan Ini',
        'value' => number_format($newThisMonth),
        'change' => '↑ ' . date('M Y'),
        'up'     => true,
        'color'  => 'emerald',
        'icon'   => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z',
        'spark'  => $sparklines['postsWeekly'],
    ],
];

// ── Donut status berita ────────────────────────────────────────
$statusTotal = $totalPosts;
$pubPct = $statusTotal ? round(($publishedPosts / $statusTotal) * 100) : 0;
$drfPct = $statusTotal ? round(($draftPosts / $statusTotal) * 100) : 0;
$arcPct = $statusTotal ? 100 - $pubPct - $drfPct : 0;
$r = 30; $cx = 50; $cy = 50;
$circ = 2 * M_PI * $r;
$dashPub = round(($pubPct / 100) * $circ, 2);
$dashDrf = round(($drfPct / 100) * $circ, 2);
$dashArc = round(($arcPct / 100) * $circ, 2);

// ── Aktivitas terakhir ─────────────────────────────────────────
$activityMeta = [
    'login'    => ['color' => 'green',  'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'text' => 'masuk ke panel admin'],
    'logout'   => ['color' => 'zinc',   'icon' => 'M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1', 'text' => 'keluar dari panel'],
    'register' => ['color' => 'blue',   'icon' => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z', 'text' => 'mendaftar akun baru'],
    'update'   => ['color' => 'violet', 'icon' => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z', 'text' => 'memperbarui data'],
];
$activityDefault = ['color' => 'emerald', 'icon' => 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4', 'text' => 'melakukan aksi di sistem'];

$colorMap = [
    'blue'    => 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400',
    'green'   => 'bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400',
    'amber'   => 'bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400',
    'violet'  => 'bg-violet-100 dark:bg-violet-900/30 text-violet-600 dark:text-violet-400',
    'red'     => 'bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400',
    'emerald' => 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400',
    'zinc'    => 'bg-zinc-100 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400',
];

$statusBadge = [
    'published' => ['bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400', 'bg-green-500', 'Tayang'],
    'draft'     => ['bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400', 'bg-amber-500', 'Draft'],
    'archived'  => ['bg-zinc-100 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400', 'bg-zinc-400', 'Arsip'],
];

$maxCatPosts = $categoryStats ? max(array_map(fn($c) => (int) $c['total'], $categoryStats)) : 0;
$maxCatPosts = max($maxCatPosts, 1);
$maxTopViews = $topPosts ? max(array_map(fn($p) => (int) $p['views'], $topPosts)) : 0;
$maxTopViews = max($maxTopViews, 1);
?>

<div class="fade-in space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-zinc-900 dark:text-zinc-100">Dashboard</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">
                Selamat datang, <span class="font-medium text-zinc-700 dark:text-zinc-300"><?= htmlspecialchars(Session::get('user')['name'] ?? 'Admin') ?></span>
                &mdash; <?= date('l, F j Y') ?>
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 text-xs text-zinc-500 dark:text-zinc-400 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-lg px-3 py-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                <?= number_format($publishedPosts) ?> artikel tayang
            </span>
        </div>
    </div>

    <!-- Stat cards -->
    <div id="admin-dash-stats" class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <?php foreach ($statsCards as $s):
            $spark = array_values($s['spark']);
            if (count($spark) < 2) {
                $spark = array_pad($spark, 2, 0);
            }
            $max = max($spark); $min = min($spark);
            $pts = '';
            foreach ($spark as $i => $v) {
                $x = round(($i / (count($spark) - 1)) * 100, 1);
                $y = round(100 - (($v - $min) / max($max - $min, 1)) * 70 - 10, 1);
                $pts .= "$x,$y ";
            }
        ?>
        <div class="bg-white dark:bg-zinc-900 rounded-xl p-5 border border-zinc-100 dark:border-zinc-800 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between mb-3">
                <div class="w-9 h-9 rounded-lg bg-<?= $s['color'] ?>-100 dark:bg-<?= $s['color'] ?>-900/30 flex items-center justify-center">
                    <svg class="w-5 h-5 text-<?= $s['color'] ?>-600 dark:text-<?= $s['color'] ?>-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="<?= $s['icon'] ?>"/>
                    </svg>
                </div>
                <span class="text-xs font-medium px-2 py-0.5 rounded-full <?= $s['up'] ? 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400' : 'bg-red-50 dark:bg-red-900/20 text-red-500 dark:text-red-400' ?>">
                    <?= $s['change'] ?>
                </span>
            </div>
            <p class="text-2xl font-bold text-zinc-900 dark:text-zinc-100"><?= $s['value'] ?></p>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5 mb-3"><?= $s['label'] ?></p>
            <!-- Sparkline (data nyata) -->
            <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-10">
                <polyline points="<?= trim($pts) ?>" fill="none"
                    stroke="<?= ['indigo' => '#6366f1', 'emerald' => '#10b981', 'red' => '#ef4444', 'blue' => '#3b82f6', 'amber' => '#f59e0b'][$s['color']] ?>"
                    stroke-width="3" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/>
            </svg>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- CMS Quick Overview Banner -->
    <div class="bg-gradient-to-r from-blue-900 to-indigo-900 rounded-2xl p-6 text-white shadow-lg flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div>
            <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-blue-500/30 text-blue-200 text-xs font-semibold uppercase tracking-wider mb-2">
                <svg class="w-3.5 h-3.5 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg> TrendingTekno CMS v2
            </div>
            <h2 class="text-xl font-bold">Kelola Portal Berita Teknologi</h2>
            <p class="text-sm text-blue-200 mt-1 max-w-xl">
                Tulis artikel terbaru, ulas gadget terkini, atau atur rubrik kategori untuk pembaca setia portal.
            </p>
            <div class="flex items-center gap-6 mt-4 text-xs text-blue-200">
                <div><span class="text-lg font-bold text-white"><?= number_format($totalPosts) ?></span> Berita</div>
                <div class="w-px h-4 bg-blue-700"></div>
                <div><span class="text-lg font-bold text-white"><?= number_format($publishedPosts) ?></span> Tayang</div>
                <div class="w-px h-4 bg-blue-700"></div>
                <div><span class="text-lg font-bold text-white"><?= number_format($totalCategories) ?></span> Kategori</div>
                <div class="w-px h-4 bg-blue-700"></div>
                <div><span class="text-lg font-bold text-white"><?= number_format($totalViews) ?></span> Views</div>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a href="<?= BASE_URL ?>/admin/posts/create"
                class="h-10 px-5 bg-white hover:bg-blue-50 text-blue-950 font-semibold text-sm rounded-xl shadow-md transition-all inline-flex items-center gap-2">
                <svg class="w-4 h-4 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg> Tulis Berita
            </a>
            <a href="<?= BASE_URL ?>/admin/posts"
                class="h-10 px-4 bg-blue-800/60 hover:bg-blue-800 text-white font-medium text-sm rounded-xl border border-blue-700 transition-colors inline-flex items-center">
                Semua Berita
            </a>
        </div>
    </div>

    <!-- Charts row -->
    <div class="grid lg:grid-cols-3 gap-4">

        <!-- Tren publikasi artikel -->
        <div class="lg:col-span-2 bg-white dark:bg-zinc-900 rounded-xl border border-zinc-100 dark:border-zinc-800 p-5"
             x-data="publishTrendChart()"
             x-init="init()">

            <!-- Header + filters -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <div>
                    <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Tren Publikasi Artikel</p>
                    <p class="text-xs text-zinc-400 mt-0.5">Jumlah artikel dibuat per periode</p>
                </div>

                <div class="flex items-center gap-2 flex-wrap">
                    <!-- Filter tabs -->
                    <div class="flex items-center bg-zinc-100 dark:bg-zinc-800 rounded-lg p-0.5 gap-0.5">
                        <?php foreach (['today' => 'Hari ini', 'week' => 'Pekan', 'month' => 'Bulan', 'year' => 'Tahun'] as $key => $label): ?>
                        <button @click="setFilter('<?= $key ?>')"
                                :class="filter === '<?= $key ?>' ? 'bg-white dark:bg-zinc-700 text-zinc-900 dark:text-zinc-100 shadow-sm' : 'text-zinc-500 dark:text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-300'"
                                class="px-2.5 py-1 text-xs font-medium rounded-md transition-all duration-150">
                            <?= $label ?>
                        </button>
                        <?php endforeach; ?>
                        <button @click="setFilter('custom')"
                                :class="filter === 'custom' ? 'bg-white dark:bg-zinc-700 text-zinc-900 dark:text-zinc-100 shadow-sm' : 'text-zinc-500 dark:text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-300'"
                                class="px-2.5 py-1 text-xs font-medium rounded-md transition-all duration-150">
                            Kustom
                        </button>
                    </div>

                    <!-- Custom date range -->
                    <div x-show="filter === 'custom'"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="flex items-center gap-1.5" style="display:none">
                        <input type="date" x-model="dateFrom"
                               class="h-7 px-2 text-xs border border-zinc-200 dark:border-zinc-700 rounded-md bg-white dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        <span class="text-xs text-zinc-400">s/d</span>
                        <input type="date" x-model="dateTo"
                               class="h-7 px-2 text-xs border border-zinc-200 dark:border-zinc-700 rounded-md bg-white dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        <button @click="applyCustom()"
                                class="h-7 px-2.5 text-xs font-medium bg-indigo-600 hover:bg-indigo-700 text-white rounded-md transition-colors">
                            Terapkan
                        </button>
                    </div>
                </div>
            </div>

            <!-- Summary row -->
            <div class="flex items-center gap-4 mb-4">
                <div>
                    <p class="text-2xl font-bold text-zinc-900 dark:text-zinc-100" x-text="total"></p>
                    <p class="text-xs text-zinc-400">Artikel pada periode ini</p>
                </div>
                <div class="flex items-center gap-1 text-xs font-medium"
                     :class="trend >= 0 ? 'text-green-500' : 'text-red-400'">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"
                         :class="trend >= 0 ? '' : 'rotate-180'">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                    </svg>
                    <span x-text="Math.abs(trend) + '% vs periode sebelumnya'"></span>
                </div>
            </div>

            <!-- Bar chart -->
            <div class="flex items-end gap-1.5" style="height:144px">
                <template x-for="(bar, i) in bars" :key="i">
                    <div class="flex-1 flex flex-col items-center gap-1 group" style="height:100%">
                        <div style="flex:1;display:flex;flex-direction:column;justify-content:flex-end;width:100%">
                            <div class="text-center" style="font-size:10px;color:#a1a1aa;opacity:0;transition:opacity .15s" @mouseenter="$el.style.opacity=1" @mouseleave="$el.style.opacity=0" x-text="bar.value"></div>
                            <div :style="'height:' + bar.height + '%;border-radius:4px 4px 0 0;transition:height .4s ease;width:100%;background:' + (bar.current ? '#6366f1' : '#e4e4e7')"
                                 @mouseenter="if(!bar.current) $el.style.background='#818cf8'"
                                 @mouseleave="if(!bar.current) $el.style.background='#e4e4e7'"
                                 class="dark-bar"></div>
                        </div>
                        <span style="font-size:9px;color:#a1a1aa;white-space:nowrap" x-text="bar.label"></span>
                    </div>
                </template>
            </div>
        </div>

        <!-- Right column: Status berita + artikel per kategori -->
        <div class="flex flex-col gap-4">

            <!-- Status berita donut -->
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-100 dark:border-zinc-800 p-5">
                <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 mb-1">Status Berita</p>
                <p class="text-xs text-zinc-400 mb-5">Tayang vs draft vs arsip</p>
                <div class="flex justify-center mb-5">
                    <svg viewBox="0 0 100 100" class="w-32 h-32 -rotate-90">
                        <circle cx="<?= $cx ?>" cy="<?= $cy ?>" r="<?= $r ?>" fill="none" stroke="#e4e4e7" stroke-width="12"/>
                        <circle cx="<?= $cx ?>" cy="<?= $cy ?>" r="<?= $r ?>" fill="none" stroke="#10b981" stroke-width="12"
                            stroke-dasharray="<?= $dashPub ?> <?= $circ ?>" stroke-linecap="round"/>
                        <circle cx="<?= $cx ?>" cy="<?= $cy ?>" r="<?= $r ?>" fill="none" stroke="#f59e0b" stroke-width="12"
                            stroke-dasharray="<?= $dashDrf ?> <?= $circ ?>"
                            stroke-dashoffset="-<?= $dashPub ?>" stroke-linecap="round"/>
                        <circle cx="<?= $cx ?>" cy="<?= $cy ?>" r="<?= $r ?>" fill="none" stroke="#a1a1aa" stroke-width="12"
                            stroke-dasharray="<?= $dashArc ?> <?= $circ ?>"
                            stroke-dashoffset="-<?= round($dashPub + $dashDrf, 2) ?>" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="flex items-center gap-1.5 text-zinc-600 dark:text-zinc-400"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>Tayang</span>
                        <span class="font-semibold text-zinc-900 dark:text-zinc-100"><?= number_format($publishedPosts) ?> <span class="text-zinc-400 font-normal">(<?= $pubPct ?>%)</span></span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="flex items-center gap-1.5 text-zinc-600 dark:text-zinc-400"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>Draft</span>
                        <span class="font-semibold text-zinc-900 dark:text-zinc-100"><?= number_format($draftPosts) ?> <span class="text-zinc-400 font-normal">(<?= $drfPct ?>%)</span></span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="flex items-center gap-1.5 text-zinc-600 dark:text-zinc-400"><span class="w-2.5 h-2.5 rounded-full bg-zinc-400"></span>Arsip</span>
                        <span class="font-semibold text-zinc-900 dark:text-zinc-100"><?= number_format($archivedPosts) ?> <span class="text-zinc-400 font-normal">(<?= $arcPct ?>%)</span></span>
                    </div>
                </div>
            </div>

            <!-- Artikel per kategori -->
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-100 dark:border-zinc-800 p-5 flex-1">
                <div class="flex items-center justify-between mb-4">
                    <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Artikel per Kategori</p>
                    <a href="<?= BASE_URL ?>/admin/categories" class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:underline">Kelola →</a>
                </div>
                <div class="space-y-3">
                    <?php if (empty($categoryStats)): ?>
                    <p class="text-xs text-zinc-400 py-4 text-center">Belum ada kategori</p>
                    <?php else: foreach ($categoryStats as $c): ?>
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs text-zinc-600 dark:text-zinc-400 truncate max-w-[150px] flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full shrink-0" style="background:<?= htmlspecialchars($c['color'] ?: '#0284c7') ?>"></span>
                                <?= htmlspecialchars($c['name']) ?>
                            </span>
                            <span class="text-xs font-medium text-zinc-900 dark:text-zinc-100 shrink-0"><?= (int) $c['total'] ?></span>
                        </div>
                        <div class="w-full bg-zinc-100 dark:bg-zinc-800 rounded-full h-1.5">
                            <div class="h-1.5 rounded-full transition-all duration-500"
                                 style="width:<?= $maxCatPosts ? round(($c['total'] / $maxCatPosts) * 100) : 0 ?>%;background:<?= htmlspecialchars($c['color'] ?: '#0284c7') ?>"></div>
                        </div>
                    </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom row: Berita terbaru + Terpopuler + Aktivitas -->
    <div class="grid lg:grid-cols-3 gap-4">

        <!-- Berita terbaru -->
        <div class="lg:col-span-2 bg-white dark:bg-zinc-900 rounded-xl border border-zinc-100 dark:border-zinc-800 overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-100 dark:border-zinc-800 flex items-center justify-between">
                <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Berita Terbaru</p>
                <a href="<?= BASE_URL ?>/admin/posts" class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:underline">Semua berita →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/60 text-zinc-400 dark:text-zinc-500 text-xs uppercase">
                        <tr>
                            <th class="px-5 py-3 text-left font-medium">Berita</th>
                            <th class="px-5 py-3 text-left font-medium">Kategori</th>
                            <th class="px-5 py-3 text-left font-medium">Status</th>
                            <th class="px-5 py-3 text-right font-medium">Views</th>
                            <th class="px-5 py-3 text-left font-medium">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody id="admin-dash-tbody" class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        <?php foreach ($recentPosts as $p): $badge = $statusBadge[$p['status']] ?? $statusBadge['draft']; ?>
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/40 transition-colors">
                            <td class="px-5 py-3">
                                <a href="<?= BASE_URL ?>/admin/posts/edit?id=<?= (int) $p['id'] ?>" class="block min-w-0 max-w-[320px]">
                                    <p class="font-medium text-zinc-900 dark:text-zinc-100 truncate hover:text-indigo-600 dark:hover:text-indigo-400"><?= htmlspecialchars($p['title']) ?></p>
                                    <p class="text-xs text-zinc-400 truncate">oleh <?= htmlspecialchars($p['author_name'] ?? 'Redaksi') ?></p>
                                </a>
                            </td>
                            <td class="px-5 py-3">
                                <?php if (!empty($p['category_name'])): ?>
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-xs font-medium bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400">
                                    <span class="w-1.5 h-1.5 rounded-full" style="background:<?= htmlspecialchars($p['category_color'] ?: '#0284c7') ?>"></span>
                                    <?= htmlspecialchars($p['category_name']) ?>
                                </span>
                                <?php else: ?>
                                <span class="text-xs text-zinc-400">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium <?= $badge[0] ?>">
                                    <span class="w-1.5 h-1.5 rounded-full <?= $badge[1] ?>"></span>
                                    <?= $badge[2] ?>
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right text-xs font-medium text-zinc-600 dark:text-zinc-400"><?= number_format((int) $p['views']) ?></td>
                            <td class="px-5 py-3 text-xs text-zinc-400"><?= date('d M Y', strtotime($p['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recentPosts)): ?>
                        <tr><td colspan="5" class="px-5 py-8 text-center text-sm text-zinc-400">Belum ada berita</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right column: Terpopuler + Aktivitas -->
        <div class="flex flex-col gap-4">

            <!-- Berita terpopuler -->
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-100 dark:border-zinc-800 p-5">
                <div class="flex items-center justify-between mb-4">
                    <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Berita Terpopuler</p>
                    <span class="text-[10px] text-zinc-400 uppercase tracking-wider">by views</span>
                </div>
                <div class="space-y-3">
                    <?php if (empty($topPosts)): ?>
                    <p class="text-xs text-zinc-400 py-4 text-center">Belum ada data views</p>
                    <?php else: foreach ($topPosts as $i => $t): ?>
                    <div>
                        <div class="flex items-center justify-between mb-1 gap-2">
                            <a href="<?= BASE_URL ?>/admin/posts/edit?id=<?= (int) $t['id'] ?>"
                               class="text-xs text-zinc-600 dark:text-zinc-400 truncate max-w-[170px] hover:text-indigo-600 dark:hover:text-indigo-400">
                                <span class="font-semibold text-zinc-400 mr-1"><?= $i + 1 ?>.</span><?= htmlspecialchars($t['title']) ?>
                            </a>
                            <span class="text-xs font-medium text-zinc-900 dark:text-zinc-100 shrink-0"><?= number_format((int) $t['views']) ?></span>
                        </div>
                        <div class="w-full bg-zinc-100 dark:bg-zinc-800 rounded-full h-1.5">
                            <div class="bg-indigo-500 h-1.5 rounded-full transition-all duration-500"
                                 style="width:<?= round(($t['views'] / $maxTopViews) * 100) ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>

            <!-- Aktivitas terbaru -->
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-100 dark:border-zinc-800 p-5 flex-1">
                <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 mb-4">Aktivitas Terbaru</p>
                <div class="space-y-3">
                    <?php if (empty($recentActivity)): ?>
                    <p class="text-xs text-zinc-400 py-4 text-center">Belum ada aktivitas tercatat</p>
                    <?php else: foreach ($recentActivity as $a):
                        $meta = $activityMeta[$a['action']] ?? $activityDefault;
                    ?>
                    <div class="flex items-start gap-2.5">
                        <div class="w-7 h-7 rounded-full <?= $colorMap[$meta['color']] ?> flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="<?= $meta['icon'] ?>"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-zinc-700 dark:text-zinc-300 leading-snug">
                                <strong><?= htmlspecialchars($a['actor']) ?></strong> <?= $meta['text'] ?>
                            </p>
                            <p class="text-[10px] text-zinc-400 mt-0.5"><?= dashTimeAgo($a['created_at']) ?></p>
                        </div>
                    </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const statsGrid = document.getElementById('admin-dash-stats');
    if (statsGrid) {
        const cardHTML = `
        <div class="bg-white dark:bg-zinc-900 rounded-xl p-5 border border-zinc-100 dark:border-zinc-800">
            <div class="flex items-start justify-between mb-3">
                <div class="skeleton-base w-9 h-9 rounded-lg"></div>
                <div class="skeleton-base h-5 w-24 rounded-full"></div>
            </div>
            <div class="skeleton-base h-7 w-16 rounded mb-1"></div>
            <div class="skeleton-base h-3 w-24 rounded mb-3"></div>
            <div class="skeleton-base h-10 w-full rounded"></div>
        </div>`;
        const saved = statsGrid.innerHTML;
        statsGrid.innerHTML = cardHTML.repeat(4);
        setTimeout(() => { statsGrid.innerHTML = saved; }, 600);
    }
    const tbody = document.getElementById('admin-dash-tbody');
    if (tbody) {
        const rowHTML = `
        <tr>
            <td class="px-5 py-3">
                <div class="skeleton-base h-3 w-48 rounded mb-1"></div>
                <div class="skeleton-base h-2.5 w-28 rounded"></div>
            </td>
            <td class="px-5 py-3"><div class="skeleton-base h-5 w-20 rounded-full"></div></td>
            <td class="px-5 py-3"><div class="skeleton-base h-5 w-16 rounded-full"></div></td>
            <td class="px-5 py-3"><div class="skeleton-base h-3 w-8 rounded ml-auto"></div></td>
            <td class="px-5 py-3"><div class="skeleton-base h-3 w-20 rounded"></div></td>
        </tr>`;
        const savedTbody = tbody.innerHTML;
        tbody.innerHTML = rowHTML.repeat(5);
        setTimeout(() => { tbody.innerHTML = savedTbody; }, 600);
    }
});
</script>

<script>
// Dataset tren publikasi dari server (data nyata dari tabel posts)
const publishTrend = <?= json_encode($publishTrend) ?>;
const dashBase     = <?= json_encode(rtrim(BASE_URL, '/')) ?>;

function publishTrendChart() {
    return {
        filter: publishTrend.active || 'year',
        bars: [],
        total: 0,
        trend: 0,
        dateFrom: publishTrend.from || '',
        dateTo: publishTrend.to || '',

        init() { this.render(this.filter); },

        setFilter(f) {
            this.filter = f;
            if (f !== 'custom') this.render(f);
        },

        applyCustom() {
            if (!this.dateFrom || !this.dateTo) {
                alert('Pilih tanggal mulai dan akhir terlebih dahulu.');
                return;
            }
            window.location.href = dashBase + '/admin/dashboard?from=' + encodeURIComponent(this.dateFrom) + '&to=' + encodeURIComponent(this.dateTo);
        },

        render(key) {
            const ds = (publishTrend.datasets || {})[key] || { labels: [], data: [] };
            const max = Math.max(...ds.data, 1);
            const currentIdx = key === 'year'  ? new Date().getMonth() :
                               key === 'week'  ? (new Date().getDay() || 7) - 1 :
                               key === 'today' ? Math.floor(new Date().getHours() / 3) : -1;
            this.bars = ds.data.map((v, i) => ({
                value: v,
                label: ds.labels[i],
                height: Math.round((v / max) * 100),
                current: i === currentIdx,
            }));
            this.total = ds.data.reduce((a, b) => a + b, 0);
            const half = Math.floor(ds.data.length / 2);
            const prev = ds.data.slice(0, half).reduce((a, b) => a + b, 0);
            const curr = ds.data.slice(half).reduce((a, b) => a + b, 0);
            this.trend = prev > 0 ? Math.round(((curr - prev) / prev) * 100) : (curr > 0 ? 100 : 0);
        }
    };
}
</script>

<style>
.dark .dark-bar[style*="background:#e4e4e7"] { background: #3f3f46 !important; }
</style>
