<?php

use App\Models\Certificate;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

it('seeds permissions, admin account, and portfolio content by default', function () {
    config([
        'admin.name' => 'Randi',
        'admin.email' => 'admin@randz.dev',
        'admin.password' => 'development-secret',
    ]);

    $this->seed(DatabaseSeeder::class);

    $admin = User::where('email', 'admin@randz.dev')->firstOrFail();

    expect($admin->hasRole('admin'))->toBeTrue()
        ->and($admin->can('modules.delete'))->toBeTrue()
        ->and(Project::count())->toBe(6)
        ->and(Certificate::where('slug', 'mengenal-pemrograman-komputer')->exists())->toBeTrue();
});
