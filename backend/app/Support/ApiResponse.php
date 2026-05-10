<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Symfony\Component\HttpFoundation\Response;

/**
 * Standard JSON envelope for the Al-Ghani ERP REST API.
 *
 * Every controller in app/Http/Controllers/Api/V1/* should call one of these
 * helpers so the frontend sees a single, predictable response shape. See
 * docs/05-api-contracts.md.
 */
final class ApiResponse
{
    /**
     * @param  array<string,mixed>|JsonResource|ResourceCollection|null  $data
     * @param  array<string,mixed>  $meta
     */
    public static function success(
        array|JsonResource|ResourceCollection|null $data = null,
        string $message = 'Action completed.',
        array $meta = [],
        int $status = Response::HTTP_OK,
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => $message,
            'meta' => (object) $meta,
        ], $status);
    }

    /**
     * @param  array<string,mixed>  $data
     * @param  array<string,mixed>  $meta
     */
    public static function created(
        array|JsonResource $data,
        string $message = 'Record created.',
        array $meta = [],
    ): JsonResponse {
        return self::success($data, $message, $meta, Response::HTTP_CREATED);
    }

    public static function noContent(string $message = 'Record deleted.'): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => null,
            'message' => $message,
            'meta' => (object) [],
        ], Response::HTTP_NO_CONTENT);
    }

    /**
     * Paginated list response. Pulls Laravel's pagination metadata into `meta`
     * so the frontend uses the same field names everywhere.
     */
    public static function paginated(
        LengthAwarePaginator|ResourceCollection $paginator,
        string $message = 'Records loaded.',
    ): JsonResponse {
        if ($paginator instanceof ResourceCollection) {
            $resource = $paginator->resource;
        } else {
            $resource = $paginator;
        }

        $meta = [
            'current_page' => $resource->currentPage(),
            'per_page' => $resource->perPage(),
            'total' => $resource->total(),
            'last_page' => $resource->lastPage(),
            'from' => $resource->firstItem(),
            'to' => $resource->lastItem(),
        ];

        return response()->json([
            'success' => true,
            'data' => $paginator instanceof ResourceCollection ? $paginator : $resource->items(),
            'message' => $message,
            'meta' => $meta,
        ]);
    }

    /**
     * @param  array<string,array<int,string>>  $errors
     */
    public static function error(
        string $message,
        array $errors = [],
        int $status = Response::HTTP_BAD_REQUEST,
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => (object) $errors,
        ], $status);
    }

    /**
     * @param  array<string,array<int,string>>  $errors
     */
    public static function validationError(
        array $errors,
        string $message = 'Validation failed.',
    ): JsonResponse {
        return self::error($message, $errors, Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public static function unauthenticated(string $message = 'Authentication required.'): JsonResponse
    {
        return self::error($message, [], Response::HTTP_UNAUTHORIZED);
    }

    public static function forbidden(string $message = 'You do not have permission to perform this action.'): JsonResponse
    {
        return self::error($message, [], Response::HTTP_FORBIDDEN);
    }

    public static function notFound(string $message = 'Record not found.'): JsonResponse
    {
        return self::error($message, [], Response::HTTP_NOT_FOUND);
    }

    public static function conflict(string $message): JsonResponse
    {
        return self::error($message, [], Response::HTTP_CONFLICT);
    }

    public static function serverError(string $message = 'Unexpected server error.'): JsonResponse
    {
        return self::error($message, [], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}
