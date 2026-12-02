<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    protected function pagination(Request $request): array
    {
        $page = max(0, (int) $request->query('page', 0));
        $size = (int) $request->query('size', 10);

        return [$page, min(100, max(1, $size))];
    }

    protected function sort(Request $request, array $map, string $default): array
    {
        $key = trim((string) $request->query('sortBy', ''));
        $column = $map[$key] ?? $default;
        $direction = strtolower(trim((string) $request->query('sortDir', 'asc'))) === 'desc'
            ? 'desc'
            : 'asc';

        return [$column, $direction];
    }

    protected function search(Request $request, Builder $query, array $columns): void
    {
        $search = trim((string) $request->query('search', ''));

        if ($search === '') {
            return;
        }

        $query->where(function (Builder $q) use ($search, $columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'like', "%{$search}%");
            }
        });
    }

    protected function paginated(LengthAwarePaginator $paginator, string $resourceClass, Request $request): JsonResponse
    {
        return response()->json([
            'content' => $resourceClass::collection($paginator->items())->resolve($request),
            'totalElements' => $paginator->total(),
            'totalPages' => $paginator->lastPage(),
            'size' => $paginator->perPage(),
            'number' => max(0, $paginator->currentPage() - 1),
            'numberOfElements' => $paginator->count(),
            'first' => $paginator->onFirstPage(),
            'last' => $paginator->currentPage() >= $paginator->lastPage(),
        ]);
    }
}
