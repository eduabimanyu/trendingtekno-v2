<?php
// ── Template tema portal (site_settings.theme_template) ────────
// 'default' | 'red-black' — dipilih di Admin → Pengaturan Situs.
$themeTemplate = function_exists('theme_template') ? theme_template() : 'default';
$isRedBlack    = ($themeTemplate === 'red-black');

// Palet merah dipaksa sebagai aksen utama saat template merah-hitam aktif
// (menimpa $tailwindConfig dari layout: admin=indigo, superadmin=violet).
if ($isRedBlack) {
    $tailwindConfig = ['DEFAULT' => '#dc2626', 'hover' => '#b91c1c'];

    // Skala merah Tailwind — menggantikan skala blue/indigo/violet per shade.
    $redPalette = [
        '50'  => '#fef2f2', '100' => '#fee2e2', '200' => '#fecaca', '300' => '#fca5a5',
        '400' => '#f87171', '500' => '#ef4444', '600' => '#dc2626', '700' => '#b91c1c',
        '800' => '#991b1b', '900' => '#7f1d1d', '950' => '#450a0a',
    ];
}
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#18181b">
<?php if ($isRedBlack): ?>
<script>document.documentElement.classList.add('theme-redblack');</script>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/theme-redblack.css">
<?php endif; ?>
<meta name="csrf-token" content="<?= defined('CSRF_TOKEN') ? CSRF_TOKEN : '' ?>">
<title><?= htmlspecialchars($title ?? APP_NAME) ?></title>
<meta name="description" content="<?= htmlspecialchars($metaDesc ?? 'TrendingTekno - Portal Berita & Tren Teknologi Terkini') ?>">
<?php if (!empty($metaKeys)): ?><meta name="keywords" content="<?= htmlspecialchars($metaKeys) ?>"><?php endif; ?>
<meta property="og:title" content="<?= htmlspecialchars($title ?? APP_NAME) ?>">
<meta property="og:description" content="<?= htmlspecialchars($metaDesc ?? 'TrendingTekno - Portal Berita & Tren Teknologi Terkini') ?>">
<?php
// Canonical + og:url (self-referencing; controller bisa override lewat $canonical)
$pageUrl = !empty($canonical)
    ? $canonical
    : (function_exists('current_url') ? current_url() : '');
?>
<?php if ($pageUrl !== ''): ?>
<link rel="canonical" href="<?= htmlspecialchars($pageUrl, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:url" content="<?= htmlspecialchars($pageUrl, ENT_QUOTES, 'UTF-8') ?>">
<?php endif; ?>
<?php if (!empty($jsonLd)): ?><script type="application/ld+json"><?= $jsonLd ?></script><?php endif; ?>
<meta property="og:type" content="<?= htmlspecialchars($ogType ?? 'website', ENT_QUOTES, 'UTF-8') ?>">
<?php if (!empty($metaThumb)): ?>
<meta property="og:image" content="<?= htmlspecialchars($metaThumb) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image" content="<?= htmlspecialchars($metaThumb) ?>">
<?php endif; ?>
<link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>/public/favicon.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=Inter:ital,opsz,wght@0,14..32,300..800;1,14..32,300..800&family=Plus+Jakarta+Sans:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">
<script>if(localStorage.getItem('theme')==='dark')document.documentElement.classList.add('dark');</script>
<script>
    // Global Frontend Error Boundary
    window.addEventListener('error', function (event) {
        if (event.filename && !event.filename.includes(window.location.host) && !event.filename.includes('unpkg.com') && !event.filename.includes('tailwindcss')) {
            return;
        }
        console.error('Captured JS Error:', event.error || event.message);
        showErrorToast('A client-side error occurred: ' + event.message);
    });

    window.addEventListener('unhandledrejection', function (event) {
        console.error('Captured Promise Rejection:', event.reason);
        showErrorToast('Unhandled Promise Rejection: ' + (event.reason ? (event.reason.message || event.reason) : 'Unknown error'));
    });

    function showErrorToast(msg) {
        if (document.getElementById('js-error-toast')) return;
        const toast = document.createElement('div');
        toast.id = 'js-error-toast';
        toast.className = 'fixed top-4 right-4 z-[9999] max-w-sm w-full bg-red-50 dark:bg-red-950/80 backdrop-blur-md border border-red-200 dark:border-red-900/50 p-4 rounded-xl shadow-xl flex gap-3 transform translate-y-2 opacity-0 transition-all duration-300 pointer-events-auto';
        toast.innerHTML = `
            <div class="flex-shrink-0 text-red-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <div class="flex-1">
                <p class="text-sm font-semibold text-red-900 dark:text-red-200">Application Error</p>
                <p class="text-xs text-red-700 dark:text-red-300 mt-1 line-clamp-2">${msg}</p>
            </div>
            <button onclick="this.parentElement.remove()" class="flex-shrink-0 text-red-400 hover:text-red-600 dark:hover:text-red-300">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        `;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.classList.remove('translate-y-2', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');
        }, 100);
        setTimeout(() => {
            if (toast.parentElement) {
                toast.classList.remove('translate-y-0', 'opacity-100');
                toast.classList.add('translate-y-2', 'opacity-0');
                setTimeout(() => toast.remove(), 300);
            }
        }, 6000);
    }
</script>
<script>
    const tempWarn = console.warn;
    console.warn = function (...args) {
        if (args[0] && typeof args[0] === 'string' && args[0].includes('cdn.tailwindcss.com')) {
            return;
        }
        tempWarn.apply(console, args);
    };
</script>
<script src="https://cdn.tailwindcss.com"></script>
<script>
    console.warn = tempWarn;
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    heading: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                    display: ['"Plus Jakarta Sans"', 'sans-serif'],
                    dmsans: ['"DM Sans"', 'sans-serif'],
                },
                <?php if ($isRedBlack): ?>
                // Template Merah-Hitam: semua aksen blue/indigo/violet diarahkan
                // ke skala merah agar konsisten di seluruh halaman.
                colors: {
                    primary: <?= json_encode($tailwindConfig) ?>,
                    blue:    <?= json_encode($redPalette) ?>,
                    indigo:  <?= json_encode($redPalette) ?>,
                    violet:  <?= json_encode($redPalette) ?>
                }
                <?php elseif (!empty($tailwindConfig)): ?>
                colors: { primary: <?= json_encode($tailwindConfig) ?> }
                <?php endif; ?>
            }
        }
    };
</script>
<script defer src="https://unpkg.com/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
