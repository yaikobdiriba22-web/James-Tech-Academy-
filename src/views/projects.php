<?php
$pageTitle = t('nav.projects');
$pageDesc  = t('projects.hero_sub');
partial('head', ['pageTitle' => $pageTitle, 'pageDesc' => $pageDesc]);
partial('header');

$items = $GLOBALS['jt_strings']['projects']['items'] ?? [];

$filters = [
    'all'    => t('projects.filter_all'),
    'web'    => t('projects.filter_web'),
    'mobile' => t('projects.filter_mobile'),
    'school' => t('projects.filter_school'),
    'design' => t('projects.filter_design'),
];
?>

<main id="main" class="pt-24 lg:pt-28">
    <section class="section pb-10">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-3xl" data-aos="fade-up">
                <span class="eyebrow"><?= e(t('nav.projects')) ?></span>
                <h1 class="h1 mt-4"><span class="gradient-text"><?= e(t('projects.hero_title')) ?></span></h1>
                <p class="mt-4 text-lg text-slate-600 dark:text-slate-400"><?= e(t('projects.hero_sub')) ?></p>
            </div>

            <div class="mt-10 flex flex-wrap gap-2" data-aos="fade-up">
                <?php foreach ($filters as $key => $label): ?>
                    <button type="button" class="chip <?= $key === 'all' ? 'is-active' : '' ?>" data-filter="<?= e($key) ?>"><?= e($label) ?></button>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section py-6">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($items as $i => $p): ?>
                    <div class="project-card" data-project="<?= e($p['tag']) ?>" data-tag="<?= e($p['tag']) ?>" data-aos="fade-up" data-aos-delay="<?= $i * 50 ?>">
                        <span class="tag"><?= e($p['tag']) ?></span>
                        <div class="relative z-10">
                            <h3 class="font-display text-xl font-bold"><?= e($p['name']) ?></h3>
                            <p class="text-sm opacity-90 mt-1"><?= e($p['desc']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="glass-strong rounded-3xl p-10 lg:p-14 text-center" data-aos="zoom-in">
                <h2 class="h2">Have a project in mind?</h2>
                <p class="mt-3 text-slate-600 dark:text-slate-400 max-w-xl mx-auto">Tell us what you are building. We will reply within 24 hours with a plan and a price.</p>
                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    <a href="/solutions#quote" class="btn-primary"><?= e(t('common.cta_quote')) ?></a>
                    <a href="/contact" class="btn-ghost"><?= e(t('common.cta_contact')) ?></a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php partial('footer'); ?>
