<?php
/**
 * Slot iklan reusable untuk tema client.
 *
 * Variabel yang diharapkan:
 *   $adsByPlacement  array hasil Ad::getActiveGrouped() (auto di-inject oleh Controller::client)
 *   $adsSlot         kunci placement: home_top | home_inline | sidebar_top | sidebar_bottom
 *   $adsVariant      opsional: 'wide' | 'inline' | 'sidebar' (default mengikuti slot)
 */
$adsSlot    = $adsSlot ?? '';
$adsVariant = $adsVariant ?? (str_starts_with($adsSlot, 'sidebar') ? 'sidebar' : 'wide');
$slotAds    = ($adsByPlacement ?? [])[$adsSlot] ?? [];

if ($slotAds === []) {
    return;
}

// Tampilan polos: tanpa border, background, padding, dan shadow.
// Label tetap ada untuk pembaca layar, tapi tidak ditampilkan secara visual.
$wrapperClass = 'w-full text-center';

$imgLimit = $adsVariant === 'sidebar' ? 'max-h-[250px]' : 'max-h-[280px]';
?>
<?php foreach ($slotAds as $ad): ?>
<div class="ad-slot <?= $wrapperClass ?>" data-ad-slot="<?= htmlspecialchars($adsSlot) ?>" data-ad-id="<?= (int) $ad['id'] ?>">
    <span class="sr-only">Iklan</span>

    <?php if ($ad['type'] === 'html' && !empty($ad['html'])): ?>
        <?= $ad['html'] ?>
    <?php elseif (!empty($ad['image'])): ?>
        <?php $imgSrc = (str_starts_with($ad['image'], 'http://') || str_starts_with($ad['image'], 'https://')) ? $ad['image'] : BASE_URL . '/' . $ad['image']; ?>
        <?php if (!empty($ad['target_url'])): ?>
        <a href="<?= htmlspecialchars($ad['target_url']) ?>" target="_blank" rel="noopener noreferrer sponsored nofollow">
            <img src="<?= htmlspecialchars($imgSrc) ?>"
                 alt="<?= htmlspecialchars($ad['alt_text'] ?? 'Iklan') ?>"
                 <?php if (!empty($ad['width'])): ?>width="<?= (int) $ad['width'] ?>"<?php endif; ?>
                 <?php if (!empty($ad['height'])): ?>height="<?= (int) $ad['height'] ?>"<?php endif; ?>
                 class="mx-auto <?= $imgLimit ?> w-auto max-w-full object-contain rounded-lg">
        </a>
        <?php else: ?>
        <img src="<?= htmlspecialchars($imgSrc) ?>"
             alt="<?= htmlspecialchars($ad['alt_text'] ?? 'Iklan') ?>"
             <?php if (!empty($ad['width'])): ?>width="<?= (int) $ad['width'] ?>"<?php endif; ?>
             <?php if (!empty($ad['height'])): ?>height="<?= (int) $ad['height'] ?>"<?php endif; ?>
             class="mx-auto <?= $imgLimit ?> w-auto max-w-full object-contain rounded-lg">
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php endforeach; ?>
