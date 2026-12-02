<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Http\Resources\DepartmentResource;
use App\Models\Department;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DepartmentController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        [$page, $size] = $this->pagination($request);
        [$column, $direction] = $this->sort($request, [
            'name' => 'name',
            'code' => 'code',
            'headOfDepartment' => 'head_of_department',
            'createdAt' => 'created_at',
            'updatedAt' => 'updated_at',
        ], 'name');

        $query = Department::query();
        $this->search($request, $query, [
            'name',
            'code',
            'head_of_department',
        ]);

        $paginator = $query
            ->orderBy($column, $direction)
            ->orderBy('id')
            ->paginate($size, ['*'], 'page', $page + 1);

        return $this->paginated($paginator, DepartmentResource::class, $request);
    }

    public function store(StoreDepartmentRequest $request): JsonResponse
    {
        $department = Department::create($this->payload($request));

        return (new DepartmentResource($department))->response()->setStatusCode(201);
    }

    public function show(Department $department): DepartmentResource
    {
        return new DepartmentResource($department);
    }

    public function update(UpdateDepartmentRequest $request, Department $department): DepartmentResource
    {
        $department->update($this->payload($request));

        return new DepartmentResource($department->refresh());
    }

    public function destroy(Department $department): JsonResponse
    {
        $department->delete();

        return response()->json(['message' => 'Department deleted successfully.']);
    }

    private function payload(Request $request): array
    {
        return [
            'name' => $request->input('name'),
            'code' => $request->input('code'),
            'head_of_department' => $request->input('headOfDepartment'),
            'description' => $request->input('description'),
        ];
    }
}
