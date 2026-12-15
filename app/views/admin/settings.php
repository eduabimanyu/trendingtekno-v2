<?php
$s = $settings ?? [];
?>

<div class="fade-in max-w-4xl space-y-6" x-data="{ tab: 'general' }">

    <!-- Page header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <h1 class="text-xl font-bold font-heading text-zinc-900 dark:text-zinc-100 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                Pengaturan Situs & Portal
            </h1>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                Kelola identitas portal berita TrendingTekno, informasi redaksi, dan akun media sosial resmi.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="<?= BASE_URL ?>/" target="_blank"
                class="h-9 px-3.5 rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-xs font-semibold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-700 inline-flex items-center gap-1.5 transition shadow-xs">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Lihat Portal
            </a>
        </div>
    </div>

    <!-- Tab navigation -->
    <div class="flex border-b border-zinc-200 dark:border-zinc-800 gap-1 overflow-x-auto no-scrollbar">
        <button @click="tab = 'general'" :class="tab === 'general' ? 'border-blue-600 text-blue-600 dark:text-blue-400' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300'"
            class="px-4 py-2.5 text-xs font-bold border-b-2 transition-colors flex items-center gap-2 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            Identitas Portal
        </button>
        <button @click="tab = 'contact'" :class="tab === 'contact' ? 'border-blue-600 text-blue-600 dark:text-blue-400' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300'"
            class="px-4 py-2.5 text-xs font-bold border-b-2 transition-colors flex items-center gap-2 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            Kontak & Redaksi
        </button>
        <button @click="tab = 'social'" :class="tab === 'social' ? 'border-blue-600 text-blue-600 dark:text-blue-400' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300'"
            class="px-4 py-2.5 text-xs font-bold border-b-2 transition-colors flex items-center gap-2 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
            Media Sosial
        </button>
        <button @click="tab = 'system'" :class="tab === 'system' ? 'border-blue-600 text-blue-600 dark:text-blue-400' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300'"
            class="px-4 py-2.5 text-xs font-bold border-b-2 transition-colors flex items-center gap-2 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            Tampilan & Sistem
        </button>
        <button @click="tab = 'backup'" :class="tab === 'backup' ? 'border-blue-600 text-blue-600 dark:text-blue-400' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300'"
            class="px-4 py-2.5 text-xs font-bold border-b-2 transition-colors flex items-center gap-2 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
            Backup & Restore
        </button>
    </div>

    <!-- Alert placeholder -->
    <div id="settings-alert" class="hidden px-4 py-3 rounded-xl text-xs font-medium"></div>

    <!-- Form -->
    <form id="settings-form" onsubmit="saveSettings(event)" enctype="multipart/form-data" class="space-y-6">

        <!-- ── TAB 1: IDENTITAS PORTAL ── -->
        <div x-show="tab === 'general'" class="space-y-5">
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 p-5 sm:p-6 space-y-5 shadow-xs">
                <div class="border-b border-zinc-100 dark:border-zinc-800 pb-3">
                    <h3 class="text-sm font-bold font-heading text-zinc-900 dark:text-zinc-100">Informasi Utama Portal</h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Nama dan deskripsi yang muncul pada header, title tab browser, dan meta deskripsi SEO.</p>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Nama Situs / Portal</label>
                        <input type="text" name="site_name" value="<?= htmlspecialchars($s['site_name'] ?? 'TrendingTekno') ?>" required
                            class="w-full h-10 px-3.5 text-sm bg-zinc-50 dark:bg-zinc-800/80 border border-zinc-200 dark:border-zinc-700 rounded-xl text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Slogan / Tagline</label>
                        <input type="text" name="site_tagline" value="<?= htmlspecialchars($s['site_tagline'] ?? 'Portal Berita & Tren Teknologi Terkini') ?>" required
                            class="w-full h-10 px-3.5 text-sm bg-zinc-50 dark:bg-zinc-800/80 border border-zinc-200 dark:border-zinc-700 rounded-xl text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Deskripsi Portal (SEO & Footer)</label>
                    <textarea name="site_description" rows="3"
                        class="w-full p-3.5 text-sm bg-zinc-50 dark:bg-zinc-800/80 border border-zinc-200 dark:border-zinc-700 rounded-xl text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition leading-relaxed"><?= htmlspecialchars($s['site_description'] ?? 'TrendingTekno menyajikan update berita teknologi harian, ulasan gadget, kecerdasan buatan (AI), software, dan panduan tekno praktis.') ?></textarea>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Teks Copyright Footer</label>
                    <input type="text" name="footer_copyright" value="<?= htmlspecialchars($s['footer_copyright'] ?? 'TrendingTekno. Hak Cipta Dilindungi Undang-Undang.') ?>"
                        class="w-full h-10 px-3.5 text-sm bg-zinc-50 dark:bg-zinc-800/80 border border-zinc-200 dark:border-zinc-700 rounded-xl text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                </div>
            </div>
        </div>

        <!-- ── TAB 2: KONTAK & REDAKSI ── -->
        <div x-show="tab === 'contact'" class="space-y-5" style="display:none">
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 p-5 sm:p-6 space-y-5 shadow-xs">
                <div class="border-b border-zinc-100 dark:border-zinc-800 pb-3">
                    <h3 class="text-sm font-bold font-heading text-zinc-900 dark:text-zinc-100">Kontak Resmi & Media Siber</h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Informasi kontak redaksi untuk pers, pengaduan pemberitaan, dan kerjasama periklanan.</p>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Email Redaksi</label>
                        <input type="email" name="contact_email" value="<?= htmlspecialchars($s['contact_email'] ?? 'redaksi@trendingtekno.my.id') ?>"
                            class="w-full h-10 px-3.5 text-sm bg-zinc-50 dark:bg-zinc-800/80 border border-zinc-200 dark:border-zinc-700 rounded-xl text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Nomor Telepon / Hotline</label>
                        <input type="text" name="contact_phone" value="<?= htmlspecialchars($s['contact_phone'] ?? '+62 812-3456-7890') ?>"
                            class="w-full h-10 px-3.5 text-sm bg-zinc-50 dark:bg-zinc-800/80 border border-zinc-200 dark:border-zinc-700 rounded-xl text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Alamat Kantor Redaksi</label>
                    <textarea name="address" rows="2"
                        class="w-full p-3.5 text-sm bg-zinc-50 dark:bg-zinc-800/80 border border-zinc-200 dark:border-zinc-700 rounded-xl text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition"><?= htmlspecialchars($s['address'] ?? 'Gedung Cyber Media Lt. 5, Jl. Teknologi Digital No. 8, Indonesia') ?></textarea>
                </div>
            </div>
        </div>

        <!-- ── TAB 3: MEDIA SOSIAL ── -->
        <div x-show="tab === 'social'" class="space-y-5" style="display:none">
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 p-5 sm:p-6 space-y-5 shadow-xs">
                <div class="border-b border-zinc-100 dark:border-zinc-800 pb-3">
                    <h3 class="text-sm font-bold font-heading text-zinc-900 dark:text-zinc-100">Kanal Media Sosial Portal</h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Tautan akun resmi yang tampil pada footer portal dan widget bagikan berita.</p>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Twitter / X URL</label>
                        <input type="url" name="social_twitter" value="<?= htmlspecialchars($s['social_twitter'] ?? 'https://twitter.com/trendingtekno') ?>"
                            class="w-full h-10 px-3.5 text-sm bg-zinc-50 dark:bg-zinc-800/80 border border-zinc-200 dark:border-zinc-700 rounded-xl text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Instagram URL</label>
                        <input type="url" name="social_instagram" value="<?= htmlspecialchars($s['social_instagram'] ?? 'https://instagram.com/trendingtekno') ?>"
                            class="w-full h-10 px-3.5 text-sm bg-zinc-50 dark:bg-zinc-800/80 border border-zinc-200 dark:border-zinc-700 rounded-xl text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Facebook Page URL</label>
                        <input type="url" name="social_facebook" value="<?= htmlspecialchars($s['social_facebook'] ?? 'https://facebook.com/trendingtekno') ?>"
                            class="w-full h-10 px-3.5 text-sm bg-zinc-50 dark:bg-zinc-800/80 border border-zinc-200 dark:border-zinc-700 rounded-xl text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">YouTube Channel URL</label>
                        <input type="url" name="social_youtube" value="<?= htmlspecialchars($s['social_youtube'] ?? 'https://youtube.com/@trendingtekno') ?>"
                            class="w-full h-10 px-3.5 text-sm bg-zinc-50 dark:bg-zinc-800/80 border border-zinc-200 dark:border-zinc-700 rounded-xl text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    </div>
                </div>
            </div>
        </div>

        <!-- ── TAB 4: SISTEM & TAMPILAN ── -->
        <div x-show="tab === 'system'" class="space-y-5" style="display:none">
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 p-5 sm:p-6 space-y-5 shadow-xs">
                <div class="border-b border-zinc-100 dark:border-zinc-800 pb-3">
                    <h3 class="text-sm font-bold font-heading text-zinc-900 dark:text-zinc-100">Template Tema Portal</h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Pilih gaya warna aksen untuk seluruh halaman (publik & panel admin). Mode gelap/terang tetap mengikuti tombol di bawah.</p>
                </div>

                <?php $currentTheme = $s['theme_template'] ?? 'default'; ?>
                <div class="grid sm:grid-cols-2 gap-4" x-data="{ pick: '<?= htmlspecialchars($currentTheme) ?>' }">
                    <!-- Default -->
                    <label class="cursor-pointer">
                        <input type="radio" name="theme_template" value="default" class="peer sr-only" x-model="pick"
                            <?= $currentTheme === 'default' ? 'checked' : '' ?>>
                        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 p-4 transition peer-checked:ring-2 peer-checked:ring-blue-600 peer-checked:border-blue-600 hover:border-zinc-300 dark:hover:border-zinc-600">
                            <div class="rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-700 mb-3 flex h-16">
                                <div class="w-1/4 bg-zinc-100 dark:bg-zinc-800 p-1.5 space-y-1">
                                    <div class="h-1.5 w-full rounded bg-blue-600"></div>
                                    <div class="h-1.5 w-3/4 rounded bg-zinc-300 dark:bg-zinc-600"></div>
                                    <div class="h-1.5 w-2/3 rounded bg-zinc-300 dark:bg-zinc-600"></div>
                                </div>
                                <div class="flex-1 bg-white dark:bg-zinc-900 p-1.5 space-y-1">
                                    <div class="h-1.5 w-1/2 rounded bg-blue-600"></div>
                                    <div class="h-1.5 w-full rounded bg-zinc-200 dark:bg-zinc-700"></div>
                                    <div class="h-1.5 w-4/5 rounded bg-zinc-200 dark:bg-zinc-700"></div>
                                </div>
                            </div>
                            <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Default</p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Aksen indigo/biru di atas basis terang atau gelap.</p>
                        </div>
                    </label>

                    <!-- Merah-Hitam -->
                    <label class="cursor-pointer">
                        <input type="radio" name="theme_template" value="red-black" class="peer sr-only" x-model="pick"
                            <?= $currentTheme === 'red-black' ? 'checked' : '' ?>>
                        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 p-4 transition peer-checked:ring-2 peer-checked:ring-red-600 peer-checked:border-red-600 hover:border-zinc-300 dark:hover:border-zinc-600">
                            <div class="rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-700 mb-3 flex h-16 bg-zinc-950">
                                <div class="w-1/4 bg-zinc-900 p-1.5 space-y-1">
                                    <div class="h-1.5 w-full rounded bg-red-600"></div>
                                    <div class="h-1.5 w-3/4 rounded bg-zinc-700"></div>
                                    <div class="h-1.5 w-2/3 rounded bg-zinc-700"></div>
                                </div>
                                <div class="flex-1 bg-zinc-950 p-1.5 space-y-1">
                                    <div class="h-1.5 w-1/2 rounded bg-red-600"></div>
                                    <div class="h-1.5 w-full rounded bg-zinc-800"></div>
                                    <div class="h-1.5 w-4/5 rounded bg-zinc-800"></div>
                                </div>
                            </div>
                            <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Merah-Hitam</p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Aksen merah <span class="font-mono">#dc2626</span> di atas basis hitam.</p>
                        </div>
                    </label>
                </div>
                <p class="text-xs text-zinc-400">Perubahan berlaku setelah halaman dimuat ulang.</p>

                <div class="pt-4 border-t border-zinc-100 dark:border-zinc-800">
                    <div class="flex items-center justify-between py-2">
                        <div>
                            <p class="text-sm font-medium text-zinc-900 dark:text-zinc-100">Mode Gelap (Dark Mode)</p>
                            <p class="text-xs text-zinc-400 mt-0.5">Ubah tema antarmuka antara terang dan gelap</p>
                        </div>
                        <button type="button" onclick="Theme.toggle()"
                            class="px-3 py-1.5 rounded-lg border border-zinc-200 dark:border-zinc-700 bg-zinc-100 dark:bg-zinc-800 text-xs font-semibold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-200 dark:hover:bg-zinc-700 transition">
                            Ganti Tema
                        </button>
                    </div>
                </div>

                <div class="pt-4 border-t border-zinc-100 dark:border-zinc-800 text-xs text-zinc-400 space-y-1">
                    <p><strong>Environment:</strong> <?= htmlspecialchars($_ENV['APP_ENV'] ?? 'local') ?></p>
                    <p><strong>Base URL:</strong> <?= htmlspecialchars(BASE_URL ?: 'http://localhost:8000') ?></p>
                    <p><strong>PHP Version:</strong> <?= PHP_VERSION ?></p>
                </div>
            </div>
        </div>

        <!-- ── TAB 5: BACKUP & RESTORE ── -->
        <div x-show="tab === 'backup'" class="space-y-5" style="display:none">

            <!-- Alert khusus backup -->
            <div id="backup-alert" class="hidden px-4 py-3 rounded-xl text-xs font-medium"></div>

            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 p-5 sm:p-6 space-y-4 shadow-xs">
                <div class="border-b border-zinc-100 dark:border-zinc-800 pb-3">
                    <h3 class="text-sm font-bold font-heading text-zinc-900 dark:text-zinc-100">Backup Database</h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Ekspor seluruh tabel (struktur + data) ke file <span class="font-mono">.sql</span> di <span class="font-mono">storage/backups</span>. Unduh dan simpan salinannya di luar server secara berkala.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" id="backup-create-btn" onclick="backupCreate()"
                        class="h-9 px-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md transition-all inline-flex items-center gap-2 disabled:opacity-50">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Buat Backup Sekarang
                    </button>
                    <span class="text-[11px] text-zinc-400">
                        <?= count($backups ?? []) ?> file ·
                        <?= number_format(array_sum(array_column($backups ?? [], 'size')) / 1024, 0, ',', '.') ?> KB total
                    </span>
                </div>

                <!-- Daftar file backup -->
                <div class="rounded-xl border border-zinc-100 dark:border-zinc-800 overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="bg-zinc-50 dark:bg-zinc-800/60 text-zinc-500 dark:text-zinc-400 text-left">
                                <th class="px-3.5 py-2.5 font-bold">File</th>
                                <th class="px-3.5 py-2.5 font-bold whitespace-nowrap">Ukuran</th>
                                <th class="px-3.5 py-2.5 font-bold whitespace-nowrap">Dibuat</th>
                                <th class="px-3.5 py-2.5 font-bold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="backup-list">
                            <?php foreach ($backups ?? [] as $b): ?>
                            <tr class="border-t border-zinc-100 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300">
                                <td class="px-3.5 py-2.5 font-mono text-[11px] break-all"><?= htmlspecialchars($b['name']) ?></td>
                                <td class="px-3.5 py-2.5 whitespace-nowrap"><?= $b['size'] >= 1048576 ? round($b['size'] / 1048576, 1) . ' MB' : round($b['size'] / 1024, 1) . ' KB' ?></td>
                                <td class="px-3.5 py-2.5 whitespace-nowrap"><?= date('d M Y H:i', $b['time']) ?></td>
                                <td class="px-3.5 py-2.5">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="<?= BASE_URL ?>/admin/backups/download/<?= rawurlencode($b['name']) ?>"
                                            class="px-2.5 py-1.5 rounded-lg border border-zinc-200 dark:border-zinc-700 text-[11px] font-semibold hover:bg-zinc-50 dark:hover:bg-zinc-800 transition">Unduh</a>
                                        <button type="button" onclick="backupRestore('<?= htmlspecialchars($b['name'], ENT_QUOTES) ?>')"
                                            class="px-2.5 py-1.5 rounded-lg border border-amber-200 dark:border-amber-900 bg-amber-50 dark:bg-amber-950/30 text-amber-700 dark:text-amber-300 text-[11px] font-semibold hover:bg-amber-100 dark:hover:bg-amber-950/60 transition">Pulihkan</button>
                                        <button type="button" onclick="backupDelete('<?= htmlspecialchars($b['name'], ENT_QUOTES) ?>')"
                                            class="px-2.5 py-1.5 rounded-lg border border-rose-200 dark:border-rose-900 bg-rose-50 dark:bg-rose-950/30 text-rose-700 dark:text-rose-300 text-[11px] font-semibold hover:bg-rose-100 dark:hover:bg-rose-950/60 transition">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($backups)): ?>
                            <tr class="border-t border-zinc-100 dark:border-zinc-800">
                                <td colspan="4" class="px-3.5 py-6 text-center text-zinc-400">Belum ada file backup. Klik "Buat Backup Sekarang" untuk memulai.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Unggah file .sql -->
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 p-5 sm:p-6 space-y-4 shadow-xs">
                <div class="border-b border-zinc-100 dark:border-zinc-800 pb-3">
                    <h3 class="text-sm font-bold font-heading text-zinc-900 dark:text-zinc-100">Pulihkan dari File Unggahan</h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Punya file <span class="font-mono">.sql</span> (mis. hasil unduhan dari server lain)? Unggah dulu, lalu jalankan "Pulihkan" dari daftar di atas.</p>
                </div>
                <div class="flex flex-wrap items-end gap-3">
                    <div class="space-y-1.5 flex-1 min-w-[240px]">
                        <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">File SQL (maks. 64 MB)</label>
                        <input type="file" id="backup-file" accept=".sql,application/sql,text/plain"
                            class="w-full text-xs text-zinc-600 dark:text-zinc-300 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-zinc-100 file:text-zinc-700 hover:file:bg-zinc-200 dark:file:bg-zinc-800 dark:file:text-zinc-200 dark:hover:file:bg-zinc-700 cursor-pointer">
                    </div>
                    <button type="button" id="backup-upload-btn" onclick="backupUpload()"
                        class="h-9 px-4 border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-xs font-bold text-zinc-700 dark:text-zinc-300 rounded-xl hover:bg-zinc-50 dark:hover:bg-zinc-700 transition disabled:opacity-50">
                        Unggah & Simpan
                    </button>
                </div>
            </div>

            <!-- Peringatan -->
            <div class="rounded-xl border border-amber-200 dark:border-amber-900 bg-amber-50 dark:bg-amber-950/30 p-4 text-xs text-amber-800 dark:text-amber-300 leading-relaxed">
                <strong class="font-bold">⚠ Peringatan:</strong> tindakan <strong>Pulihkan</strong> akan <strong>menimpa seluruh data saat ini</strong> (artikel, kategori, pengguna, komentar, pengaturan) dengan isi file backup — dan tidak bisa dibatalkan. Selalu buat backup terbaru sebelum melakukan restore.
            </div>
        </div>

        <!-- Submit Bar -->
        <div x-show="tab !== 'backup'" class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-800">
            <button type="submit" id="save-btn"
                class="h-10 px-6 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-md transition-all inline-flex items-center gap-2 disabled:opacity-50">
                <svg id="save-spinner" class="hidden w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/></svg>
                <span id="save-text">Simpan Perubahan</span>
            </button>
        </div>

    </form>
