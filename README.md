# James Tech Solution & Academy

> **Building Future Generation Through Technology**

A production-ready, senior-level **PHP + MySQL** website for **James Tech Solution & Academy** — a company with two divisions:

- **James Tech Academy** — technology education for children aged 7–16 (computer basics, Scratch, HTML/CSS/JS, robotics, STEM, digital skills).
- **James Tech Solution** — professional tech services: website & mobile app development, school management systems, graphic design, video editing, and IT consulting.

---

## Highlights

- Pure **PHP 8+** front controller, **MySQL** for form submissions
- Tailwind CSS (via CDN) + custom design system
- **Dark / light mode** with persistent cookie + server-side default
- **Trilingual**: English, Afaan Oromoo, አማርኛ (Amharic)
- Glassmorphism, aurora backgrounds, soft shadows
- Smooth scroll animations (AOS)
- Animated statistics counter
- Testimonials slider
- FAQ accordion
- Project portfolio with category filters
- Sticky, glassy navigation bar
- Floating WhatsApp chat button
- Enrollment, quote, contact and newsletter forms with CSRF + honeypot + optional PHPMailer SMTP
- SEO: meta + OG tags, `sitemap.xml`, `robots.txt`, semantic HTML, lazy-loaded map
- Security headers + pretty URLs via `.htaccess`
- Graceful fallback — site still works with no MySQL, no SMTP, no Composer
- Deployable to any PHP-capable host (Apache, Nginx + PHP-FPM, InfinityFree, Hostinger, cPanel, etc.)

## Project structure

```
james-tech/
├── db/schema.sql              # MySQL schema
├── public/                    # Document root
│   ├── index.php              # Front controller
│   ├── .htaccess              # Apache rewrites + headers
│   └── assets/                # CSS, JS, images
├── src/
│   ├── bootstrap.php          # App bootstrap (env, session, i18n)
│   ├── config/                # config.php, db.php
│   ├── controllers/           # Controllers (PSR-4: JamesTech\Controllers)
│   ├── views/                 # Page templates
│   ├── partials/              # Header, footer, etc.
│   ├── lang/                  # en.php / om.php / am.php
│   ├── helpers.php            # e(), t(), csrf_field(), view(), ...
│   └── i18n.php               # Translator
├── scripts/install.sh         # One-shot installer
├── .env.example               # Copy to .env and fill in
├── composer.json              # Optional: PHPMailer + Dotenv
└── README.md
```

## Quick start (local)

```bash
# 1. Copy env
cp .env.example .env

# 2. Create DB and load schema (optional — site also runs without DB)
mysql -u root -p < db/schema.sql

# 3. (Optional) Install composer deps for SMTP mail
composer install

# 4. Serve
php -S localhost:8000 -t public
# open http://localhost:8000
```

## Deploy

### Apache / shared hosting (cPanel, Hostinger, InfinityFree, Namecheap…)

1. Upload the repo via FTP.
2. Point the domain's document root to `public/`.
3. Copy `.env.example` to `.env` and fill in DB + mail settings.
4. Import `db/schema.sql` in phpMyAdmin (optional — site runs without it).
5. Visit your domain.

### Nginx + PHP-FPM

Example `server` block:

```nginx
server {
    listen 80;
    server_name example.com;
    root /var/www/james-tech/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

### Vercel / Netlify

These are static-first platforms. For a PHP deploy prefer **Railway**, **Render**, **Fly.io**, **Hostinger**, **InfinityFree**, or any traditional PHP host.

## Configuration

All configuration lives in `.env` (see `.env.example`):

| Key | Purpose |
|---|---|
| `APP_URL` | Canonical base URL used in sitemap + OG tags |
| `APP_DEBUG` | `true` to display errors |
| `DB_*` | MySQL connection |
| `MAIL_*` | SMTP for PHPMailer (leave `MAIL_HOST` blank to disable) |
| `CONTACT_*` | Shown in header/footer/contact page |
| `GOOGLE_MAPS_EMBED` | `src` for the contact page iframe |
| `SOCIAL_*` | Footer social links |

## Forms

All forms use a shared pipeline:
1. Validate CSRF token (session-based)
2. Validate fields (required / email / max length)
3. Persist to `submissions` table (if DB available)
4. Email via PHPMailer SMTP (if `MAIL_HOST` set)
5. Redirect to `/thanks`

Endpoints:
- `POST /contact`
- `POST /academy/enroll`
- `POST /solutions/quote`
- `POST /newsletter`

## Internationalisation

Language files live in `src/lang/{en,om,am}.php`. Switch via the language dropdown (sets `?lang=xx` which stores the choice in session + cookie).

## License

MIT — do whatever is useful for James Tech.
