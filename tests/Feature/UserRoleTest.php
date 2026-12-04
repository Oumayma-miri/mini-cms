<?php

use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

it('lets an admin promote an author and the promoted author sees admin navigation', function () {
    $admin = User::factory()->admin()->create();
    $author = User::factory()->create([
        'name' => 'Amira Ben Salah',
        'email' => 'amira@example.com',
    ]);

    $this->actingAs($author)
        ->get(route('home'))
        ->assertOk()
        ->assertDontSee(route('admin.users.index'));

    $this->actingAs($admin)
        ->get(route('admin.users.index'))
        ->assertOk()
        ->assertSee($author->name)
        ->assertSee($author->email)
        ->assertSee('author')
        ->assertSee(route('admin.users.index'));

    $this->actingAs($admin)
        ->patch(route('admin.users.role', $author), ['role' => 'owner'])
        ->assertSessionHasErrors('role');

    $this->assertDatabaseHas('users', [
        'id' => $author->id,
        'role' => 'author',
    ]);

    $this->actingAs($admin)
        ->patch(route('admin.users.role', $author), ['role' => 'admin'])
        ->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('success', 'Le rôle de Amira Ben Salah a été modifié.');

    $this->assertDatabaseHas('users', [
        'id' => $author->id,
        'role' => 'admin',
    ]);

    $this->actingAs($author->fresh())
        ->get(route('home'))
        ->assertOk()
        ->assertSee('Catégories')
        ->assertSee('Tags');
});

it('forbids an admin from changing their own role', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->patch(route('admin.users.role', $admin), ['role' => 'author'])
        ->assertForbidden();

    $this->assertDatabaseHas('users', [
        'id' => $admin->id,
        'role' => 'admin',
    ]);
});
