<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Media disk
    |--------------------------------------------------------------------------
    |
    | Where slide, product, category and logo images are stored. Locally this
    | is the "public" disk (storage/app/public exposed via the storage symlink).
    |
    | On a platform with an ephemeral filesystem — Laravel Cloud, Vapor, most
    | container hosts — set this to "s3" or another remote disk, or every
    | uploaded image is lost on the next deploy.
    |
    */

    'media_disk' => env('MEDIA_DISK', 'public'),

    /*
    |--------------------------------------------------------------------------
    | Allow local media in production
    |--------------------------------------------------------------------------
    |
    | Acknowledges that this deployment intentionally serves media from the
    | local disk in production. On a host with a persistent disk (Forge, a VPS)
    | that is entirely correct. On an ephemeral host it is a deliberate
    | trade-off: seed artwork is republished by the seeder on each deploy, but
    | anything an editor uploads is lost.
    |
    | site:doctor reports a hard failure without this, and a warning with it,
    | so that a clean report stays meaningful.
    |
    */

    'allow_local_media_in_production' => (bool) env('MEDIA_ALLOW_LOCAL', false),

    /*
    |--------------------------------------------------------------------------
    | Business timezone
    |--------------------------------------------------------------------------
    |
    | The application runs in UTC, but the shop is in Melbourne. Dates an admin
    | types — the launch date in particular — mean local time, so they are
    | interpreted in this zone rather than UTC. Getting this wrong would move
    | the launch countdown by ten hours.
    |
    */

    'timezone' => env('SITE_TIMEZONE', 'Australia/Melbourne'),

    /*
    |--------------------------------------------------------------------------
    | Owner admin password
    |--------------------------------------------------------------------------
    |
    | Used by AdminUserSeeder when it first creates the owner's account. Read
    | here rather than with env() in the seeder: once `php artisan optimize`
    | has cached the config, .env is no longer loaded and env() outside a
    | config file returns null — the seeder would silently create nothing.
    |
    */

    'owner_admin_password' => env('OWNER_ADMIN_PASSWORD'),

];
