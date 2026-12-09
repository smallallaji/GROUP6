<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Department;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeamBoardTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_view_directory_and_announcements(): void
    {
        $department = Department::create(['name' => 'Engineering']);
        $employee = User::factory()->create(['role' => 'employee', 'department_id' => $department->id, 'is_active' => true]);

        $this->actingAs($employee)->get('/directory')->assertOk();
        $this->actingAs($employee)->get('/announcements')->assertOk();
        $this->actingAs($employee)->get('/documents')->assertOk();
    }

    public function test_employee_cannot_create_announcements(): void
    {
        $employee = User::factory()->create(['role' => 'employee', 'is_active' => true]);

        $this->actingAs($employee)->get('/announcements/create')->assertForbidden();
    }

    public function test_manager_can_create_announcements(): void
    {
        $manager = User::factory()->create(['role' => 'manager', 'is_active' => true]);

        $this->assertSame('manager', $manager->role);
        $this->assertTrue($manager->is_active);
        $this->assertTrue($manager->canManageContent());

        $response = $this->actingAs($manager)->post('/announcements', [
            'title' => 'Team update',
            'body' => 'Please review this announcement.',
            'department_id' => null,
            'published_at' => now()->toDateTimeString(),
            'expires_at' => null,
        ]);

        $response->assertRedirect('/announcements');
        $this->assertDatabaseHas('announcements', ['title' => 'Team update']);
    }

    public function test_manager_cannot_manage_another_users_announcement(): void
    {
        $owner = User::factory()->create(['role' => 'manager', 'is_active' => true]);
        $otherManager = User::factory()->create(['role' => 'manager', 'is_active' => true]);
        $announcement = Announcement::create([
            'author_id' => $owner->id,
            'title' => 'Private update',
            'body' => 'Only the owner or an administrator can edit this.',
        ]);

        $this->actingAs($otherManager)
            ->get(route('announcements.edit', $announcement))
            ->assertForbidden();
    }

    public function test_administrator_can_edit_any_announcement(): void
    {
        $owner = User::factory()->create(['role' => 'manager', 'is_active' => true]);
        $admin = User::factory()->create(['role' => 'administrator', 'is_active' => true]);
        $announcement = Announcement::create([
            'author_id' => $owner->id,
            'title' => 'Original title',
            'body' => 'Original body',
        ]);

        $this->actingAs($admin)
            ->patch(route('announcements.update', $announcement), [
                'title' => 'Updated title',
                'body' => 'Updated body',
                'department_id' => null,
                'published_at' => null,
                'expires_at' => null,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('announcements', ['id' => $announcement->id, 'title' => 'Updated title']);
    }

    public function test_manager_can_upload_and_delete_a_document(): void
    {
        Storage::fake('public');
        $manager = User::factory()->create(['role' => 'manager', 'is_active' => true]);

        $this->assertTrue($manager->canManageContent());

        $upload = $this->actingAs($manager)->post('/documents', [
            'title' => 'Policy guide',
            'description' => 'Company policy',
            'file' => UploadedFile::fake()->createWithContent('policy.pdf', '%PDF-1.4 test'),
        ]);

        $upload->assertRedirect('/documents');
        $document = Document::first();
        $this->assertNotNull($document);
        Storage::disk('public')->assertExists($document->stored_path);

        $this->actingAs($manager)->delete(route('documents.destroy', $document))->assertRedirect('/documents');
        Storage::disk('public')->assertMissing($document->stored_path);
    }

    public function test_employee_cannot_upload_documents(): void
    {
        Storage::fake('public');
        $employee = User::factory()->create(['role' => 'employee', 'is_active' => true]);

        $this->actingAs($employee)->get('/documents/create')->assertForbidden();
    }

    public function test_document_validation_rejects_invalid_files(): void
    {
        Storage::fake('public');
        $manager = User::factory()->create(['role' => 'manager', 'is_active' => true]);

        $this->actingAs($manager)->post('/documents', [
            'title' => 'Invalid',
            'file' => UploadedFile::fake()->create('malware.exe', 100, 'application/x-msdownload'),
        ])->assertSessionHasErrors('file');

        $this->assertDatabaseCount('documents', 0);
    }

    public function test_administrator_can_deactivate_a_directory_employee(): void
    {
        $admin = User::factory()->create(['role' => 'administrator', 'is_active' => true]);
        $employee = User::factory()->create(['role' => 'employee', 'is_active' => true]);

        $this->actingAs($admin)->delete(route('directory.destroy', $employee))->assertRedirect('/directory');

        $this->assertDatabaseHas('users', ['id' => $employee->id, 'is_active' => false]);
    }

    public function test_employee_cannot_deactivate_directory_employee(): void
    {
        $employee = User::factory()->create(['role' => 'employee', 'is_active' => true]);
        $other = User::factory()->create(['role' => 'employee', 'is_active' => true]);

        $this->actingAs($employee)->delete(route('directory.destroy', $other))->assertForbidden();
    }
}
