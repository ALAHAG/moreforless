# More For Less

Laravel port of the More For Less clothing site. Informational catalogue — no cart, no checkout.

Stack: Laravel 13 · Blade · Alpine.js · Tailwind v4 · Filament v5 (admin) · SQLite locally, MySQL in production.

## Running locally

```sh
composer install
npm install
php artisan migrate --seed
npm run dev          # or: npm run build
php artisan serve
```

Requires PHP 8.3+ and Node 20.19+/22.12+ (Tailwind v4 and Vite 8 will not run on older Node).

Admin panel: `/admin` — `admin@moreforless.com.au` / `password`.
Override with `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` before seeding. **Change this before deploying.**

### Serving

Two options, and `APP_URL` must match whichever you use — `Storage::url()`, canonical
tags, `og:` tags and the sitemap all derive from it:

| Served by | APP_URL |
|---|---|
| Herd (default) | `http://more-for-less-laravel.test` |
| `php artisan serve` | `http://127.0.0.1:8123` |

**Known Herd quirk:** `/robots.txt` returns a 302 under Herd. Herd's global nginx
config (`~/.config/herd/config/nginx/herd.conf`) contains an empty
`location = /robots.txt {}` block, so the request never reaches PHP. This affects
every Valet/Herd site, is local-only, and does not occur under `artisan serve` or on
a normal nginx/Apache production config. `/sitemap.xml` is unaffected.

## Structure

| Path | What |
|---|---|
| `routes/web.php` | `/`, `/women`, `/men`, `/kids`, `POST /contact` |
| `resources/views/pages/` | Home and category pages |
| `resources/views/components/site/` | Section components, one per original React component |
| `resources/views/components/ui/button.blade.php` | Ported from the React `cva` variant map |
| `resources/css/app.css` | Brand design tokens (oklch) and custom utilities |
| `resources/js/app.js` | Alpine: reveal-on-scroll, header, hero slider |
| `app/Filament/` | Admin panel |

## Content model

- **`hero_slides`** — the slider. Desktop image required; mobile image optional.
- **`categories`** — three fixed rows (women/men/kids). Editable, but not creatable or deletable, because each maps to a public URL.
- **`products`** — belongs to a category. Price is nullable; blank hides it.
- **`settings`** — key/value with dotted keys (`contact.email`), read via `setting()`, cached until an admin saves.
- **`contact_messages`** — contact form submissions.

### Hero slider behaviour

- **Tablet/desktop:** slider of all published slides.
- **Mobile:** slider only if at least one published slide has a mobile image; otherwise the logo + headline block, whose copy lives in Site content → Hero fallback.
- **No published slides:** the fallback block shows at every size. The hero is never empty.

## Roles

Every role can sign in to `/admin`; what they can do is enforced by policies in
`app/Policies`, which Filament consults automatically.

| | admin | editor | viewer |
|---|---|---|---|
| View all content | ✓ | ✓ | ✓ |
| Create/edit/delete slides & products | ✓ | ✓ | — |
| Edit categories & Site content | ✓ | ✓ | — |
| Delete contact messages | ✓ | ✓ | — |
| Manage users | ✓ | — | — |

Notes:

- **Categories can never be created or deleted**, by anyone — each maps to a fixed
  public URL. They are edit-only.
- **Contact messages are never editable**, and only arrive from the public form.
- An administrator **cannot delete their own account**, which prevents locking
  everyone out of the panel.
- Viewers see the Site content screen read-only; the form is disabled, the save
  button is hidden, and `save()` aborts with 403 if called directly.

Change roles in **Settings → Users**, or in code via `UserRole::Admin|Editor|Viewer`
(`app/Enums/UserRole.php`).

## Still to do

1. **Upload a logo.** Site content → Brand. Without one the header, hero and footer show a text wordmark. The original logo could not be recovered from the Lovable project — its `*.asset.json` recorded only a host-relative path.
2. **Replace the placeholder slides and products.** Seeded by `DemoContentSeeder` using existing site photography so the slider and grids could be tested. Delete that line from `DatabaseSeeder` once real content exists.
3. **Replace the placeholder contact details.** `hello@moreforless.com.au`, `+61 3 9000 0000` and the three `yourhandle` social URLs are carried over from the original project and also feed the JSON-LD that Google reads. Site content → Contact and Social.

## Deploying

- Set `APP_ENV=production`, `APP_DEBUG=false`, a fresh `APP_KEY`.
- **`APP_URL` must be the real, canonical, `https://` URL.** Image URLs, canonical
  tags, `og:` tags, the sitemap and robots.txt all derive from it. Getting it wrong
  breaks images and makes the site self-canonicalise to the wrong host.
- Set `SESSION_SECURE_COOKIE=true` (requires HTTPS).
- Set `ADMIN_PASSWORD` — seeding in production without it throws.
- Point the web root at `public/`.
- Switch `DB_CONNECTION` to `mysql` and configure credentials.
- Configure a real mailer — `MAIL_MAILER=log` only writes to the log file.
- `php artisan migrate --force`, `php artisan storage:link`, `npm run build`.
- `php artisan optimize` to cache config, routes and views.

`storage/app/public` holds uploaded images and must be writable and backed up — it is not in git.

### Security notes

- `/admin` is gated by `users.role`, which defaults to `viewer` (least privilege).
  There are no registration routes; the seeder creates the first administrator and
  further accounts are added in the panel under **Settings → Users**.
- Security headers (`X-Frame-Options`, `frame-ancestors`, `nosniff`,
  `Referrer-Policy`) are applied globally by `App\Http\Middleware\SecurityHeaders`,
  which also adds HSTS over HTTPS.
- Image uploads are restricted to JPEG/PNG/WebP. **SVG is deliberately excluded** —
  it can carry script and is served same-origin from `/storage`.
- `robots.txt` and `sitemap.xml` are routes, not static files, so the sitemap URL
  stays absolute and the sitemap reflects the database.

## Tests

```sh
php artisan test
```

Covers page rendering, published/unpublished filtering, all three hero fallback branches, contact form validation, the honeypot, dotted-key settings resolution, and admin panel access control.
