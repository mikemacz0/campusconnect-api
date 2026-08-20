<?php

/*
|--------------------------------------------------------------------------
| Cross-Origin Resource Sharing (CORS) Configuration
|--------------------------------------------------------------------------
|
| CORS controls which external origins (domains) are allowed to make
| requests to this API. This is critical when the Flutter app running
| on a device or emulator sends requests to the Laravel API server.
|
| During development:
|   - Android Emulator uses: 10.0.2.2:8000
|   - iOS Simulator uses:    127.0.0.1:8000 or localhost:8000
|   - Physical device uses:  Your machine's local IP (e.g. 192.168.1.5:8000)
|
| For development, we allow all origins ('*').
| In production (Module 23), restrict this to your actual domain.
|
*/

return [

    /*
    |--------------------------------------------------------------------------
    | Paths
    |--------------------------------------------------------------------------
    | Apply CORS only to API routes.
    */
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    /*
    |--------------------------------------------------------------------------
    | Allowed Methods
    |--------------------------------------------------------------------------
    | Allow all standard REST methods needed by the Flutter app.
    */
    'allowed_methods' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Allowed Origins
    |--------------------------------------------------------------------------
    | During development: allow all origins.
    | In production: restrict to your Flutter app's domain or set to specific
    | mobile origins.
    |
    | Example production value:
    |   'allowed_origins' => ['https://campusconnect.university.edu']
    */
    'allowed_origins' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Allowed Origins Patterns
    |--------------------------------------------------------------------------
    */
    'allowed_origins_patterns' => [],

    /*
    |--------------------------------------------------------------------------
    | Allowed Headers
    |--------------------------------------------------------------------------
    | Allow the Authorization header (for Sanctum Bearer tokens),
    | Content-Type (for JSON requests), and Accept (for JSON responses).
    */
    'allowed_headers' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Exposed Headers
    |--------------------------------------------------------------------------
    */
    'exposed_headers' => [],

    /*
    |--------------------------------------------------------------------------
    | Max Age
    |--------------------------------------------------------------------------
    | How long the browser caches CORS preflight responses (in seconds).
    */
    'max_age' => 0,

    /*
    |--------------------------------------------------------------------------
    | Supports Credentials
    |--------------------------------------------------------------------------
    | Set to false for token-based APIs (Sanctum uses Bearer tokens, not cookies
    | for mobile). Set to true only if using session-based authentication.
    */
    'supports_credentials' => false,

];
