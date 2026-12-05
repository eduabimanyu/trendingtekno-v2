<?php
$catList = $categories ?? [];
$total   = count($catList);
?>

<div class="fade-in" x-data="categoriesPage()">
    <!-- Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold font-heading text-zinc-900 dark:text-zinc-100 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                </div>
                Kategori Berita
            </h1>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                Kelola rubrik dan topik utama portal teknologi TrendingTekno
            </p>
        </div>
        <button @click="openModal('create')"
            class="inline-flex items-center gap-2 h-9 px-4 bg-zinc-900 hover:bg-black dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-100 text-white text-sm font-medium rounded-lg shadow-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Kategori
        </button>
    </div>

    <!-- Categories Card -->
    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-100 dark:border-zinc-800 flex items-center justify-between">
            <span class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">Daftar Kategori</span>
            <span class="text-xs bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400 font-medium px-2.5 py-1 rounded-full">
                Total: <?= $total ?>
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-50/50 dark:bg-zinc-800/40 text-xs text-zinc-500 uppercase tracking-wider border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-5 py-3.5">#</th>
                        <th class="px-5 py-3.5">Nama & Warna</th>
                        <th class="px-5 py-3.5">Slug URL</th>
                        <th class="px-5 py-3.5">Deskripsi</th>
                        <th class="px-5 py-3.5">Jumlah Berita</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    <?php if (empty($catList)): ?>
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-zinc-500 dark:text-zinc-400">
                            Belum ada kategori. Klik "Tambah Kategori" untuk membuat.
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($catList as $idx => $cat): ?>
                    <tr class="hover:bg-zinc-50/80 dark:hover:bg-zinc-800/50 transition-colors">
                        <td class="px-5 py-4 text-zinc-400 font-mono text-xs"><?= $idx + 1 ?></td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2.5">
                                <span class="w-3.5 h-3.5 rounded-full shrink-0 shadow-sm" style="background-color: <?= htmlspecialchars($cat['color'] ?? '#0284c7') ?>"></span>
                                <span class="font-medium text-zinc-900 dark:text-zinc-100"><?= htmlspecialchars($cat['name']) ?></span>
                            </div>
                        </td>
                        <td class="px-5 py-4 font-mono text-xs text-zinc-500 dark:text-zinc-400">
                            /category/<?= htmlspecialchars($cat['slug']) ?>
                        </td>
                        <td class="px-5 py-4 text-xs text-zinc-500 dark:text-zinc-400 max-w-xs truncate">
                            <?= htmlspecialchars($cat['description'] ?? '-') ?>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300">
                                <?= (int) ($cat['total_posts'] ?? 0) ?> artikel
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button @click='openModal("edit", <?= json_encode($cat) ?>)'
                                    class="h-7 px-2.5 text-xs font-medium text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-800 rounded transition-colors">
                                    Edit
                                </button>
                                <button @click="deleteCategory(<?= $cat['id'] ?>, '<?= htmlspecialchars(addslashes($cat['name'])) ?>')"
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

    <!-- Category Modal (Create / Edit) — di-teleport ke <body> agar tidak terpotong -->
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
                    x-text="mode === 'create' ? 'Tambah Kategori Baru' : 'Edit Kategori'"></h3>
                <button @click="showModal = false" class="text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form @submit.prevent="submitForm">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Nama Kategori</label>
                        <input type="text" x-model="form.name" @input="autoSlug" required placeholder="Contoh: Artificial Intelligence"
                            class="w-full h-9 px-3 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Slug URL</label>
                        <input type="text" x-model="form.slug" required placeholder="artificial-intelligence"
                            class="w-full h-9 px-3 text-sm font-mono bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Warna Badge</label>
                        <div class="flex items-center gap-3">
                            <input type="color" x-model="form.color" class="w-10 h-10 p-0.5 rounded cursor-pointer border border-zinc-200 dark:border-zinc-700 bg-transparent">
                            <span class="text-xs font-mono text-zinc-500" x-text="form.color"></span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Deskripsi Singkat</label>
                        <textarea x-model="form.description" rows="2" placeholder="Uraian singkat rubrik berita ini..."
                            class="w-full p-2.5 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition"></textarea>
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
                        <span x-text="mode === 'create' ? 'Simpan Kategori' : 'Perbarui Kategori'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    </template>
</div>

<script>
function categoriesPage() {
    return {
        showModal: false,
        mode: 'create',
        loading: false,
        form: {
            id: null,
            name: '',
            slug: '',
            color: '#0284c7',
            description: ''
        },
        openModal(mode, data = null) {
            this.mode = mode;
            if (mode === 'edit' && data) {
                this.form = {
                    id: data.id,
                    name: data.name,
                    slug: data.slug,
                    color: data.color || '#0284c7',
                    description: data.description || ''
                };
            } else {
                this.form = {
                    id: null,
                    name: '',
                    slug: '',
                    color: '#0284c7',
                    description: ''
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
                ? '<?= BASE_URL ?>/ajax/categories/create' 
                : '<?= BASE_URL ?>/ajax/categories/update';

            const formData = new FormData();
            if (this.form.id) formData.append('id', this.form.id);
            formData.append('name', this.form.name);
            formData.append('slug', this.form.slug);
            formData.append('color', this.form.color);
            formData.append('description', this.form.description);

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
        async deleteCategory(id, name) {
            if (!confirm(`Apakah Anda yakin ingin menghapus kategori "${name}"?`)) return;

            const formData = new FormData();
            formData.append('id', id);

            try {
                const res = await fetch('<?= BASE_URL ?>/ajax/categories/delete', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '<?= CSRF_TOKEN ?>' },
                    body: formData
                });
                const data = await res.json();
                if (data.success) {
                    window.location.reload();
                } else {
                    alert(data.message || 'Gagal menghapus kategori.');
                }
            } catch (err) {
                alert('Gagal menghubungi server.');
            }
        }
    };
}
</script>
