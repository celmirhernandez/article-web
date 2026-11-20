<?php

use App\Laravel\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function createAdminForProfileTest(): Admin
{
    return Admin::create([
        'name' => 'Admin User',
        'username' => 'adminuser',
        'email' => 'admin@example.com',
        'password' => 'password123',
    ]);
}

test('an authenticated admin can view their profile', function () {
    $admin = createAdminForProfileTest();

    $this->actingAs($admin, 'admin')
        ->get(route('backoffice.profile'))
        ->assertOk()
        ->assertSee($admin->email)
        ->assertSee($admin->username)
        ->assertSee('Edit profile')
        ->assertSee('profileEditForm', false);
});

test('an admin can update their profile', function () {
    $admin = createAdminForProfileTest();

    $this->actingAs($admin, 'admin')
        ->post(route('backoffice.profile.update'), [
            'name' => 'Updated Name',
            'username' => 'updateduser',
            'email' => 'updated@example.com',
        ])
        ->assertRedirect(route('backoffice.profile'));

    $admin->refresh();

    expect($admin->name)->toBe('Updated Name')
        ->and($admin->username)->toBe('updateduser')
        ->and($admin->email)->toBe('updated@example.com');
});

test('an admin can change their password without entering the current one', function () {
    $admin = createAdminForProfileTest();

    $this->actingAs($admin, 'admin')
        ->post(route('backoffice.profile.update'), [
            'name' => $admin->name,
            'username' => $admin->username,
            'email' => $admin->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])
        ->assertRedirect(route('backoffice.profile'));

    expect(Hash::check('newpassword123', $admin->fresh()->password))->toBeTrue();
});
