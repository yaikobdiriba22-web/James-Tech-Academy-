<?php
$pageTitle = 'Server error';
partial('head', ['pageTitle' => $pageTitle]);
partial('header');
?>
<main id="main" class="pt-24 lg:pt-28">
    <section class="section">
        <div class="container mx-auto px-4 lg:px-8 text-center">
            <div class="font-display text-[8rem] leading-none gradient-text font-bold">500</div>
            <p class="mt-4 text-slate-600 dark:text-slate-400">Something went wrong on our side.</p>
            <a href="/" class="btn-primary mt-8 inline-flex"><?= e(t('nav.home')) ?></a>
        </div>
    </section>
</main>
<?php partial('footer'); ?>
