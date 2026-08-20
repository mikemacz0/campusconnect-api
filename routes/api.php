<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\AnnouncementController;
use App\Http\Controllers\Api\V1\EventController;
use App\Http\Controllers\Api\V1\ScheduleController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\ChatbotController;

/*
|--------------------------------------------------------------------------
| CampusConnect API Routes — Version 1
|--------------------------------------------------------------------------
|
| All routes defined here are automatically prefixed with /api by Laravel.
| We add our own /v1 prefix for versioning.
|
| Full base URL: http://127.0.0.1:8000/api/v1/
|
| Route Groups:
|   1. Health Check      — Public
|   2. Authentication    — Public (register, login) & Protected (logout, me)
|   3. Announcements     — Protected (CRUD)
|   4. Events            — Protected (CRUD + RSVP)
|   5. Schedules         — Protected (Read)
|   6. Notifications     — Protected (Read, Mark Read, Delete)
|   7. AI Chatbot        — Protected (Post)
|
*/

// ═══════════════════════════════════════════════════════════════════════════
// HEALTH CHECK — Public
// GET /api/v1/health
// Use this to verify the API server is running before testing other routes.
// ═══════════════════════════════════════════════════════════════════════════

Route::get('/v1/health', function () {
    return response()->json([
        'success'   => true,
        'message'   => 'CampusConnect API is running.',
        'app'       => config('app.name'),
        'version'   => '1.0.0',
        'env'       => config('app.env'),
        'timestamp' => now()->toDateTimeString(),
        'php'       => PHP_VERSION,
        'laravel'   => app()->version(),
    ], 200);
});


// ═══════════════════════════════════════════════════════════════════════════
// AUTHENTICATION ROUTES
// ═══════════════════════════════════════════════════════════════════════════

Route::prefix('v1/auth')->group(function () {

    // Public — no token required
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login',    [AuthController::class, 'login']);

    // Protected — token required
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me',      [AuthController::class, 'me']);
    });

});


// ═══════════════════════════════════════════════════════════════════════════
// PROTECTED ROUTES — All require a valid Sanctum Bearer Token
// ═══════════════════════════════════════════════════════════════════════════

Route::prefix('v1')->middleware('auth:sanctum')->group(function () {

    // ── Announcements ────────────────────────────────────────────────────
    // GET    /api/v1/announcements          → index()
    // POST   /api/v1/announcements          → store()
    // GET    /api/v1/announcements/{id}     → show()
    // PUT    /api/v1/announcements/{id}     → update()
    // DELETE /api/v1/announcements/{id}     → destroy()
    Route::apiResource('announcements', AnnouncementController::class);

    // ── Events ───────────────────────────────────────────────────────────
    // GET    /api/v1/events                 → index()
    // POST   /api/v1/events                 → store()
    // GET    /api/v1/events/{id}            → show()
    // PUT    /api/v1/events/{id}            → update()
    // DELETE /api/v1/events/{id}            → destroy()
    // POST   /api/v1/events/{id}/rsvp       → rsvp()
    Route::apiResource('events', EventController::class);
    Route::post('/events/{id}/rsvp', [EventController::class, 'rsvp']);

    // ── Schedules ─────────────────────────────────────────────────────────
    // GET    /api/v1/schedules              → index()
    Route::get('/schedules', [ScheduleController::class, 'index']);

    // ── Notifications ─────────────────────────────────────────────────────
    // GET    /api/v1/notifications                    → index()
    // GET    /api/v1/notifications/{id}               → show()
    // PATCH  /api/v1/notifications/{id}/read          → markAsRead()
    // DELETE /api/v1/notifications/{id}               → destroy()
    Route::get('/notifications',                [NotificationController::class, 'index']);
    Route::get('/notifications/{id}',           [NotificationController::class, 'show']);
    Route::patch('/notifications/{id}/read',    [NotificationController::class, 'markAsRead']);
    Route::delete('/notifications/{id}',        [NotificationController::class, 'destroy']);

    // ── AI Chatbot ────────────────────────────────────────────────────────
    // POST   /api/v1/chatbot                → chat()
    Route::post('/chatbot', [ChatbotController::class, 'chat']);

});
