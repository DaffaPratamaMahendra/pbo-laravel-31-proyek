<?php

namespace Tests\Feature;
use App\Models\User;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_opened(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
    }

    public function test_user_can_login_with_correct_credentials(): void
    {
        $user = User::create([
            'name' => 'Admin Pengujian',
            'email' => 'admin@test.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $response = $this->post(route('login.process'), [
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_wrong_password(): void
    {
        User::create([
            'name' => 'Admin Pengujian',
            'email' => 'admin@test.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $response = $this->post(route('login.process'), [
            'email' => 'admin@test.com',
            'password' => 'salahpassword',
        ]);

        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::create([
            'name' => 'Admin Pengujian',
            'email' => 'admin@test.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($user)
            ->post(route('logout'));

        $response->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_guest_is_redirected_to_login_when_accessing_dashboard(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }


    private function createTestUser(string $role, string $email): User
    {
        return User::create([
            'name' => $role === 'admin' ? 'Admin Pengujian' : 'User Pengujian',
            'email' => $email,
            'password' => 'password123',
            'role' => $role,
        ]);
    }

    private function createTestProject(User $admin): \App\Models\Project
    {
        return \App\Models\Project::create([
            'created_by' => $admin->id,
            'name' => 'Proyek Pengujian',
            'description' => 'Proyek untuk pengujian keamanan.',
            'status' => 'planning',
            'start_date' => '2026-12-01',
            'deadline' => '2026-12-30',
        ]);
    }

    public function test_admin_can_open_project_creation_page(): void
    {
        $admin = $this->createTestUser('admin', 'admin-project@test.com');

        $response = $this->actingAs($admin)
            ->get(route('projects.create'));

        $response->assertStatus(200);
    }

    public function test_regular_user_cannot_open_project_creation_page(): void
    {
        $user = $this->createTestUser('user', 'user-project@test.com');

        $response = $this->actingAs($user)
            ->get(route('projects.create'));

        $response->assertForbidden();
    }

    public function test_regular_user_can_view_project_they_joined(): void
    {
        $admin = $this->createTestUser('admin', 'admin-member@test.com');
        $user = $this->createTestUser('user', 'user-member@test.com');

        $project = $this->createTestProject($admin);

        $project->members()->attach($user->id, [
            'joined_at' => '2026-12-01',
        ]);

        $response = $this->actingAs($user)
            ->get(route('projects.show', $project));

        $response->assertStatus(200);
    }

    public function test_regular_user_cannot_view_project_they_did_not_join(): void
    {
        $admin = $this->createTestUser('admin', 'admin-private@test.com');
        $user = $this->createTestUser('user', 'user-private@test.com');

        $project = $this->createTestProject($admin);

        $response = $this->actingAs($user)
            ->get(route('projects.show', $project));

        $response->assertForbidden();
    }

    public function test_regular_user_cannot_open_project_report(): void
    {
        $user = $this->createTestUser('user', 'user-report@test.com');

        $response = $this->actingAs($user)
            ->get(route('reports.projects'));

        $response->assertForbidden();
    }


    private function createTestTask(
        User $admin,
        User $assignee,
        \App\Models\Project $project,
        string $title
    ): Task {
        return Task::create([
            'project_id' => $project->id,
            'assigned_to' => $assignee->id,
            'created_by' => $admin->id,
            'title' => $title,
            'description' => 'Tugas untuk pengujian keamanan.',
            'task_type' => 'development',
            'priority' => 'medium',
            'status' => 'todo',
            'progress' => 0,
            'start_date' => '2026-12-01',
            'deadline' => '2026-12-30',
        ]);
    }

    public function test_admin_can_view_all_tasks(): void
    {
        $admin = $this->createTestUser('admin', 'admin-tasks@test.com');
        $user = $this->createTestUser('user', 'user-tasks@test.com');

        $project = $this->createTestProject($admin);

        $this->createTestTask($admin, $user, $project, 'Tugas Pertama');
        $this->createTestTask($admin, $admin, $project, 'Tugas Kedua');

        $response = $this->actingAs($admin)
            ->get(route('tasks.index'));

        $response->assertStatus(200);
        $response->assertSee('Tugas Pertama');
        $response->assertSee('Tugas Kedua');
    }

    public function test_user_can_only_see_tasks_assigned_to_them(): void
    {
        $admin = $this->createTestUser('admin', 'admin-filter@test.com');
        $user = $this->createTestUser('user', 'user-filter@test.com');

        $project = $this->createTestProject($admin);

        $this->createTestTask($admin, $user, $project, 'Tugas Milik Saya');
        $this->createTestTask($admin, $admin, $project, 'Tugas Milik Admin');

        $response = $this->actingAs($user)
            ->get(route('tasks.index'));

        $response->assertStatus(200);
        $response->assertSee('Tugas Milik Saya');
        $response->assertDontSee('Tugas Milik Admin');
    }

    public function test_user_cannot_view_task_assigned_to_another_user(): void
    {
        $admin = $this->createTestUser('admin', 'admin-show@test.com');
        $user = $this->createTestUser('user', 'user-show@test.com');

        $project = $this->createTestProject($admin);

        $task = $this->createTestTask(
            $admin,
            $admin,
            $project,
            'Tugas Rahasia Admin'
        );

        $response = $this->actingAs($user)
            ->get(route('tasks.show', $task));

        $response->assertForbidden();
    }

    public function test_user_cannot_open_task_creation_page(): void
    {
        $user = $this->createTestUser('user', 'user-create-task@test.com');

        $response = $this->actingAs($user)
            ->get(route('tasks.create'));

        $response->assertForbidden();
    }

    public function test_user_cannot_open_task_edit_page(): void
    {
        $admin = $this->createTestUser('admin', 'admin-edit-task@test.com');
        $user = $this->createTestUser('user', 'user-edit-task@test.com');

        $project = $this->createTestProject($admin);
        $task = $this->createTestTask($admin, $user, $project, 'Tugas Edit');

        $response = $this->actingAs($user)
            ->get(route('tasks.edit', $task));

        $response->assertForbidden();
    }

    public function test_user_cannot_create_update_or_delete_tasks(): void
    {
        $admin = $this->createTestUser('admin', 'admin-crud-task@test.com');
        $user = $this->createTestUser('user', 'user-crud-task@test.com');

        $project = $this->createTestProject($admin);
        $task = $this->createTestTask($admin, $user, $project, 'Tugas Dilindungi');

        $this->actingAs($user)
            ->post(route('tasks.store'), [])
            ->assertForbidden();

        $this->put(route('tasks.update', $task), [])
            ->assertForbidden();

        $this->delete(route('tasks.destroy', $task))
            ->assertForbidden();
    }

    public function test_user_can_update_progress_of_their_own_task(): void
    {
        $admin = $this->createTestUser('admin', 'admin-progress@test.com');
        $user = $this->createTestUser('user', 'user-progress@test.com');

        $project = $this->createTestProject($admin);

        $task = $this->createTestTask(
            $admin,
            $user,
            $project,
            'Tugas Progres Saya'
        );

        $response = $this->actingAs($user)
            ->put(route('tasks.updateProgress', $task), [
                'progress' => 50,
                'note' => 'Progres pekerjaan mencapai 50%.',
            ]);

        $response->assertRedirect(route('tasks.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'progress' => 50,
            'status' => 'in_progress',
        ]);

        $this->assertDatabaseHas('task_updates', [
            'task_id' => $task->id,
            'user_id' => $user->id,
            'old_progress' => 0,
            'new_progress' => 50,
        ]);
    }

    public function test_user_cannot_update_progress_of_another_users_task(): void
    {
        $admin = $this->createTestUser('admin', 'admin-other-progress@test.com');
        $user = $this->createTestUser('user', 'user-other-progress@test.com');

        $project = $this->createTestProject($admin);

        $task = $this->createTestTask(
            $admin,
            $admin,
            $project,
            'Tugas Milik Admin'
        );

        $response = $this->actingAs($user)
            ->put(route('tasks.updateProgress', $task), [
                'progress' => 80,
                'note' => 'Percobaan mengubah progres.',
            ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'progress' => 0,
        ]);

        $this->assertDatabaseMissing('task_updates', [
            'task_id' => $task->id,
            'user_id' => $user->id,
        ]);
    }

}