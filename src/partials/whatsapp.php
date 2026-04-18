<?php
$wa = preg_replace('/\D+/', '', (string) config('contact.whatsapp'));
if ($wa === '' || $wa === null) {
    return;
}
?>
<a href="https://wa.me/<?= e($wa) ?>?text=<?= e(urlencode('Hello James Tech — I would like to know more.')) ?>"
   target="_blank" rel="noopener"
   class="whatsapp-fab"
   aria-label="<?= e(t('common.cta_whatsapp')) ?>">
    <svg viewBox="0 0 32 32" class="w-7 h-7" fill="currentColor">
        <path d="M19.1 17.5c-.3-.1-1.7-.8-1.9-.9-.3-.1-.4-.1-.6.1-.2.3-.7.9-.9 1.1-.2.2-.3.2-.6.1-.3-.1-1.2-.4-2.3-1.4-.9-.8-1.4-1.7-1.6-2-.2-.3 0-.5.1-.6.1-.1.3-.3.4-.5.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5 0-.1-.6-1.5-.8-2-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.2.3-1 .9-1 2.3s1 2.6 1.2 2.8c.1.2 2.1 3.1 5 4.3 1.7.7 2.4.8 3.3.7.5-.1 1.6-.7 1.9-1.3.2-.6.2-1.2.2-1.3-.1-.1-.3-.2-.6-.3zM16 3C9 3 3.3 8.7 3.3 15.7c0 2.2.6 4.3 1.7 6.2L3 29l7.4-1.9c1.8.9 3.8 1.5 5.8 1.5 7 0 12.7-5.7 12.7-12.7S23 3 16 3zm7.4 20.1c-2 3-5.3 4.7-8.8 4.7-1.8 0-3.6-.5-5.2-1.4l-.4-.2-4.4 1.1 1.2-4.2-.3-.4c-1-1.6-1.5-3.5-1.5-5.5 0-5.7 4.7-10.4 10.4-10.4 2.8 0 5.4 1.1 7.4 3 2 1.9 3.1 4.5 3.1 7.3-.1 2.1-.6 4.1-1.5 6z"/>
    </svg>
    <span class="sr-only"><?= e(t('common.cta_whatsapp')) ?></span>
    <span class="whatsapp-pulse" aria-hidden="true"></span>
</a>
