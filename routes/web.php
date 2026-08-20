<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| This project is an API-only backend. The web routes are minimal.
| All application logic is served through routes/api.php.
|
*/

Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'Welcome to the CampusConnect API.',
        'docs'    => 'Please use /api/v1/ endpoints. See README.md for details.',
    ]);
});
