<?php
$pageTitle = t('nav.home');
$pageDesc  = t('meta.description');
partial('head', ['pageTitle' => $pageTitle, 'pageDesc' => $pageDesc]);
partial('header');
?>

<main id="main" class="pt-24 lg:pt-28">
    <!-- HERO -->
    <section class="section relative overflow-hidden">
        <div class="hero-grid absolute inset-0 -z-10"></div>
        <div class="container mx-auto px-4 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-2 items-center">
                <div class="space-y-6" data-aos="fade-up">
                    <span class="eyebrow"><span class="w-2 h-2 rounded-full bg-brand-500 animate-pulseSoft"></span><?= e(t('home.badge')) ?></span>
                    <h1 class="h1">
                        <span class="block"><?= e(t('home.hero_title_1')) ?></span>
                        <span class="block gradient-text"><?= e(t('home.hero_title_2')) ?></span>
                        <span class="block"><?= e(t('home.hero_title_3')) ?></span>
                    </h1>
                    <p class="text-lg text-slate-600 dark:text-slate-400 max-w-xl"><?= e(t('home.hero_sub')) ?></p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <a href="/academy" class="btn-primary">
                            <?= e(t('common.cta_join')) ?>
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                        </a>
                        <a href="/solutions" class="btn-ghost">
                            <?= e(t('common.cta_solutions')) ?>
                        </a>
                    </div>

                    <!-- Trust / mini stats -->
                    <div class="flex flex-wrap gap-x-10 gap-y-4 pt-8 text-sm">
                        <div>
                            <div class="font-display text-2xl font-bold gradient-text">10+</div>
                            <div class="text-slate-500 dark:text-slate-400"><?= e(t('home.stats.years')) ?></div>
                        </div>
                        <div>
                            <div class="font-display text-2xl font-bold gradient-text">500+</div>
                            <div class="text-slate-500 dark:text-slate-400"><?= e(t('home.stats.students')) ?></div>
                        </div>
                        <div>
                            <div class="font-display text-2xl font-bold gradient-text">80+</div>
                            <div class="text-slate-500 dark:text-slate-400"><?= e(t('home.stats.projects')) ?></div>
                        </div>
                    </div>
                </div>

                <div class="relative" data-aos="fade-left" data-aos-delay="200">
                    <div class="glass-strong rounded-3xl p-6 lg:p-8 relative">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="w-2.5 h-2.5 rounded-full bg-red-400"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-yellow-400"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-green-400"></span>
                            <span class="ml-3 text-xs font-mono text-slate-500">james-tech.dev</span>
                        </div>
                        <pre class="text-[13px] lg:text-sm leading-relaxed font-mono text-slate-700 dark:text-slate-300 overflow-hidden"><code><span class="text-purple-600 dark:text-purple-400">class</span> <span class="text-cyan-600 dark:text-cyan-400">JamesTech</span> {
  mission = <span class="text-emerald-600 dark:text-emerald-400">"Build the future"</span>;
  divisions = [
    <span class="text-emerald-600 dark:text-emerald-400">"Academy"</span>,   <span class="text-slate-400">// kids 7-16</span>
    <span class="text-emerald-600 dark:text-emerald-400">"Solutions"</span>, <span class="text-slate-400">// web · mobile · SMS</span>
  ];

  <span class="text-purple-600 dark:text-purple-400">async</span> deliver() {
    <span class="text-purple-600 dark:text-purple-400">return</span> <span class="text-slate-400">await</span> craft({
      quality:  <span class="text-amber-600 dark:text-amber-400">"production"</span>,
      delight:  <span class="text-amber-600 dark:text-amber-400">"always"</span>,
    });
  }
}</code></pre>
                    </div>
                    <div class="absolute -bottom-6 -right-4 glass rounded-2xl px-5 py-4 shadow-glow animate-float hidden sm:block">
                        <div class="flex items-center gap-3">
                            <div class="logo-badge" style="width:40px;height:40px;">
                                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
                            </div>
                            <div>
                                <div class="text-xs uppercase tracking-widest text-slate-500 dark:text-slate-400">Live projects</div>
                                <div class="font-bold">80+ shipped</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- INTRO / PILLARS -->
    <section class="section">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-3xl mx-auto text-center mb-14" data-aos="fade-up">
                <span class="eyebrow"><?= e(t('home.intro_title')) ?></span>
                <h2 class="h2 mt-4"><?= e(t('home.pillars_title')) ?></h2>
                <p class="mt-4 text-slate-600 dark:text-slate-400"><?= e(t('home.intro_body')) ?></p>
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                <?php
                $pillars = [
                    ['home.pillars.p1_t', 'home.pillars.p1_b', 'M12 2v20M2 12h20'],
                    ['home.pillars.p2_t', 'home.pillars.p2_b', 'M3 7h18M3 12h18M3 17h18'],
                    ['home.pillars.p3_t', 'home.pillars.p3_b', 'M3 12c0-5 4-9 9-9s9 4 9 9-4 9-9 9-9-4-9-9zM3 12h18'],
                    ['home.pillars.p4_t', 'home.pillars.p4_b', 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z'],
                ];
                foreach ($pillars as $i => [$tKey, $bKey, $path]): ?>
                    <div class="card glass" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                        <div class="icon-wrap mb-4">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="<?= e($path) ?>"/></svg>
                        </div>
                        <h3 class="font-display text-xl font-bold mb-2"><?= e(t($tKey)) ?></h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400"><?= e(t($bKey)) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- STATS -->
    <section class="section py-20">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="glass rounded-3xl p-8 lg:p-12" data-aos="zoom-in">
                <div class="grid gap-6 md:grid-cols-4">
                    <div class="stat">
                        <div class="stat-num" data-counter data-target="540" data-suffix="+">0</div>
                        <div class="mt-1 text-sm text-slate-600 dark:text-slate-400"><?= e(t('home.stats.students')) ?></div>
                    </div>
                    <div class="stat">
                        <div class="stat-num" data-counter data-target="84" data-suffix="+">0</div>
                        <div class="mt-1 text-sm text-slate-600 dark:text-slate-400"><?= e(t('home.stats.projects')) ?></div>
                    </div>
                    <div class="stat">
                        <div class="stat-num" data-counter data-target="12" data-suffix="">0</div>
                        <div class="mt-1 text-sm text-slate-600 dark:text-slate-400"><?= e(t('home.stats.schools')) ?></div>
                    </div>
                    <div class="stat">
                        <div class="stat-num" data-counter data-target="10" data-suffix="+">0</div>
                        <div class="mt-1 text-sm text-slate-600 dark:text-slate-400"><?= e(t('home.stats.years')) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TWO DIVISIONS -->
    <section class="section">
        <div class="container mx-auto px-4 lg:px-8 grid gap-8 lg:grid-cols-2">
            <div class="card glass p-8 lg:p-10 relative overflow-hidden" data-aos="fade-right">
                <div class="absolute -top-10 -right-10 w-40 h-40 rounded-full bg-brand-500/20 blur-3xl"></div>
                <span class="eyebrow">Academy</span>
                <h3 class="h2 mt-3"><?= e(t('academy.hero_title')) ?></h3>
                <p class="mt-3 text-slate-600 dark:text-slate-400"><?= e(t('academy.hero_sub')) ?></p>
                <a href="/academy" class="btn-primary mt-6"><?= e(t('common.cta_enroll')) ?>
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </a>
            </div>
            <div class="card glass p-8 lg:p-10 relative overflow-hidden" data-aos="fade-left">
                <div class="absolute -top-10 -left-10 w-40 h-40 rounded-full bg-accent-cyan/20 blur-3xl"></div>
                <span class="eyebrow">Solutions</span>
                <h3 class="h2 mt-3"><?= e(t('solutions.hero_title')) ?></h3>
                <p class="mt-3 text-slate-600 dark:text-slate-400"><?= e(t('solutions.hero_sub')) ?></p>
                <a href="/solutions" class="btn-primary mt-6"><?= e(t('common.cta_quote')) ?>
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="section">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="flex items-end justify-between mb-8" data-aos="fade-up">
                <div>
                    <span class="eyebrow">Testimonials</span>
                    <h2 class="h2 mt-3"><?= e(t('home.testimonials_title')) ?></h2>
                </div>
            </div>

            <?php
            $testimonials = [
                ['Sara Tadesse', 'Parent', 'My 11-year-old built his first real website. He now dreams of being a software engineer.'],
                ['Daniel Alemu', 'Director, Skylight School', 'James Tech delivered our new school management system on time, under budget. Our parents love the portal.'],
                ['Hiwot Belay', 'Founder, AddisBiz', 'Our new website tripled our inbound inquiries within the first month. Truly senior-level work.'],
                ['Abel Getachew', 'Student, age 14', 'Coding with James Tech is the highlight of my week. I built a game, a website and now a robot.'],
                ['Helen Mengistu', 'Parent', 'The trilingual support made it easy for our whole family to follow my daughter\'s progress.'],
            ];
            ?>

            <div class="testimonial-track">
                <?php foreach ($testimonials as $i => $t): [$name, $role, $quote] = $t; ?>
                    <div class="testimonial-card glass" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                        <svg class="w-8 h-8 text-brand-500 mb-3" viewBox="0 0 24 24" fill="currentColor"><path d="M7.2 6C4.4 6 2 8.2 2 11v7h7v-7H5.4c0-2 1.5-3.4 3.4-3.4V6H7.2zm10 0C14.4 6 12 8.2 12 11v7h7v-7h-3.6c0-2 1.5-3.4 3.4-3.4V6h-1.6z"/></svg>
                        <p class="text-slate-700 dark:text-slate-300 leading-relaxed">&ldquo;<?= e($quote) ?>&rdquo;</p>
                        <div class="mt-5 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-brand-500 to-accent-purple grid place-items-center text-white font-bold"><?= e(strtoupper(substr($name,0,1))) ?></div>
                            <div>
                                <div class="font-semibold text-sm"><?= e($name) ?></div>
                                <div class="text-xs text-slate-500 dark:text-slate-400"><?= e($role) ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="section">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="glass-strong rounded-3xl p-10 lg:p-14 text-center relative overflow-hidden" data-aos="zoom-in">
                <div class="absolute inset-0 -z-10 opacity-80">
                    <div class="absolute -top-16 -left-10 w-64 h-64 rounded-full bg-brand-500/30 blur-3xl"></div>
                    <div class="absolute -bottom-20 -right-16 w-80 h-80 rounded-full bg-accent-purple/25 blur-3xl"></div>
                </div>
                <h2 class="h2"><?= e(t('meta.slogan')) ?></h2>
                <p class="mt-3 text-slate-600 dark:text-slate-400 max-w-2xl mx-auto"><?= e(t('home.hero_sub')) ?></p>
                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    <a href="/academy"  class="btn-primary"><?= e(t('common.cta_join')) ?></a>
                    <a href="/contact"  class="btn-ghost"><?= e(t('common.cta_contact')) ?></a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php partial('footer'); ?>
