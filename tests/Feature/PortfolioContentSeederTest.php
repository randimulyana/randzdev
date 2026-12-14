<?php

use App\Models\Category;
use App\Models\Certificate;
use App\Models\LearningPath;
use App\Models\Lesson;
use App\Models\Post;
use App\Models\Project;
use App\Models\Tag;
use App\Models\Technology;
use App\Models\User;
use Database\Seeders\PortfolioContentSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Facades\Hash;

it('seeds complete portfolio, blog, and learning platform content with existing admin author', function () {
    $this->seed(RolePermissionSeeder::class);

    $admin = User::factory()->create([
        'name' => 'Randi',
        'email' => 'admin@randz.dev',
        'password' => Hash::make('existing-secret'),
    ])->assignRole('admin');

    $this->seed(PortfolioContentSeeder::class);

    expect(Category::count())->toBe(7)
        ->and(Technology::count())->toBe(16)
        ->and(Tag::count())->toBe(14)
        ->and(Project::published()->count())->toBe(5)
        ->and(Project::published()->where('featured', true)->count())->toBe(4)
        ->and(Post::published()->count())->toBe(6)
        ->and(LearningPath::published()->count())->toBe(3)
        ->and(Lesson::published()->count())->toBe(15)
        ->and(Certificate::published()->count())->toBe(4)
        ->and(Hash::check('existing-secret', $admin->fresh()->password))->toBeTrue();

    Project::all()->each(function (Project $project): void {
        expect($project->thumbnail)->not->toBeNull()
            ->and(file_exists(public_path(ltrim($project->thumbnail, '/'))))->toBeTrue();
    });

    Post::all()->each(function (Post $post) use ($admin): void {
        expect($post->author_id)->toBe($admin->id)
            ->and($post->featured_image)->not->toBeNull()
            ->and(file_exists(public_path(ltrim($post->featured_image, '/'))))->toBeTrue();
    });

    LearningPath::all()->each(function (LearningPath $path): void {
        expect($path->thumbnail)->not->toBeNull()
            ->and(file_exists(public_path(ltrim($path->thumbnail, '/'))))->toBeTrue();
    });

    Certificate::all()->each(function (Certificate $certificate): void {
        expect($certificate->featured)->toBeTrue()
            ->and($certificate->published_at)->not->toBeNull()
            ->and(file_exists(public_path(ltrim($certificate->imageUrl(), '/'))))->toBeTrue();
    });
});

it('is idempotent when run multiple times', function () {
    $this->seed([
        RolePermissionSeeder::class,
        PortfolioContentSeeder::class,
        PortfolioContentSeeder::class,
    ]);

    $this->assertDatabaseCount('categories', 7);
    $this->assertDatabaseCount('technologies', 16);
    $this->assertDatabaseCount('tags', 14);
    $this->assertDatabaseCount('projects', 5);
    $this->assertDatabaseCount('certificates', 4);
    $this->assertDatabaseCount('posts', 6);
    $this->assertDatabaseCount('learning_paths', 3);
    $this->assertDatabaseCount('lessons', 15);
});

it('renders seeded content across public routes, search, and sitemap', function () {
    $this->seed([
        RolePermissionSeeder::class,
        PortfolioContentSeeder::class,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Randz.dev — Developer Portfolio &amp; Learning Platform', false)
        ->assertSee('IDonation — Midtrans Snap Donation Platform')
        ->assertSee('SIM-PKL — School Internship Management System')
        ->assertSee('Laravel Web Engineering Essentials')
        ->assertSee('Building Thin Controllers &amp; Clean Authorization in Laravel 13', false);

    $this->get(route('projects.show', 'sim-pkl'))
        ->assertOk()
        ->assertSee('SIM-PKL — School Internship Management System')
        ->assertSee('PROJECT OVERVIEW');

    $this->get(route('projects.show', 'idonation-midtrans'))
        ->assertOk()
        ->assertSee('IDonation — Midtrans Snap Donation Platform')
        ->assertSee('https://idonation-production.up.railway.app/', false)
        ->assertSee('PROJECT OVERVIEW');

    $this->get(route('blog.show', 'thin-controllers-clean-authorization-laravel-13'))
        ->assertOk()
        ->assertSee('Building Thin Controllers &amp; Clean Authorization in Laravel 13', false);

    $this->get(route('learn.lesson', ['modern-php-foundations', 'what-is-php']))
        ->assertOk()
        ->assertSee('What is PHP &amp; How Web Requests Work', false)
        ->assertSee('Next Lesson');

    $this->get(route('search', ['q' => 'Laravel']))
        ->assertOk()
        ->assertSee('Building Thin Controllers &amp; Clean Authorization in Laravel 13', false);

    $this->get(route('certificates.index'))
        ->assertOk()
        ->assertSee('Certifications &amp; Achievements', false)
        ->assertSee('MikroTik Certified Network Associate (MTCNA)');

    $this->get(route('certificates.show', 'mikrotik-certified-network-associate-mtcna'))
        ->assertOk()
        ->assertSee('MikroTik Certified Network Associate (MTCNA)')
        ->assertSee('MikroTik')
        ->assertSee('Certification / Achievement Details');

    $this->get(route('sitemap'))
        ->assertOk()
        ->assertSee(route('certificates.index'))
        ->assertSee(route('certificates.show', 'mikrotik-certified-network-associate-mtcna'))
        ->assertSee(route('projects.show', 'sim-pkl'))
        ->assertSee(route('learn.lesson', ['modern-php-foundations', 'what-is-php']));
});