</div>

<script>
async function saveSettings(e) {
    e.preventDefault();
    const btn = document.getElementById('save-btn');
    const txt = document.getElementById('save-text');
    const spn = document.getElementById('save-spinner');
    const alt = document.getElementById('settings-alert');
    const form = document.getElementById('settings-form');

    btn.disabled = true;
    spn.classList.remove('hidden');
    txt.textContent = 'Menyimpan...';
    alt.classList.add('hidden');

    try {
        const formData = new FormData(form);
        const res = await Ajax.post(BASE_URL + '/ajax/settings/update', formData);

        if (res.success) {
            alt.className = 'px-4 py-3 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800';
            alt.textContent = res.message || 'Pengaturan berhasil disimpan!';
            alt.classList.remove('hidden');
            if (typeof App !== 'undefined' && App.toast) {
                App.toast(res.message, 'success');
            }
        } else {
            alt.className = 'px-4 py-3 rounded-xl text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200 dark:bg-rose-950/40 dark:text-rose-300 dark:border-rose-800';
            alt.textContent = res.message || 'Gagal menyimpan pengaturan.';
            alt.classList.remove('hidden');
        }
    } catch (err) {
        alt.className = 'px-4 py-3 rounded-xl text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200 dark:bg-rose-950/40 dark:text-rose-300 dark:border-rose-800';
        alt.textContent = 'Terjadi kesalahan sistem saat menyimpan pengaturan.';
        alt.classList.remove('hidden');
    } finally {
        btn.disabled = false;
        spn.classList.add('hidden');
        txt.textContent = 'Simpan Perubahan';
    }
}

