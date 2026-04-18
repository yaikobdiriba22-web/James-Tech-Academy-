<?php /** @var array $config */ ?>
<header id="site-header" class="site-header fixed top-0 inset-x-0 z-50 transition-all">
    <div class="container mx-auto px-4 lg:px-8">
        <nav class="flex items-center justify-between h-16 lg:h-20">
            <a href="/" class="flex items-center gap-3 group">
                <span class="logo-badge">
                    <svg viewBox="0 0 32 32" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 10 L6 22 Q6 26 10 26 L16 26"/>
                        <path d="M20 6 L26 6 L26 18"/>
                        <circle cx="22" cy="22" r="3"/>
                    </svg>
                </span>
                <span class="leading-tight hidden sm:block">
                    <span class="block font-display text-lg font-bold tracking-tight">James Tech</span>
                    <span class="block text-[11px] uppercase tracking-[0.18em] text-slate-500 dark:text-slate-400">Solution & Academy</span>
                </span>
            </a>

            <ul class="hidden lg:flex items-center gap-1">
                <?php
                $links = [
                    '/'          => 'nav.home',
                    '/academy'   => 'nav.academy',
                    '/solutions' => 'nav.solutions',
                    '/projects'  => 'nav.projects',
                    '/about'     => 'nav.about',
                    '/contact'   => 'nav.contact',
                ];
                foreach ($links as $href => $label): ?>
                    <li>
                        <a href="<?= e($href) ?>" class="nav-link <?= is_active($href) ? 'is-active' : '' ?>">
                            <?= e(t($label)) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="flex items-center gap-2">
                <!-- Language switcher -->
                <div class="relative group hidden sm:block">
                    <button type="button" class="icon-btn" aria-haspopup="true" aria-expanded="false" aria-label="<?= e(t('nav.language')) ?>">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>
                        </svg>
                        <span class="ml-1 text-xs font-semibold uppercase"><?= e(locale()) ?></span>
                    </button>
                    <ul class="lang-menu">
                        <li><a href="?lang=en" class="<?= locale() === 'en' ? 'is-active' : '' ?>">English</a></li>
                        <li><a href="?lang=om" class="<?= locale() === 'om' ? 'is-active' : '' ?>">Afaan Oromoo</a></li>
                        <li><a href="?lang=am" class="<?= locale() === 'am' ? 'is-active' : '' ?>">አማርኛ</a></li>
                    </ul>
                </div>

                <!-- Theme toggle -->
                <button type="button" id="theme-toggle" class="icon-btn" aria-label="<?= e(t('nav.theme')) ?>">
                    <svg class="w-5 h-5 hidden dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>
                    </svg>
                    <svg class="w-5 h-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M20 14.5A8 8 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5z"/>
                    </svg>
                </button>

                <a href="/contact" class="btn-primary hidden sm:inline-flex">
                    <?= e(t('nav.get_started')) ?>
                </a>

                <!-- Mobile menu trigger -->
                <button type="button" id="menu-toggle" class="icon-btn lg:hidden" aria-controls="mobile-menu" aria-expanded="false" aria-label="Menu">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </nav>

        <!-- Mobile menu -->
        <div id="mobile-menu" class="lg:hidden hidden pb-6">
            <ul class="flex flex-col gap-1">
                <?php foreach ($links as $href => $label): ?>
                    <li>
                        <a href="<?= e($href) ?>" class="mobile-nav-link <?= is_active($href) ? 'is-active' : '' ?>">
                            <?= e(t($label)) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="mt-4 flex gap-2 text-xs">
                <span class="text-slate-500 dark:text-slate-400"><?= e(t('nav.language')) ?>:</span>
                <a href="?lang=en" class="<?= locale() === 'en' ? 'font-bold text-brand-600' : '' ?>">EN</a>
                <a href="?lang=om" class="<?= locale() === 'om' ? 'font-bold text-brand-600' : '' ?>">OM</a>
                <a href="?lang=am" class="<?= locale() === 'am' ? 'font-bold text-brand-600' : '' ?>">AM</a>
            </div>
        </div>
    </div>
</header>
