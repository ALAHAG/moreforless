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
    | container hosts — this MUST be set to "s3" or another remote disk, or
    | every uploaded image is lost on the next deploy.
    |
    */

    'media_disk' => env('MEDIA_DISK', 'public'),

];
