<?php
$commentList   = $comments ?? [];
$counts        = $counts ?? ['all' => 0, 'approved' => 0, 'pending' => 0, 'spam' => 0];
$currentStatus = $currentStatus ?? '';
$search        = $search ?? '';

$statusLabels = [
    'all'      => 'Semua',
    'approved' => 'Disetujui',
    'pending'  => 'Menunggu',
    'spam'     => 'Spam',
];

$statusBadge = static function (string $status): string {
    return match ($status) {
        'approved' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300',
        'pending'  => 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300',
        'spam'     => 'bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300',
        default    => 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300',
    };
};
?>

<div class="fade-in" x-data="commentsAdmin()">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold font-heading text-zinc-900 dark:text-zinc-100 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-900/30 flex items-center justify-center text-sky-600 dark:text-sky-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-9 7l3.5-3.5H18a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2h.5z"/>
                    </svg>
                </div>
                Kelola Komentar
            </h1>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Moderasi komentar pembaca: setujui, tandai spam, atau hapus.</p>
        </div>
    </div>

    <!-- Filter status -->
    <div class="mb-4 flex flex-wrap gap-2">
        <?php foreach ($statusLabels as $key => $label):
            $active = ($key === 'all' && $currentStatus === '') || ($key === $currentStatus);
            $url = BASE_URL . '/admin/comments';
            $qs = [];
            if ($key !== 'all') $qs['status'] = $key;
            if ($search !== '') $qs['q'] = $search;
            if ($qs) $url .= '?' . http_build_query($qs);
        ?>
        <a href="<?= htmlspecialchars($url) ?>"
           class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium border transition-colors <?= $active ? 'bg-zinc-900 text-white border-zinc-900 dark:bg-white dark:text-zinc-900 dark:border-white' : 'bg-white dark:bg-zinc-900 text-zinc-600 dark:text-zinc-300 border-zinc-200 dark:border-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-800' ?>">
            <span><?= htmlspecialchars($label) ?></span>
            <span class="px-1.5 py-0.5 rounded text-[10px] <?= $active ? 'bg-white/20 dark:bg-black/10' : 'bg-zinc-100 dark:bg-zinc-800' ?>"><?= (int) ($counts[$key] ?? 0) ?></span>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- Search -->
    <form method="get" action="<?= BASE_URL ?>/admin/comments" class="mb-5 flex gap-2">
        <?php if ($currentStatus !== ''): ?>
        <input type="hidden" name="status" value="<?= htmlspecialchars($currentStatus) ?>">
        <?php endif; ?>
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari nama, email, isi komentar, atau judul artikel..."
            class="w-full max-w-md h-9 px-3 text-sm bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600">
        <button type="submit" class="h-9 px-4 text-sm font-medium bg-zinc-900 text-white dark:bg-white dark:text-zinc-900 rounded-lg">Cari</button>
        <?php if ($search !== '' || $currentStatus !== ''): ?>
        <a href="<?= BASE_URL ?>/admin/comments" class="h-9 px-4 inline-flex items-center text-sm font-medium text-zinc-500 hover:text-zinc-800 dark:hover:text-zinc-200">Reset</a>
        <?php endif; ?>
    </form>

    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-100 dark:border-zinc-800 flex items-center justify-between">
            <span class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">Daftar Komentar</span>
            <span class="text-xs bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400 font-medium px-2.5 py-1 rounded-full">Total: <?= count($commentList) ?></span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-50/50 dark:bg-zinc-800/40 text-xs text-zinc-500 uppercase tracking-wider border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-5 py-3.5">Pembaca</th>
                        <th class="px-5 py-3.5">Komentar</th>
                        <th class="px-5 py-3.5">Artikel</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    <?php if (empty($commentList)): ?>
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-zinc-500 dark:text-zinc-400">Tidak ada komentar yang cocok.</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($commentList as $comment): ?>
                    <tr class="hover:bg-zinc-50/80 dark:hover:bg-zinc-800/50 transition-colors align-top">
                        <td class="px-5 py-4">
                            <p class="font-medium text-zinc-900 dark:text-zinc-100"><?= htmlspecialchars($comment['name']) ?></p>
                            <p class="text-[11px] text-zinc-400 mt-0.5"><?= htmlspecialchars($comment['email'] ?: '-') ?></p>
                            <?php if (!empty($comment['ip_address'])): ?>
                            <p class="text-[10px] font-mono text-zinc-400 mt-0.5">IP: <?= htmlspecialchars($comment['ip_address']) ?></p>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-4 max-w-md">
                            <p class="text-zinc-700 dark:text-zinc-300 whitespace-pre-line break-words"><?= htmlspecialchars($comment['content']) ?></p>
                        </td>
                        <td class="px-5 py-4">
                            <?php if (!empty($comment['post_slug'])): ?>
                            <a href="<?= BASE_URL ?>/post/<?= htmlspecialchars($comment['post_slug']) ?>" target="_blank" class="text-blue-600 dark:text-blue-400 hover:underline text-xs font-medium">
                                <?= htmlspecialchars($comment['post_title'] ?: $comment['post_slug']) ?>
                            </a>
                            <?php else: ?>
                            <span class="text-xs text-zinc-400">Artikel tidak ditemukan</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium <?= $statusBadge($comment['status']) ?>">
                                <?= htmlspecialchars($statusLabels[$comment['status']] ?? $comment['status']) ?>
                            </span>
                        </td>
                        <td class="px-5 py-4 text-xs text-zinc-500 whitespace-nowrap">
                            <?= !empty($comment['created_at']) ? date('d M Y, H:i', strtotime($comment['created_at'])) : '-' ?>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="inline-flex items-center gap-1.5 flex-wrap justify-end">
                                <?php if ($comment['status'] !== 'approved'): ?>
                                <button @click="setStatus(<?= (int) $comment['id'] ?>, 'approved')"
                                    class="h-7 px-2.5 text-xs font-medium text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 rounded transition-colors">Setujui</button>
                                <?php endif; ?>
                                <?php if ($comment['status'] !== 'pending'): ?>
                                <button @click="setStatus(<?= (int) $comment['id'] ?>, 'pending')"
                                    class="h-7 px-2.5 text-xs font-medium text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-950/40 rounded transition-colors">Tunda</button>
                                <?php endif; ?>
                                <?php if ($comment['status'] !== 'spam'): ?>
                                <button @click="setStatus(<?= (int) $comment['id'] ?>, 'spam')"
                                    class="h-7 px-2.5 text-xs font-medium text-orange-600 hover:bg-orange-50 dark:hover:bg-orange-950/40 rounded transition-colors">Spam</button>
                                <?php endif; ?>
                                <button @click="deleteComment(<?= (int) $comment['id'] ?>, '<?= htmlspecialchars(addslashes($comment['name'])) ?>')"
                                    class="h-7 px-2.5 text-xs font-medium text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 rounded transition-colors">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function commentsAdmin() {
    const csrf = '<?= CSRF_TOKEN ?>';
    async function post(url, data) {
        const fd = new FormData();
        Object.entries(data).forEach(([k, v]) => fd.append(k, v));
        const res = await fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf }, body: fd });
        return res.json();
    }
    return {
        async setStatus(id, status) {
            try {
                const data = await post('<?= BASE_URL ?>/ajax/comments/update-status', { id, status });
                if (data.success) window.location.reload();
                else alert(data.message || 'Gagal memperbarui status.');
            } catch (e) { alert('Gagal menghubungi server.'); }
        },
        async deleteComment(id, name) {
            if (!confirm(`Hapus komentar dari "${name}"? Tindakan ini tidak bisa dibatalkan.`)) return;
            try {
                const data = await post('<?= BASE_URL ?>/ajax/comments/delete', { id });
                if (data.success) window.location.reload();
                else alert(data.message || 'Gagal menghapus komentar.');
            } catch (e) { alert('Gagal menghubungi server.'); }
        }
    };
}
</script>
