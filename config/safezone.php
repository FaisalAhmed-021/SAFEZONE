<?php

return [

    /*
    | Footer copyright line.   .env:  COPYRIGHT_HOLDER="Your Name or Team"
    */
    'copyright_holder' => env('COPYRIGHT_HOLDER', 'SafeZone'),
    'copyright_since' => (int) env('COPYRIGHT_SINCE', 2026),

    /*
    | Where uploaded photos are stored.
    |   MEDIA_DISK=public        files on the server's own disk (fine on your PC / a VPS;
    |                            LOST on Render's free plan every time it restarts)
    |   MEDIA_DISK=s3            an S3-compatible bucket (Cloudflare R2, Backblaze B2, AWS S3)
    | Private chat photos use PRIVATE_MEDIA_DISK (local, or s3 as well).
    */
    'media_disk' => env('MEDIA_DISK', 'public'),
    'private_disk' => env('PRIVATE_MEDIA_DISK', 'local'),

];
