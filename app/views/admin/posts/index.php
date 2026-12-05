<?php
$postList     = $posts ?? [];
$catList      = $categories ?? [];
$total        = $totalPosts ?? 0;
$page         = $currentPage ?? 1;
$totalPages   = $totalPages ?? 1;
$statusFilter = $filterStatus ?? '';
$catFilter    = $filterCat ?? 0;
$searchFilter = $filterSearch ?? '';
?>

<div class="fade-in" x-data="postsPage()">
    <!-- Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold font-heading text-zinc-900 dark:text-zinc-100 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </div>
                Manajemen Berita & Artikel
            </h1>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                Kelola artikel, berita teknologi terkini, ulasan gadget, dan panduan
            </p>
        </div>
        <a href="<?= BASE_URL ?>/admin/posts/create"
            class="inline-flex items-center gap-2 h-9 px-4 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg shadow-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Tulis Berita Baru
        </a>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl shadow-sm mb-6 p-4">
        <form method="GET" action="<?= BASE_URL ?>/admin/posts" class="flex flex-col md:flex-row items-center gap-3">
            <div class="relative w-full md:w-72">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-400 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                </svg>
                <input type="text" name="search" value="<?= htmlspecialchars($searchFilter) ?>" placeholder="Cari judul atau ringkasan…"
                    class="w-full h-9 pl-9 pr-3 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
            </div>

            <div class="w-full md:w-52">
                <select name="category" class="w-full h-9 px-3 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($catList as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $catFilter == $c['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="w-full md:w-44">
                <select name="status" class="w-full h-9 px-3 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    <option value="">Semua Status</option>
                    <option value="published" <?= $statusFilter === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= $statusFilter === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="archived" <?= $statusFilter === 'archived' ? 'selected' : '' ?>>Archived</option>
                </select>
            </div>

            <div class="flex items-center gap-2 w-full md:w-auto">
                <button type="submit" class="h-9 px-4 bg-zinc-900 hover:bg-black dark:bg-zinc-100 dark:hover:bg-white text-white dark:text-zinc-900 text-sm font-medium rounded-lg transition-colors">
                    Filter
                </button>
                <?php if ($searchFilter || $catFilter || $statusFilter): ?>
                <a href="<?= BASE_URL ?>/admin/posts" class="h-9 px-3 text-sm text-zinc-500 hover:text-zinc-800 dark:hover:text-zinc-200 inline-flex items-center">
                    Reset
                </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Posts Table -->
    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-100 dark:border-zinc-800 flex items-center justify-between">
            <span class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">Daftar Artikel</span>
            <span class="text-xs bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400 font-medium px-2.5 py-1 rounded-full">
                Total: <?= $total ?> artikel
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-50/50 dark:bg-zinc-800/40 text-xs text-zinc-500 uppercase tracking-wider border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-5 py-3.5">Artikel</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Penulis</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Views</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    <?php if (empty($postList)): ?>
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-zinc-500 dark:text-zinc-400">
                            Tidak ada artikel yang ditemukan. Silakan tulis berita baru!
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($postList as $post): ?>
                    <tr class="hover:bg-zinc-50/80 dark:hover:bg-zinc-800/50 transition-colors">
                        <td class="px-5 py-4 max-w-md">
                            <div class="flex items-center gap-3">
                                <div class="w-14 h-14 rounded-lg bg-zinc-100 dark:bg-zinc-800 shrink-0 overflow-hidden border border-zinc-200 dark:border-zinc-700 flex items-center justify-center">
                                    <?php if (!empty($post['thumbnail'])): ?>
                                    <img src="<?= BASE_URL . '/' . htmlspecialchars($post['thumbnail']) ?>" alt="" class="w-full h-full object-cover">
                                    <?php else: ?>
                                    <svg class="w-6 h-6 text-zinc-400 dark:text-zinc-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                    </svg>
                                    <?php endif; ?>
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5 mb-1">
                                        <?php if (!empty($post['is_featured'])): ?>
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300">
                                            <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            FEATURED
                                        </span>
                                        <?php endif; ?>
                                        <?php if (!empty($post['is_trending'])): ?>
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-1.5 py-0.5 rounded bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300">
                                            <svg class="w-2.5 h-2.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/></svg>
                                            TRENDING
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                    <a href="<?= BASE_URL ?>/admin/posts/edit?id=<?= $post['id'] ?>" class="font-semibold text-zinc-900 dark:text-zinc-100 hover:text-blue-600 dark:hover:text-blue-400 line-clamp-1 transition-colors">
                                        <?= htmlspecialchars($post['title']) ?>
                                    </a>
                                    <p class="text-xs text-zinc-400 font-mono mt-0.5 truncate">/post/<?= htmlspecialchars($post['slug']) ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <?php if (!empty($post['category_name'])): ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium" style="background-color: <?= htmlspecialchars($post['category_color'] ?? '#0284c7') ?>15; color: <?= htmlspecialchars($post['category_color'] ?? '#0284c7') ?>">
                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: <?= htmlspecialchars($post['category_color'] ?? '#0284c7') ?>"></span>
                                <?= htmlspecialchars($post['category_name']) ?>
                            </span>
                            <?php else: ?>
                            <span class="text-xs text-zinc-400">Tanpa Kategori</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-4 text-xs font-medium text-zinc-700 dark:text-zinc-300">
                            <?= htmlspecialchars($post['author_name'] ?? 'Admin') ?>
                        </td>
                        <td class="px-5 py-4">
                            <?php if ($post['status'] === 'published'): ?>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Published
                            </span>
                            <?php elseif ($post['status'] === 'draft'): ?>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Draft
                            </span>
                            <?php else: ?>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-zinc-400"></span> Archived
                            </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-4 text-xs font-mono text-zinc-600 dark:text-zinc-400">
                            <?= number_format((int) ($post['views'] ?? 0)) ?>
                        </td>
                        <td class="px-5 py-4 text-xs text-zinc-500 dark:text-zinc-400 whitespace-nowrap">
                            <?= date('d M Y', strtotime($post['created_at'])) ?>
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="<?= BASE_URL ?>/admin/posts/edit?id=<?= $post['id'] ?>"
                                    class="h-7 px-2.5 text-xs font-medium text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-800 rounded transition-colors inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-zinc-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Edit
                                </a>
                                <button @click="deletePost(<?= $post['id'] ?>, '<?= htmlspecialchars(addslashes($post['title'])) ?>')"
                                    class="h-7 px-2.5 text-xs font-medium text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 rounded transition-colors inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="px-5 py-3.5 border-t border-zinc-100 dark:border-zinc-800 flex items-center justify-between">
            <span class="text-xs text-zinc-500">
                Halaman <?= $page ?> dari <?= $totalPages ?>
            </span>
            <div class="inline-flex items-center gap-1">
                <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($searchFilter) ?>&category=<?= $catFilter ?>&status=<?= urlencode($statusFilter) ?>"
                    class="h-8 px-3 text-xs font-medium bg-zinc-100 dark:bg-zinc-800 hover:bg-zinc-200 dark:hover:bg-zinc-700 rounded-md transition-colors inline-flex items-center">
                    Sebelumnya
                </a>
                <?php endif; ?>

                <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($searchFilter) ?>&category=<?= $catFilter ?>&status=<?= urlencode($statusFilter) ?>"
                    class="h-8 px-3 text-xs font-medium bg-zinc-100 dark:bg-zinc-800 hover:bg-zinc-200 dark:hover:bg-zinc-700 rounded-md transition-colors inline-flex items-center">
                    Selanjutnya
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function postsPage() {
    return {
        async deletePost(id, title) {
            if (!confirm(`Apakah Anda yakin ingin menghapus artikel:\n"${title}"?`)) return;

            const formData = new FormData();
            formData.append('id', id);

            try {
                const res = await fetch('<?= BASE_URL ?>/ajax/posts/delete', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '<?= CSRF_TOKEN ?>' },
                    body: formData
                });
                const data = await res.json();
                if (data.success) {
                    window.location.reload();
                } else {
                    alert(data.message || 'Gagal menghapus artikel.');
                }
            } catch (err) {
                alert('Gagal menghubungi server.');
            }
        }
    };
}
</script>
