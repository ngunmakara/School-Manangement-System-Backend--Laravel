<?php

namespace Tests\Feature\Api;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_zero_based_paginated_students(): void
    {
        $this->createStudents();

        $response = $this->getJson('/api/students?page=0&size=2&sortBy=fullName&sortDir=asc');

        $response->assertOk()
            ->assertJsonPath('content.0.studentId', 'STU-001')
            ->assertJsonPath('content.0.fullName', 'Alice Johnson')
            ->assertJsonPath('content.0.department', 'Computer Science')
            ->assertJsonPath('content.0.enrollmentDate', '2025-09-01')
            ->assertJsonPath('totalElements', 4)
            ->assertJsonPath('totalPages', 2)
            ->assertJsonPath('size', 2)
            ->assertJsonPath('number', 0)
            ->assertJsonPath('numberOfElements', 2)
            ->assertJsonPath('first', true)
            ->assertJsonPath('last', false);
    }

    public function test_index_supports_second_page(): void
    {
        $this->createStudents();

        $this->getJson('/api/students?page=1&size=2')
            ->assertOk()
            ->assertJsonPath('number', 1)
            ->assertJsonPath('numberOfElements', 2)
            ->assertJsonPath('last', true)
            ->assertJsonCount(2, 'content');
    }

    public function test_index_filters_by_search_status_and_department(): void
    {
        $this->createStudents();

        $this->getJson('/api/students?'.http_build_query([
            'search' => 'alice',
            'status' => 'Active',
            'department' => 'Computer Science',
        ]))
            ->assertOk()
            ->assertJsonPath('totalElements', 1)
            ->assertJsonPath('content.0.studentId', 'STU-001');

        $this->getJson('/api/students?status=Inactive')
            ->assertOk()
            ->assertJsonPath('totalElements', 1)
            ->assertJsonPath('content.0.studentId', 'STU-004');

        $this->getJson('/api/students?department=Engineering')
            ->assertOk()
            ->assertJsonPath('totalElements', 1)
            ->assertJsonPath('content.0.studentId', 'STU-003');
    }

    public function test_summary_returns_dashboard_counts(): void
    {
        $this->createStudents();

        $this->getJson('/api/students/summary')
            ->assertOk()
            ->assertExactJson([
                'totalStudents' => 4,
                'activeStudents' => 3,
                'inactiveStudents' => 1,
                'departmentCount' => 3,
            ]);
    }

    public function test_store_creates_a_student(): void
    {
        $this->postJson('/api/students', $this->apiPayload())
            ->assertCreated()
            ->assertJsonPath('studentId', 'STU-100')
            ->assertJsonPath('fullName', 'Jane Doe')
            ->assertJsonPath('email', 'jane@example.com')
            ->assertJsonPath('status', 'Active');

        $this->assertDatabaseHas('students', [
            'student_id' => 'STU-100',
            'email' => 'jane@example.com',
        ]);
    }

    public function test_store_rejects_duplicate_student_id_and_email(): void
    {
        $this->createStudents();

        $payload = $this->apiPayload([
            'studentId' => 'stu-001',
            'email' => 'ALICE@EXAMPLE.COM',
        ]);

        $this->postJson('/api/students', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['studentId', 'email']);
    }

    public function test_update_changes_a_student_without_conflicting_with_itself(): void
    {
        $student = Student::create($this->record([
            'studentId' => 'STU-200',
            'email' => 'same@example.com',
        ]));

        $this->putJson("/api/students/{$student->id}", $this->apiPayload([
            'studentId' => 'stu-200',
            'email' => 'same@example.com',
            'fullName' => 'Updated Name',
            'status' => 'Inactive',
        ]))
            ->assertOk()
            ->assertJsonPath('studentId', 'STU-200')
            ->assertJsonPath('fullName', 'Updated Name')
            ->assertJsonPath('status', 'Inactive');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'full_name' => 'Updated Name',
            'status' => 'Inactive',
        ]);
    }

    public function test_destroy_removes_a_student(): void
    {
        $student = Student::create($this->record());

        $this->deleteJson("/api/students/{$student->id}")
            ->assertOk()
            ->assertJsonPath('message', 'Student deleted successfully.');

        $this->assertDatabaseMissing('students', ['id' => $student->id]);

        $this->getJson("/api/students/{$student->id}")->assertNotFound();
    }

    private function createStudents(): void
    {
        Student::create($this->record([
            'studentId' => 'STU-001',
            'fullName' => 'Alice Johnson',
            'email' => 'alice@example.com',
            'department' => 'Computer Science',
        ]));
        Student::create($this->record([
            'studentId' => 'STU-002',
            'fullName' => 'Bob Smith',
            'email' => 'bob@example.com',
            'department' => 'Computer Science',
        ]));
        Student::create($this->record([
            'studentId' => 'STU-003',
            'fullName' => 'Charlie Brown',
            'email' => 'charlie@example.com',
            'department' => 'Engineering',
        ]));
        Student::create($this->record([
            'studentId' => 'STU-004',
            'fullName' => 'Diana Prince',
            'email' => 'diana@example.com',
            'department' => 'Business',
            'status' => 'Inactive',
        ]));
    }

    private function apiPayload(array $overrides = []): array
    {
        return array_merge([
            'studentId' => 'STU-100',
            'fullName' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '+1 555 123 4567',
            'department' => 'Mathematics',
            'program' => 'BSc Mathematics',
            'enrollmentDate' => '2025-09-01',
            'status' => 'Active',
        ], $overrides);
    }

    private function record(array $overrides = []): array
    {
        $data = $this->apiPayload($overrides);

        return [
            'student_id' => $data['studentId'],
            'full_name' => $data['fullName'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'department' => $data['department'],
            'program' => $data['program'],
            'enrollment_date' => $data['enrollmentDate'],
            'status' => $data['status'],
        ];
    }
}
