<?php

use App\Laravel\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('updates the password with the current password', function () {
    $user = User::factory()->create(['password' => 'old-password']);

    $response = $this->actingAs($user, 'web')->patch(route('portal.profile.password.update'), [
        'current_password' => 'old-password',
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ]);

    $response->assertRedirect(route('portal.profile.index'));
    expect(Hash::check('new-password', $user->fresh()->password))->toBeTrue();
});

it('renders the profile page with the password flow outside the edit form', function () {
    $user = User::factory()->create();

    $this->actingAs($user, 'web')->get(route('portal.profile.index'))
        ->assertOk()
        ->assertSee('passwordWarningModal', false)
        ->assertDontSee('profile-current-password');
});

it('rejects a password change with the wrong current password', function () {
    $user = User::factory()->create(['password' => 'old-password']);

    $response = $this->actingAs($user, 'web')->patch(route('portal.profile.password.update'), [
        'current_password' => 'wrong-password',
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ]);

    $response->assertSessionHasErrors('current_password');
    expect(Hash::check('old-password', $user->fresh()->password))->toBeTrue();
});
