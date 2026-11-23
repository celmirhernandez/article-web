<?php

test('backoffice login shows field-level validation errors', function () {
    $this->from(route('backoffice.auth.login'))
        ->followingRedirects()
        ->post(route('backoffice.auth.authenticate'), ['email' => 'not-an-email', 'password' => ''])
        ->assertOk()
        ->assertSee('Please provide a valid email address.')
        ->assertSee('Password is required.')
        ->assertDontSee('Please check the following:');
});

test('backoffice register shows field-level validation errors', function () {
    $this->from(route('backoffice.auth.register'))
        ->followingRedirects()
        ->post(route('backoffice.auth.store'), [
            'name' => '',
            'username' => '',
            'email' => 'not-an-email',
            'password' => 'short',
            'password_confirmation' => 'different',
        ])
        ->assertOk()
        ->assertSee('Name is required.')
        ->assertSee('Username is required.')
        ->assertSee('Please provide a valid email address.')
        ->assertSee('Password must be at least 8 characters long.')
        ->assertSee('Password confirmation does not match.')
        ->assertDontSee('Please check the following:');
});

test('portal register shows field-level validation errors', function () {
    $this->from(route('portal.auth.register'))
        ->followingRedirects()
        ->post(route('portal.auth.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
            'password_confirmation' => 'different',
        ])
        ->assertOk()
        ->assertSee('Name is required.')
        ->assertSee('Please provide a valid email address.')
        ->assertSee('Password must be at least 8 characters long.')
        ->assertSee('Password confirmation does not match.')
        ->assertDontSee('Please check the following:');
});
