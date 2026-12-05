<?php
/** Item komentar tunggal. Expects: $comment (array) */
$cmtName    = htmlspecialchars($comment['name'] ?? 'Pembaca', ENT_QUOTES, 'UTF-8');
$cmtContent = htmlspecialchars($comment['content'] ?? '', ENT_QUOTES, 'UTF-8');
$cmtDate    = !empty($comment['created_at'])
    ? date('d M Y, H:i', strtotime($comment['created_at']))
    : '';
$cmtInitial = strtoupper(mb_substr($comment['name'] ?? 'P', 0, 1));
?>
<div class="comment-item flex gap-3 py-5 border-b border-zinc-100 dark:border-zinc-800/80 last:border-0">
    <div class="w-9 h-9 shrink-0 rounded-full bg-gradient-to-br from-sky-500 to-indigo-600 text-white flex items-center justify-center text-sm font-bold">
        <?= htmlspecialchars($cmtInitial, ENT_QUOTES, 'UTF-8') ?>
    </div>
    <div class="min-w-0 flex-1">
        <div class="flex items-center gap-2 flex-wrap">
            <span class="text-sm font-bold text-zinc-900 dark:text-zinc-100"><?= $cmtName ?></span>
            <span class="text-[11px] text-zinc-400"><?= htmlspecialchars($cmtDate, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        <p class="mt-1 text-sm leading-relaxed text-zinc-700 dark:text-zinc-300 whitespace-pre-line break-words"><?= $cmtContent ?></p>
    </div>
</div>
