<?php

use App\Models\Certificate;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);

    $this->admin = User::factory()->create()->assignRole('admin');
    $this->author = User::factory()->create()->assignRole('author');
    $this->user = User::factory()->create()->assignRole('user');
});

test('guests are redirected to login for certificate routes', function () {
    $certificate = Certificate::factory()->create();

    $this->get(route('admin.certificates.index'))->assertRedirect(route('login'));
    $this->get(route('admin.certificates.create'))->assertRedirect(route('login'));
    $this->post(route('admin.certificates.store'), [
        'title' => 'Test',
        'type' => 'certification',
        'issuer' => 'CodePolitan',
    ])->assertRedirect(route('login'));
    $this->get(route('admin.certificates.edit', $certificate))->assertRedirect(route('login'));
    $this->put(route('admin.certificates.update', $certificate), [
        'title' => 'Test',
        'type' => 'certification',
        'issuer' => 'CodePolitan',
    ])->assertRedirect(route('login'));
    $this->delete(route('admin.certificates.destroy', $certificate))->assertRedirect(route('login'));
    $this->patch(route('admin.certificates.publish', $certificate))->assertRedirect(route('login'));
    $this->patch(route('admin.certificates.unpublish', $certificate))->assertRedirect(route('login'));
});

test('unauthorized users cannot perform certificate management actions', function () {
    $certificate = Certificate::factory()->create();

    $this->actingAs($this->user)->get(route('admin.certificates.index'))->assertForbidden();
    $this->actingAs($this->user)->get(route('admin.certificates.create'))->assertForbidden();
    $this->actingAs($this->user)->post(route('admin.certificates.store'), [
        'title' => 'Hacked Certificate',
        'type' => 'certification',
        'issuer' => 'CodePolitan',
    ])->assertForbidden();
    $this->actingAs($this->user)->get(route('admin.certificates.edit', $certificate))->assertForbidden();
    $this->actingAs($this->user)->put(route('admin.certificates.update', $certificate), [
        'title' => 'Updated Certificate',
        'type' => 'certification',
        'issuer' => 'CodePolitan',
    ])->assertForbidden();
    $this->actingAs($this->user)->delete(route('admin.certificates.destroy', $certificate))->assertForbidden();
    $this->actingAs($this->user)->patch(route('admin.certificates.publish', $certificate))->assertForbidden();
    $this->actingAs($this->user)->patch(route('admin.certificates.unpublish', $certificate))->assertForbidden();
});

test('authorized users can view certificate index with search and type filters', function (string $role) {
    $user = $role === 'admin' ? $this->admin : $this->author;

    Certificate::factory()->create([
        'title' => 'CodePolitan Laravel Fundamentals',
        'slug' => 'codepolitan-laravel-fundamentals',
        'type' => 'course',
        'issuer' => 'CodePolitan',
        'featured' => true,
    ]);

    $response = $this->actingAs($user)->get(route('admin.certificates.index'));

    $response->assertOk()
        ->assertViewIs('admin.certificates.index')
        ->assertSee('CodePolitan Laravel Fundamentals')
        ->assertSee('codepolitan-laravel-fundamentals')
        ->assertSee('CodePolitan')
        ->assertSee('Course')
        ->assertSee('Featured');
})->with(['admin', 'author']);

