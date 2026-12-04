<?php

use App\Models\User;

beforeEach(fn () => $this->withoutVite());

it('redirige a login si no hay sesión', function () {
    $this->get('/dashboard')->assertRedirect(route('login'));
});

it('un usuario normal recibe 403 en clasificaciones', function () {
    $this->actingAs(User::factory()->create(['role' => 'user']))
        ->get('/classifications')->assertForbidden();
});

it('el admin entra a clasificaciones', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->get('/classifications')->assertOk();
});
