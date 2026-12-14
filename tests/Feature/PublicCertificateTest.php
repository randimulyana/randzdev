<?php

use App\Models\Certificate;

test('guest can access public certificates gallery', function () {
    $response = $this->get(route('certificates.index'));

    $response->assertOk()
        ->assertViewIs('certificates.index')
        ->assertSee('Certifications &amp; Achievements', false);
});

test('only published certificates are visible on the public gallery', function () {
    $published = Certificate::factory()->create([
        'title' => 'Visible Certificate',
        'slug' => 'visible-certificate',
        'published_at' => now()->subDay(),
    ]);

    Certificate::factory()->draft()->create([
        'title' => 'Draft Certificate',
        'slug' => 'draft-certificate',
    ]);

    Certificate::factory()->create([
        'title' => 'Future Certificate',
        'slug' => 'future-certificate',
        'published_at' => now()->addDays(5),
    ]);

    $softDeleted = Certificate::factory()->create([
        'title' => 'Deleted Certificate',
        'slug' => 'deleted-certificate',
    ]);
    $softDeleted->delete();

    $response = $this->get(route('certificates.index'));

    $response->assertOk()
        ->assertSee($published->title)
        ->assertSee(route('certificates.show', $published), false)
        ->assertDontSee('Draft Certificate')
        ->assertDontSee('Future Certificate')
        ->assertDontSee('Deleted Certificate');
});

test('gallery shows type filters when multiple certificate types exist', function () {
    Certificate::factory()->create([
        'title' => 'Laravel Certification',
        'slug' => 'laravel-certification',
        'type' => 'certification',
    ]);

    Certificate::factory()->create([
        'title' => 'Web Development Course',
        'slug' => 'web-development-course',
        'type' => 'course',
    ]);

    $response = $this->get(route('certificates.index'));

    $response->assertOk()
        ->assertSee('Filter certificates by type')
        ->assertSee('Search certificates, issuers, or credential IDs...')
        ->assertSee('Certification')
        ->assertSee('Course')
        ->assertSee('Load More');
});

test('empty certificate gallery renders an informative state', function () {
    $response = $this->get(route('certificates.index'));

    $response->assertOk()
        ->assertSee('No certificates published yet.');
});

test('guest can view a published certificate detail page', function () {
    $certificate = Certificate::factory()->create([
        'title' => 'MikroTik Certified Network Associate',
        'slug' => 'mikrotik-certified-network-associate',
        'type' => 'certification',
        'issuer' => 'MikroTik',
        'issued_at' => '2026-10-01',
        'expired_at' => '2029-10-01',
        'credential_id' => 'MTCNA-2026-001',
        'credential_url' => 'https://mikrotik.com/certificate/MTCNA-2026-001',
        'description' => 'Networking certification covering routing and network fundamentals.',
        'published_at' => now()->subDay(),
    ]);

    $response = $this->get(route('certificates.show', $certificate));

    $response->assertOk()
        ->assertViewIs('certificates.show')
        ->assertSee($certificate->title)
        ->assertSee($certificate->issuer)
        ->assertSee($certificate->credential_id)
        ->assertSee($certificate->credential_url, false)
        ->assertSee($certificate->description)
        ->assertSee('Verify Credential')
        ->assertSee('Certification / Achievement Details')
        ->assertSee('EducationalOccupationalCredential', false)
        ->assertSee('application/ld+json', false)
        ->assertSee(route('certificates.index'), false);
});

test('certificate detail displays document link when provided', function () {
    $certificate = Certificate::factory()->create([
        'document_url' => '/storage/certificates/documents/original.pdf',
    ]);

    $response = $this->get(route('certificates.show', $certificate));

    $response->assertOk()
        ->assertSee('View Original Certificate')
        ->assertSee('/storage/certificates/documents/original.pdf', false);
});

test('unpublished certificate detail returns not found', function () {
    $draft = Certificate::factory()->draft()->create(['slug' => 'draft-certificate']);
    $future = Certificate::factory()->create([
        'slug' => 'future-certificate',
        'published_at' => now()->addDays(3),
    ]);

    $this->get(route('certificates.show', $draft))->assertNotFound();
    $this->get(route('certificates.show', $future))->assertNotFound();
});

