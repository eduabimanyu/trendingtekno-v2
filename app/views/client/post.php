<?php
$p         = $post ?? [];
$related   = $relatedPosts ?? [];
$trending  = $trendingPosts ?? [];
$cats      = $categories ?? [];
$postTags  = $p['tags'] ?? [];
$fullUrl   = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$shareText = urlencode($p['title'] . ' - TrendingTekno');
?>

<div class="fade-in max-w-7xl mx-auto px-4 sm:px-6 py-8" x-data="{ copied: false }">

    <!-- Breadcrumbs -->
    <nav class="flex items-center gap-2 text-xs text-zinc-400 mb-6 flex-wrap">
        <a href="<?= BASE_URL ?>/" class="hover:text-blue-600 transition-colors">Beranda</a>
        <span>/</span>
        <?php if (!empty($p['category_name'])): ?>
        <a href="<?= BASE_URL ?>/category/<?= htmlspecialchars($p['category_slug']) ?>" class="hover:text-blue-600 transition-colors" style="color: <?= htmlspecialchars($p['category_color'] ?? '#0284c7') ?>">
            <?= htmlspecialchars($p['category_name']) ?>
        </a>
        <span>/</span>
        <?php endif; ?>
        <span class="text-zinc-600 dark:text-zinc-300 truncate max-w-md"><?= htmlspecialchars($p['title']) ?></span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        
        <!-- Left: Main Article Body (8 cols) -->
        <main class="lg:col-span-8 space-y-8">
            
            <!-- Article Header -->
            <header class="space-y-4">
                <?php if (!empty($p['category_name'])): ?>
                <a href="<?= BASE_URL ?>/category/<?= htmlspecialchars($p['category_slug']) ?>"
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider text-white shadow-xs"
                    style="background-color: <?= htmlspecialchars($p['category_color'] ?? '#0284c7') ?>">
                    <?= htmlspecialchars($p['category_name']) ?>
                </a>
                <?php endif; ?>

                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold font-heading text-zinc-900 dark:text-white leading-tight">
                    <?= htmlspecialchars($p['title']) ?>
                </h1>

                <?php if (!empty($p['excerpt'])): ?>
                <p class="text-base sm:text-lg text-zinc-600 dark:text-zinc-300 font-dmsans leading-relaxed">
                    <?= htmlspecialchars($p['excerpt']) ?>
                </p>
                <?php endif; ?>

                <!-- Author & Meta bar -->
                <div class="pt-4 border-t border-b border-zinc-200 dark:border-zinc-800 py-3 flex flex-wrap items-center justify-between gap-4 text-xs text-zinc-500 dark:text-zinc-400">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center text-white font-bold text-sm">
                            <?= strtoupper(substr($p['author_name'] ?? 'R', 0, 1)) ?>
                        </div>
                        <div>
                            <p class="font-bold text-zinc-900 dark:text-zinc-100 text-sm"><?= htmlspecialchars($p['author_name'] ?? 'Redaksi TrendingTekno') ?></p>
                            <p class="text-[11px] text-zinc-400"><?= date('l, d F Y - H:i', strtotime($p['published_at'] ?? $p['created_at'])) ?> WIB</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="inline-flex items-center gap-1 bg-zinc-100 dark:bg-zinc-800 px-2.5 py-1 rounded-md">
                            <svg class="w-3.5 h-3.5 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <?= (int) ($p['reading_time'] ?? 3) ?> min baca
                        </span>
                        <span class="inline-flex items-center gap-1 bg-zinc-100 dark:bg-zinc-800 px-2.5 py-1 rounded-md">
                            <svg class="w-3.5 h-3.5 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <?= number_format((int) ($p['views'] ?? 0)) ?> views
                        </span>
                    </div>
                </div>
            </header>

            <!-- Featured Image -->
            <?php if (!empty($p['thumbnail'])): ?>
            <figure class="rounded-2xl overflow-hidden border border-zinc-200 dark:border-zinc-800 bg-zinc-100 dark:bg-zinc-900 shadow-sm">
                <img src="<?= BASE_URL . '/' . htmlspecialchars($p['thumbnail']) ?>" alt="<?= htmlspecialchars(!empty($p['thumbnail_alt']) ? $p['thumbnail_alt'] : $p['title']) ?>"
                    class="w-full max-h-[480px] object-cover">
                <?php if (!empty($p['thumbnail_caption'])): ?>
                <figcaption class="px-4 py-2 text-xs text-zinc-500 dark:text-zinc-400 bg-white dark:bg-zinc-900"><?= htmlspecialchars($p['thumbnail_caption']) ?></figcaption>
                <?php endif; ?>
            </figure>
            <?php endif; ?>

            <!-- Article Content (Rich HTML) -->
            <article class="article-content text-zinc-800 dark:text-zinc-200 text-base sm:text-lg leading-relaxed space-y-4">
                <?= $p['content'] ?>
            </article>

            <!-- Tags Section -->
            <?php if (!empty($postTags)): ?>
            <div class="pt-6 border-t border-zinc-200 dark:border-zinc-800 flex items-center gap-2 flex-wrap">
                <span class="text-xs font-bold uppercase tracking-wider text-zinc-400 mr-2">Topik:</span>
                <?php foreach ($postTags as $tag): ?>
                <a href="<?= BASE_URL ?>/tag/<?= htmlspecialchars($tag['slug']) ?>"
                    class="px-3 py-1 rounded-lg bg-zinc-100 hover:bg-zinc-200 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-zinc-700 dark:text-zinc-300 font-mono text-xs transition-colors">
                    #<?= htmlspecialchars($tag['name']) ?>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Social Share Bar -->
            <div class="p-4 rounded-xl bg-zinc-50 dark:bg-zinc-900/60 border border-zinc-200 dark:border-zinc-800 flex flex-col sm:flex-row items-center justify-between gap-4">
                <span class="text-xs font-bold uppercase tracking-wider text-zinc-600 dark:text-zinc-300 flex items-center gap-2">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg> Bagikan Berita Ini:
                </span>
                
                <div class="flex items-center gap-2">
                    <!-- WhatsApp -->
                    <a href="https://api.whatsapp.com/send?text=<?= $shareText ?>%20<?= urlencode($fullUrl) ?>" target="_blank" rel="noopener"
                        class="h-8 px-3 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium flex items-center gap-1.5 transition">
                        <span>WhatsApp</span>
                    </a>
                    <!-- X / Twitter -->
                    <a href="https://twitter.com/intent/tweet?text=<?= $shareText ?>&url=<?= urlencode($fullUrl) ?>" target="_blank" rel="noopener"
                        class="h-8 px-3 rounded-lg bg-black hover:bg-zinc-800 text-white text-xs font-medium flex items-center gap-1.5 transition">
                        <span>X</span>
                    </a>
                    <!-- Facebook -->
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($fullUrl) ?>" target="_blank" rel="noopener"
                        class="h-8 px-3 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium flex items-center gap-1.5 transition">
                        <span>Facebook</span>
                    </a>
                    <!-- Copy Link -->
                    <button @click="navigator.clipboard.writeText('<?= $fullUrl ?>'); copied = true; setTimeout(() => copied = false, 2500)"
                        class="h-8 px-3 rounded-lg bg-zinc-200 hover:bg-zinc-300 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-zinc-800 dark:text-zinc-200 text-xs font-medium flex items-center gap-1.5 transition">
                        <span x-text="copied ? 'Tersalin! ✓' : 'Salin Link'"></span>
                    </button>
                </div>
            </div>

            <!-- Author Bio Box -->
            <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xs flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center text-white font-extrabold text-xl shrink-0">
                    <?= strtoupper(substr($p['author_name'] ?? 'T', 0, 1)) ?>
                </div>
                <div>
                    <h4 class="font-bold text-base text-zinc-900 dark:text-zinc-100"><?= htmlspecialchars($p['author_name'] ?? 'Redaksi TrendingTekno') ?></h4>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5 leading-relaxed">
                        Tim redaksi TrendingTekno yang mengulas dinamika teknologi, kecerdasan buatan, gadget, dan industri digital terkini di Indonesia dan mancanegara.
                    </p>
                </div>
            </div>

            <!-- Related Articles -->
            <?php if (!empty($related)): ?>
            <div class="pt-8 space-y-6">
                <h3 class="text-lg font-bold font-heading text-zinc-900 dark:text-white pb-3 border-b border-zinc-200 dark:border-zinc-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg> Berita Terkait
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <?php foreach ($related as $rel): ?>
                    <article class="group bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl overflow-hidden hover:shadow-md transition flex flex-col">
                        <div class="aspect-video w-full bg-zinc-100 dark:bg-zinc-800 overflow-hidden">
                            <?php if (!empty($rel['thumbnail'])): ?>
                            <img src="<?= BASE_URL . '/' . htmlspecialchars($rel['thumbnail']) ?>" alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-zinc-400">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-3.5 flex-1 flex flex-col justify-between space-y-2">
                            <h4 class="text-xs font-bold font-heading text-zinc-900 dark:text-zinc-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 line-clamp-2 leading-snug">
                                <a href="<?= BASE_URL ?>/post/<?= htmlspecialchars($rel['slug']) ?>">
                                    <?= htmlspecialchars($rel['title']) ?>
                                </a>
                            </h4>
                            <p class="text-[10px] text-zinc-400"><?= date('d M Y', strtotime($rel['published_at'] ?? $rel['created_at'])) ?></p>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Komentar Pembaca + Captcha -->
            <?php include 'app/views/components/client/comments.php'; ?>

        </main>

        <!-- Right: Sidebar (4 cols) -->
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
                        <svg class="w-4.5 h-4.5 text-rose-500" style="width:1.1rem;height:1.1rem" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/></svg> Berita Populer
                    </h3>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-400">Trending</span>
                </div>

                <div class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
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
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Categories Card -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-5 shadow-xs">
                <h3 class="text-sm font-bold font-heading text-zinc-900 dark:text-white mb-3">Kategori Berita</h3>
                <div class="space-y-2">
                    <?php foreach ($cats as $cat): ?>
                    <a href="<?= BASE_URL ?>/category/<?= htmlspecialchars($cat['slug']) ?>"
                        class="flex items-center justify-between p-2 rounded-lg hover:bg-zinc-50 dark:hover:bg-zinc-800/50 text-xs transition-colors">
                        <span class="font-medium text-zinc-700 dark:text-zinc-300 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full" style="background-color: <?= htmlspecialchars($cat['color'] ?? '#0284c7') ?>"></span>
                            <?= htmlspecialchars($cat['name']) ?>
                        </span>
                        <span class="text-[11px] text-zinc-400 font-mono"><?= (int) ($cat['total_posts'] ?? 0) ?></span>
                    </a>
                    <?php endforeach; ?>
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