// ── Backup & Restore ──────────────────────────────────────────
function backupAlert(ok, msg) {
    const alt = document.getElementById('backup-alert');
    if (!alt) return;
    alt.className = ok
        ? 'px-4 py-3 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800'
        : 'px-4 py-3 rounded-xl text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200 dark:bg-rose-950/40 dark:text-rose-300 dark:border-rose-800';
    alt.textContent = msg;
    alt.classList.remove('hidden');
    if (typeof App !== 'undefined' && App.toast) App.toast(msg, ok ? 'success' : 'error');
}

function backupBusy(btn, busy, label) {
    if (!btn) return;
    if (busy) {
        btn.dataset.orig = btn.textContent;
        btn.disabled = true;
        btn.textContent = label;
    } else {
        btn.disabled = false;
        if (btn.dataset.orig) btn.textContent = btn.dataset.orig;
    }
}

async function backupCreate() {
    const btn = document.getElementById('backup-create-btn');
    backupBusy(btn, true, 'Membuat backup...');
    try {
        const res = await Ajax.post(BASE_URL + '/ajax/backup/create', {});
        if (res.success) {
            location.reload(); // daftar file ikut diperbarui
        } else {
            backupAlert(false, res.message || 'Backup gagal dibuat.');
        }
    } catch (err) {
        backupAlert(false, 'Terjadi kesalahan sistem saat membuat backup.');
    } finally {
        backupBusy(btn, false);
    }
}

