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

Admin panel: `/admin` — `admin@moreforless.com.au` / `password` locally (created by
`DatabaseSeeder`; override with `ADMIN_EMAIL` / `ADMIN_PASSWORD` before seeding).

On a deployed site use `php artisan user:admin` instead — see step 8. Never ship
the development password.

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
2. **Delete any placeholder products.** The real range now ships in `CatalogueSeeder`. A site seeded before it may still carry the 18 placeholders from the old `DemoContentSeeder` (they reuse the category photos) — remove them under Products.
3. **Replace the placeholder contact details.** `hello@moreforless.com.au`, `+61 3 9000 0000` and the three `yourhandle` social URLs are carried over from the original project and also feed the JSON-LD that Google reads. Site content → Contact and Social.

## Deploying to Laravel Cloud

Full environment template: [`.env.cloud.example`](.env.cloud.example).

### 1. Database

Attach a **MySQL** database in the Cloud dashboard. Database name: `moreforless_xshop`.
Cloud injects host, port, username and password — set only `DB_CONNECTION=mysql`
and `DB_DATABASE=moreforless_xshop` yourself.

### 2. Object storage — required, not optional

Cloud's filesystem is **ephemeral**. With the default `MEDIA_DISK=public`, every
uploaded slide, product photo, category image and the logo is destroyed on the
next deploy.

Attach a bucket, then set `MEDIA_DISK=s3`, `FILESYSTEM_DISK=s3` and the `AWS_*`
values.

The seed artwork is versioned in `database/seed-media/` and `SiteContentSeeder`
copies it onto the configured media disk, so seeding on Cloud puts both the
database rows and the files in place. Nothing needs uploading by hand.

It never overwrites a file that already exists, so re-seeding cannot clobber
artwork an editor has since replaced.

Use `php artisan media:publish --from=public --to=s3` only to move *user uploads*
from an existing local install into a bucket.

`AWS_URL` must be the public base URL of the bucket (or its CDN) — image `src`
attributes, `og:image` and the JSON-LD all derive from it.

### 3. Environment

At minimum: `APP_ENV=production`, `APP_DEBUG=false`, a fresh `APP_KEY`,
`APP_URL` set to the real `https://` domain, and `SESSION_SECURE_COOKIE=true`.

`APP_URL` matters more than usual here: canonical tags, `og:` tags, the sitemap
and `robots.txt` are all built from it, so a wrong value makes the site
self-canonicalise to the wrong host.

Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` before seeding — `DatabaseSeeder` throws
in production without them, so the development password can never reach a live
site.

### 4. Mail

`MAIL_MAILER=log` silently discards contact enquiries. Configure a real
transport, with `MAIL_FROM_ADDRESS` on a domain you control (the sender's
address goes in `Reply-To`, so SPF/DKIM stay valid).

### 5. Deploy commands

```sh
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize            # config, route and view caches
```

`php artisan storage:link` is **not** needed when `MEDIA_DISK=s3` — nothing is
served from local disk.

Seed once, on the first deploy only:

```sh
php artisan db:seed --class=SiteContentSeeder --force
php artisan db:seed --class=CatalogueSeeder --force
```

`CatalogueSeeder` adds the product range and publishes its photos from
`database/seed-media/products`. It needs the categories, so it runs after
`SiteContentSeeder`. On a site that already has categories, the
`add_first_product_catalogue` migration does this for you during `migrate`.

### 6. Optional: queue the contact mail

Mail is sent synchronously in the request. If you attach a queue worker, add
`implements ShouldQueue` to `App\Mail\ContactMessageReceived` to move it off the
request path. **Do not do this without a running worker** — the mail would
silently never send.

### 7. Verify the deploy

```sh
php artisan site:doctor
```

Checks `APP_DEBUG`, `APP_URL`, `SESSION_SECURE_COOKIE`, the database driver and
connection, `MEDIA_DISK` and `AWS_URL`, that every image the database references
actually exists on the media disk, and that a real mailer is configured. Exits
non-zero if anything is wrong, so it can gate a deploy.

The two most common failures both come from an unset variable falling back to a
local-disk default:

| Symptom | Cause |
|---|---|
| `database file does not exist … /var/www/html/database/database.sqlite` | `DB_CONNECTION` unset — Laravel defaults to sqlite |
| Images 404 at `https://your-app/storage/...` | `MEDIA_DISK` unset — the public disk builds URLs as `APP_URL/storage/...`; S3 would produce a bucket URL |

### 8. Create the administrator

`SiteContentSeeder` seeds content only — it creates **no user**. Create the first
administrator explicitly:

```sh
php artisan user:admin --email=you@example.com --name="Your Name"
```

Omitting `--password` generates a strong one and prints it once. Pass
`--password=...` to choose your own (minimum 12 characters). Running it against
an existing email promotes that user to administrator and resets their password,
keeping their name.

Further accounts are added in the panel under **Settings → Users**.

### Using Laravel's local storage on Cloud (interim)

Object storage is the right answer on an ephemeral host, but the local disk can
be used as a stopgap. Set:

```
MEDIA_DISK=public
MEDIA_ALLOW_LOCAL=true
```

and make the deploy commands re-create the symlink and restore the artwork on
every deploy, because the filesystem starts empty each time:

```sh
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan storage:link                                  # required for the public disk
php artisan db:seed --class=SiteContentSeeder --force     # republishes the seed artwork
php artisan optimize
```

`storage:link` is what makes `storage/app/public` reachable at `/storage/...`.
Without it the files exist and still 404 — this is the most common cause of
missing images on the public disk.

**The trade-off, stated plainly:** the six bundled seed images survive because
the seeder rewrites them on every deploy. **Anything an editor uploads through
the admin — product photos, new slides, a replacement logo — is destroyed on the
next deploy.** There is no way around that on an ephemeral filesystem.

`MEDIA_ALLOW_LOCAL=true` only changes `site:doctor` from a failure to a warning,
so a clean report still means something. It does not make the storage durable.

When you are ready to switch, set `MEDIA_DISK=s3` and `AWS_URL`, run
`php artisan media:publish --from=public --to=s3` to carry across anything
uploaded in the meantime, and drop `storage:link` from the deploy commands.

## Deploying anywhere with a persistent disk

On a normal server (Forge, a VPS, shared hosting) none of the object-storage work
is required. Leave `MEDIA_DISK=public`, point the web root at `public/`, and run
`php artisan storage:link`. `storage/app/public` then holds the uploads and must
be writable and included in backups — it is not in git.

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
