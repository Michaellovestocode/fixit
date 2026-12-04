# Decipher Mo Joint Website

Laravel website for Decipher Mo Joint, covering computer repair and IT support, web design and development, mobile apps, and business automation.

## Features

- Responsive home, services, individual service, and projects pages.
- Computer repair request flow with device type and optional make/model details.
- Contact and quote forms that email the configured business inbox.
- WhatsApp contact button, contact details, sitemap, and robots file.
- Sample project concepts and clearly labeled demo reviews.
- Local photos, self-hosted fonts, plain CSS, and vanilla JavaScript.

This project has no database or frontend build step. CSS and JavaScript are served from public/.

## Requirements

- PHP 8.2 or newer
- Composer
- PHP extensions required by the selected Laravel version

The Composer constraints allow Laravel 12 or 13 and select a release compatible with the PHP version in use.

## Run locally

From the project folder:

<pre><code>composer install
cp .env.example .env
php artisan key:generate
php artisan serve</code></pre>

On Windows PowerShell, use <code>Copy-Item .env.example .env</code> instead of <code>cp</code>.

Open the local URL shown by Artisan, usually http://127.0.0.1:8000. Local mail uses Laravel's log mailer by default; messages are written to storage/logs/laravel.log.

Run the automated checks with:

<pre><code>composer test</code></pre>

## Configuration

Copy .env.example to .env for local work. The .env file contains local settings and secrets and should never be committed. .gitignore keeps it out of Git while allowing .env.example to be shared.

Set these values in .env:

| Setting | Purpose |
| --- | --- |
| APP_NAME, APP_URL | App name and public site URL |
| SITE_NAME, SITE_LEGAL_NAME | Public brand name and optional legal name |
| SITE_EMAIL, SITE_PHONE, SITE_ADDRESS | Public contact details |
| SOCIAL_LINKEDIN, SOCIAL_FACEBOOK, SOCIAL_INSTAGRAM, SOCIAL_X | Public social profile links |
| ENQUIRY_TO_EMAIL | Inbox that receives contact and quote submissions |
| MAIL_* | Outgoing email transport settings |

The current WhatsApp number (**+1 661 600 5915**) and business hours (**Open 24/7**) are set in config/site.php. Change them there if the business details change.

Business content is kept in:

- config/site.php for brand and contact details.
- config/catalog.php for services, projects, process steps, and testimonials.
- public/images/home/CREDITS.md for image credits.

The sample project concepts and fictional demo reviews are marked on the site. Replace sample content with real work or reviews only when you have permission to publish them.

## Contact form and email

The form sends JSON to POST /contact. Computer repair requests collect a device type and optional make/model; submissions are validated and sent by email with the visitor's reply address. The endpoint includes a honeypot and rate limit.

Before production, set ENQUIRY_TO_EMAIL to a real inbox and configure SMTP. Example for a mailbox supplied by your hosting provider:

<pre><code>MAIL_MAILER=smtp
MAIL_HOST=mail.yourdomain.com
MAIL_PORT=465
MAIL_SCHEME=smtps
MAIL_USERNAME=hello@yourdomain.com
MAIL_PASSWORD=your-mailbox-password
MAIL_FROM_ADDRESS=hello@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
ENQUIRY_TO_EMAIL=hello@yourdomain.com</code></pre>

For port 587, use MAIL_SCHEME=null for STARTTLS. Replace example values with the real mailbox settings. In production, the form reports an error rather than claiming delivery when no recipient is configured or the mailer is set to log or array.

## Deploy

For a typical cPanel deployment:

1. Use a PHP version supported by the Laravel release Composer installs.
2. Upload the project outside the public web root, excluding .env and vendor/.
3. Install production dependencies with composer install --no-dev --optimize-autoloader.
4. Create the production .env, set APP_ENV=production, APP_DEBUG=false, APP_URL, a secure APP_KEY, the real enquiry inbox, and working SMTP details.
5. Make storage/ and bootstrap/cache/ writable by PHP.
6. Point the domain document root to the project's public/ directory.
7. After setting the production environment, build Laravel's caches:

   <pre><code>php artisan config:cache
php artisan route:cache
php artisan view:cache</code></pre>

8. Enable HTTPS and use the https:// site URL in APP_URL.

The sitemap and robots file are served at /sitemap.xml and /robots.txt.

## Project layout

<pre><code>app/Http/            Controllers, middleware, and request validation
app/Mail/            Enquiry notification email
app/Support/         Site and catalog helpers
config/              Site settings and editable service/project content
resources/views/     Blade pages, components, and email templates
public/css/          Stylesheets
public/js/           Browser behavior
public/fonts/        Self-hosted fonts
public/images/       Site images and their credits
routes/web.php       Page and contact routes
tests/Feature/       Feature tests</code></pre>
