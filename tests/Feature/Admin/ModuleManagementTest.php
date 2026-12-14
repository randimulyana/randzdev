<?php

use App\Models\LearningPath;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);

    $this->admin = User::factory()->create()->assignRole('admin');
    $this->author = User::factory()->create()->assignRole('author');
    $this->otherAuthor = User::factory()->create()->assignRole('author');
    $this->user = User::factory()->create()->assignRole('user');
});

test('guests are redirected to login for nested module routes', function () {
    $learningPath = LearningPath::factory()->create();
    $module = Module::factory()->create(['learning_path_id' => $learningPath->id]);

    $this->get(route('admin.learning-paths.modules.index', $learningPath))->assertRedirect(route('login'));
    $this->get(route('admin.learning-paths.modules.create', $learningPath))->assertRedirect(route('login'));
    $this->post(route('admin.learning-paths.modules.store', $learningPath), ['title' => 'Test'])->assertRedirect(route('login'));
    $this->get(route('admin.learning-paths.modules.edit', [$learningPath, $module]))->assertRedirect(route('login'));
    $this->put(route('admin.learning-paths.modules.update', [$learningPath, $module]), ['title' => 'Test'])->assertRedirect(route('login'));
    $this->delete(route('admin.learning-paths.modules.destroy', [$learningPath, $module]))->assertRedirect(route('login'));
});

test('regular users cannot access module routes in admin CMS', function () {
    $learningPath = LearningPath::factory()->create();
    $module = Module::factory()->create(['learning_path_id' => $learningPath->id]);

    $this->actingAs($this->user)->get(route('admin.learning-paths.modules.index', $learningPath))->assertForbidden();
    $this->actingAs($this->user)->post(route('admin.learning-paths.modules.store', $learningPath), [
        'title' => 'Forbidden Module',
        'type' => 'tutorial_set',
        'order' => 1,
        'status' => 'draft',
    ])->assertForbidden();
    $this->actingAs($this->user)->put(route('admin.learning-paths.modules.update', [$learningPath, $module]), [
        'title' => 'Forbidden Update',
        'type' => 'tutorial_set',
        'order' => 1,
        'status' => 'draft',
    ])->assertForbidden();
    $this->actingAs($this->user)->delete(route('admin.learning-paths.modules.destroy', [$learningPath, $module]))->assertForbidden();
});

test('admin can create a module in any learning path', function () {
    $learningPath = LearningPath::factory()->create(['created_by' => $this->author->id]);

    $response = $this->actingAs($this->admin)->post(route('admin.learning-paths.modules.store', $learningPath), [
        'title' => 'Laravel Request Lifecycle',
        'slug' => 'laravel-request-lifecycle',
        'description' => 'Trace a request from route to response.',
        'type' => 'tutorial_set',
        'order' => 1,
        'status' => 'published',
        'published_at' => now()->format('Y-m-d H:i:s'),
    ]);

    $response->assertRedirect(route('admin.learning-paths.modules.index', $learningPath))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('modules', [
        'learning_path_id' => $learningPath->id,
        'title' => 'Laravel Request Lifecycle',
        'slug' => 'laravel-request-lifecycle',
        'type' => 'tutorial_set',
        'status' => 'published',
        'created_by' => $this->admin->id,
    ]);
});

test('author can create a module in own learning path but not in another author learning path', function () {
    $ownPath = LearningPath::factory()->create(['created_by' => $this->author->id]);
    $otherPath = LearningPath::factory()->create(['created_by' => $this->otherAuthor->id]);

    $this->actingAs($this->author)->post(route('admin.learning-paths.modules.store', $ownPath), [
        'title' => 'Own Module',
        'type' => 'ebook',
        'order' => 1,
        'status' => 'draft',
    ])->assertRedirect(route('admin.learning-paths.modules.index', $ownPath));

    $this->actingAs($this->author)->post(route('admin.learning-paths.modules.store', $otherPath), [
        'title' => 'Other Module',
        'type' => 'ebook',
        'order' => 1,
        'status' => 'draft',
    ])->assertForbidden();

    $this->assertDatabaseHas('modules', ['title' => 'Own Module']);
    $this->assertDatabaseMissing('modules', ['title' => 'Other Module']);
});

