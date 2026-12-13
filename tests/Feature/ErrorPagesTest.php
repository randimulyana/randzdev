<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

test('missing public route renders custom 404 error page with theme support', function () {
    $response = $this->get('/nonexistent-portfolio-page-404');

    $response->assertNotFound()
        ->assertSee('Error 404')
        ->assertSee('Page Not Found')
        ->assertSee('Back to Home')
        ->assertSee('<script data-theme-init>', false);
});

test('forbidden admin access renders custom 403 error page with theme support', function () {
    $this->seed(RolePermissionSeeder::class);
    $user = User::factory()->create()->assignRole('user');

    $response = $this->actingAs($user)->get(route('admin.dashboard'));

    $response->assertForbidden()
        ->assertSee('Error 403')
        ->assertSee('Access Denied')
        ->assertSee('Back to Home')
        ->assertSee('<script data-theme-init>', false);
});

test('all custom error templates render cleanly with dark mode support', function (string $code, string $heading) {
    $html = view("errors.{$code}")->render();

    expect($html)
        ->toContain("Error {$code}")
        ->toContain($heading)
        ->toContain('<script data-theme-init>')
        ->toContain('Back to Home');
})->with([
    '403 Forbidden' => ['403', 'Access Denied'],
    '404 Not Found' => ['404', 'Page Not Found'],
    '419 Page Expired' => ['419', 'Session Expired'],
    '429 Too Many Requests' => ['429', 'Slow Down a Moment'],
    '500 Server Error' => ['500', 'Something Went Wrong'],
]);
