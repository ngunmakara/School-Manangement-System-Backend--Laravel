<?php

namespace Tests\Feature\Api;

use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeachersApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_zero_based_paginated_teachers(): void
    {
        $this->createTeachers();

        $this->getJson('/api/teachers?page=0&size=2&sortBy=fullName&sortDir=asc')
            ->assertOk()
            ->assertJsonPath('content.0.teacherId', 'TCH-001')
            ->assertJsonPath('content.0.fullName', 'Alice Teacher')
            ->assertJsonPath('content.0.specialization', 'Database Systems')
            ->assertJsonPath('content.0.hireDate', '2020-01-15')
            ->assertJsonPath('totalElements', 4)
            ->assertJsonPath('totalPages', 2)
            ->assertJsonPath('size', 2)
            ->assertJsonPath('number', 0)
            ->assertJsonPath('numberOfElements', 2)
            ->assertJsonPath('first', true)
            ->assertJsonPath('last', false)
            ->assertJsonCount(2, 'content');
    }

    public function test_index_supports_second_page(): void
    {
        $this->createTeachers();

        $this->getJson('/api/teachers?page=1&size=2')
            ->assertOk()
            ->assertJsonPath('number', 1)
            ->assertJsonPath('numberOfElements', 2)
            ->assertJsonPath('last', true)
            ->assertJsonCount(2, 'content');
    }

    public function test_index_filters_by_search_status_and_department(): void
    {
        $this->createTeachers();

        $this->getJson('/api/teachers?'.http_build_query([
            'search' => 'alice',
            'status' => 'Active',
            'department' => 'Computer Science',
        ]))
            ->assertOk()
            ->assertJsonPath('totalElements', 1)
            ->assertJsonPath('content.0.teacherId', 'TCH-001');

        $this->getJson('/api/teachers?status=Inactive')
            ->assertOk()
            ->assertJsonPath('totalElements', 1)
            ->assertJsonPath('content.0.teacherId', 'TCH-004');

        $this->getJson('/api/teachers?search=Specialist')
            ->assertOk()
            ->assertJsonPath('totalElements', 1)
            ->assertJsonPath('content.0.teacherId', 'TCH-003');
    }

    public function test_store_creates_a_teacher(): void
    {
        $this->postJson('/api/teachers', $this->apiPayload())
            ->assertCreated()
            ->assertJsonPath('teacherId', 'TCH-100')
            ->assertJsonPath('fullName', 'Jane Instructor')
            ->assertJsonPath('email', 'jane.teacher@example.com')
            ->assertJsonPath('status', 'Active');

        $this->assertDatabaseHas('teachers', [
            'teacher_id' => 'TCH-100',
            'email' => 'jane.teacher@example.com',
        ]);
    }

    public function test_store_rejects_duplicate_teacher_id_and_email(): void
    {
        $this->createTeachers();

        $payload = $this->apiPayload([
            'teacherId' => 'tch-001',
            'email' => 'ALICE.TEACHER@EXAMPLE.COM',
        ]);

        $this->postJson('/api/teachers', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['teacherId', 'email']);
    }

    public function test_update_changes_a_teacher_without_conflicting_with_itself(): void
    {
        $teacher = Teacher::create($this->record([
            'teacherId' => 'TCH-200',
            'email' => 'same.teacher@example.com',
        ]));

        $this->putJson("/api/teachers/{$teacher->id}", $this->apiPayload([
            'teacherId' => 'tch-200',
            'email' => 'same.teacher@example.com',
            'fullName' => 'Updated Teacher',
            'status' => 'Inactive',
        ]))
            ->assertOk()
            ->assertJsonPath('teacherId', 'TCH-200')
            ->assertJsonPath('fullName', 'Updated Teacher')
            ->assertJsonPath('status', 'Inactive');

        $this->assertDatabaseHas('teachers', [
            'id' => $teacher->id,
            'full_name' => 'Updated Teacher',
            'status' => 'Inactive',
        ]);
    }

    public function test_destroy_removes_a_teacher(): void
    {
        $teacher = Teacher::create($this->record());

        $this->deleteJson("/api/teachers/{$teacher->id}")
            ->assertOk()
            ->assertJsonPath('message', 'Teacher deleted successfully.');

        $this->assertDatabaseMissing('teachers', ['id' => $teacher->id]);

        $this->getJson("/api/teachers/{$teacher->id}")->assertNotFound();
    }

    private function createTeachers(): void
    {
        Teacher::create($this->record([
            'teacherId' => 'TCH-001',
            'fullName' => 'Alice Teacher',
            'email' => 'alice.teacher@example.com',
            'hireDate' => '2020-01-15',
            'department' => 'Computer Science',
            'specialization' => 'Database Systems',
        ]));
        Teacher::create($this->record([
            'teacherId' => 'TCH-002',
            'fullName' => 'Bob Teacher',
            'email' => 'bob.teacher@example.com',
            'department' => 'Computer Science',
            'specialization' => 'Networks',
        ]));
        Teacher::create($this->record([
            'teacherId' => 'TCH-003',
            'fullName' => 'Charlie Teacher',
            'email' => 'charlie.teacher@example.com',
            'department' => 'Engineering',
            'specialization' => 'Systems Specialist',
        ]));
        Teacher::create($this->record([
            'teacherId' => 'TCH-004',
            'fullName' => 'Diana Teacher',
            'email' => 'diana.teacher@example.com',
            'department' => 'Business',
            'specialization' => 'Finance',
            'status' => 'Inactive',
        ]));
    }

    private function apiPayload(array $overrides = []): array
    {
        return array_merge([
            'teacherId' => 'TCH-100',
            'fullName' => 'Jane Instructor',
            'email' => 'jane.teacher@example.com',
            'phone' => '+1 555 987 6543',
            'department' => 'Mathematics',
            'specialization' => 'Algebra',
            'hireDate' => '2021-03-10',
            'status' => 'Active',
        ], $overrides);
    }

    private function record(array $overrides = []): array
    {
        $data = $this->apiPayload($overrides);

        return [
            'teacher_id' => $data['teacherId'],
            'full_name' => $data['fullName'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'department' => $data['department'],
            'specialization' => $data['specialization'],
            'hire_date' => $data['hireDate'],
            'status' => $data['status'],
        ];
    }
}
