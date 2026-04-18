<?php
$pageTitle = t('nav.solutions');
$pageDesc  = t('solutions.hero_sub');
partial('head', ['pageTitle' => $pageTitle, 'pageDesc' => $pageDesc]);
partial('header');

$services = $GLOBALS['jt_strings']['solutions']['services'] ?? [];

$iconFor = static function (string $name): string {
    return match ($name) {
        'globe'  => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>',
        'mobile' => '<rect x="7" y="3" width="10" height="18" rx="2"/><path d="M11 18h2"/>',
        'school' => '<path d="M3 10l9-6 9 6"/><path d="M5 10v8h14v-8"/><path d="M9 14h6"/>',
        'brush'  => '<path d="M9 11l-5 5a3 3 0 1 0 4 4l5-5"/><path d="M15 7l-4 4-3-3 4-4a2 2 0 1 1 3 3z"/>',
        'video'  => '<rect x="3" y="6" width="12" height="12" rx="2"/><path d="m15 9 6-3v12l-6-3z"/>',
        'shield' => '<path d="M12 3l8 3v6c0 5-3.5 8.5-8 9-4.5-.5-8-4-8-9V6l8-3z"/>',
        default  => '<circle cx="12" cy="12" r="8"/>',
    };
};

$techStack = [
    'PHP 8+', 'MySQL', 'Laravel', 'Node.js', 'React', 'Next.js',
    'Flutter', 'React Native', 'TypeScript', 'Tailwind CSS',
    'AWS', 'Cloudflare', 'Docker', 'Figma',
];

$highlights = [
    ['Skylight SMS',   'School management system · 12 schools', 'school'],
    ['AddisBiz.et',    'High-converting marketing site',        'web'],
    ['TechKids App',   'Mobile companion for parents',          'mobile'],
    ['Hope NGO Brand', 'Identity system + social kit',          'design'],
];
?>

<main id="main" class="pt-24 lg:pt-28">
    <!-- HERO -->
    <section class="section pb-12">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-3xl" data-aos="fade-up">
                <span class="eyebrow"><?= e(t('nav.solutions')) ?></span>
                <h1 class="h1 mt-4"><span class="gradient-text"><?= e(t('solutions.hero_title')) ?></span></h1>
                <p class="mt-4 text-lg text-slate-600 dark:text-slate-400"><?= e(t('solutions.hero_sub')) ?></p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="#quote" class="btn-primary"><?= e(t('common.cta_quote')) ?></a>
                    <a href="/projects" class="btn-ghost"><?= e(t('solutions.highlights_title')) ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section class="section">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-2xl mb-10" data-aos="fade-up">
                <span class="eyebrow">Services</span>
                <h2 class="h2 mt-3"><?= e(t('solutions.services_title')) ?></h2>
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($services as $i => $s): ?>
                    <div class="card glass" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
                        <div class="icon-wrap mb-4">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><?= $iconFor($s['icon']) ?></svg>
                        </div>
                        <h3 class="font-display text-xl font-bold mb-2"><?= e($s['name']) ?></h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400"><?= e($s['desc']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- TECH STACK -->
    <section class="section py-20">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="glass rounded-3xl p-8 lg:p-12" data-aos="fade-up">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-6">
                    <div>
                        <span class="eyebrow">Tech stack</span>
                        <h2 class="h2 mt-3"><?= e(t('solutions.tech_title')) ?></h2>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ($techStack as $t): ?>
                        <span class="tech-pill">
                            <span class="w-1.5 h-1.5 rounded-full bg-brand-500"></span>
                            <?= e($t) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- HIGHLIGHTS -->
    <section class="section">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-2xl mb-10" data-aos="fade-up">
                <span class="eyebrow">Highlights</span>
                <h2 class="h2 mt-3"><?= e(t('solutions.highlights_title')) ?></h2>
            </div>
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                <?php foreach ($highlights as $i => [$name, $desc, $tag]): ?>
                    <div class="project-card" data-tag="<?= e($tag) ?>" data-aos="zoom-in" data-aos-delay="<?= $i * 80 ?>">
                        <span class="tag"><?= e($tag) ?></span>
                        <div class="relative z-10">
                            <h3 class="font-display text-xl font-bold"><?= e($name) ?></h3>
                            <p class="text-sm opacity-90 mt-1"><?= e($desc) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- QUOTE FORM -->
    <section id="quote" class="section">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-3xl mx-auto">
                <div class="text-center mb-8" data-aos="fade-up">
                    <span class="eyebrow"><?= e(t('common.cta_quote')) ?></span>
                    <h2 class="h2 mt-3"><?= e(t('solutions.quote_title')) ?></h2>
                    <p class="mt-3 text-slate-600 dark:text-slate-400"><?= e(t('solutions.quote_sub')) ?></p>
                </div>

                <?php if ($msg = flash('success')): ?><div class="flash flash-success"><?= e($msg) ?></div><?php endif; ?>
                <?php if ($msg = flash('error')):   ?><div class="flash flash-error"><?= e($msg) ?></div><?php endif; ?>

                <form action="/solutions/quote" method="post" class="glass rounded-3xl p-6 lg:p-8 grid gap-4 md:grid-cols-2" data-aos="fade-up">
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
                        <label class="label"><?= e(t('common.company')) ?></label>
                        <input type="text" name="company" maxlength="120" value="<?= e(old('company')) ?>" class="input">
                    </div>
                    <div>
                        <label class="label"><?= e(t('common.service')) ?></label>
                        <select name="service" class="select" required>
                            <?php foreach ($services as $s): ?>
                                <option value="<?= e($s['name']) ?>" <?= old('service') === $s['name'] ? 'selected' : '' ?>><?= e($s['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="label"><?= e(t('common.budget')) ?></label>
                        <select name="budget" class="select">
                            <option value="">—</option>
                            <option>&lt; $500</option>
                            <option>$500 – $2,000</option>
                            <option>$2,000 – $10,000</option>
                            <option>$10,000+</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="label"><?= e(t('common.website')) ?></label>
                        <input type="url" name="website" maxlength="255" value="<?= e(old('website')) ?>" class="input" placeholder="https://">
                    </div>
                    <div class="md:col-span-2">
                        <label class="label"><?= e(t('common.message')) ?></label>
                        <textarea name="message" maxlength="4000" required class="textarea"><?= e(old('message')) ?></textarea>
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
