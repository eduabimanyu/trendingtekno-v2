<?php
$tagList = $tags ?? [];
$total   = count($tagList);
?>

<div class="fade-in" x-data="tagsPage()">
    <!-- Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold font-heading text-zinc-900 dark:text-zinc-100 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                </div>
                Tag & Topik Berita
            </h1>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                Kelola kata kunci topik dan tren teknologi di TrendingTekno
            </p>
        </div>
        <button @click="openModal('create')"
            class="inline-flex items-center gap-2 h-9 px-4 bg-zinc-900 hover:bg-black dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-100 text-white text-sm font-medium rounded-lg shadow-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Tag Baru
        </button>
    </div>

    <!-- Tags Card -->
    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-100 dark:border-zinc-800 flex items-center justify-between">
            <span class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">Semua Tag Terdaftar</span>
            <span class="text-xs bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400 font-medium px-2.5 py-1 rounded-full">
                Total: <?= $total ?>
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-50/50 dark:bg-zinc-800/40 text-xs text-zinc-500 uppercase tracking-wider border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-5 py-3.5">#</th>
                        <th class="px-5 py-3.5">Nama Tag</th>
                        <th class="px-5 py-3.5">Slug URL</th>
                        <th class="px-5 py-3.5">Digunakan Di</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    <?php if (empty($tagList)): ?>
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-zinc-500 dark:text-zinc-400">
                            Belum ada tag. Klik "Tambah Tag Baru" untuk membuat.
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($tagList as $idx => $tag): ?>
                    <tr class="hover:bg-zinc-50/80 dark:hover:bg-zinc-800/50 transition-colors">
                        <td class="px-5 py-4 text-zinc-400 font-mono text-xs"><?= $idx + 1 ?></td>
                        <td class="px-5 py-4 font-medium text-zinc-900 dark:text-zinc-100">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200 text-xs font-mono">
                                #<?= htmlspecialchars($tag['name']) ?>
                            </span>
                        </td>
                        <td class="px-5 py-4 font-mono text-xs text-zinc-500 dark:text-zinc-400">
                            /tag/<?= htmlspecialchars($tag['slug']) ?>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">
                                <?= (int) ($tag['total_posts'] ?? 0) ?> artikel
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button @click='openModal("edit", <?= json_encode($tag) ?>)'
                                    class="h-7 px-2.5 text-xs font-medium text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-800 rounded transition-colors">
                                    Edit
                                </button>
                                <button @click="deleteTag(<?= $tag['id'] ?>, '<?= htmlspecialchars(addslashes($tag['name'])) ?>')"
                                    class="h-7 px-2.5 text-xs font-medium text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 rounded transition-colors">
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
    </div>

    <!-- Tag Modal (Create / Edit) — di-teleport ke <body> agar tidak terpotong -->
    <template x-teleport="body">
    <div x-show="showModal" 
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[100] overflow-y-auto bg-black/50 backdrop-blur-sm flex items-start justify-center p-4 sm:p-6"
         style="display:none">
        
        <div @click.away="showModal = false"
             class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl w-full max-w-md max-h-[calc(100vh-2rem)] overflow-y-auto p-6 shadow-xl my-auto">
            
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-base font-semibold text-zinc-900 dark:text-zinc-100" 
                    x-text="mode === 'create' ? 'Tambah Tag Baru' : 'Edit Tag'"></h3>
                <button @click="showModal = false" class="text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form @submit.prevent="submitForm">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Nama Tag</label>
                        <input type="text" x-model="form.name" @input="autoSlug" required placeholder="Contoh: ChatGPT"
                            class="w-full h-9 px-3 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Slug URL</label>
                        <input type="text" x-model="form.slug" required placeholder="chatgpt"
                            class="w-full h-9 px-3 text-sm font-mono bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-2.5">
                    <button type="button" @click="showModal = false"
                        class="h-9 px-4 text-sm font-medium text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-zinc-100 hover:bg-zinc-100 dark:hover:bg-zinc-800 rounded-lg transition-colors">
                        Batal
                    </button>
                    <button type="submit" :disabled="loading"
                        class="h-9 px-4 text-sm font-medium bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-sm transition-colors flex items-center gap-2">
                        <span x-show="loading" class="animate-spin inline-block w-3.5 h-3.5 border-2 border-white/20 border-t-white rounded-full"></span>
                        <span x-text="mode === 'create' ? 'Simpan Tag' : 'Perbarui Tag'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    </template>
</div>

<script>
function tagsPage() {
    return {
        showModal: false,
        mode: 'create',
        loading: false,
        form: {
            id: null,
            name: '',
            slug: ''
        },
        openModal(mode, data = null) {
            this.mode = mode;
            if (mode === 'edit' && data) {
                this.form = {
                    id: data.id,
                    name: data.name,
                    slug: data.slug
                };
            } else {
                this.form = {
                    id: null,
                    name: '',
                    slug: ''
                };
            }
            this.showModal = true;
        },
        autoSlug() {
            if (this.mode === 'create') {
                this.form.slug = this.form.name
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9-]+/g, '-')
                    .replace(/^-+|-+$/g, '');
            }
        },
        async submitForm() {
            this.loading = true;
            const endpoint = this.mode === 'create' 
                ? '<?= BASE_URL ?>/ajax/tags/create' 
                : '<?= BASE_URL ?>/ajax/tags/update';

            const formData = new FormData();
            if (this.form.id) formData.append('id', this.form.id);
            formData.append('name', this.form.name);
            formData.append('slug', this.form.slug);

            try {
                const res = await fetch(endpoint, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '<?= CSRF_TOKEN ?>' },
                    body: formData
                });
                const data = await res.json();
                if (data.success) {
                    window.location.reload();
                } else {
                    alert(data.message || 'Terjadi kesalahan');
                }
            } catch (err) {
                alert('Gagal menghubungi server.');
            } finally {
                this.loading = false;
            }
        },
        async deleteTag(id, name) {
            if (!confirm(`Apakah Anda yakin ingin menghapus tag "${name}"?`)) return;

            const formData = new FormData();
            formData.append('id', id);

            try {
                const res = await fetch('<?= BASE_URL ?>/ajax/tags/delete', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '<?= CSRF_TOKEN ?>' },
                    body: formData
                });
                const data = await res.json();
                if (data.success) {
                    window.location.reload();
                } else {
                    alert(data.message || 'Gagal menghapus tag.');
                }
            } catch (err) {
                alert('Gagal menghubungi server.');
            }
        }
    };
}
</script>
