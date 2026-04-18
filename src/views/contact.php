<?php
$pageTitle = t('nav.contact');
$pageDesc  = t('contact.hero_sub');
partial('head', ['pageTitle' => $pageTitle, 'pageDesc' => $pageDesc]);
partial('header');

$faq = $GLOBALS['jt_strings']['contact']['faq'] ?? [];
$wa  = preg_replace('/\D+/', '', (string) config('contact.whatsapp'));
?>

<main id="main" class="pt-24 lg:pt-28">
    <section class="section pb-10">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-3xl" data-aos="fade-up">
                <span class="eyebrow"><?= e(t('nav.contact')) ?></span>
                <h1 class="h1 mt-4"><span class="gradient-text"><?= e(t('contact.hero_title')) ?></span></h1>
                <p class="mt-4 text-lg text-slate-600 dark:text-slate-400"><?= e(t('contact.hero_sub')) ?></p>
            </div>
        </div>
    </section>

    <section class="section py-8">
        <div class="container mx-auto px-4 lg:px-8 grid gap-8 lg:grid-cols-5">
            <!-- FORM -->
            <div class="lg:col-span-3">
                <?php if ($msg = flash('success')): ?><div class="flash flash-success"><?= e($msg) ?></div><?php endif; ?>
                <?php if ($msg = flash('error')):   ?><div class="flash flash-error"><?= e($msg) ?></div><?php endif; ?>

                <div class="glass rounded-3xl p-6 lg:p-8" data-aos="fade-up">
                    <h2 class="font-display text-2xl font-bold mb-1"><?= e(t('contact.form_title')) ?></h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-5"><?= e(t('common.success')) ?></p>
                    <form action="/contact" method="post" class="grid gap-4 md:grid-cols-2">
                        <?= csrf_field() ?>
                        <input type="text" name="website_hp" class="hidden" tabindex="-1" autocomplete="off">
                        <div>
                            <label class="label"><?= e(t('common.name')) ?></label>
                            <input type="text" name="name" required maxlength="120" value="<?= e(old('name')) ?>" class="input">
                        </div>
                        <div>
                            <label class="label"><?= e(t('common.email')) ?></label>
                            <input type="email" name="email" required maxlength="160" value="<?= e(old('email')) ?>" class="input">
                        </div>
                        <div>
                            <label class="label"><?= e(t('common.phone')) ?></label>
                            <input type="tel" name="phone" maxlength="40" value="<?= e(old('phone')) ?>" class="input">
                        </div>
                        <div>
                            <label class="label"><?= e(t('common.subject')) ?></label>
                            <input type="text" name="subject" maxlength="160" value="<?= e(old('subject')) ?>" class="input">
                        </div>
                        <div class="md:col-span-2">
                            <label class="label"><?= e(t('common.message')) ?></label>
                            <textarea name="message" maxlength="4000" required class="textarea"><?= e(old('message')) ?></textarea>
                        </div>
                        <div class="md:col-span-2 flex items-center justify-between gap-3">
                            <a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener" class="btn-ghost">
                                <svg class="w-4 h-4" viewBox="0 0 32 32" fill="currentColor"><path d="M16 3C9 3 3.3 8.7 3.3 15.7c0 2.2.6 4.3 1.7 6.2L3 29l7.4-1.9c1.8.9 3.8 1.5 5.8 1.5 7 0 12.7-5.7 12.7-12.7S23 3 16 3z"/></svg>
                                <?= e(t('common.cta_whatsapp')) ?>
                            </a>
                            <button type="submit" class="btn-primary"><?= e(t('common.send')) ?></button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- INFO -->
            <div class="lg:col-span-2 space-y-6" data-aos="fade-left">
                <div class="glass rounded-3xl p-6 lg:p-7">
                    <h3 class="font-display text-xl font-bold mb-4"><?= e(t('contact.info_title')) ?></h3>
                    <ul class="space-y-4 text-sm">
                        <li class="flex items-start gap-3">
                            <span class="icon-wrap" style="width:36px;height:36px;flex:0 0 36px;">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16v16H4z"/><path d="M4 4l8 8 8-8"/></svg>
                            </span>
                            <a class="footer-link" href="mailto:<?= e(config('contact.email')) ?>"><?= e(config('contact.email')) ?></a>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="icon-wrap" style="width:36px;height:36px;flex:0 0 36px;">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.7a2 2 0 0 1-.4 2L8 9.7a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2-.5c.9.3 1.8.5 2.7.6A2 2 0 0 1 22 16.9z"/></svg>
                            </span>
                            <a class="footer-link" href="tel:<?= e(config('contact.phone')) ?>"><?= e(config('contact.phone')) ?></a>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="icon-wrap" style="width:36px;height:36px;flex:0 0 36px;">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 1 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            </span>
                            <span><?= e(config('contact.address')) ?></span>
                        </li>
                    </ul>
                </div>

                <?php if (($maps = (string) config('contact.maps')) !== ''): ?>
                    <div class="rounded-3xl overflow-hidden glass">
                        <div class="aspect-[4/3] w-full">
                            <iframe src="<?= e($maps) ?>" class="w-full h-full" style="border:0" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="section">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-3xl mx-auto">
                <div class="text-center mb-8" data-aos="fade-up">
                    <span class="eyebrow">FAQ</span>
                    <h2 class="h2 mt-3"><?= e(t('contact.faq_title')) ?></h2>
                </div>
                <div class="glass rounded-3xl p-4 lg:p-6" data-aos="fade-up">
                    <?php foreach ($faq as $item): ?>
                        <details class="faq">
                            <summary><?= e($item['q']) ?></summary>
                            <p><?= e($item['a']) ?></p>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php partial('footer'); ?>
