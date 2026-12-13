<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_user_management(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->get(route('admin.usuarios.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.usuarios.create'))->assertStatus(200);
    }

    public function test_empleado_cannot_access_user_management(): void
    {
        $empleado = User::factory()->create(['role' => User::ROLE_EMPLEADO]);

        $this->actingAs($empleado)->get(route('admin.usuarios.index'))->assertStatus(403);
        $this->actingAs($empleado)->get(route('admin.usuarios.create'))->assertStatus(403);
    }

    public function test_cliente_cannot_access_admin(): void
    {
        $cliente = User::factory()->create(['role' => User::ROLE_CLIENTE]);

        $this->actingAs($cliente)->get(route('admin.usuarios.index'))->assertStatus(403);
        $this->actingAs($cliente)->get(route('admin.dashboard'))->assertStatus(403);
    }

    public function test_admin_can_create_empleado(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $response = $this->actingAs($admin)->post(route('admin.usuarios.store'), [
            'name' => 'Empleado Prueba',
            'email' => 'empleado@test.com',
            'role' => User::ROLE_EMPLEADO,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('admin.usuarios.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'empleado@test.com',
            'role' => 'empleado',
        ]);
    }

    public function test_admin_cannot_delete_self(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->delete(route('admin.usuarios.destroy', $admin))->assertRedirect(route('admin.usuarios.index'));
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_empleado_cannot_edit_catalog(): void
    {
        $empleado = User::factory()->create(['role' => User::ROLE_EMPLEADO]);

        $this->actingAs($empleado)->get(route('admin.kits.create'))->assertStatus(403);
        $this->actingAs($empleado)->get(route('admin.kits.index'))->assertStatus(200);
    }
}
