<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\JsonResponse;

/**
 * Base Controller Class
 * 
 * Provides common methods for all controllers in the application.
 */
abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Return a success JSON response.
     *
     * @param mixed $data
     * @param string $message
     * @param int $code
     * @return JsonResponse
     */
    protected function success(mixed $data = null, string $message = 'Success', int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    /**
     * Return an error JSON response.
     *
     * @param string $message
     * @param int $code
     * @param mixed $errors
     * @return JsonResponse
     */
    protected function error(string $message = 'Error', int $code = 400, mixed $errors = null): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }

    /**
     * Return a paginated JSON response.
     *
     * @param mixed $data
     * @param string $message
     * @return JsonResponse
     */
    protected function paginated(mixed $data, string $message = 'Success'): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data->items(),
            'pagination' => [
                'current_page' => $data->currentPage(),
                'last_page' => $data->lastPage(),
                'per_page' => $data->perPage(),
                'total' => $data->total(),
                'has_more_pages' => $data->hasMorePages(),
            ],
        ]);
    }

    /**
     * Respond with flash message and redirect.
     *
     * @param string $message
     * @param string $type (success, error, warning, info)
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function flashMessage(string $message, string $type = 'success')
    {
        return redirect()->back()->with($type, $message);
    }

    /**
     * Get current authenticated user (works for both web and api guards).
     *
     * @return \App\Models\User|null
     */
    protected function getAuthUser()
    {
        return auth()->user() ?? auth('web')->user();
    }

    /**
     * Check if current user is authenticated.
     *
     * @return bool
     */
    protected function isAuthenticated(): bool
    {
        return auth()->check() || auth('web')->check();
    }
}
