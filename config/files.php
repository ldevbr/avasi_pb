<?php

return [
    /*
    | Private disk that stores file entries and attachments.
    */
    'disk' => env('FILES_DISK', env('FILESYSTEM_DISK', 's3')),

    /*
    | Maximum upload size in kilobytes.
    */
    'max_upload_kb' => (int) env('FILES_MAX_UPLOAD_KB', 51200),

    /*
    | Lifetime of the signed media URLs, in minutes.
    */
    'signed_url_ttl_minutes' => (int) env('FILES_SIGNED_URL_TTL', 5),
];
