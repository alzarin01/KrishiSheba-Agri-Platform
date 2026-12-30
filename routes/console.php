<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Runs each time the container starts (docker/start.sh). Fills an empty database with the demo data,
// and gives the admin account the password from ADMIN_PASSWORD, so the one in the public code is never used online.
Artisan::command('demo:prepare', function () {
    $fresh = !\App\Models\User::exists();
    if ($fresh) {
        $this->call('db:seed', ['--force' => true]);
    }

    $admin = \App\Models\User::where('email', 'admin@krishisheba.com')->first();
    $password = config('app.admin_password');
    if (!$password && app()->isProduction() && $admin && \Illuminate\Support\Facades\Hash::check('password123', $admin->password)) {
        $password = \Illuminate\Support\Str::random(40);
    }
    if ($password) {
        $admin?->forceFill(['password' => $password])->save();
    }
    $this->info($fresh ? 'Demo data added.' : 'The database already has data.');
})->purpose('Add the demo data to an empty database and set the admin password');
