<?php
$adList          = $ads ?? [];
$placementLabels = $placements ?? [];
$placementSizes  = $placementSizes ?? [];
?>

<div class="fade-in" x-data="adsPage()">
    <!-- Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold font-heading text-zinc-900 dark:text-zinc-100 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.5v13l8-6.5-8-6.5zM6 5v14M3 8v8"/>
                    </svg>
                </div>
                Banner & Iklan
            </h1>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                Kelola banner gambar maupun kode iklan (AdSense) untuk beranda dan sidebar.
            </p>
        </div>
        <button @click="openModal('create')"
            class="inline-flex items-center gap-2 h-9 px-4 bg-zinc-900 hover:bg-black dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-100 text-white text-sm font-medium rounded-lg shadow-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Iklan
        </button>
    </div>

    <!-- Info slot -->
    <div class="mb-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <?php foreach ($placementLabels as $key => $label): ?>
        <?php $sizeInfo = $placementSizes[$key] ?? null; ?>
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl px-4 py-3"
             title="<?= htmlspecialchars($sizeInfo['note'] ?? '') ?>">
            <p class="text-[10px] font-bold uppercase tracking-wider text-zinc-400"><?= htmlspecialchars($key) ?></p>
            <p class="text-xs font-semibold text-zinc-700 dark:text-zinc-200 mt-0.5"><?= htmlspecialchars($label) ?></p>
            <p class="text-[10px] font-medium text-blue-600 dark:text-blue-400 mt-1">
                Ukuran: <?= htmlspecialchars($sizeInfo['size'] ?? '-') ?>
            </p>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Ads table -->
    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-100 dark:border-zinc-800 flex items-center justify-between">
            <span class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">Daftar Iklan</span>
            <span class="text-xs bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400 font-medium px-2.5 py-1 rounded-full">
                Total: <?= count($adList) ?>
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-50/50 dark:bg-zinc-800/40 text-xs text-zinc-500 uppercase tracking-wider border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-5 py-3.5">#</th>
                        <th class="px-5 py-3.5">Nama & Preview</th>
                        <th class="px-5 py-3.5">Lokasi</th>
                        <th class="px-5 py-3.5">Jenis</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Urutan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    <?php if (empty($adList)): ?>
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-zinc-500 dark:text-zinc-400">
                            Belum ada iklan. Klik "Tambah Iklan" untuk membuat banner baru.
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($adList as $idx => $ad): ?>
                    <tr class="hover:bg-zinc-50/80 dark:hover:bg-zinc-800/50 transition-colors">
                        <td class="px-5 py-4 text-zinc-400 font-mono text-xs"><?= $idx + 1 ?></td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <?php if (!empty($ad['image'])): ?>
                                <img src="<?= BASE_URL ?>/<?= htmlspecialchars($ad['image']) ?>" alt=""
                                    class="w-14 h-10 object-cover rounded-md border border-zinc-200 dark:border-zinc-700 bg-zinc-100">
                                <?php else: ?>
                                <div class="w-14 h-10 rounded-md bg-blue-50 dark:bg-blue-950/40 flex items-center justify-center text-blue-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                                </div>
                                <?php endif; ?>
                                <div class="min-w-0">
                                    <p class="font-medium text-zinc-900 dark:text-zinc-100 truncate"><?= htmlspecialchars($ad['name']) ?></p>
                                    <?php if (!empty($ad['target_url'])): ?>
                                    <p class="text-[10px] text-zinc-400 truncate max-w-[220px]"><?= htmlspecialchars($ad['target_url']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-xs text-zinc-500 dark:text-zinc-400">
                            <span class="font-medium"><?= htmlspecialchars($placementLabels[$ad['placement']] ?? $ad['placement']) ?></span>
                            <?php if (!empty($placementSizes[$ad['placement']]['size'])): ?>
                            <span class="block mt-0.5 font-mono text-[10px] text-blue-500 dark:text-blue-400">
                                <?= htmlspecialchars($placementSizes[$ad['placement']]['size']) ?>
                            </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium <?= $ad['type'] === 'html' ? 'bg-purple-50 text-purple-700 dark:bg-purple-950/40 dark:text-purple-300' : 'bg-sky-50 text-sky-700 dark:bg-sky-950/40 dark:text-sky-300' ?>">
                                <?= $ad['type'] === 'html' ? 'HTML / Script' : 'Gambar' ?>
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium <?= $ad['is_active'] ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300' : 'bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400' ?>">
                                <?= $ad['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                            </span>
                        </td>
                        <td class="px-5 py-4 font-mono text-xs text-zinc-400"><?= (int) $ad['sort_order'] ?></td>
                        <td class="px-5 py-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button @click='openModal("edit", <?= json_encode($ad) ?>)'
                                    class="h-7 px-2.5 text-xs font-medium text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-800 rounded transition-colors">
                                    Edit
                                </button>
                                <button @click="toggleAd(<?= (int) $ad['id'] ?>)"
                                    class="h-7 px-2.5 text-xs font-medium text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-950/40 rounded transition-colors">
                                    <?= $ad['is_active'] ? 'Matikan' : 'Aktifkan' ?>
                                </button>
                                <button @click="deleteAd(<?= (int) $ad['id'] ?>, '<?= htmlspecialchars(addslashes($ad['name'])) ?>')"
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

    <!-- Modal: di-teleport ke <body> agar tidak terpotong oleh overflow/transform induk -->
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
             class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl w-full max-w-lg max-h-[calc(100vh-2rem)] overflow-y-auto p-6 shadow-xl my-auto">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-base font-semibold text-zinc-900 dark:text-zinc-100"
                    x-text="mode === 'create' ? 'Tambah Iklan Baru' : 'Edit Iklan'"></h3>
                <button @click="showModal = false" class="text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form @submit.prevent="submitForm" enctype="multipart/form-data">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Nama Iklan (Internal)</label>
                        <input type="text" x-model="form.name" required placeholder="Contoh: Banner Adsense Atas"
                            class="w-full h-9 px-3 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Lokasi Tampil</label>
                            <select x-model="form.placement"
                                class="w-full h-9 px-3 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600">
                                <?php foreach ($placementLabels as $key => $label): ?>
                                <option value="<?= htmlspecialchars($key) ?>"><?= htmlspecialchars($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="mt-1 text-[10px] leading-snug text-zinc-400" x-text="sizeHint()"></p>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Jenis Iklan</label>
                            <select x-model="form.type"
                                class="w-full h-9 px-3 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600">
                                <option value="image">Banner Gambar</option>
                                <option value="html">Kode HTML / Script</option>
                            </select>
                        </div>
                    </div>

                    <div x-show="form.type === 'image'" class="space-y-3" style="display:none">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Gambar Banner</label>
                            <input type="file" accept="image/jpeg,image/png,image/webp,image/gif" @change="previewImage($event)"
                                class="w-full text-xs text-zinc-500 file:mr-3 file:px-3 file:py-1.5 file:rounded-lg file:border-0 file:bg-blue-600 file:text-white file:text-xs file:font-medium hover:file:bg-blue-700">
                            <p class="text-[10px] text-zinc-400 mt-1">JPG / PNG / WebP / GIF, maksimal 2 MB. Kosongkan jika tidak mengganti gambar.</p>
                        </div>
                        <div x-show="imagePreview || form.existingImage" class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-2 bg-zinc-50 dark:bg-zinc-800/60" style="display:none">
                            <img :src="imagePreview || (form.existingImage ? '<?= BASE_URL ?>/' + form.existingImage : '')" alt="Preview banner" class="max-h-28 mx-auto object-contain rounded">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">URL Tujuan (opsional)</label>
                                <input type="url" x-model="form.target_url" placeholder="https://..."
                                    class="w-full h-9 px-3 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Teks Alt (SEO)</label>
                                <input type="text" x-model="form.alt_text" placeholder="Deskripsi banner"
                                    class="w-full h-9 px-3 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600">
                            </div>
                        </div>
                    </div>

                    <div x-show="form.type === 'html'" class="space-y-1.5" style="display:none">
                        <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Kode Iklan / Script</label>
                        <textarea x-model="form.html" rows="5" placeholder="Tempel kode dari Google AdSense atau penyedia iklan lain..."
                            class="w-full p-2.5 text-xs font-mono bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition"></textarea>
                        <p class="text-[10px] text-zinc-400">Kode akan ditampilkan apa adanya. Hanya gunakan script dari penyedia yang dipercaya.</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Urutan</label>
                            <input type="number" x-model.number="form.sort_order" min="0"
                                class="w-full h-9 px-3 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600">
                        </div>
                        <label class="flex items-center gap-2 mt-5 cursor-pointer">
                            <input type="checkbox" x-model="form.is_active" class="w-4 h-4 accent-blue-600">
                            <span class="text-xs font-medium text-zinc-700 dark:text-zinc-300">Tampilkan iklan</span>
                        </label>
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
                        <span x-text="mode === 'create' ? 'Simpan Iklan' : 'Perbarui Iklan'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    </template>
</div>

<script>
const adPlacementSizes = <?= json_encode($placementSizes, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
function adsPage() {
    return {
        showModal: false,
        mode: 'create',
        loading: false,
        imagePreview: null,
        form: {
            id: null,
            name: '',
            placement: 'sidebar_top',
            type: 'image',
            target_url: '',
            alt_text: '',
            html: '',
            sort_order: 0,
            is_active: true,
            existingImage: null
        },
        emptyForm() {
            return {
                id: null,
                name: '',
                placement: 'sidebar_top',
                type: 'image',
                target_url: '',
                alt_text: '',
                html: '',
                sort_order: 0,
                is_active: true,
                existingImage: null
            };
        },
        sizeHint() {
            const info = adPlacementSizes[this.form.placement] || {};
            return (info.size ? 'Ukuran disarankan: ' + info.size + '. ' : '') + (info.note || '');
        },
        openModal(mode, data = null) {
            this.mode = mode;
            this.imagePreview = null;
            this.form = this.emptyForm();
            if (mode === 'edit' && data) {
                this.form = {
                    id: data.id,
                    name: data.name,
                    placement: data.placement,
                    type: data.type,
                    target_url: data.target_url || '',
                    alt_text: data.alt_text || '',
                    html: data.html || '',
                    sort_order: Number(data.sort_order || 0),
                    is_active: Number(data.is_active) === 1,
                    existingImage: data.image || null
                };
            }
            this.showModal = true;
        },
        previewImage(e) {
            const file = e.target.files[0];
            if (!file) {
                this.imagePreview = null;
                return;
            }
            const reader = new FileReader();
            reader.onload = (ev) => { this.imagePreview = ev.target.result; };
            reader.readAsDataURL(file);
        },
        async submitForm() {
            this.loading = true;
            const endpoint = this.mode === 'create'
                ? '<?= BASE_URL ?>/ajax/ads/store'
                : '<?= BASE_URL ?>/ajax/ads/update';

            const formData = new FormData();
            if (this.form.id) formData.append('id', this.form.id);
            formData.append('name', this.form.name);
            formData.append('placement', this.form.placement);
            formData.append('type', this.form.type);
            formData.append('target_url', this.form.target_url);
            formData.append('alt_text', this.form.alt_text);
            formData.append('html', this.form.html);
            formData.append('sort_order', this.form.sort_order);
            formData.append('is_active', this.form.is_active ? 1 : 0);

            const fileInput = document.querySelector('input[type="file"]');
            if (fileInput && fileInput.files[0]) {
                formData.append('image', fileInput.files[0]);
            }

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
        async toggleAd(id) {
            const formData = new FormData();
            formData.append('id', id);
            try {
                const res = await fetch('<?= BASE_URL ?>/ajax/ads/toggle', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '<?= CSRF_TOKEN ?>' },
                    body: formData
                });
                const data = await res.json();
                if (data.success) window.location.reload();
                else alert(data.message || 'Gagal mengubah status iklan.');
            } catch (err) {
                alert('Gagal menghubungi server.');
            }
        },
        async deleteAd(id, name) {
            if (!confirm(`Apakah Anda yakin ingin menghapus iklan "${name}"?`)) return;
            const formData = new FormData();
            formData.append('id', id);
            try {
                const res = await fetch('<?= BASE_URL ?>/ajax/ads/delete', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '<?= CSRF_TOKEN ?>' },
                    body: formData
                });
                const data = await res.json();
                if (data.success) window.location.reload();
                else alert(data.message || 'Gagal menghapus iklan.');
            } catch (err) {
                alert('Gagal menghubungi server.');
            }
        }
    };
}
</script>
