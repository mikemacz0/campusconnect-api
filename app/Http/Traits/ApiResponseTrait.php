<?php

namespace App\Http\Traits;

use Illuminate\Http\JsonResponse;

/**
 * ApiResponseTrait
 *
 * A reusable trait for returning consistent, structured JSON responses
 * across all CampusConnect API controllers.
 *
 * Usage:
 *   use App\Http\Traits\ApiResponseTrait;
 *
 *   class MyController extends Controller {
 *       use ApiResponseTrait;
 *
 *       public function index() {
 *           return $this->successResponse($data, 'Retrieved successfully.');
 *       }
 *   }
 *
 * Why we use a Trait:
 *   - Avoids code duplication across controllers
 *   - Guarantees a consistent response format for the Flutter app
 *   - Easy to update the response structure in one place
 */
trait ApiResponseTrait
{
    /**
     * Return a successful JSON response.
     *
     * @param  mixed       $data        The data payload to return (array, object, or null)
     * @param  string      $message     Human-readable success message
     * @param  int         $statusCode  HTTP status code (default: 200)
     * @return JsonResponse
     *
     * Example output:
     * {
     *   "success": true,
     *   "message": "Announcements retrieved successfully.",
     *   "data": [ ... ]
     * }
     */
    protected function successResponse(
        mixed $data = null,
        string $message = 'Success.',
        int $statusCode = 200
    ): JsonResponse {
        $response = [
            'success' => true,
            'message' => $message,
        ];

        // Only include the 'data' key if data is provided
        // This keeps DELETE responses clean (no empty 'data: null')
        if (!is_null($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Return an error JSON response.
     *
     * @param  string      $message     Human-readable error message
     * @param  int         $statusCode  HTTP status code (default: 400)
     * @param  mixed       $errors      Detailed validation or field errors
     * @return JsonResponse
     *
     * Example output:
     * {
     *   "success": false,
     *   "message": "Validation failed.",
     *   "errors": {
     *     "title": ["The title field is required."]
     *   }
     * }
     */
    protected function errorResponse(
        string $message = 'An error occurred.',
        int $statusCode = 400,
        mixed $errors = null
    ): JsonResponse {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if (!is_null($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Return a 404 Not Found response.
     *
     * @param  string  $resource  The name of the resource that was not found
     * @return JsonResponse
     *
     * Example output:
     * {
     *   "success": false,
     *   "message": "Announcement not found."
     * }
     */
    protected function notFoundResponse(string $resource = 'Resource'): JsonResponse
    {
        return $this->errorResponse("{$resource} not found.", 404);
    }

    /**
     * Return a 201 Created response.
     *
     * @param  mixed   $data     The newly created resource data
     * @param  string  $message  Human-readable success message
     * @return JsonResponse
     */
    protected function createdResponse(
        mixed $data,
        string $message = 'Resource created successfully.'
    ): JsonResponse {
        return $this->successResponse($data, $message, 201);
    }

    /**
     * Return a 401 Unauthorized response.
     *
     * @param  string  $message
     * @return JsonResponse
     */
    protected function unauthorizedResponse(
        string $message = 'Unauthenticated. Please login to continue.'
    ): JsonResponse {
        return $this->errorResponse($message, 401);
    }

    /**
     * Return a 403 Forbidden response.
     *
     * @param  string  $message
     * @return JsonResponse
     */
    protected function forbiddenResponse(
        string $message = 'You do not have permission to perform this action.'
    ): JsonResponse {
        return $this->errorResponse($message, 403);
    }

    /**
     * Return a paginated success response.
     * Will be used in Module 10 when we add Eloquent pagination.
     *
     * @param  mixed   $paginator  Laravel paginator instance
     * @param  string  $message
     * @return JsonResponse
     */
    protected function paginatedResponse(
        mixed $paginator,
        string $message = 'Data retrieved successfully.'
    ): JsonResponse {
        return response()->json([
            'success'    => true,
            'message'    => $message,
            'data'       => $paginator->items(),
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
                'last_page'    => $paginator->lastPage(),
                'has_more'     => $paginator->hasMorePages(),
            ],
        ], 200);
    }
}
