<?php
$siteDesc   = $settings['site_description'] ?? 'TrendingTekno adalah portal independen penyaji informasi dan tren teknologi terkini, ulasan gadget, perkembangan AI, hardware, software, dan industri digital masa depan.';
$socialTw   = $settings['social_twitter'] ?? 'https://twitter.com/trendingtekno';
$socialIg   = $settings['social_instagram'] ?? 'https://instagram.com/trendingtekno';
$socialYt   = $settings['social_youtube'] ?? 'https://youtube.com/@trendingtekno';
$footerCopy = $settings['footer_copyright'] ?? 'TrendingTekno. Hak Cipta Dilindungi Undang-Undang.';

$footerRubrik = $menusByLocation['footer_rubrik'] ?? [];
$footerInfo   = $menusByLocation['footer_info'] ?? [];

$defaultRubrik = [
    ['label'=>'Artificial Intelligence','url'=>BASE_URL.'/category/artificial-intelligence','target'=>'_self'],
    ['label'=>'Gadget & Smartphone','url'=>BASE_URL.'/category/gadget-smartphone','target'=>'_self'],
    ['label'=>'Hardware & PC','url'=>BASE_URL.'/category/hardware-pc','target'=>'_self'],
    ['label'=>'Games & Esports','url'=>BASE_URL.'/category/games-console','target'=>'_self'],
    ['label'=>'Bisnis & Startup','url'=>BASE_URL.'/category/startup-bisnis','target'=>'_self'],
    ['label'=>'Tips & Tutorial','url'=>BASE_URL.'/category/tips-tutorial','target'=>'_self'],
];
$defaultInfo = [
    ['label'=>'Tentang Kami','url'=>BASE_URL.'/about','target'=>'_self'],
    ['label'=>'Pedoman Media Siber','url'=>BASE_URL.'/terms','target'=>'_self'],
    ['label'=>'Kebijakan Privasi','url'=>BASE_URL.'/privacy','target'=>'_self'],
    ['label'=>'Login Redaksi','url'=>BASE_URL.'/login','target'=>'_self'],
];
if (empty($footerRubrik)) $footerRubrik = $defaultRubrik;
if (empty($footerInfo))   $footerInfo   = $defaultInfo;

$resolveMenuUrl = function(string $url): string {
    $url = trim($url);
    if ($url === '') return '#';
    if (preg_match('~^(https?://|mailto:|tel:|#)~i', $url)) return $url;
    return BASE_URL . '/' . ltrim($url, '/');
};
?>

<footer class="border-t border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 mt-20 pt-12 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 pb-12 border-b border-zinc-100 dark:border-zinc-800/80">
            <!-- Brand Column (2 cols) -->
            <div class="lg:col-span-2 space-y-4">
                <a href="<?= BASE_URL ?>/" class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center text-white shadow-md">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span class="text-xl font-extrabold font-heading tracking-tight text-zinc-900 dark:text-white">
                        Trending<span class="text-blue-600 dark:text-blue-400">Tekno</span>
                    </span>
                </a>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 leading-relaxed max-w-sm">
                    <?= htmlspecialchars($siteDesc) ?>
                </p>
                <div class="flex items-center gap-3 pt-2 text-zinc-400">
                    <a href="<?= htmlspecialchars($socialTw) ?>" target="_blank" rel="noopener" class="w-8 h-8 rounded-lg bg-zinc-100 dark:bg-zinc-900 hover:bg-blue-500 hover:text-white flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="<?= htmlspecialchars($socialIg) ?>" target="_blank" rel="noopener" class="w-8 h-8 rounded-lg bg-zinc-100 dark:bg-zinc-900 hover:bg-pink-600 hover:text-white flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="<?= htmlspecialchars($socialYt) ?>" target="_blank" rel="noopener" class="w-8 h-8 rounded-lg bg-zinc-100 dark:bg-zinc-900 hover:bg-red-600 hover:text-white flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Rubrik Berita -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-zinc-900 dark:text-zinc-100 mb-3">Rubrik Berita</h4>
                <ul class="space-y-2 text-xs text-zinc-500 dark:text-zinc-400">
                    <?php foreach ($footerRubrik as $item):
                        $url = $resolveMenuUrl($item['url'] ?? '#');
                        $targetAttr = (($item['target'] ?? '_self') === '_blank') ? ' target="_blank" rel="noopener noreferrer"' : '';
                    ?>
                    <li><a href="<?= htmlspecialchars($url) ?>"<?= $targetAttr ?> class="hover:text-blue-600 dark:hover:text-blue-400"><?= htmlspecialchars($item['label'] ?? '') ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Informasi & Legal -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-zinc-900 dark:text-zinc-100 mb-3">Informasi</h4>
                <ul class="space-y-2 text-xs text-zinc-500 dark:text-zinc-400">
                    <?php foreach ($footerInfo as $item):
                        $url = $resolveMenuUrl($item['url'] ?? '#');
                        $targetAttr = (($item['target'] ?? '_self') === '_blank') ? ' target="_blank" rel="noopener noreferrer"' : '';
                    ?>
                    <li><a href="<?= htmlspecialchars($url) ?>"<?= $targetAttr ?> class="hover:text-blue-600 dark:hover:text-blue-400"><?= htmlspecialchars($item['label'] ?? '') ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Newsletter Box -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-zinc-900 dark:text-zinc-100 mb-3">Update Harian</h4>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-3">Dapatkan rangkuman berita tekno terhangat langsung ke email Anda.</p>
                <form onsubmit="event.preventDefault(); alert('Terima kasih telah berlangganan TrendingTekno!');" class="space-y-2">
                    <input type="email" required placeholder="nama@email.com" class="w-full h-8 px-3 text-xs bg-zinc-50 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:outline-none focus:ring-1 focus:ring-blue-600">
                    <button type="submit" class="w-full h-8 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg shadow-sm transition-colors">
                        Langganan Gratis
                    </button>
                </form>
            </div>
        </div>

        <!-- Copyright -->
        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-zinc-400">
            <p>&copy; <?= date('Y') ?> <strong class="text-zinc-700 dark:text-zinc-300"><?= htmlspecialchars($footerCopy) ?></strong></p>
            <p class="text-[11px]">Upgrade dari trendingtekno.my.id &bull; Built with Vanilla PHP MVC</p>
        </div>
    </div>
</footer>
