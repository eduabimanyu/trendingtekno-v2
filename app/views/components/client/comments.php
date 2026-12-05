<?php
/**
 * Komentar pembaca + form dengan captcha aritmetika lokal.
 * Expects: $comments (array), $captcha (array), $p (array)
 */
$commentCount = count($comments);
$captchaQuestion = htmlspecialchars($captcha['question'] ?? '', ENT_QUOTES, 'UTF-8');
$captchaToken    = htmlspecialchars($captcha['token'] ?? '', ENT_QUOTES, 'UTF-8');
$commentPostId   = (int) ($p['id'] ?? 0);
?>
<section id="comments" class="pt-10 mt-10 border-t border-zinc-200 dark:border-zinc-800">
    <div class="flex items-center justify-between gap-3 mb-6">
        <h3 class="text-lg font-bold font-heading text-zinc-900 dark:text-white flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v10a2 2 0 01-2 2h-9l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v2z"/></svg>
            Komentar Pembaca
        </h3>
        <span id="comment-count" class="text-xs font-mono text-zinc-400"><?= $commentCount ?> komentar</span>
    </div>

    <form id="comment-form" class="p-5 rounded-2xl bg-zinc-50 dark:bg-zinc-900/60 border border-zinc-200 dark:border-zinc-800 space-y-4">
        <input type="hidden" name="post_id" value="<?= $commentPostId ?>">
        <input type="hidden" name="captcha_token" id="captcha-token" value="<?= $captchaToken ?>">

        <!-- Honeypot: disembunyikan dari manusia, bot biasanya mengisinya -->
        <div class="absolute -left-[9999px]" aria-hidden="true">
            <label for="comment-website">Jangan isi kolom ini</label>
            <input type="text" id="comment-website" name="website" tabindex="-1" autocomplete="off">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="comment-name" class="block text-xs font-bold text-zinc-600 dark:text-zinc-300 mb-1.5">Nama <span class="text-red-500">*</span></label>
                <input type="text" id="comment-name" name="name" maxlength="80" required
                    placeholder="Nama Anda"
                    class="w-full px-3 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-950 text-sm text-zinc-900 dark:text-zinc-100 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label for="comment-email" class="block text-xs font-bold text-zinc-600 dark:text-zinc-300 mb-1.5">Email <span class="font-normal text-zinc-400">(opsional, tidak ditampilkan)</span></label>
                <input type="email" id="comment-email" name="email" maxlength="120"
                    placeholder="nama@email.com"
                    class="w-full px-3 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-950 text-sm text-zinc-900 dark:text-zinc-100 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
        </div>

        <div>
            <label for="comment-content" class="block text-xs font-bold text-zinc-600 dark:text-zinc-300 mb-1.5">Komentar <span class="text-red-500">*</span></label>
            <textarea id="comment-content" name="content" rows="4" minlength="5" maxlength="2000" required
                placeholder="Tulis komentar Anda di sini..."
                class="w-full px-3 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-950 text-sm text-zinc-900 dark:text-zinc-100 focus:ring-2 focus:ring-blue-500 outline-none resize-y"></textarea>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-end gap-4">
            <div class="flex-1">
                <label for="comment-captcha" class="block text-xs font-bold text-zinc-600 dark:text-zinc-300 mb-1.5">Verifikasi <span class="text-red-500">*</span></label>
                <div class="flex items-center gap-3">
                    <span id="captcha-question" class="px-3 py-2 rounded-lg bg-white dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-700 font-mono text-sm font-bold text-zinc-800 dark:text-zinc-100 select-none"><?= $captchaQuestion ?></span>
                    <button type="button" id="captcha-refresh" title="Ganti soal"
                        class="w-9 h-9 rounded-lg border border-zinc-200 dark:border-zinc-700 text-zinc-500 hover:text-blue-600 hover:border-blue-400 flex items-center justify-center transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h5M20 20v-5h-5M5.6 15a7 7 0 0011.5 2.3M18.4 9A7 7 0 006.9 6.7"/></svg>
                    </button>
                    <input type="text" id="comment-captcha" name="captcha_answer" inputmode="numeric" autocomplete="off" maxlength="5" required
                        placeholder="Jawaban"
                        class="w-24 px-3 py-2 rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-950 text-sm text-zinc-900 dark:text-zinc-100 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>
            <button type="submit" id="comment-submit"
                class="h-11 px-6 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold transition disabled:opacity-60 disabled:cursor-not-allowed">
                Kirim Komentar
            </button>
        </div>

        <p id="comment-feedback" class="text-xs hidden" role="status" aria-live="polite"></p>
    </form>

    <div id="comment-list" class="mt-6">
        <?php foreach ($comments as $comment): ?>
            <?php include 'app/views/components/client/comment-item.php'; ?>
        <?php endforeach; ?>
    </div>
    <p id="comment-empty" class="mt-6 text-sm text-zinc-400 <?= $commentCount ? 'hidden' : '' ?>">
        Belum ada komentar. Jadilah yang pertama berkomentar.
    </p>
</section>

<script>
(function () {
    const form = document.getElementById('comment-form');
    if (!form) return;

    const list = document.getElementById('comment-list');
    const countEl = document.getElementById('comment-count');
    const emptyEl = document.getElementById('comment-empty');
    const feedback = document.getElementById('comment-feedback');
    const submitBtn = document.getElementById('comment-submit');
    const questionEl = document.getElementById('captcha-question');
    const tokenEl = document.getElementById('captcha-token');
    const answerEl = document.getElementById('comment-captcha');
    const refreshBtn = document.getElementById('captcha-refresh');

    function showFeedback(message, ok) {
        feedback.textContent = message;
        feedback.className = 'text-xs mt-2 ' + (ok ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400');
    }

    function applyCaptcha(captcha) {
        if (!captcha) return;
        if (captcha.question) questionEl.textContent = captcha.question;
        if (captcha.token) tokenEl.value = captcha.token;
        answerEl.value = '';
    }

    function refreshCaptcha() {
        if (typeof Ajax === 'undefined') return;
        Ajax.post('<?= BASE_URL ?>/ajax/comments/captcha', {}).then(function (res) {
            if (res.success && res.captcha) applyCaptcha(res.captcha);
        }).catch(function () {});
    }

    refreshBtn.addEventListener('click', refreshCaptcha);

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (typeof Ajax === 'undefined') {
            showFeedback('Script AJAX belum termuat. Silakan refresh halaman.', false);
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Mengirim...';
        showFeedback('', true);

        Ajax.post('<?= BASE_URL ?>/ajax/comments/store', new FormData(form))
            .then(function (res) {
                applyCaptcha(res.captcha);
                if (!res.success) {
                    showFeedback(res.message || 'Gagal mengirim komentar.', false);
                    return;
                }

                if (res.html) {
                    list.insertAdjacentHTML('beforeend', res.html);
                    const total = list.querySelectorAll('.comment-item').length;
                    countEl.textContent = total + ' komentar';
                    emptyEl.classList.add('hidden');
                }
                form.reset();
                showFeedback(res.message || 'Komentar berhasil dikirim.', true);
            })
            .catch(function () {
                showFeedback('Koneksi gagal. Silakan coba lagi.', false);
            })
            .finally(function () {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Kirim Komentar';
            });
    });
})();
</script>
