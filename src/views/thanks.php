<?php
$pageTitle = 'Thanks';
$pageDesc  = t('common.success');
partial('head', ['pageTitle' => $pageTitle, 'pageDesc' => $pageDesc]);
partial('header');
?>

<main id="main" class="pt-24 lg:pt-28">
    <section class="section">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="glass-strong rounded-3xl p-10 lg:p-16 text-center max-w-2xl mx-auto" data-aos="zoom-in">
                <div class="inline-grid place-items-center w-20 h-20 rounded-full bg-gradient-to-br from-brand-500 to-accent-cyan text-white mb-6">
                    <svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12l5 5L20 7"/></svg>
                </div>
                <h1 class="h2"><?= e(t('common.success')) ?></h1>
                <p class="mt-4 text-slate-600 dark:text-slate-400">We will get back to you within 24 hours.</p>
                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    <a href="/" class="btn-primary"><?= e(t('nav.home')) ?></a>
                    <a href="/projects" class="btn-ghost"><?= e(t('nav.projects')) ?></a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php partial('footer'); ?>