test('scoped binding ensures mismatch between parent learning path and module returns 404', function () {
    $pathOne = LearningPath::factory()->create();
    $pathTwo = LearningPath::factory()->create();
    $moduleOfPathTwo = Module::factory()->create(['learning_path_id' => $pathTwo->id]);

    $this->actingAs($this->admin)
        ->get(route('admin.learning-paths.modules.edit', [$pathOne, $moduleOfPathTwo]))
        ->assertNotFound();

    $this->actingAs($this->admin)
        ->put(route('admin.learning-paths.modules.update', [$pathOne, $moduleOfPathTwo]), [
            'title' => 'Hijacked',
            'type' => 'tutorial_set',
            'order' => 1,
            'status' => 'draft',
        ])
        ->assertNotFound();
});

test('module slug is unique within a learning path but reusable across paths', function () {
    $path = LearningPath::factory()->create();
    Module::factory()->create(['learning_path_id' => $path->id, 'slug' => 'fundamentals']);

    $this->actingAs($this->admin)->post(route('admin.learning-paths.modules.store', $path), [
        'title' => 'Duplicate',
        'slug' => 'fundamentals',
        'type' => 'tutorial_set',
        'order' => 2,
        'status' => 'draft',
    ])->assertSessionHasErrors('slug');

    $otherPath = LearningPath::factory()->create();

    $this->actingAs($this->admin)->post(route('admin.learning-paths.modules.store', $otherPath), [
        'title' => 'Reused',
        'slug' => 'fundamentals',
        'type' => 'tutorial_set',
        'order' => 1,
        'status' => 'draft',
    ])->assertSessionHasNoErrors();

    expect(Module::where('slug', 'fundamentals')->count())->toBe(2);
});

test('module validation enforces title, supported type, and status', function () {
    $path = LearningPath::factory()->create();

    $this->actingAs($this->admin)->post(route('admin.learning-paths.modules.store', $path), [
        'title' => '',
        'type' => 'unknown-type',
        'order' => 0,
        'status' => 'invalid',
    ])->assertSessionHasErrors(['title', 'type', 'order', 'status']);
});

test('module order defaults to the next sequential number when omitted', function () {
    $path = LearningPath::factory()->create();
    Module::factory()->create(['learning_path_id' => $path->id, 'order' => 3]);

    $this->actingAs($this->admin)->post(route('admin.learning-paths.modules.store', $path), [
        'title' => 'Appended Module',
        'type' => 'workshop',
        'status' => 'draft',
    ])->assertRedirect();

    expect(Module::where('title', 'Appended Module')->first()->order)->toBe(4);
});

test('admin can update a module and keep its slug when omitted', function () {
    $path = LearningPath::factory()->create();
    $module = Module::factory()->create([
        'learning_path_id' => $path->id,
        'title' => 'Old Title',
        'slug' => 'old-title',
        'type' => 'tutorial_set',
    ]);

    $this->actingAs($this->admin)->put(route('admin.learning-paths.modules.update', [$path, $module]), [
        'title' => 'New Title',
        'type' => 'ebook',
        'order' => 2,
        'status' => 'published',
    ])->assertRedirect(route('admin.learning-paths.modules.index', $path));

    $module->refresh();

    expect($module->title)->toBe('New Title')
        ->and($module->slug)->toBe('old-title')
        ->and($module->type)->toBe('ebook')
        ->and($module->status)->toBe('published')
        ->and($module->published_at)->not->toBeNull();
});

test('deleting a module keeps its lessons but clears their module assignment', function () {
    $path = LearningPath::factory()->create();
    $module = Module::factory()->create(['learning_path_id' => $path->id]);
    $lesson = Lesson::factory()->create([
        'learning_path_id' => $path->id,
        'module_id' => $module->id,
    ]);

    $this->actingAs($this->admin)
        ->delete(route('admin.learning-paths.modules.destroy', [$path, $module]))
        ->assertRedirect(route('admin.learning-paths.modules.index', $path));

    $this->assertSoftDeleted('modules', ['id' => $module->id]);

    expect($lesson->fresh()->module_id)->toBeNull()
        ->and($lesson->fresh()->learning_path_id)->toBe($path->id);
});

