<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Http\Requests\StoreTeacherRequest;
use App\Http\Requests\UpdateTeacherRequest;
use App\Http\Resources\TeacherResource;
use App\Models\Teacher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TeacherController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        [$page, $size] = $this->pagination($request);
        [$column, $direction] = $this->sort($request, [
            'teacherId' => 'teacher_id',
            'fullName' => 'full_name',
            'email' => 'email',
            'phone' => 'phone',
            'department' => 'department',
            'specialization' => 'specialization',
            'hireDate' => 'hire_date',
            'status' => 'status',
            'createdAt' => 'created_at',
            'updatedAt' => 'updated_at',
        ], 'full_name');

        $query = Teacher::query();
        $this->search($request, $query, [
            'teacher_id',
            'full_name',
            'email',
            'phone',
            'department',
            'specialization',
        ]);

        $status = strtolower(trim((string) $request->query('status', '')));
        if ($status === 'active' || $status === 'inactive') {
            $query->where('status', ucfirst($status));
        }

        $department = trim((string) $request->query('department', ''));
        if ($department !== '' && strtolower($department) !== 'all') {
            $query->whereRaw('LOWER(department) = ?', [mb_strtolower($department)]);
        }

        $paginator = $query
            ->orderBy($column, $direction)
            ->orderBy('id')
            ->paginate($size, ['*'], 'page', $page + 1);

        return $this->paginated($paginator, TeacherResource::class, $request);
    }

    public function store(StoreTeacherRequest $request): JsonResponse
    {
        $teacher = Teacher::create($this->payload($request));

        return (new TeacherResource($teacher))->response()->setStatusCode(201);
    }

    public function show(Teacher $teacher): TeacherResource
    {
        return new TeacherResource($teacher);
    }

    public function update(UpdateTeacherRequest $request, Teacher $teacher): TeacherResource
    {
        $teacher->update($this->payload($request));

        return new TeacherResource($teacher->refresh());
    }

    public function destroy(Teacher $teacher): JsonResponse
    {
        $teacher->delete();

        return response()->json(['message' => 'Teacher deleted successfully.']);
    }

    private function payload(Request $request): array
    {
        return [
            'teacher_id' => $request->input('teacherId'),
            'full_name' => $request->input('fullName'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'department' => $request->input('department'),
            'specialization' => $request->input('specialization'),
            'hire_date' => $request->input('hireDate'),
            'status' => $request->input('status'),
        ];
    }
}
