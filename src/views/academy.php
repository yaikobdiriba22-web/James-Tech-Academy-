<?php
$pageTitle = t('nav.academy');
$pageDesc  = t('academy.hero_sub');
partial('head', ['pageTitle' => $pageTitle, 'pageDesc' => $pageDesc]);
partial('header');

$programs = t('academy.programs') === 'academy.programs'
    ? ($GLOBALS['jt_strings']['academy']['programs'] ?? [])
    : ($GLOBALS['jt_strings']['academy']['programs'] ?? []);
$paths    = $GLOBALS['jt_strings']['academy']['paths'] ?? [];
$outcomes = $GLOBALS['jt_strings']['academy']['outcomes'] ?? [];
?>

<main id="main" class="pt-24 lg:pt-28">
    <!-- HERO -->
    <section class="section pb-12">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-2 items-center">
                <div data-aos="fade-up">
                    <span class="eyebrow"><?= e(t('nav.academy')) ?></span>
                    <h1 class="h1 mt-4"><span class="gradient-text"><?= e(t('academy.hero_title')) ?></span></h1>
                    <p class="mt-4 text-lg text-slate-600 dark:text-slate-400"><?= e(t('academy.hero_sub')) ?></p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="#enroll" class="btn-primary"><?= e(t('common.cta_enroll')) ?></a>
                        <a href="#programs" class="btn-ghost"><?= e(t('common.learn_more')) ?></a>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4" data-aos="fade-left">
                    <?php foreach (['🧒','💻','🤖','🎨'] as $i => $emoji): ?>
                        <div class="glass rounded-2xl aspect-square grid place-items-center text-5xl <?= $i % 2 ? 'translate-y-6' : '' ?>">
                            <span><?= $emoji ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- PROGRAMS -->
    <section id="programs" class="section">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-2xl mb-10" data-aos="fade-up">
                <span class="eyebrow">Programs</span>
                <h2 class="h2 mt-3"><?= e(t('academy.programs_title')) ?></h2>
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($programs as $i => $p): ?>
                    <div class="card glass" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
                        <div class="flex items-center justify-between mb-3">
                            <div class="icon-wrap">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M4 4h16v12H4z"/><path d="M2 20h20"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold uppercase tracking-widest text-brand-600 dark:text-brand-300"><?= e($p['age']) ?></span>
                        </div>
                        <h3 class="font-display text-xl font-bold mb-2"><?= e($p['name']) ?></h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400"><?= e($p['desc']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- LEARNING PATHS -->
    <section class="section">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-2xl mb-10" data-aos="fade-up">
                <span class="eyebrow">Learning paths</span>
                <h2 class="h2 mt-3"><?= e(t('academy.paths_title')) ?></h2>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <?php foreach ($paths as $i => $p): ?>
                    <div class="card glass relative overflow-hidden" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                        <div class="absolute -top-10 -right-10 w-36 h-36 rounded-full bg-brand-500/15 blur-3xl"></div>
                        <div class="font-display text-5xl font-bold gradient-text">0<?= $i + 1 ?></div>
                        <h3 class="font-display text-xl font-bold mt-4"><?= e($p['name']) ?></h3>
                        <p class="text-sm font-medium text-brand-600 dark:text-brand-300 mt-1"><?= e($p['age']) ?></p>
                        <p class="text-sm mt-3 text-slate-600 dark:text-slate-400"><?= e($p['desc']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- OUTCOMES -->
    <section class="section">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="glass rounded-3xl p-8 lg:p-12 grid gap-10 lg:grid-cols-2 items-center" data-aos="fade-up">
                <div>
                    <span class="eyebrow">Outcomes</span>
                    <h2 class="h2 mt-3"><?= e(t('academy.outcomes_title')) ?></h2>
                </div>
                <ul class="space-y-3">
                    <?php foreach ($outcomes as $out): ?>
                        <li class="flex items-start gap-3">
                            <span class="icon-wrap" style="width:32px;height:32px;flex:0 0 32px;">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12l5 5L20 7"/></svg>
                            </span>
                            <span class="text-slate-700 dark:text-slate-300"><?= e($out) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </section>

    <!-- ENROLL FORM -->
    <section id="enroll" class="section">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-3xl mx-auto">
                <div class="text-center mb-8" data-aos="fade-up">
                    <span class="eyebrow"><?= e(t('common.cta_enroll')) ?></span>
                    <h2 class="h2 mt-3"><?= e(t('academy.enroll_title')) ?></h2>
                    <p class="mt-3 text-slate-600 dark:text-slate-400"><?= e(t('academy.enroll_sub')) ?></p>
                </div>

                <?php if ($msg = flash('success')): ?>
                    <div class="flash flash-success"><?= e($msg) ?></div>
                <?php endif; ?>
                <?php if ($msg = flash('error')): ?>
                    <div class="flash flash-error"><?= e($msg) ?></div>
                <?php endif; ?>

                <form action="/academy/enroll" method="post" class="glass rounded-3xl p-6 lg:p-8 grid gap-4 md:grid-cols-2" data-aos="fade-up">
                    <?= csrf_field() ?>
                    <input type="text" name="website_hp" class="hidden" tabindex="-1" autocomplete="off">

                    <div>
                        <label class="label"><?= e(t('common.parent')) ?></label>
                        <input type="text" name="parent" required maxlength="120" value="<?= e(old('parent')) ?>" class="input">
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
                        <label class="label"><?= e(t('common.name')) ?></label>
                        <input type="text" name="name" required maxlength="120" value="<?= e(old('name')) ?>" class="input">
                    </div>
                    <div>
                        <label class="label"><?= e(t('common.age')) ?></label>
                        <select name="age" class="select" required>
                            <option value="">—</option>
                            <?php for ($a = 7; $a <= 16; $a++): ?>
                                <option value="<?= $a ?>" <?= old('age') === (string) $a ? 'selected' : '' ?>><?= $a ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div>
                        <label class="label"><?= e(t('common.course')) ?></label>
                        <select name="course" class="select" required>
                            <?php foreach ($programs as $p): ?>
                                <option value="<?= e($p['name']) ?>" <?= old('course') === $p['name'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="label"><?= e(t('common.message')) ?></label>
                        <textarea name="message" maxlength="4000" class="textarea"><?= e(old('message')) ?></textarea>
                    </div>
                    <div class="md:col-span-2 flex items-center justify-between">
                        <p class="text-xs text-slate-500 dark:text-slate-400">We reply within 24 hours.</p>
                        <button type="submit" class="btn-primary"><?= e(t('common.submit')) ?></button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

<?php partial('footer'); ?>
