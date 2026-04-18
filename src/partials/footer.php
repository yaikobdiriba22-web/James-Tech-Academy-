<?php /** @var array $config */ ?>
<footer class="site-footer mt-24">
    <div class="container mx-auto px-4 lg:px-8 py-14">
        <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <span class="logo-badge">
                        <svg viewBox="0 0 32 32" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 10 L6 22 Q6 26 10 26 L16 26"/>
                            <path d="M20 6 L26 6 L26 18"/>
                            <circle cx="22" cy="22" r="3"/>
                        </svg>
                    </span>
                    <span class="font-display text-lg font-bold">James Tech</span>
                </div>
                <p class="text-sm text-slate-500 dark:text-slate-400 max-w-xs"><?= e(t('footer.about')) ?></p>
                <p class="mt-3 text-xs uppercase tracking-widest text-brand-600 dark:text-brand-400"><?= e(t('meta.slogan')) ?></p>
            </div>

            <div>
                <h4 class="footer-title"><?= e(t('footer.quick')) ?></h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="/"          class="footer-link"><?= e(t('nav.home')) ?></a></li>
                    <li><a href="/academy"   class="footer-link"><?= e(t('nav.academy')) ?></a></li>
                    <li><a href="/solutions" class="footer-link"><?= e(t('nav.solutions')) ?></a></li>
                    <li><a href="/projects"  class="footer-link"><?= e(t('nav.projects')) ?></a></li>
                    <li><a href="/about"     class="footer-link"><?= e(t('nav.about')) ?></a></li>
                    <li><a href="/contact"   class="footer-link"><?= e(t('nav.contact')) ?></a></li>
                </ul>
            </div>

            <div>
                <h4 class="footer-title"><?= e(t('footer.reach')) ?></h4>
                <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-400">
                    <li><a class="footer-link" href="mailto:<?= e(config('contact.email')) ?>"><?= e(config('contact.email')) ?></a></li>
                    <li><a class="footer-link" href="tel:<?= e(config('contact.phone')) ?>"><?= e(config('contact.phone')) ?></a></li>
                    <li><?= e(config('contact.address')) ?></li>
                </ul>
                <div class="flex gap-3 mt-4">
                    <a class="social-ico" href="<?= e(config('social.facebook')) ?>" aria-label="Facebook" target="_blank" rel="noopener"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M13 22v-8h3l.5-4H13V7.5c0-1.1.3-1.9 2-1.9h2V2.1C16.6 2 15.5 2 14.3 2 11.7 2 10 3.6 10 6.7V10H7v4h3v8h3z"/></svg></a>
                    <a class="social-ico" href="<?= e(config('social.instagram')) ?>" aria-label="Instagram" target="_blank" rel="noopener"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a>
                    <a class="social-ico" href="<?= e(config('social.twitter')) ?>" aria-label="Twitter / X" target="_blank" rel="noopener"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2H21.5l-7.5 8.573L22.5 22h-6.916l-5.42-6.842L3.5 22H.244l8.03-9.177L.75 2h7.086l4.87 6.296L18.244 2z"/></svg></a>
                    <a class="social-ico" href="<?= e(config('social.linkedin')) ?>" aria-label="LinkedIn" target="_blank" rel="noopener"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5A2.5 2.5 0 1 1 5 8.5a2.5 2.5 0 0 1 0-5zM3 9.5h4V21H3V9.5zM9 9.5h3.8v1.6h.05A4.2 4.2 0 0 1 16.5 9.2c4 0 4.7 2.6 4.7 6V21h-4v-4.8c0-1.1 0-2.6-1.6-2.6s-1.8 1.2-1.8 2.5V21H9V9.5z"/></svg></a>
                    <a class="social-ico" href="<?= e(config('social.youtube')) ?>" aria-label="YouTube" target="_blank" rel="noopener"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M23 7.5s-.2-1.6-.9-2.3c-.8-.8-1.7-.8-2.1-.9C17.2 4 12 4 12 4s-5.2 0-8 .3c-.4.1-1.3.1-2.1.9C1.2 5.9 1 7.5 1 7.5S.8 9.4.8 11.3v1.4c0 1.9.2 3.8.2 3.8s.2 1.6.9 2.3c.8.8 1.9.8 2.4.9 1.7.2 7.7.3 7.7.3s5.2 0 8-.3c.4-.1 1.3-.1 2.1-.9.7-.7.9-2.3.9-2.3s.2-1.9.2-3.8v-1.4c0-1.9-.2-3.8-.2-3.8zM9.8 14.9V7.8l6.5 3.6-6.5 3.5z"/></svg></a>
                    <a class="social-ico" href="<?= e(config('social.telegram')) ?>" aria-label="Telegram" target="_blank" rel="noopener"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M9.8 16.3 9.6 20c.4 0 .6-.2.9-.4l2.1-2 4.4 3.2c.8.5 1.4.2 1.6-.7l3-13.9c.3-1.2-.4-1.7-1.2-1.4L2.2 9.4c-1.2.5-1.1 1.1-.2 1.4l4.5 1.4 10.4-6.5c.5-.3 1-.1.6.2L9.8 16.3z"/></svg></a>
                </div>
            </div>

            <div>
                <h4 class="footer-title"><?= e(t('footer.newsletter')) ?></h4>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-3"><?= e(t('footer.newsletter_sub')) ?></p>
                <form action="/newsletter" method="post" class="flex gap-2">
                    <?= csrf_field() ?>
                    <input type="text" name="website_hp" class="hidden" tabindex="-1" autocomplete="off">
                    <input type="email" name="email" required placeholder="<?= e(t('common.email')) ?>" class="input flex-1">
                    <button type="submit" class="btn-primary px-3" aria-label="<?= e(t('common.submit')) ?>">→</button>
                </form>
            </div>
        </div>

        <div class="mt-12 pt-6 border-t border-slate-200/60 dark:border-white/10 flex flex-col md:flex-row items-center justify-between gap-3 text-xs text-slate-500 dark:text-slate-500">
            <p>&copy; <?= date('Y') ?> James Tech Solution & Academy. <?= e(t('footer.rights')) ?></p>
            <p class="opacity-70"><?= e(t('meta.slogan')) ?></p>
        </div>
    </div>
</footer>

<?php partial('whatsapp'); ?>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js" defer></script>
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
</body>
</html>
