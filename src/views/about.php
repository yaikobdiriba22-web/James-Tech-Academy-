<?php
$pageTitle = t('nav.about');
$pageDesc  = t('about.hero_sub');
partial('head', ['pageTitle' => $pageTitle, 'pageDesc' => $pageDesc]);
partial('header');

$why    = $GLOBALS['jt_strings']['about']['why']    ?? [];
$values = $GLOBALS['jt_strings']['about']['values'] ?? [];
?>

<main id="main" class="pt-24 lg:pt-28">
    <section class="section pb-10">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-3xl" data-aos="fade-up">
                <span class="eyebrow"><?= e(t('nav.about')) ?></span>
                <h1 class="h1 mt-4"><span class="gradient-text"><?= e(t('about.hero_title')) ?></span></h1>
                <p class="mt-4 text-lg text-slate-600 dark:text-slate-400"><?= e(t('about.hero_sub')) ?></p>
            </div>
        </div>
    </section>

    <!-- MISSION / VISION -->
    <section class="section">
        <div class="container mx-auto px-4 lg:px-8 grid gap-6 lg:grid-cols-2">
            <div class="card glass" data-aos="fade-right">
                <span class="eyebrow">Mission</span>
                <h2 class="h2 mt-3"><?= e(t('about.mission_title')) ?></h2>
                <p class="mt-3 text-slate-600 dark:text-slate-400"><?= e(t('about.mission_body')) ?></p>
            </div>
            <div class="card glass" data-aos="fade-left">
                <span class="eyebrow">Vision</span>
                <h2 class="h2 mt-3"><?= e(t('about.vision_title')) ?></h2>
                <p class="mt-3 text-slate-600 dark:text-slate-400"><?= e(t('about.vision_body')) ?></p>
            </div>
        </div>
    </section>

    <!-- FOUNDER STORY -->
    <section class="section">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="glass rounded-3xl p-8 lg:p-14 grid gap-10 lg:grid-cols-5 items-center" data-aos="fade-up">
                <div class="lg:col-span-2">
                    <div class="aspect-square w-full max-w-sm rounded-3xl bg-gradient-to-br from-brand-500 via-accent-purple to-accent-cyan grid place-items-center text-white">
                        <div class="text-center p-6">
                            <div class="text-7xl">👨🏽‍💻</div>
                            <p class="mt-4 font-display text-2xl font-bold">James Tech</p>
                            <p class="text-sm opacity-90 mt-1"><?= e(t('meta.slogan')) ?></p>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-3">
                    <span class="eyebrow">Our story</span>
                    <h2 class="h2 mt-3"><?= e(t('about.story_title')) ?></h2>
                    <p class="mt-4 text-slate-600 dark:text-slate-400 leading-relaxed"><?= e(t('about.story_body')) ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- WHY US -->
    <section class="section">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-2xl mb-10" data-aos="fade-up">
                <span class="eyebrow">Why us</span>
                <h2 class="h2 mt-3"><?= e(t('about.why_title')) ?></h2>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <?php foreach ($why as $i => $point): ?>
                    <div class="glass rounded-2xl p-5 flex items-start gap-4" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
                        <span class="icon-wrap" style="width:36px;height:36px;flex:0 0 36px;">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12l5 5L20 7"/></svg>
                        </span>
                        <p class="text-slate-700 dark:text-slate-300"><?= e($point) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CORE VALUES -->
    <section class="section">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-2xl mb-10" data-aos="fade-up">
                <span class="eyebrow">Values</span>
                <h2 class="h2 mt-3"><?= e(t('about.values_title')) ?></h2>
            </div>
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                <?php foreach ($values as $i => $v): ?>
                    <div class="card glass" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
                        <div class="font-display text-3xl font-bold gradient-text">0<?= $i + 1 ?></div>
                        <h3 class="font-display text-xl font-bold mt-3"><?= e($v['name']) ?></h3>
                        <p class="text-sm mt-2 text-slate-600 dark:text-slate-400"><?= e($v['desc']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php partial('footer'); ?>
