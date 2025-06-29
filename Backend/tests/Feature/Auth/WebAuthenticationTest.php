<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Testing\WithFaker;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class WebAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        dump("APP_ENV: " . env('APP_ENV'));
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    }

    /** @test */
    public function users_can_authenticate_using_the_web_login_screen(): void
    {
        $user = User::where('email', 'patient@example.com')->first();
        if (!$user) {
            $user = User::factory()->create([
                'email' => 'web_test@example.com',
                'password' => bcrypt('password'),
            ]);
            $user->assignRole('patient');
        }

        $this->get('/sanctum/csrf-cookie');

        $response = $this->post('api/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertStatus(204);

        $this->assertAuthenticated();

        $response = $this->getJson('/api/user');
        $response->assertStatus(200);
        $response->assertJson(['id' => $user->id, 'email' => $user->email]);
    }

    /** @test */
    public function unauthenticated_users_cannot_access_protected_routes(): void
    {
        // Intenta acceder a una ruta protegida sin autenticación
        $response = $this->getJson('/api/user');

        // Debería devolver un 401 Unauthorized
        $response->assertStatus(401);
    }
}
