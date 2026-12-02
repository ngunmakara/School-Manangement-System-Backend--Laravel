<?php

namespace Tests\Feature\Api;

use App\Models\Department;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_zero_based_paginated_departments(): void
    {
        $this->createDepartments();

        $this->getJson('/api/departments?page=0&size=2&sortBy=name&sortDir=asc')
            ->assertOk()
            ->assertJsonPath('content.0.name', 'Business')
            ->assertJsonPath('content.0.code', 'BUS')
            ->assertJsonPath('content.0.headOfDepartment', 'Diana Head')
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
        $this->createDepartments();

        $this->getJson('/api/departments?page=1&size=2')
            ->assertOk()
            ->assertJsonPath('number', 1)
            ->assertJsonPath('numberOfElements', 2)
            ->assertJsonPath('last', true)
            ->assertJsonCount(2, 'content');
    }

    public function test_index_filters_by_search(): void
    {
        $this->createDepartments();

        $this->getJson('/api/departments?search=engineering')
            ->assertOk()
            ->assertJsonPath('totalElements', 1)
            ->assertJsonPath('content.0.name', 'Engineering');

        $this->getJson('/api/departments?search=ENG')
            ->assertOk()
            ->assertJsonPath('totalElements', 1)
            ->assertJsonPath('content.0.name', 'Engineering');
    }

    public function test_store_creates_a_department(): void
    {
        $this->postJson('/api/departments', $this->apiPayload())
            ->assertCreated()
            ->assertJsonPath('name', 'Physics')
            ->assertJsonPath('code', 'PHY')
            ->assertJsonPath('headOfDepartment', 'Jane Head')
            ->assertJsonPath('description', 'Physics department');

        $this->assertDatabaseHas('departments', [
            'name' => 'Physics',
            'code' => 'PHY',
        ]);
    }

    public function test_store_rejects_duplicate_name_and_code(): void
    {
        $this->createDepartments();

        $payload = $this->apiPayload([
            'name' => 'business',
            'code' => 'bus',
        ]);

        $this->postJson('/api/departments', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'code']);
    }

    public function test_update_changes_a_department_without_conflicting_with_itself(): void
    {
        $department = Department::create($this->record([
            'name' => 'Chemistry',
            'code' => 'CHE',
        ]));

        $this->putJson("/api/departments/{$department->id}", $this->apiPayload([
            'name' => 'chemistry',
            'code' => 'che',
            'headOfDepartment' => 'Updated Head',
            'description' => null,
        ]))
            ->assertOk()
            ->assertJsonPath('name', 'chemistry')
            ->assertJsonPath('code', 'CHE')
            ->assertJsonPath('headOfDepartment', 'Updated Head')
            ->assertJsonPath('description', '');

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'name' => 'chemistry',
            'code' => 'CHE',
            'head_of_department' => 'Updated Head',
        ]);
    }

    public function test_destroy_removes_a_department(): void
    {
        $department = Department::create($this->record());

        $this->deleteJson("/api/departments/{$department->id}")
            ->assertOk()
            ->assertJsonPath('message', 'Department deleted successfully.');

        $this->assertDatabaseMissing('departments', ['id' => $department->id]);

        $this->getJson("/api/departments/{$department->id}")->assertNotFound();
    }

    private function createDepartments(): void
    {
        Department::create($this->record([
            'name' => 'Computer Science',
            'code' => 'CS',
            'headOfDepartment' => 'Alice Head',
            'description' => 'Computing programmes',
        ]));
        Department::create($this->record([
            'name' => 'Engineering',
            'code' => 'ENG',
            'headOfDepartment' => 'Bob Head',
            'description' => 'Engineering programmes',
        ]));
        Department::create($this->record([
            'name' => 'Business',
            'code' => 'BUS',
            'headOfDepartment' => 'Diana Head',
            'description' => 'Business programmes',
        ]));
        Department::create($this->record([
            'name' => 'Mathematics',
            'code' => 'MAT',
            'headOfDepartment' => null,
            'description' => null,
        ]));
    }

    private function apiPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Physics',
            'code' => 'PHY',
            'headOfDepartment' => 'Jane Head',
            'description' => 'Physics department',
        ], $overrides);
    }

    private function record(array $overrides = []): array
    {
        $data = $this->apiPayload($overrides);

        return [
            'name' => $data['name'],
            'code' => $data['code'],
            'head_of_department' => $data['headOfDepartment'],
            'description' => $data['description'],
        ];
    }
}
