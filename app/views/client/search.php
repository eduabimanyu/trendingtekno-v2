<?php
$q          = $query ?? '';
$postList   = $posts ?? [];
$total      = $totalPosts ?? 0;
$page       = $currentPage ?? 1;
$totalPages = $totalPages ?? 1;
?>

<div class="fade-in max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-8">

    <!-- Search Box Header -->
    <div class="p-8 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-xs space-y-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-zinc-400 mb-1">
                <a href="<?= BASE_URL ?>/" class="hover:underline">Beranda</a>
                <span>/</span>
                <span>Pencarian</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold font-heading text-zinc-900 dark:text-white flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg> Pencarian Berita Teknologi
            </h1>
        </div>

        <form action="<?= BASE_URL ?>/search" method="GET" class="flex gap-2 max-w-2xl">
            <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" required placeholder="Ketik kata kunci berita, misal: AI, iPhone, Android..."
                class="flex-1 h-11 px-4 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-xl text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
            <button type="submit" class="h-11 px-6 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
                Cari
            </button>
        </form>

        <?php if (!empty($q)): ?>
        <p class="text-xs text-zinc-500 dark:text-zinc-400">
            Ditemukan <strong class="text-zinc-900 dark:text-zinc-100"><?= number_format($total) ?></strong> berita untuk kata kunci <span class="text-blue-600 dark:text-blue-400 font-semibold">"<?= htmlspecialchars($q) ?>"</span>
        </p>
        <?php endif; ?>
    </div>

    <!-- Results Grid -->
    <?php if (empty($postList)): ?>
    <div class="text-center py-16 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl text-zinc-400 space-y-2">
        <p class="text-base font-semibold text-zinc-600 dark:text-zinc-300">Tidak ada berita yang cocok</p>
        <p class="text-xs">Coba gunakan kata kunci yang lebih umum atau periksa ejaan Anda.</p>
    </div>
    <?php else: ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($postList as $post): ?>
        <article class="group bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl overflow-hidden shadow-xs hover:shadow-md transition flex flex-col">
            <div class="aspect-video w-full bg-zinc-100 dark:bg-zinc-800 overflow-hidden relative">
                <?php if (!empty($post['thumbnail'])): ?>
                <img src="<?= BASE_URL . '/' . htmlspecialchars($post['thumbnail']) ?>" alt=""
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                <?php else: ?>
                <div class="w-full h-full flex items-center justify-center text-zinc-300 dark:text-zinc-700">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </div>
                <?php endif; ?>

                <?php if (!empty($post['category_name'])): ?>
                <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider text-white shadow-sm"
                    style="background-color: <?= htmlspecialchars($post['category_color'] ?? '#0284c7') ?>">
                    <?= htmlspecialchars($post['category_name']) ?>
                </span>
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

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="pt-6 flex items-center justify-center gap-2">
        <?php if ($page > 1): ?>
        <a href="?q=<?= urlencode($q) ?>&page=<?= $page - 1 ?>" class="h-9 px-4 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-xs font-semibold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-200 inline-flex items-center">
            &larr; Sebelumnya
        </a>
        <?php endif; ?>

        <span class="text-xs text-zinc-400 px-3">Halaman <?= $page ?> dari <?= $totalPages ?></span>

        <?php if ($page < $totalPages): ?>
        <a href="?q=<?= urlencode($q) ?>&page=<?= $page + 1 ?>" class="h-9 px-4 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-xs font-semibold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-200 inline-flex items-center">
            Selanjutnya &rarr;
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php endif; ?>

</div>
