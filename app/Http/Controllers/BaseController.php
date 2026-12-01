<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;

class BaseController extends Controller
{
    protected function paginatedResponse(
        LengthAwarePaginator $data
    ): JsonResponse {
        return response()->json([
            'data' => $data->items(),
            'meta' => [
                'current_page' => $data->currentPage(),
                'last_page' => $data->lastPage(),
                'total' => $data->total()
            ]
        ], Response::HTTP_OK);
    }

    // ---------------------

    protected function successResponse(
        mixed $message = 'success',
        int $status = Response::HTTP_OK
    ): JsonResponse {
        return response()->json([
            'message' => $message
        ], $status);
    }

    // ---------------------

    protected function errorResponse(
        mixed $errors = null,
        int $status = Response::HTTP_BAD_REQUEST
    ): JsonResponse {
        return response()->json([
            'errors' => $errors
        ], $status);
    }
}
