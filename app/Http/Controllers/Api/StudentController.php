<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        [$page, $size] = $this->pagination($request);
        [$column, $direction] = $this->sort($request, [
            'studentId' => 'student_id',
            'fullName' => 'full_name',
            'email' => 'email',
            'phone' => 'phone',
            'department' => 'department',
            'program' => 'program',
            'enrollmentDate' => 'enrollment_date',
            'status' => 'status',
            'createdAt' => 'created_at',
            'updatedAt' => 'updated_at',
        ], 'full_name');

        $query = Student::query();
        $this->search($request, $query, [
            'student_id',
            'full_name',
            'email',
            'phone',
            'department',
            'program',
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

        return $this->paginated($paginator, StudentResource::class, $request);
    }

    public function summary(): JsonResponse
    {
        return response()->json([
            'totalStudents' => Student::query()->count(),
            'activeStudents' => Student::query()->where('status', 'Active')->count(),
            'inactiveStudents' => Student::query()->where('status', 'Inactive')->count(),
            'departmentCount' => Student::query()
                ->whereNotNull('department')
                ->where('department', '!=', '')
                ->distinct()
                ->count('department'),
        ]);
    }

    public function store(StoreStudentRequest $request): JsonResponse
    {
        $student = Student::create($this->payload($request));

        return (new StudentResource($student))->response()->setStatusCode(201);
    }

    public function show(Student $student): StudentResource
    {
        return new StudentResource($student);
    }

    public function update(UpdateStudentRequest $request, Student $student): StudentResource
    {
        $student->update($this->payload($request));

        return new StudentResource($student->refresh());
    }

    public function destroy(Student $student): JsonResponse
    {
        $student->delete();

        return response()->json(['message' => 'Student deleted successfully.']);
    }

    private function payload(Request $request): array
    {
        return [
            'student_id' => $request->input('studentId'),
            'full_name' => $request->input('fullName'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'department' => $request->input('department'),
            'program' => $request->input('program'),
            'enrollment_date' => $request->input('enrollmentDate'),
            'status' => $request->input('status'),
        ];
    }
}
