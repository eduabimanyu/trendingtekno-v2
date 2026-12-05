<?php
$catList = $categories ?? [];
$tagList = $tags ?? [];
?>

<!-- Quill.js CSS -->
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />

<div class="fade-in max-w-5xl mx-auto" x-data="createPostPage()">
    <!-- Header -->
    <div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4 pb-4 border-b border-zinc-200 dark:border-zinc-800">
        <div class="min-w-0 flex-1">
            <div class="flex items-center gap-2 text-xs text-zinc-400 mb-1">
                <a href="<?= BASE_URL ?>/admin/posts" class="hover:underline">Berita</a>
                <span>/</span>
                <span class="text-zinc-600 dark:text-zinc-300">Tulis Baru</span>
            </div>
            <h1 class="text-xl font-bold font-heading text-zinc-900 dark:text-zinc-100 flex items-center gap-2.5 truncate">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <span>Tulis Berita Teknologi Baru</span>
            </h1>
        </div>
        <div class="flex items-center gap-2.5 shrink-0 flex-wrap sm:flex-nowrap">
            <a href="<?= BASE_URL ?>/admin/posts"
                class="h-9 px-3.5 text-xs font-semibold text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-zinc-100 border border-zinc-200 dark:border-zinc-700 hover:bg-zinc-100 dark:hover:bg-zinc-800 rounded-xl transition-colors inline-flex items-center gap-1.5 shrink-0 whitespace-nowrap">
                Batal
            </a>
            <button type="button" @click="submitPost('draft')" :disabled="loading"
                class="h-9 px-4 text-sm font-semibold bg-white hover:bg-zinc-50 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-zinc-800 dark:text-zinc-200 border border-zinc-300 dark:border-zinc-700 rounded-xl transition-all inline-flex items-center gap-1.5 shrink-0 whitespace-nowrap shadow-xs disabled:opacity-50">
                <span>Simpan Draft</span>
            </button>
            <button type="button" @click="submitPost('published')" :disabled="loading"
                class="h-9 px-4 text-sm font-semibold bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-sm transition-all inline-flex items-center gap-1.5 shrink-0 whitespace-nowrap disabled:opacity-50">
                <span x-show="loading" class="animate-spin inline-block w-3.5 h-3.5 border-2 border-white/20 border-t-white rounded-full"></span>
                <span>Publikasikan</span>
            </button>
        </div>
    </div>

    <form @submit.prevent="submitPost('published')" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Form (Left: 2 Cols) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Title & Slug Card -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-5 shadow-sm space-y-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1.5">Judul Berita <span class="text-rose-500">*</span></label>
                    <input type="text" x-model="title" @input="autoSlug" required placeholder="Masukkan judul berita teknologi yang menarik…"
                        class="w-full text-base font-semibold px-3.5 py-2.5 bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Slug URL</label>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-mono text-zinc-400">/post/</span>
                        <input type="text" x-model="slug" required placeholder="judul-berita-teknologi"
                            class="flex-1 h-8 px-2.5 text-xs font-mono bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-md text-zinc-700 dark:text-zinc-300 focus:outline-none focus:ring-1 focus:ring-blue-600">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Ringkasan / Excerpt (Opsional)</label>
                    <textarea x-model="excerpt" rows="2" placeholder="Ringkasan singkat yang akan tampil di halaman depan dan pencarian Google..."
                        class="w-full p-2.5 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:outline-none focus:ring-2 focus:ring-blue-600 transition"></textarea>
                </div>
            </div>

            <!-- Content Card with Quill Editor -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-5 shadow-sm">
                <label class="block text-xs font-semibold uppercase text-zinc-500 mb-2">Isi Konten Berita <span class="text-rose-500">*</span></label>
                <div class="rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-950">
                    <div id="editor-container" class="min-h-[380px] text-zinc-900 dark:text-zinc-100 text-base leading-relaxed"></div>
                </div>
            </div>

            <!-- SEO Card -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-5 shadow-sm space-y-4" x-data="{ openSeo: false }">
                <div class="flex items-center justify-between cursor-pointer" @click="openSeo = !openSeo">
                    <div>
                        <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            Pengaturan Meta SEO (Google & Medsos)
                        </h3>
                        <p class="text-xs text-zinc-400 mt-0.5">Optimasi judul, deskripsi, dan kata kunci pencarian</p>
                    </div>
                    <button type="button" class="text-zinc-400">
                        <svg class="w-5 h-5 transition-transform" :class="openSeo ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                </div>

                <div x-show="openSeo" class="pt-4 border-t border-zinc-100 dark:border-zinc-800 space-y-4" style="display:none">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">SEO Title</label>
                        <input type="text" x-model="metaTitle" placeholder="Kosongkan jika sama dengan judul berita"
                            class="w-full h-9 px-3 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">SEO Description</label>
                        <textarea x-model="metaDescription" rows="2" placeholder="Kosongkan jika sama dengan ringkasan berita"
                            class="w-full p-2.5 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Meta Keywords</label>
                        <input type="text" x-model="metaKeywords" placeholder="teknologi, ai, review gadget, trending tekno"
                            class="w-full h-9 px-3 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Options (Right: 1 Col) -->
        <div class="space-y-6">
            <!-- Thumbnail Card -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-5 shadow-sm">
                <label class="block text-xs font-semibold uppercase text-zinc-500 mb-2">Gambar Sampul / Thumbnail</label>
                
                <div class="border-2 border-dashed border-zinc-300 dark:border-zinc-700 rounded-xl p-4 text-center cursor-pointer hover:border-blue-500 transition-colors relative"
                     @click="$refs.thumbnailInput.click()">
                    
                    <template x-if="thumbPreview">
                        <div class="relative group">
                            <img :src="thumbPreview" class="w-full h-40 object-cover rounded-lg shadow-sm">
                            <div class="absolute inset-0 bg-black/40 rounded-lg opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity text-white text-xs font-medium">
                                Klik untuk ganti gambar
                            </div>
                        </div>
                    </template>

                    <template x-if="!thumbPreview">
                        <div class="py-6">
                            <svg class="mx-auto w-10 h-10 text-zinc-400 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                            </svg>
                            <p class="text-xs text-zinc-600 dark:text-zinc-400 font-medium">Klik untuk upload thumbnail</p>
                            <p class="text-[10px] text-zinc-400 mt-1">PNG, JPG, WEBP hingga 5MB</p>
                        </div>
                    </template>

                    <input type="file" x-ref="thumbnailInput" @change="previewImage" accept="image/*" class="hidden">
                </div>
            </div>

            <!-- Category Card -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-5 shadow-sm">
                <label class="block text-xs font-semibold uppercase text-zinc-500 mb-2">Kategori Berita</label>
                <select x-model="categoryId" required class="w-full h-9 px-3 text-sm bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    <option value="">Pilih Kategori...</option>
                    <?php foreach ($catList as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Tags Card -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-5 shadow-sm">
                <label class="block text-xs font-semibold uppercase text-zinc-500 mb-2">Tag & Topik Terkait</label>
                <div class="max-h-44 overflow-y-auto space-y-1.5 pr-1">
                    <?php foreach ($tagList as $tag): ?>
                    <label class="flex items-center gap-2 p-1.5 rounded hover:bg-zinc-50 dark:hover:bg-zinc-800/60 cursor-pointer text-xs text-zinc-700 dark:text-zinc-300 transition-colors">
                        <input type="checkbox" value="<?= $tag['id'] ?>" x-model="selectedTags" class="rounded text-blue-600 focus:ring-blue-500">
                        <span>#<?= htmlspecialchars($tag['name']) ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Flags Card (Featured & Trending) -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-5 shadow-sm space-y-3">
                <label class="block text-xs font-semibold uppercase text-zinc-500 mb-1">Sorotan Berita</label>

                <label class="flex items-center justify-between p-2.5 rounded-lg border border-zinc-100 dark:border-zinc-800 cursor-pointer hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition">
                    <div>
                        <span class="text-xs font-semibold text-zinc-800 dark:text-zinc-200 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            Featured Story
                        </span>
                        <p class="text-[11px] text-zinc-400">Tampil di banner utama homepage</p>
                    </div>
                    <input type="checkbox" x-model="isFeatured" class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500">
                </label>

                <label class="flex items-center justify-between p-2.5 rounded-lg border border-zinc-100 dark:border-zinc-800 cursor-pointer hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition">
                    <div>
                        <span class="text-xs font-semibold text-zinc-800 dark:text-zinc-200 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/></svg>
                            Trending Story
                        </span>
                        <p class="text-[11px] text-zinc-400">Masuk ke daftar berita paling dicari</p>
                    </div>
                    <input type="checkbox" x-model="isTrending" class="w-4 h-4 rounded text-rose-600 focus:ring-rose-500">
                </label>
            </div>

            <!-- Bottom Action Buttons 
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-4 shadow-sm flex flex-col gap-2.5">
                <button type="button" @click="submitPost('published')" :disabled="loading"
                    class="w-full h-10 px-4 text-xs font-semibold bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-sm transition-all inline-flex items-center justify-center gap-2 disabled:opacity-50">
                    <span x-show="loading" class="animate-spin inline-block w-3.5 h-3.5 border-2 border-white/20 border-t-white rounded-full"></span>
                    <svg x-show="!loading" class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Publikasikan Berita</span>
                </button>
                <button type="button" @click="submitPost('draft')" :disabled="loading"
                    class="w-full h-10 px-4 text-xs font-semibold bg-white hover:bg-zinc-50 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-zinc-800 dark:text-zinc-200 border border-zinc-300 dark:border-zinc-700 rounded-xl transition-all inline-flex items-center justify-center gap-2 shadow-xs disabled:opacity-50">
                    <svg class="w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                    <span>Simpan Sebagai Draft</span>
                </button>
            </div>
            -->
        </div>
    </form>
</div>

<!-- Quill.js Library -->
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

<script>
function createPostPage() {
    return {
        title: '',
        slug: '',
        excerpt: '',
        categoryId: '',
        selectedTags: [],
        isFeatured: false,
        isTrending: false,
        metaTitle: '',
        metaDescription: '',
        metaKeywords: '',
        thumbPreview: null,
        thumbFile: null,
        quill: null,
        loading: false,

        init() {
            this.quill = new Quill('#editor-container', {
                theme: 'snow',
                placeholder: 'Tuliskan ulasan, berita atau tutorial teknologi secara lengkap di sini…',
                modules: {
                    toolbar: [
                        [{ 'header': [1, 2, 3, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        ['blockquote', 'code-block'],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                        [{ 'color': [] }, { 'background': [] }],
                        ['link', 'image', 'video'],
                        ['clean']
                    ]
                }
            });
        },

        autoSlug() {
            this.slug = this.title
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9-]+/g, '-')
                .replace(/^-+|-+$/g, '');
        },

        previewImage(e) {
            const file = e.target.files[0];
            if (!file) return;
            this.thumbFile = file;
            const reader = new FileReader();
            reader.onload = (ev) => {
                this.thumbPreview = ev.target.result;
            };
            reader.readAsDataURL(file);
        },

        async submitPost(status = 'published') {
            const content = this.quill.root.innerHTML;
            if (!this.title.trim()) {
                alert('Judul berita tidak boleh kosong.');
                return;
            }
            if (this.quill.getText().trim().length === 0) {
                alert('Konten berita tidak boleh kosong.');
                return;
            }

            this.loading = true;
            const formData = new FormData();
            formData.append('title', this.title);
            formData.append('slug', this.slug);
            formData.append('excerpt', this.excerpt);
            formData.append('content', content);
            formData.append('category_id', this.categoryId);
            formData.append('status', status);
            formData.append('is_featured', this.isFeatured ? 1 : 0);
            formData.append('is_trending', this.isTrending ? 1 : 0);
            formData.append('meta_title', this.metaTitle);
            formData.append('meta_description', this.metaDescription);
            formData.append('meta_keywords', this.metaKeywords);

            this.selectedTags.forEach(tagId => {
                formData.append('tags[]', tagId);
            });

            if (this.thumbFile) {
                formData.append('thumbnail', this.thumbFile);
            }

            try {
                const res = await fetch('<?= BASE_URL ?>/ajax/posts/store', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '<?= CSRF_TOKEN ?>' },
                    body: formData
                });
                const data = await res.json();
                if (data.success) {
                    window.location.href = data.redirect || '<?= BASE_URL ?>/admin/posts';
                } else {
                    alert(data.message || 'Gagal menyimpan berita.');
                }
            } catch (err) {
                alert('Gagal menghubungi server.');
            } finally {
                this.loading = false;
            }
        }
    };
}
</script>
