<?php
$s = $settings ?? [];
?>

<!-- Header -->
<section class="bg-white dark:bg-zinc-950 border-b border-zinc-200 dark:border-zinc-800 py-14 sm:py-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 fade-in">
        <p class="text-xs font-semibold uppercase tracking-widest text-blue-600 dark:text-blue-400 mb-3">Tentang Kami</p>
        <h1 class="text-3xl sm:text-4xl font-bold font-heading text-zinc-900 dark:text-zinc-100 leading-tight mb-4 max-w-2xl">
            Membawa Wawasan & Tren Teknologi Masa Depan ke Hadapan Anda.
        </h1>
        <p class="text-base text-zinc-500 dark:text-zinc-400 max-w-xl leading-relaxed">
            TrendingTekno v2 adalah portal berita independen yang fokus menyajikan dinamika teknologi, kecerdasan buatan (AI), inovasi gadget, review hardware, dan ekosistem startup digital.
        </p>
    </div>
</section>

<!-- Mission -->
<section class="bg-zinc-50 dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-800 py-14 sm:py-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="fade-in space-y-4">
                <p class="text-xs font-semibold uppercase tracking-widest text-zinc-400">Visi & Misi Redaksi</p>
                <h2 class="text-2xl font-bold font-heading text-zinc-900 dark:text-zinc-100">Informasi Cepat, Analisis Akurat, Bahasa Mudah Dipahami.</h2>
                <p class="text-sm text-zinc-500 dark:text-zinc-400 leading-relaxed">
                    Di tengah derasnya arus disrupsi teknologi, TrendingTekno berkomitmen menjadi rujukan terpercaya bagi para pegiat teknologi, pengembang perangkat lunak, antusias gadget, hingga pelaku bisnis di Indonesia.
                </p>
                <p class="text-sm text-zinc-500 dark:text-zinc-400 leading-relaxed">
                    Setiap ulasan dan berita ditulis dengan integritas tinggi dan sudut pandang mendalam untuk membantu Anda mengambil keputusan terbaik dalam memilih perangkat maupun teknologi masa depan.
                </p>
            </div>
            <div class="grid grid-cols-2 gap-4 fade-in">
                <div class="bg-white dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 rounded-xl p-5">
                    <p class="text-2xl font-bold font-heading text-blue-600">24/7</p>
                    <p class="text-xs text-zinc-400 mt-1">Update Berita Harian</p>
                </div>
                <div class="bg-white dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 rounded-xl p-5">
                    <p class="text-2xl font-bold font-heading text-emerald-600">100%</p>
                    <p class="text-xs text-zinc-400 mt-1">Independen & Akurat</p>
                </div>
                <div class="bg-white dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 rounded-xl p-5">
                    <p class="text-2xl font-bold font-heading text-purple-600">AI-Ready</p>
                    <p class="text-xs text-zinc-400 mt-1">Liputan Tren AI & Data</p>
                </div>
                <div class="bg-white dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 rounded-xl p-5">
                    <p class="text-2xl font-bold font-heading text-amber-600">Modern</p>
                    <p class="text-xs text-zinc-400 mt-1">Performa Super Kencang</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Info -->
<section class="bg-white dark:bg-zinc-950 py-14 sm:py-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="p-8 rounded-2xl bg-gradient-to-r from-blue-900 to-indigo-900 text-white flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <h3 class="text-xl font-bold font-heading">Ingin Mengirimkan Rilis Pers atau Kerja Sama?</h3>
                <p class="text-sm text-blue-200 mt-1">Hubungi meja redaksi kami untuk informasi publikasi, wawancara, atau ulasan produk.</p>
            </div>
            <a href="mailto:<?= htmlspecialchars($s['contact_email'] ?? 'redaksi@trendingtekno.my.id') ?>"
                class="h-10 px-6 bg-white hover:bg-blue-50 text-blue-950 font-bold text-sm rounded-xl shadow-md transition-colors inline-flex items-center gap-2 shrink-0">
                Hubungi Redaksi &rarr;
            </a>
        </div>
    </div>
</section>
