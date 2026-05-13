<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);
it('can register user successfully', function () {
    $response = $this->post('/register', [
        'name' => 'Admin',
        'email' => 'admin@gmail.com',
        'password' => '123456',
    ]);
    $response->assertStatus(302);
    $this->assertDatabaseHas('users', [
        'email' => 'admin@gmail.com',
    ]);

    it('petugas can login successfully', function () {
    $user = User::factory()->create([
        'email' => 'petugas@gmail.com',
        'password' => bcrypt('123456'),
        'role' => 'petugas'
    ]);
    $response = $this->post('/login', [
        'email' => 'petugas@gmail.com',
        'password' => '123456',
    ]);
    $response->assertStatus(302);
});
});