<style>
/* Clean Article Typography */
.article-content p {
    margin-bottom: 1.25rem;
    line-height: 1.8;
}
.article-content h2 {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1.5rem;
    font-weight: 800;
    margin-top: 2rem;
    margin-bottom: 0.85rem;
    color: inherit;
}
.article-content h3 {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1.25rem;
    font-weight: 700;
    margin-top: 1.75rem;
    margin-bottom: 0.75rem;
    color: inherit;
}
.article-content ul, .article-content ol {
    margin-bottom: 1.25rem;
    padding-left: 1.5rem;
}
.article-content ul { list-style-type: disc; }
.article-content ol { list-style-type: decimal; }
.article-content li { margin-bottom: 0.4rem; }
.article-content blockquote {
    border-left: 4px solid #3b82f6;
    padding-left: 1rem;
    font-style: italic;
    color: #71717a;
    margin: 1.5rem 0;
}
.article-content a {
    color: #2563eb;
    text-decoration: underline;
}
.article-content pre, .article-content code {
    font-family: monospace;
    background: #18181b;
    color: #e4e4e7;
    border-radius: 0.5rem;
    padding: 0.2rem 0.4rem;
}
.article-content pre {
    padding: 1rem;
    overflow-x: auto;
    margin: 1.5rem 0;
}
.article-content img {
    border-radius: 0.75rem;
    margin: 1.5rem 0;
}
</style>
