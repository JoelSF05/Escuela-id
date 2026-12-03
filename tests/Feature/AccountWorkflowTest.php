<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_pending_user_and_confirms_review(): void
    {
        $response = $this->post(route('account.register'), [
            'nombres' => 'Ana',
            'apellidos' => 'Pérez',
            'email' => 'ana.perez@example.com',
            'celular' => '999888777',
            'participacion' => 'Estudiante',
            'password' => 'Segura-2026-Clave',
            'auth_mode' => 'register',
        ]);

        $response->assertRedirect(route('home'))
            ->assertSessionHas('registration_submitted', true);

        $user = User::where('email', 'ana.perez@example.com')->firstOrFail();

        $this->assertSame('pending', $user->status);
        $this->assertSame('usuario', $user->rol);
        $this->assertTrue(Hash::check('Segura-2026-Clave', $user->password));
        $this->assertNotSame('Segura-2026-Clave', $user->password);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Gracias por registrarte. Tu solicitud quedará pendiente de revisión por la administración.');
    }

    public function test_pending_user_cannot_log_in_before_approval(): void
    {
        User::create([
            'nombres' => 'Ana',
            'apellidos' => 'Pérez',
            'email' => 'ana.perez@example.com',
            'celular' => '999888777',
            'participacion' => 'Estudiante',
            'password' => 'Segura-2026-Clave',
            'rol' => 'usuario',
            'status' => 'pending',
        ]);

        $this->post(route('account.login'), [
            'email' => 'ana.perez@example.com',
            'password' => 'Segura-2026-Clave',
            'auth_mode' => 'login',
        ])->assertRedirect()
            ->assertSessionHasErrors('login');

        $this->assertGuest('web');
    }

    public function test_rejected_user_can_resubmit_registration_and_becomes_pending_again(): void
    {
        $user = User::create([
            'nombres' => 'Ana',
            'apellidos' => 'Pérez',
            'email' => 'ana.perez@example.com',
            'celular' => '999888777',
            'participacion' => 'Estudiante',
            'password' => 'Clave-Anterior-2026',
            'rol' => 'usuario',
            'status' => 'rejected',
        ]);

        $this->post(route('account.register'), [
            'nombres' => 'Ana',
            'apellidos' => 'Pérez',
            'email' => 'ana.perez@example.com',
            'celular' => '988777666',
            'participacion' => 'Docente',
            'password' => 'Clave-Nueva-2026',
            'auth_mode' => 'register',
        ])->assertRedirect(route('home'))
            ->assertSessionHas('registration_submitted', true);

        $user->refresh();

        $this->assertSame('pending', $user->status);
        $this->assertSame('Docente', $user->participacion);
        $this->assertTrue(Hash::check('Clave-Nueva-2026', $user->password));
        $this->assertSame(1, User::where('email', 'ana.perez@example.com')->count());
    }

    public function test_pending_user_cannot_register_a_duplicate_account(): void
    {
        User::create([
            'nombres' => 'Ana',
            'apellidos' => 'Pérez',
            'email' => 'ana.perez@example.com',
            'celular' => '999888777',
            'participacion' => 'Estudiante',
            'password' => 'Clave-Anterior-2026',
            'rol' => 'usuario',
            'status' => 'pending',
        ]);

        $this->from(route('home'))->post(route('account.register'), [
            'nombres' => 'Ana',
            'apellidos' => 'Pérez',
            'email' => 'ana.perez@example.com',
            'celular' => '999888777',
            'participacion' => 'Estudiante',
            'password' => 'Clave-Nueva-2026',
            'auth_mode' => 'register',
        ])->assertRedirect(route('home'))
            ->assertSessionHasErrors('email');

        $this->assertSame(1, User::where('email', 'ana.perez@example.com')->count());
    }

    public function test_admin_can_approve_user_and_user_receives_an_id_card_after_login(): void
    {
        $admin = User::create([
            'nombres' => 'Admin',
            'apellidos' => 'Pruebas',
            'email' => 'admin@example.com',
            'celular' => '900000000',
            'participacion' => 'Administración',
            'password' => Hash::make('Segura-Admin-2026'),
            'rol' => 'admin',
            'status' => 'approved',
        ]);
        $user = User::create([
            'nombres' => 'Ana',
            'apellidos' => 'Pérez',
            'email' => 'ana.perez@example.com',
            'celular' => '999888777',
            'participacion' => 'Estudiante',
            'password' => 'Segura-2026-Clave',
            'rol' => 'usuario',
            'status' => 'pending',
        ]);

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->post(route('admin.login.store'), [
            'email' => 'admin@example.com',
            'password' => 'Segura-Admin-2026',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Ana Pérez')
            ->assertSee('Pendiente');

        $this->patch(route('admin.users.status', $user), [
            'status' => 'approved',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('usuarios', [
            'id' => $user->id,
            'status' => 'approved',
        ]);

        $this->post(route('admin.logout'));

        $this->post(route('account.login'), [
            'email' => 'ana.perez@example.com',
            'password' => 'Segura-2026-Clave',
        ])->assertRedirect(route('home'))
            ->assertSessionHas('show_id_card', true);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-id-card-auto-open="true"', false)
            ->assertSee('EL-'.str_pad((string) $user->id, 6, '0', STR_PAD_LEFT))
            ->assertSee('Ana Pérez')
            ->assertSee('Estudiante')
            ->assertSee('data-id-card-open', false)
            ->assertSee('Mi ID Card')
            ->assertSee('Salir')
            ->assertDontSee('Panel de administración')
            ->assertDontSee('Segura-2026-Clave');
    }

    public function test_admin_authentication_does_not_grant_user_account_access(): void
    {
        $admin = User::create([
            'nombres' => 'Admin',
            'apellidos' => 'Pruebas',
            'email' => 'admin@example.com',
            'celular' => '900000000',
            'participacion' => 'Administración',
            'password' => Hash::make('Segura-Admin-2026'),
            'rol' => 'admin',
            'status' => 'approved',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'admin@example.com',
            'password' => 'Segura-Admin-2026',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'admin');
        $this->get(route('account.card'))
            ->assertRedirect(route('home'));
    }
}