test('certificate detail shows related published certificates of the same type', function () {
    $certificate = Certificate::factory()->create([
        'title' => 'Primary Certificate',
        'slug' => 'primary-certificate',
        'type' => 'course',
    ]);

    $related = Certificate::factory()->create([
        'title' => 'Related Course Certificate',
        'slug' => 'related-course-certificate',
        'type' => 'course',
    ]);

    $otherType = Certificate::factory()->create([
        'title' => 'Different Type Certificate',
        'slug' => 'different-type-certificate',
        'type' => 'seminar',
    ]);

    $response = $this->get(route('certificates.show', $certificate));

    $response->assertOk()
        ->assertSee('Other Certifications')
        ->assertSee($related->title)
        ->assertDontSee($otherType->title);
});

test('certificate image falls back to the placeholder asset', function () {
    $certificate = Certificate::factory()->create([
        'slug' => 'placeholder-certificate',
        'image' => null,
    ]);

    expect($certificate->imageUrl())->toBe('/images/certificates/placeholder.svg')
        ->and(file_exists(public_path('images/certificates/placeholder.svg')))->toBeTrue();
});

test('sitemap includes certificate index and published certificate urls', function () {
    $published = Certificate::factory()->create([
        'slug' => 'published-certificate',
        'published_at' => now()->subDay(),
    ]);

    $draft = Certificate::factory()->draft()->create([
        'slug' => 'draft-sitemap-certificate',
    ]);

    $response = $this->get(route('sitemap'));

    $response->assertOk()
        ->assertSee(route('certificates.index'), false)
        ->assertSee(route('certificates.show', $published), false)
        ->assertDontSee(route('certificates.show', $draft), false);
});

test('certificate detail page renders the reference-style layout sections', function () {
    $certificate = Certificate::factory()->create([
        'title' => 'Kelas Online CodePolitan: Laravel 11',
        'slug' => 'kelas-online-codepolitan-laravel-11',
        'type' => 'course',
        'issuer' => 'CodePolitan',
        'credential_url' => 'https://codepolitan.com/c/3F5NT7E',
        'published_at' => now()->subDay(),
    ]);

    Certificate::factory()->create([
        'title' => 'Other Course Credential',
        'slug' => 'other-course-credential',
        'type' => 'course',
        'published_at' => now()->subDay(),
    ]);

    Certificate::factory()->create([
        'title' => 'Extra Achievement Credential',
        'slug' => 'extra-achievement-credential',
        'type' => 'achievement',
        'published_at' => now()->subDay(),
    ]);

    $response = $this->get(route('certificates.show', $certificate));

    $response->assertOk()
        ->assertSee('Certificate Preview')
        ->assertSee('A visual preview of the issued certificate')
        ->assertSee('Certification / Achievement Details')
        ->assertSee('Credential Verification')
        ->assertSee('Verification URL')
        ->assertSee('Other Certifications')
        ->assertSee('Certification Types')
        ->assertSee('Get in Touch')
        ->assertSee('Share')
        ->assertSee('Share on Facebook', false)
        ->assertSee('Share on X', false)
        ->assertSee('Share on WhatsApp', false)
        ->assertSee('Share on Telegram', false)
        ->assertSee('https://www.facebook.com/sharer/sharer.php?u=', false)
        ->assertSee('https://wa.me/?text=', false)
        ->assertSee('https://t.me/share/url?url=', false)
        ->assertSee(route('certificates.index', ['type' => 'course']), false);
});

test('certificate sidebar search submits to the gallery with a query string', function () {
    $certificate = Certificate::factory()->create(['slug' => 'sidebar-search-certificate']);

    $this->get(route('certificates.show', $certificate))
        ->assertOk()
        ->assertSee('action="'.route('certificates.index').'"', false)
        ->assertSee('name="q"', false)
        ->assertSee('id="certificate-sidebar-search"', false);
});

test('certificate detail shows other credentials when no same-type certificate exists', function () {
    $certificate = Certificate::factory()->create([
        'title' => 'Lonely Certification',
        'slug' => 'lonely-certification',
        'type' => 'seminar',
    ]);

    $fallback = Certificate::factory()->create([
        'title' => 'Fallback Achievement Credential',
        'slug' => 'fallback-achievement-credential',
        'type' => 'achievement',
    ]);

    $this->get(route('certificates.show', $certificate))
        ->assertOk()
        ->assertSee($fallback->title);
});

test('certificate gallery applies search and type filters from the url', function () {
    Certificate::factory()->create([
        'slug' => 'filterable-course-certificate',
        'type' => 'course',
    ]);

    $response = $this->get(route('certificates.index', ['q' => 'mikrotik', 'type' => 'course']));

    $response->assertOk()
        ->assertSee("query: 'mikrotik'", false)
        ->assertSee("type: 'course'", false);

    $this->get(route('certificates.index', ['type' => 'not-a-real-type']))
        ->assertOk()
        ->assertSee("type: 'all'", false);
});
