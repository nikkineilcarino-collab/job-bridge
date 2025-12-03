<?php
require __DIR__.'/vendor/autoload.php';
require __DIR__.'/bootstrap/app.php';
app()->make('Illuminate\\Contracts\\Console\\Kernel')->bootstrap();
$user = \App\Models\User::updateOrCreate(
    ['email' => 'admin123@jobbridge.test'],
    [
        'name' => 'Admin User',
        'role' => 'admin',
        'user_type' => null,
        'password' => bcrypt('admin123@jobbridge.test'),
    ]
);
echo "User ID: {$user->id}\n";
