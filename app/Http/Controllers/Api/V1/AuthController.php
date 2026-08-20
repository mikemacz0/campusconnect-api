<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponseTrait;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * AuthController
 *
 * Handles all authentication endpoints for the CampusConnect API.
 * Uses Laravel Sanctum for token-based authentication.
 *
 * Note: In Module 11, we will expand this controller to include:
 *   - Email verification
 *   - Password reset
 *   - Role-based access (student, faculty, admin)
 *   - Token refresh
 *
 * Endpoints:
 *   POST   /api/v1/auth/register  → register()
 *   POST   /api/v1/auth/login     → login()
 *   POST   /api/v1/auth/logout    → logout()   [Protected]
 *   GET    /api/v1/auth/me        → me()       [Protected]
 */
class AuthController extends Controller
{
    use ApiResponseTrait;

    /**
     * POST /api/v1/auth/register
     *
     * Register a new student/user account.
     * Creates the user and returns an access token immediately.
     *
     * Request Body (JSON):
     * {
     *   "name": "Juan dela Cruz",
     *   "email": "juan@university.edu",
     *   "password": "SecurePass123!",
     *   "password_confirmation": "SecurePass123!",
     *   "student_id": "2021-00123"   (optional)
     * }
     */
    public function register(Request $request): JsonResponse
    {
        // Validate incoming registration data
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'   => ['required', 'confirmed', Password::min(8)],
            'student_id' => ['nullable', 'string', 'max:20'],
        ]);

        // Create the user in the database
        $user = User::create([
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'password'   => Hash::make($validated['password']),
            'student_id' => $validated['student_id'] ?? null,
        ]);

        // Create a Sanctum personal access token for the new user
        // The token is used for all subsequent authenticated API requests
        $token = $user->createToken('campusconnect-mobile')->plainTextToken;

        return $this->createdResponse(
            [
                'user'  => [
                    'id'         => $user->id,
                    'name'       => $user->name,
                    'email'      => $user->email,
                    'student_id' => $user->student_id ?? null,
                    'created_at' => $user->created_at->toDateTimeString(),
                ],
                'token'      => $token,
                'token_type' => 'Bearer',
            ],
            'Account created successfully. Welcome to CampusConnect!'
        );
    }

    /**
     * POST /api/v1/auth/login
     *
     * Authenticate an existing user and return an access token.
     * The Flutter app stores this token and sends it with every
     * subsequent request in the Authorization header.
     *
     * Request Body (JSON):
     * {
     *   "email": "juan@university.edu",
     *   "password": "SecurePass123!"
     * }
     *
     * Success Response:
     * {
     *   "success": true,
     *   "message": "Login successful.",
     *   "data": {
     *     "user": { ... },
     *     "token": "1|abc123...",
     *     "token_type": "Bearer"
     *   }
     * }
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Find the user by email
        $user = User::where('email', $validated['email'])->first();

        // Check if user exists and password matches
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return $this->errorResponse(
                'Invalid credentials. Please check your email and password.',
                401
            );
        }

        // Revoke all existing tokens for this user (single session)
        // Remove this line if you want to allow multiple device logins
        $user->tokens()->delete();

        // Create a new Sanctum token
        $token = $user->createToken('campusconnect-mobile')->plainTextToken;

        return $this->successResponse(
            [
                'user'  => [
                    'id'         => $user->id,
                    'name'       => $user->name,
                    'email'      => $user->email,
                    'student_id' => $user->student_id ?? null,
                    'created_at' => $user->created_at->toDateTimeString(),
                ],
                'token'      => $token,
                'token_type' => 'Bearer',
            ],
            'Login successful. Welcome back, ' . $user->name . '!'
        );
    }

    /**
     * POST /api/v1/auth/logout
     * [Protected — requires Bearer token]
     *
     * Revoke the current user's access token.
     * After logout, the Flutter app must discard the stored token.
     */
    public function logout(Request $request): JsonResponse
    {
        // Revoke the token that was used to make this request
        $request->user()->currentAccessToken()->delete();

        return $this->successResponse(
            null,
            'Logged out successfully. Your session has been ended.'
        );
    }

    /**
     * GET /api/v1/auth/me
     * [Protected — requires Bearer token]
     *
     * Return the currently authenticated user's profile data.
     * The Flutter app calls this on startup to restore the user session.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return $this->successResponse(
            [
                'id'         => $user->id,
                'name'       => $user->name,
                'email'      => $user->email,
                'student_id' => $user->student_id ?? null,
                'created_at' => $user->created_at->toDateTimeString(),
                'updated_at' => $user->updated_at->toDateTimeString(),
            ],
            'User profile retrieved successfully.'
        );
    }
}
