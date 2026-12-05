<?php
$menuList  = $menus ?? [];
$locations = $locations ?? [];
$byLocation = [];
foreach ($locations as $key => $label) $byLocation[$key] = [];
foreach ($menuList as $m) {
    if (isset($byLocation[$m['location']])) $byLocation[$m['location']][] = $m;
}
?>

<div class="fade-in" x-data="menusPage()">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold font-heading text-zinc-900 dark:text-zinc-100 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </div>
                Manajemen Menu
            </h1>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Kelola link navigasi header dan footer portal.</p>
        </div>
        <button @click="openModal('create')"
            class="inline-flex items-center gap-2 h-9 px-4 bg-zinc-900 hover:bg-black dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-100 text-white text-sm font-medium rounded-lg shadow-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Tambah Menu
        </button>
    </div>

    <div class="mb-5 grid grid-cols-1 sm:grid-cols-3 gap-3">
        <?php foreach ($locations as $key => $label): ?>
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl px-4 py-3">
            <p class="text-[10px] font-bold uppercase tracking-wider text-zinc-400"><?= htmlspecialchars($key) ?></p>
            <p class="text-xs font-semibold text-zinc-700 dark:text-zinc-200 mt-0.5"><?= htmlspecialchars($label) ?></p>
            <p class="text-[10px] text-zinc-400 mt-1"><?= count($byLocation[$key] ?? []) ?> item</p>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-100 dark:border-zinc-800 flex items-center justify-between">
            <span class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">Daftar Menu</span>
            <span class="text-xs bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400 font-medium px-2.5 py-1 rounded-full">Total: <?= count($menuList) ?></span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-50/50 dark:bg-zinc-800/40 text-xs text-zinc-500 uppercase tracking-wider border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-5 py-3.5">Label</th>
                        <th class="px-5 py-3.5">URL</th>
                        <th class="px-5 py-3.5">Lokasi</th>
                        <th class="px-5 py-3.5">Target</th>
                        <th class="px-5 py-3.5">Urutan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    <?php if (empty($menuList)): ?>
                    <tr><td colspan="7" class="px-5 py-8 text-center text-zinc-500">Belum ada menu. Klik "Tambah Menu" untuk mulai.</td></tr>
                    <?php else: ?>
                    <?php foreach ($menuList as $m): ?>
                    <tr class="hover:bg-zinc-50/80 dark:hover:bg-zinc-800/50 transition-colors">
                        <td class="px-5 py-4 font-medium text-zinc-900 dark:text-zinc-100"><?= htmlspecialchars($m['label']) ?></td>
                        <td class="px-5 py-4 text-xs font-mono text-zinc-500 max-w-[240px] truncate" title="<?= htmlspecialchars($m['url']) ?>"><?= htmlspecialchars($m['url']) ?></td>
                        <td class="px-5 py-4 text-xs text-zinc-600 dark:text-zinc-400"><?= htmlspecialchars($locations[$m['location']] ?? $m['location']) ?></td>
                        <td class="px-5 py-4 text-xs text-zinc-500"><?= htmlspecialchars($m['target']) ?></td>
                        <td class="px-5 py-4 text-xs font-mono text-zinc-400"><?= (int)$m['sort_order'] ?></td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium <?= $m['is_active'] ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300' : 'bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400' ?>">
                                <?= $m['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button @click='openModal("edit", <?= json_encode($m, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) ?>)' class="h-7 px-2.5 text-xs font-medium text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-800 rounded">Edit</button>
                                <button @click="toggleMenu(<?= (int)$m['id'] ?>)" class="h-7 px-2.5 text-xs font-medium text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-950/40 rounded"><?= $m['is_active'] ? 'Matikan' : 'Aktifkan' ?></button>
                                <button @click="deleteMenu(<?= (int)$m['id'] ?>, '<?= htmlspecialchars(addslashes($m['label'])) ?>')" class="h-7 px-2.5 text-xs font-medium text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 rounded">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <template x-teleport="body">
    <div x-show="showModal" x-transition class="fixed inset-0 z-[100] overflow-y-auto bg-black/50 backdrop-blur-sm flex items-start justify-center p-4 sm:p-6" style="display:none">
        <div @click.away="showModal = false" class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl w-full max-w-lg max-h-[calc(100vh-2rem)] overflow-y-auto p-6 shadow-xl my-auto">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-base font-semibold text-zinc-900 dark:text-zinc-100" x-text="mode === 'create' ? 'Tambah Menu Baru' : 'Edit Menu'"></h3>
                <button @click="showModal = false" class="text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form @submit.prevent="submitForm">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Label Menu</label>
                        <input type="text" x-model="form.label" required placeholder="Contoh: Tentang Kami"
                            class="w-full h-9 px-3 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">URL</label>
                        <input type="text" x-model="form.url" required placeholder="/about atau https://..."
                            class="w-full h-9 px-3 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600">
                        <p class="text-[10px] text-zinc-400 mt-1">Gunakan path relatif seperti <code>/category/ai</code> atau URL lengkap.</p>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Lokasi</label>
                            <select x-model="form.location" class="w-full h-9 px-3 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600">
                                <?php foreach ($locations as $key => $label): ?>
                                <option value="<?= htmlspecialchars($key) ?>"><?= htmlspecialchars($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Buka di</label>
                            <select x-model="form.target" class="w-full h-9 px-3 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600">
                                <option value="_self">Tab sama</option>
                                <option value="_blank">Tab baru</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Urutan</label>
                            <input type="number" x-model.number="form.sort_order" min="0"
                                class="w-full h-9 px-3 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600">
                        </div>
                        <label class="flex items-center gap-2 mt-5 cursor-pointer">
                            <input type="checkbox" x-model="form.is_active" class="w-4 h-4 accent-blue-600">
                            <span class="text-xs font-medium text-zinc-700 dark:text-zinc-300">Aktif</span>
                        </label>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-2.5">
                    <button type="button" @click="showModal = false" class="h-9 px-4 text-sm font-medium text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-zinc-100 hover:bg-zinc-100 dark:hover:bg-zinc-800 rounded-lg">Batal</button>
                    <button type="submit" :disabled="loading" class="h-9 px-4 text-sm font-medium bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-sm flex items-center gap-2">
                        <span x-show="loading" class="animate-spin inline-block w-3.5 h-3.5 border-2 border-white/20 border-t-white rounded-full"></span>
                        <span x-text="mode === 'create' ? 'Simpan Menu' : 'Perbarui Menu'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    </template>
</div>

<script>
function menusPage() {
    return {
        showModal: false, mode: 'create', loading: false,
        form: { id:null, label:'', url:'', location:'header', target:'_self', sort_order:0, is_active:true },
        emptyForm() { return { id:null, label:'', url:'', location:'header', target:'_self', sort_order:0, is_active:true }; },
        openModal(mode, data=null) {
            this.mode = mode; this.form = this.emptyForm();
            if (mode === 'edit' && data) {
                this.form = { id:data.id, label:data.label, url:data.url, location:data.location, target:data.target||'_self', sort_order:Number(data.sort_order||0), is_active:Number(data.is_active)===1 };
            }
            this.showModal = true;
        },
        async submitForm() {
            this.loading = true;
            const endpoint = this.mode === 'create' ? '<?= BASE_URL ?>/ajax/menus/store' : '<?= BASE_URL ?>/ajax/menus/update';
            const fd = new FormData();
            Object.keys(this.form).forEach(k => { if (k === 'is_active') fd.append(k, this.form[k]?1:0); else if (this.form[k] !== null) fd.append(k, this.form[k]); });
            try {
                const res = await fetch(endpoint, { method:'POST', headers:{'X-CSRF-TOKEN':'<?= CSRF_TOKEN ?>'}, body:fd });
                const data = await res.json();
                if (data.success) window.location.reload(); else alert(data.message || 'Terjadi kesalahan');
            } catch(e) { alert('Gagal menghubungi server.'); }
            finally { this.loading = false; }
        },
        async toggleMenu(id) {
            const fd = new FormData(); fd.append('id', id);
            try { const r = await fetch('<?= BASE_URL ?>/ajax/menus/toggle', {method:'POST', headers:{'X-CSRF-TOKEN':'<?= CSRF_TOKEN ?>'}, body:fd}); const d=await r.json(); if(d.success) location.reload(); else alert(d.message); } catch(e){ alert('Gagal menghubungi server.'); }
        },
        async deleteMenu(id, name) {
            if (!confirm(`Hapus menu "${name}"?`)) return;
            const fd = new FormData(); fd.append('id', id);
            try { const r = await fetch('<?= BASE_URL ?>/ajax/menus/delete', {method:'POST', headers:{'X-CSRF-TOKEN':'<?= CSRF_TOKEN ?>'}, body:fd}); const d=await r.json(); if(d.success) location.reload(); else alert(d.message); } catch(e){ alert('Gagal menghubungi server.'); }
        }
    };
}
</script>
