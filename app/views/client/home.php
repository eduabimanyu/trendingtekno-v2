<?php
$featured = $featuredPosts ?? [];
$mainHero = $featured[0] ?? null;
$subHeros = array_slice($featured, 1, 3);

$trending = $trendingPosts ?? [];
$latest   = $latestPosts ?? [];
$cats     = $categories ?? [];
$tags     = $popularTags ?? [];
?>

<div class="fade-in max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-12">

    <!-- ── 1. HERO SECTION: FEATURED STORIES ── -->
    <?php if ($mainHero): ?>
    <section>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <!-- Big Main Hero (8 cols) -->
            <div class="lg:col-span-7 xl:col-span-8 flex flex-col">
                <article class="relative group rounded-2xl overflow-hidden bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-md flex-1 flex flex-col justify-end min-h-[380px] sm:min-h-[460px]">
                    <!-- Background / Thumbnail -->
                    <?php if (!empty($mainHero['thumbnail'])): ?>
                    <img src="<?= BASE_URL . '/' . htmlspecialchars($mainHero['thumbnail']) ?>" alt="<?= htmlspecialchars($mainHero['title']) ?>"
                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out opacity-85">
                    <?php else: ?>
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-900 via-indigo-950 to-zinc-950 flex items-center justify-center opacity-90">
                        <svg class="w-24 h-24 opacity-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                    <?php endif; ?>

                    <!-- Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-transparent"></div>

                    <!-- Hero Content -->
                    <div class="relative p-6 sm:p-8 space-y-3 z-10">
                        <div class="flex items-center gap-2">
                            <?php if (!empty($mainHero['category_name'])): ?>
                            <a href="<?= BASE_URL ?>/category/<?= htmlspecialchars($mainHero['category_slug']) ?>"
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider text-white shadow-sm"
                                style="background-color: <?= htmlspecialchars($mainHero['category_color'] ?? '#0284c7') ?>">
                                <?= htmlspecialchars($mainHero['category_name']) ?>
                            </a>
                            <?php endif; ?>
                            <span class="text-xs text-zinc-300 font-medium">&bull; <?= (int) ($mainHero['reading_time'] ?? 3) ?> min read</span>
                        </div>

                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold font-heading text-white leading-tight group-hover:text-blue-300 transition-colors">
                            <a href="<?= BASE_URL ?>/post/<?= htmlspecialchars($mainHero['slug']) ?>">
                                <?= htmlspecialchars($mainHero['title']) ?>
                            </a>
                        </h2>

                        <?php if (!empty($mainHero['excerpt'])): ?>
                        <p class="text-sm text-zinc-300 line-clamp-2 max-w-2xl leading-relaxed">
                            <?= htmlspecialchars($mainHero['excerpt']) ?>
                        </p>
                        <?php endif; ?>

                        <div class="flex items-center gap-3 pt-2 text-xs text-zinc-400">
                            <span class="text-white font-medium"><?= htmlspecialchars($mainHero['author_name'] ?? 'Redaksi') ?></span>
                            <span>&bull;</span>
                            <span><?= date('d M Y', strtotime($mainHero['published_at'] ?? $mainHero['created_at'])) ?></span>
                            <span>&bull;</span>
                            <span class="inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <?= number_format((int) ($mainHero['views'] ?? 0)) ?>
                            </span>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Sub Featured Column (5 cols / 4 cols) -->
            <div class="lg:col-span-5 xl:col-span-4 flex flex-col justify-between gap-4">
                <?php if (empty($subHeros)): ?>
                <div class="bg-zinc-50 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-6 text-center text-zinc-400 flex items-center justify-center flex-1">
                    <p class="text-xs">Tulis lebih banyak artikel untuk mengisi sorotan berita!</p>
                </div>
                <?php else: ?>
                <?php foreach ($subHeros as $sub): ?>
                <article class="group relative bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-3.5 shadow-xs hover:border-blue-500/50 dark:hover:border-blue-500/50 transition-all flex gap-3.5 items-center">
                    <div class="w-24 h-24 sm:w-28 sm:h-24 rounded-lg bg-zinc-100 dark:bg-zinc-800 shrink-0 overflow-hidden relative">
                        <?php if (!empty($sub['thumbnail'])): ?>
                        <img src="<?= BASE_URL . '/' . htmlspecialchars($sub['thumbnail']) ?>" alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-zinc-300 dark:text-zinc-700 bg-zinc-100 dark:bg-zinc-800">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="min-w-0 flex-1 space-y-1">
                        <?php if (!empty($sub['category_name'])): ?>
                        <span class="text-[10px] font-bold uppercase tracking-wider" style="color: <?= htmlspecialchars($sub['category_color'] ?? '#0284c7') ?>">
                            <?= htmlspecialchars($sub['category_name']) ?>
                        </span>
                        <?php endif; ?>
                        <h3 class="text-sm font-bold font-heading text-zinc-900 dark:text-zinc-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 line-clamp-2 leading-snug transition-colors">
                            <a href="<?= BASE_URL ?>/post/<?= htmlspecialchars($sub['slug']) ?>">
                                <?= htmlspecialchars($sub['title']) ?>
                            </a>
                        </h3>
                        <p class="text-[11px] text-zinc-400">
                            <?= date('d M Y', strtotime($sub['published_at'] ?? $sub['created_at'])) ?> &bull; <?= (int) ($sub['reading_time'] ?? 3) ?> min
                        </p>
                    </div>
                </article>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ── 2. CATEGORY QUICK PILLS ── -->
    <section class="border-y border-zinc-200 dark:border-zinc-800/80 py-4 flex items-center gap-2 overflow-x-auto no-scrollbar">
        <span class="text-xs font-bold uppercase tracking-wider text-zinc-400 shrink-0 mr-2 flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg> Topik:
        </span>
        <a href="<?= BASE_URL ?>/" class="px-3 py-1.5 rounded-full text-xs font-medium bg-zinc-900 text-white dark:bg-white dark:text-zinc-900 shrink-0">
            Semua Berita
        </a>
        <?php foreach ($cats as $cat): ?>
        <a href="<?= BASE_URL ?>/category/<?= htmlspecialchars($cat['slug']) ?>"
            class="px-3 py-1.5 rounded-full text-xs font-medium bg-zinc-100 hover:bg-zinc-200 dark:bg-zinc-900 dark:hover:bg-zinc-800 text-zinc-700 dark:text-zinc-300 shrink-0 transition-colors flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full" style="background-color: <?= htmlspecialchars($cat['color'] ?? '#0284c7') ?>"></span>
            <?= htmlspecialchars($cat['name']) ?>
        </a>
        <?php endforeach; ?>
    </section>

    <!-- ── BANNER IKLAN: ATAS BERANDA ── -->
    <?php
    $adsSlot = 'home_top';
    include 'app/views/components/client/ads.php';
    ?>

    <!-- ── 3. MAIN CONTENT: LATEST NEWS + TRENDING SIDEBAR ── -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left: Latest News Stream (8 cols) -->
        <div class="lg:col-span-8 space-y-8">
            <div class="flex items-center justify-between pb-3 border-b border-zinc-200 dark:border-zinc-800">
                <h2 class="text-xl font-bold font-heading text-zinc-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg> Berita Terbaru
                </h2>
                <span class="text-xs text-zinc-400">Update berkala dunia tekno</span>
            </div>

            <?php if (empty($latest)): ?>
            <div class="text-center py-12 text-zinc-400 bg-zinc-50 dark:bg-zinc-900/40 rounded-2xl border border-zinc-200 dark:border-zinc-800">
                <p class="text-sm">Belum ada berita yang dipublikasikan.</p>
            </div>
            <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <?php foreach ($latest as $post): ?>
                <article class="group bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl overflow-hidden shadow-xs hover:shadow-md transition flex flex-col">
                    <div class="aspect-video w-full bg-zinc-100 dark:bg-zinc-800 relative overflow-hidden">
                        <?php if (!empty($post['thumbnail'])): ?>
                        <img src="<?= BASE_URL . '/' . htmlspecialchars($post['thumbnail']) ?>" alt=""
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-zinc-300 dark:text-zinc-700">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($post['category_name'])): ?>
                        <a href="<?= BASE_URL ?>/category/<?= htmlspecialchars($post['category_slug']) ?>"
                            class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider text-white shadow-sm"
                            style="background-color: <?= htmlspecialchars($post['category_color'] ?? '#0284c7') ?>">
                            <?= htmlspecialchars($post['category_name']) ?>
                        </a>
                        <?php endif; ?>
                    </div>

                    <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                        <div class="space-y-2">
                            <h3 class="text-base font-bold font-heading text-zinc-900 dark:text-zinc-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 line-clamp-2 leading-snug transition-colors">
                                <a href="<?= BASE_URL ?>/post/<?= htmlspecialchars($post['slug']) ?>">
                                    <?= htmlspecialchars($post['title']) ?>
                                </a>
                            </h3>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 line-clamp-2 leading-relaxed">
                                <?= htmlspecialchars($post['excerpt'] ?? '') ?>
                            </p>
                        </div>

                        <div class="pt-2 border-t border-zinc-100 dark:border-zinc-800/60 flex items-center justify-between text-[11px] text-zinc-400">
                            <span><?= date('d M Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
                            <span class="inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <?= number_format((int) ($post['views'] ?? 0)) ?>
                            </span>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- ── IKLAN DALAM DAFTAR BERITA ── -->
            <?php
            $adsSlot    = 'home_inline';
            $adsVariant = 'inline';
            include 'app/views/components/client/ads.php';
            ?>

            <!-- ── AI SECTION HIGHLIGHT ── -->
            <?php if (!empty($aiPosts)): ?>
            <div class="pt-6 space-y-6">
                <div class="flex items-center justify-between pb-3 border-b border-zinc-200 dark:border-zinc-800">
                    <div class="flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full bg-purple-600"></span>
                        <h2 class="text-xl font-bold font-heading text-zinc-900 dark:text-white">
                            Artificial Intelligence & Software
                        </h2>
                    </div>
                    <a href="<?= BASE_URL ?>/category/artificial-intelligence" class="text-xs font-semibold text-purple-600 dark:text-purple-400 hover:underline">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php foreach ($aiPosts as $post): ?>
                    <article class="group bg-zinc-50 dark:bg-zinc-900/60 border border-zinc-200 dark:border-zinc-800 rounded-xl p-3 flex gap-3 items-center hover:border-purple-500/50 transition">
                        <div class="w-20 h-20 rounded-lg overflow-hidden bg-zinc-200 dark:bg-zinc-800 shrink-0">
                            <?php if (!empty($post['thumbnail'])): ?>
                            <img src="<?= BASE_URL . '/' . htmlspecialchars($post['thumbnail']) ?>" alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-zinc-300 dark:text-zinc-700">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h4 class="text-xs font-bold text-zinc-900 dark:text-zinc-100 group-hover:text-purple-600 dark:group-hover:text-purple-400 line-clamp-2 leading-snug">
                                <a href="<?= BASE_URL ?>/post/<?= htmlspecialchars($post['slug']) ?>">
                                    <?= htmlspecialchars($post['title']) ?>
                                </a>
                            </h4>
                            <p class="text-[10px] text-zinc-400 mt-1"><?= date('d M Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></p>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Right: Trending / Sidebar (4 cols) -->
        <aside class="lg:col-span-4 space-y-8">

            <!-- ── IKLAN SIDEBAR ATAS ── -->
            <?php
            $adsSlot    = 'sidebar_top';
            $adsVariant = 'sidebar';
            include 'app/views/components/client/ads.php';
            ?>

            <!-- Trending Numbered Stories -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-5 shadow-xs">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-zinc-100 dark:border-zinc-800">
                    <h3 class="text-base font-bold font-heading text-zinc-900 dark:text-white flex items-center gap-2">
                        <svg class="w-4.5 h-4.5 text-rose-500" style="width:1.1rem;height:1.1rem" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/></svg> Paling Trending
                    </h3>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-400">Populer</span>
                </div>

                <div class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
                    <?php if (empty($trending)): ?>
                    <p class="text-xs text-zinc-400 py-4 text-center">Belum ada data berita trending.</p>
                    <?php else: ?>
                    <?php foreach ($trending as $index => $item): ?>
                    <div class="py-3.5 first:pt-0 last:pb-0 flex items-start gap-3.5 group">
                        <span class="text-2xl font-black font-heading text-zinc-300 dark:text-zinc-700 group-hover:text-blue-600 transition-colors leading-none shrink-0 w-8">
                            <?= sprintf('%02d', $index + 1) ?>
                        </span>
                        <div class="min-w-0 flex-1 space-y-1">
                            <?php if (!empty($item['category_name'])): ?>
                            <span class="text-[10px] font-bold uppercase tracking-wider" style="color: <?= htmlspecialchars($item['category_color'] ?? '#0284c7') ?>">
                                <?= htmlspecialchars($item['category_name']) ?>
                            </span>
                            <?php endif; ?>
                            <h4 class="text-xs font-bold font-heading text-zinc-900 dark:text-zinc-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 line-clamp-2 leading-snug transition-colors">
                                <a href="<?= BASE_URL ?>/post/<?= htmlspecialchars($item['slug']) ?>">
                                    <?= htmlspecialchars($item['title']) ?>
                                </a>
                            </h4>
                            <div class="flex items-center gap-2 text-[10px] text-zinc-400">
                                <span><?= number_format((int)($item['views'] ?? 0)) ?> views</span>
                                <span>&bull;</span>
                                <span><?= (int)($item['reading_time'] ?? 3) ?> min</span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tag Cloud Card -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-5 shadow-xs">
                <h3 class="text-sm font-bold font-heading text-zinc-900 dark:text-white mb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg> Topik Populer
                </h3>
                <div class="flex flex-wrap gap-1.5">
                    <?php foreach ($tags as $tag): ?>
                    <a href="<?= BASE_URL ?>/tag/<?= htmlspecialchars($tag['slug']) ?>"
                        class="px-2.5 py-1 rounded-lg bg-zinc-100 hover:bg-zinc-200 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-zinc-700 dark:text-zinc-300 text-xs font-mono transition-colors">
                        #<?= htmlspecialchars($tag['name']) ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Ad / Promo Box -->
            <div class="rounded-2xl bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 p-6 text-white text-center shadow-md space-y-3">
                <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur-md mx-auto flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h4 class="font-bold font-heading text-lg leading-tight">TrendingTekno v2</h4>
                <p class="text-xs text-blue-100 leading-relaxed">
                    Liputan mendalam gadget, AI, dan masa depan teknologi dunia setiap hari.
                </p>
                <div class="pt-2">
                    <a href="<?= BASE_URL ?>/about" class="inline-block px-4 py-2 bg-white text-blue-900 font-semibold text-xs rounded-xl shadow-sm hover:bg-blue-50 transition-colors">
                        Tentang Redaksi &rarr;
                    </a>
                </div>
            </div>

            <!-- ── IKLAN SIDEBAR BAWAH ── -->
            <?php
            $adsSlot    = 'sidebar_bottom';
            $adsVariant = 'sidebar';
            include 'app/views/components/client/ads.php';
            ?>

        </aside>
    </div>
</div>