async function backupRestore(name) {
    if (!confirm('PULIHKAN database dari "' + name + '"?\n\nSeluruh data saat ini akan DIGANTIKAN dengan isi backup ini. Tindakan ini tidak bisa dibatalkan.')) return;
    try {
        const res = await Ajax.post(BASE_URL + '/ajax/backup/restore', { file: name });
        if (res.success) {
            backupAlert(true, res.message || 'Database berhasil dipulihkan.');
        } else {
            backupAlert(false, res.message || 'Restore gagal.');
        }
    } catch (err) {
        backupAlert(false, 'Terjadi kesalahan sistem saat restore.');
    }
}

async function backupDelete(name) {
    if (!confirm('Hapus file backup "' + name + '"?')) return;
    try {
        const res = await Ajax.post(BASE_URL + '/ajax/backup/delete', { file: name });
        if (res.success) {
            location.reload();
        } else {
            backupAlert(false, res.message || 'Gagal menghapus file.');
        }
    } catch (err) {
        backupAlert(false, 'Terjadi kesalahan sistem saat menghapus file.');
    }
}

async function backupUpload() {
    const input = document.getElementById('backup-file');
    const btn = document.getElementById('backup-upload-btn');
    if (!input || !input.files.length) {
        backupAlert(false, 'Pilih file .sql terlebih dahulu.');
        return;
    }
    const fd = new FormData();
    fd.append('backup', input.files[0]);
    backupBusy(btn, true, 'Mengunggah...');
    try {
        const res = await Ajax.post(BASE_URL + '/ajax/backup/upload', fd);
        if (res.success) {
            location.reload();
        } else {
            backupAlert(false, res.message || 'Unggahan gagal.');
        }
    } catch (err) {
        backupAlert(false, 'Terjadi kesalahan sistem saat mengunggah file.');
    } finally {
        backupBusy(btn, false);
    }
}
</script>