test('admin certificate index filters by keyword and type', function () {
    Certificate::factory()->create([
        'title' => 'Laravel Certification',
        'issuer' => 'CodePolitan',
        'type' => 'certification',
    ]);
    Certificate::factory()->create([
        'title' => 'Networking Training',
        'issuer' => 'MikroTik',
        'type' => 'training',
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.certificates.index', ['q' => 'CodePolitan']))
        ->assertOk()
        ->assertSee('Laravel Certification')
        ->assertDontSee('Networking Training');

    $this->actingAs($this->admin)
        ->get(route('admin.certificates.index', ['type' => 'training']))
        ->assertOk()
        ->assertSee('Networking Training')
        ->assertDontSee('Laravel Certification');
});

test('authorized users can view certificate create and edit pages', function (string $role) {
    $user = $role === 'admin' ? $this->admin : $this->author;

    $this->actingAs($user)
        ->get(route('admin.certificates.create'))
        ->assertOk()
        ->assertViewIs('admin.certificates.create')
        ->assertSee('Create Certificate');

    $certificate = Certificate::factory()->create([
        'title' => 'Existing Certificate',
        'slug' => 'existing-certificate',
    ]);

    $this->actingAs($user)
        ->get(route('admin.certificates.edit', $certificate))
        ->assertOk()
        ->assertViewIs('admin.certificates.edit')
        ->assertSee('Edit Certificate')
        ->assertSee('Existing Certificate');
})->with(['admin', 'author']);

test('authorized users can store a new certificate', function (string $role) {
    $user = $role === 'admin' ? $this->admin : $this->author;

    $response = $this->actingAs($user)->post(route('admin.certificates.store'), [
        'title' => 'Belajar Laravel dari Nol',
        'slug' => '',
        'type' => 'course',
        'issuer' => 'CodePolitan',
        'issued_at' => '2026-05-01',
        'expired_at' => '2031-05-01',
        'credential_id' => 'CP-LARAVEL-001',
        'credential_url' => 'https://codepolitan.com/certificate/cp-laravel-001',
        'image' => '/images/certificates/codepolitan-laravel.png',
        'document_url' => 'https://codepolitan.com/certificate/cp-laravel-001.pdf',
        'description' => 'Comprehensive Laravel course covering routing, Eloquent, and testing.',
        'featured' => '1',
        'sort_order' => '2',
        'published_at' => '2026-05-02',
    ]);

    $response->assertRedirect(route('admin.certificates.index'))
        ->assertSessionHas('success', 'Certificate created successfully.');

    $this->assertDatabaseHas('certificates', [
        'title' => 'Belajar Laravel dari Nol',
        'slug' => 'belajar-laravel-dari-nol',
        'type' => 'course',
        'issuer' => 'CodePolitan',
        'credential_id' => 'CP-LARAVEL-001',
        'featured' => 1,
        'sort_order' => 2,
    ]);
})->with(['admin', 'author']);

test('authorized users can update an existing certificate', function (string $role) {
    $user = $role === 'admin' ? $this->admin : $this->author;

    $certificate = Certificate::factory()->create([
        'title' => 'Original Certificate',
        'slug' => 'original-certificate',
        'type' => 'certification',
        'featured' => false,
    ]);

    $response = $this->actingAs($user)->put(route('admin.certificates.update', $certificate), [
        'title' => 'Updated Certificate',
        'slug' => 'updated-certificate',
        'type' => 'training',
        'issuer' => 'CodePolitan',
        'featured' => '1',
    ]);

    $response->assertRedirect(route('admin.certificates.index'))
        ->assertSessionHas('success', 'Certificate updated successfully.');

    $this->assertDatabaseHas('certificates', [
        'id' => $certificate->id,
        'title' => 'Updated Certificate',
        'slug' => 'updated-certificate',
        'type' => 'training',
        'issuer' => 'CodePolitan',
        'featured' => 1,
    ]);
})->with(['admin', 'author']);

test('authorized users can update a certificate while keeping the same slug', function () {
    $certificate = Certificate::factory()->create(['slug' => 'same-slug']);

    $response = $this->actingAs($this->admin)->put(route('admin.certificates.update', $certificate), [
        'title' => 'Updated Title',
        'slug' => 'same-slug',
        'type' => 'certification',
        'issuer' => 'CodePolitan',
    ]);

    $response->assertRedirect(route('admin.certificates.index'))
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('certificates', [
        'id' => $certificate->id,
        'title' => 'Updated Title',
        'slug' => 'same-slug',
    ]);
});

test('authorized users can soft-delete a certificate', function (string $role) {
    $user = $role === 'admin' ? $this->admin : $this->author;

    $certificate = Certificate::factory()->create();

    $response = $this->actingAs($user)->delete(route('admin.certificates.destroy', $certificate));

    $response->assertRedirect(route('admin.certificates.index'))
        ->assertSessionHas('success', 'Certificate deleted successfully.');

    $this->assertSoftDeleted('certificates', ['id' => $certificate->id]);
})->with(['admin', 'author']);

test('certificate requires title, issuer, and a valid type', function () {
    $response = $this->actingAs($this->admin)->post(route('admin.certificates.store'), [
        'title' => '',
        'issuer' => '',
        'type' => 'invalid_type',
    ]);

    $response->assertSessionHasErrors(['title', 'issuer', 'type']);
});

test('certificate slug must be unique on creation and update', function () {
    Certificate::factory()->create(['slug' => 'existing-slug']);
    $certificate = Certificate::factory()->create(['slug' => 'my-slug']);

    $this->actingAs($this->admin)->post(route('admin.certificates.store'), [
        'title' => 'Duplicate Slug',
        'slug' => 'existing-slug',
        'type' => 'certification',
        'issuer' => 'CodePolitan',
    ])->assertSessionHasErrors(['slug']);

    $this->actingAs($this->admin)->put(route('admin.certificates.update', $certificate), [
        'title' => 'Duplicate Slug',
        'slug' => 'existing-slug',
        'type' => 'certification',
        'issuer' => 'CodePolitan',
    ])->assertSessionHasErrors(['slug']);
});

test('certificate validates credential url and expiration date order', function () {
    $response = $this->actingAs($this->admin)->post(route('admin.certificates.store'), [
        'title' => 'Invalid Certificate',
        'type' => 'certification',
        'issuer' => 'CodePolitan',
        'issued_at' => '2026-05-01',
        'expired_at' => '2026-04-01',
        'credential_url' => 'not-a-valid-url',
    ]);

    $response->assertSessionHasErrors(['credential_url', 'expired_at']);
});

test('certificate slug is generated automatically and stays unique', function () {
    Certificate::factory()->create(['slug' => 'awesome-certificate']);

    $this->actingAs($this->admin)->post(route('admin.certificates.store'), [
        'title' => 'Awesome Certificate',
        'slug' => '',
        'type' => 'certification',
        'issuer' => 'CodePolitan',
    ])->assertRedirect(route('admin.certificates.index'));

    $this->assertDatabaseHas('certificates', [
        'slug' => 'awesome-certificate-1',
    ]);
});

test('authorized user can upload certificate thumbnail and replace previous local file', function () {
    Storage::fake('public');

    $response = $this->actingAs($this->admin)->post(route('admin.certificates.store'), [
        'title' => 'Certificate with Uploaded Image',
        'type' => 'certification',
        'issuer' => 'CodePolitan',
        'image_file' => UploadedFile::fake()->image('certificate.jpg', 1200, 900),
    ]);

    $response->assertRedirect(route('admin.certificates.index'))
        ->assertSessionHas('success', 'Certificate created successfully.');

    $certificate = Certificate::where('title', 'Certificate with Uploaded Image')->first();
    expect($certificate)->not->toBeNull()
        ->and($certificate->image)->toStartWith('/storage/certificates/');

    $oldStoragePath = str_replace('/storage/', '', $certificate->image);
    Storage::disk('public')->assertExists($oldStoragePath);

    $update = $this->actingAs($this->admin)->put(route('admin.certificates.update', $certificate), [
        'title' => $certificate->title,
        'slug' => $certificate->slug,
        'type' => $certificate->type,
        'issuer' => $certificate->issuer,
        'image_file' => UploadedFile::fake()->image('new-certificate.png', 1200, 900),
    ]);

    $update->assertRedirect(route('admin.certificates.index'));

    Storage::disk('public')->assertMissing($oldStoragePath);

    $certificate->refresh();
    expect($certificate->image)->toStartWith('/storage/certificates/')
        ->and($certificate->image)->not->toBe('/storage/'.$oldStoragePath);
});

test('certificate thumbnail validation rejects non-images and oversized files', function () {
    $this->actingAs($this->admin)->post(route('admin.certificates.store'), [
        'title' => 'PDF Thumbnail',
        'type' => 'certification',
        'issuer' => 'CodePolitan',
        'image_file' => UploadedFile::fake()->create('document.pdf', 500),
    ])->assertSessionHasErrors(['image_file']);

    $this->actingAs($this->admin)->post(route('admin.certificates.store'), [
        'title' => 'Oversized Thumbnail',
        'type' => 'certification',
        'issuer' => 'CodePolitan',
        'image_file' => UploadedFile::fake()->image('huge.jpg')->size(5000),
    ])->assertSessionHasErrors(['image_file']);
});

test('authorized user can upload original certificate document', function () {
    Storage::fake('public');

    $response = $this->actingAs($this->admin)->post(route('admin.certificates.store'), [
        'title' => 'Certificate with Document',
        'type' => 'certification',
        'issuer' => 'CodePolitan',
        'document_file' => UploadedFile::fake()->create('certificate.pdf', 1200, 'application/pdf'),
    ]);

    $response->assertRedirect(route('admin.certificates.index'))
        ->assertSessionHas('success', 'Certificate created successfully.');

    $certificate = Certificate::where('title', 'Certificate with Document')->first();
    expect($certificate)->not->toBeNull()
        ->and($certificate->document_url)->toStartWith('/storage/certificates/documents/');

    $storagePath = str_replace('/storage/', '', $certificate->document_url);
    Storage::disk('public')->assertExists($storagePath);
});

test('authorized user can publish and unpublish a certificate', function () {
    $certificate = Certificate::factory()->draft()->create();

    $this->actingAs($this->admin)
        ->patch(route('admin.certificates.publish', $certificate))
        ->assertRedirect(route('admin.certificates.index'))
        ->assertSessionHas('success', 'Certificate published successfully.');

    expect($certificate->fresh()->published_at)->not->toBeNull();

    $this->actingAs($this->author)
        ->patch(route('admin.certificates.unpublish', $certificate))
        ->assertRedirect(route('admin.certificates.index'))
        ->assertSessionHas('success', 'Certificate unpublished successfully.');

    expect($certificate->fresh()->published_at)->toBeNull();
});

test('admin certificate index displays publish or unpublish action buttons depending on status', function () {
    $draft = Certificate::factory()->draft()->create([
        'title' => 'Draft Certificate',
        'slug' => 'draft-certificate',
    ]);

    $published = Certificate::factory()->create([
        'title' => 'Published Certificate',
        'slug' => 'published-certificate',
        'published_at' => now()->subDay(),
    ]);

    $response = $this->actingAs($this->admin)->get(route('admin.certificates.index'));

    $response->assertOk()
        ->assertSee('Publish')
        ->assertSee('Unpublish')
        ->assertSee(route('admin.certificates.publish', $draft), false)
        ->assertSee(route('admin.certificates.unpublish', $published), false);
});
