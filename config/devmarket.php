<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Backblaze B2 Multipart ZIP Upload Configuration
    |--------------------------------------------------------------------------
    |
    | Default chunk size: 10 MiB (10,485,760 bytes).
    | S3 / B2 minimum chunk requirement: 5 MiB (except for the last part).
    | Max upload size: Configurable via B2_ZIP_MAX_SIZE_BYTES (default 1 GiB).
    | Presigned URL expiration: 20 minutes per part.
    | Session expiration: 2 hours.
    |
    */
    'zip_upload' => [
        'disk' => env('B2_DISK', 'b2'),
        'chunk_size_bytes' => (int) env('B2_ZIP_CHUNK_SIZE_BYTES', 10 * 1024 * 1024), // 10 MiB
        'min_chunk_size_bytes' => 5 * 1024 * 1024, // 5 MiB
        'max_size_bytes' => (int) env('B2_ZIP_MAX_SIZE_BYTES', 1024 * 1024 * 1024), // 1 GiB default
        'presigned_url_ttl_minutes' => (int) env('B2_PRESIGNED_TTL_MINUTES', 20),
        'session_ttl_hours' => (int) env('B2_SESSION_TTL_HOURS', 2),
    ],
];
