<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

test('public layout renders pre-paint theme initializer before body and accessible theme toggle', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('<script data-theme-init>', false)
        ->assertSee('data-theme-toggle', false)
        ->assertSee('data-theme-menu-trigger', false)
        ->assertSee('aria-label="Select theme: Light, Dark, or System"', false)
        ->assertSee('data-set-theme="light"', false)
        ->assertSee('data-set-theme="dark"', false)
        ->assertSee('data-set-theme="system"', false);

    $html = $response->getContent();
    $initPosition = strpos($html, '<script data-theme-init>');
    $headEndPosition = strpos($html, '</head>');

    expect($initPosition)->toBeInt()
        ->and($headEndPosition)->toBeInt()
        ->and($initPosition)->toBeLessThan($headEndPosition);
});

test('guest authentication layout renders pre-paint theme initializer and theme toggle', function () {
    $response = $this->get(route('login'));

    $response->assertOk()
        ->assertSee('<script data-theme-init>', false)
        ->assertSee('data-theme-toggle', false)
        ->assertSee('data-set-theme="light"', false)
        ->assertSee('data-set-theme="dark"', false)
        ->assertSee('data-set-theme="system"', false);

    $html = $response->getContent();
    expect(strpos($html, '<script data-theme-init>'))->toBeLessThan(strpos($html, '</head>'));
});

test('authenticated app layout renders pre-paint theme initializer and theme toggle', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertOk()
        ->assertSee('<script data-theme-init>', false)
        ->assertSee('data-theme-toggle', false)
        ->assertSee('data-set-theme="light"', false)
        ->assertSee('data-set-theme="dark"', false)
        ->assertSee('data-set-theme="system"', false);

    $html = $response->getContent();
    expect(strpos($html, '<script data-theme-init>'))->toBeLessThan(strpos($html, '</head>'));
});

test('public layout includes accessible mobile navigation toggle and drawer links', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('data-mobile-nav-trigger', false)
        ->assertSee('aria-controls="mobile-public-navigation"', false)
        ->assertSee('id="mobile-public-navigation"', false)
        ->assertSee('data-mobile-nav-menu', false);
});

test('admin views include dark mode styling classes', function () {
    $this->seed(RolePermissionSeeder::class);
    $admin = User::factory()->create()->assignRole('admin');

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('dark:bg-gray-800', false)
        ->assertSee('dark:text-gray-200', false);

    $this->actingAs($admin)
        ->get(route('admin.posts.create'))
        ->assertOk()
        ->assertSee('dark:bg-gray-800', false)
        ->assertSee('dark:bg-gray-900', false);
});