test('module publish and unpublish toggle status and published_at', function () {
    $path = LearningPath::factory()->create();
    $module = Module::factory()->draft()->create(['learning_path_id' => $path->id]);

    $this->actingAs($this->admin)
        ->patch(route('admin.learning-paths.modules.publish', [$path, $module]))
        ->assertSessionHas('success');

    $module->refresh();
    expect($module->status)->toBe('published')
        ->and($module->published_at)->not->toBeNull();

    $this->actingAs($this->admin)
        ->patch(route('admin.learning-paths.modules.unpublish', [$path, $module]))
        ->assertSessionHas('success');

    $module->refresh();
    expect($module->status)->toBe('draft')
        ->and($module->published_at)->toBeNull();
});

test('module move up and down swap adjacent order values', function () {
    $path = LearningPath::factory()->create();
    $first = Module::factory()->create(['learning_path_id' => $path->id, 'order' => 1]);
    $second = Module::factory()->create(['learning_path_id' => $path->id, 'order' => 2]);

    $this->actingAs($this->admin)
        ->patch(route('admin.learning-paths.modules.move-down', [$path, $first]))
        ->assertSessionHas('success');

    expect($first->fresh()->order)->toBe(2)
        ->and($second->fresh()->order)->toBe(1);

    $this->actingAs($this->admin)
        ->patch(route('admin.learning-paths.modules.move-up', [$path, $first]))
        ->assertSessionHas('success');

    expect($first->fresh()->order)->toBe(1)
        ->and($second->fresh()->order)->toBe(2);
});

test('admin can view module index with lesson counters', function () {
    $path = LearningPath::factory()->create();
    $module = Module::factory()->create(['learning_path_id' => $path->id, 'title' => 'Counted Module']);

    Lesson::factory()->create([
        'learning_path_id' => $path->id,
        'module_id' => $module->id,
        'status' => 'published',
        'published_at' => now()->subDay(),
    ]);

    Lesson::factory()->draft()->create([
        'learning_path_id' => $path->id,
        'module_id' => $module->id,
    ]);

    Lesson::factory()->create([
        'learning_path_id' => $path->id,
        'module_id' => null,
    ]);

    $response = $this->actingAs($this->admin)
        ->get(route('admin.learning-paths.modules.index', $path));

    $response->assertOk()
        ->assertSee('Counted Module')
        ->assertSee('Manage Modules')
        ->assertSee('1 / 2');
});

test('module create and edit forms render the content type and parent learning path', function () {
    $path = LearningPath::factory()->create(['title' => 'Form Parent Path']);
    $module = Module::factory()->create([
        'learning_path_id' => $path->id,
        'title' => 'Form Module Title',
        'type' => 'workshop',
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.learning-paths.modules.create', $path))
        ->assertOk()
        ->assertSee('Form Parent Path')
        ->assertSee('Add Module')
        ->assertSee('Content Type')
        ->assertSee('Workshop');

    $this->actingAs($this->admin)
        ->get(route('admin.learning-paths.modules.edit', [$path, $module]))
        ->assertOk()
        ->assertSee('Form Module Title')
        ->assertSee('Content Type')
        ->assertSee('Workshop');
});

test('learning path edit page links to module management and shows module column', function () {
    $path = LearningPath::factory()->create();
    $module = Module::factory()->create([
        'learning_path_id' => $path->id,
        'title' => 'Edit Page Module',
    ]);

    Lesson::factory()->create([
        'learning_path_id' => $path->id,
        'module_id' => $module->id,
        'title' => 'Grouped Edit Lesson',
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.learning-paths.edit', $path))
        ->assertOk()
        ->assertSee('Manage Modules')
        ->assertSee(route('admin.learning-paths.modules.index', $path), false)
        ->assertSee('Edit Page Module')
        ->assertSee('Grouped Edit Lesson');
});
