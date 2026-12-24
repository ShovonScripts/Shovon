<?php

it('returns 404 for the registration page', function () {
    $this->get('/register')->assertNotFound();
});

it('returns 404 when attempting to register via POST', function () {
    $this->post('/register', [
        'name' => 'Attacker',
        'email' => 'attacker@example.com',
        'password' => 'StrongPassword123!',
        'password_confirmation' => 'StrongPassword123!',
    ])->assertNotFound();
});
