<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ApiAuthenticationTest extends TestCase
{
    use RefreshDatabase; // Asegura una base de datos limpia para cada prueba

    protected function setUp(): void
    {
        parent::setUp();

        // Ejecutar el seeder de roles y permisos si lo necesitas en tus pruebas
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    }

    /** @test */
    public function mobile_users_can_authenticate_and_receive_an_api_token(): void
    {
        // 1. Crear un usuario de prueba (o usar uno del seeder)
        $user = User::where('email', 'doctor@example.com')->first();
        if (!$user) {
            $user = User::factory()->create([
                'email' => 'api_test@example.com',
                'password' => bcrypt('password'),
            ]);
            $user->assignRole('doctor'); // Asignar un rol si es necesario
        }

        // 2. Simular la petición POST al endpoint de login móvil
        $response = $this->postJson('/api/mobile/login', [
            'email' => $user->email,
            'password' => 'password',
            'device_name' => 'TestMobileDevice', // Necesario para crear el token
        ]);

        // 3. Afirmar que la autenticación fue exitosa
        $response->assertStatus(200);

        // 4. Afirmar que la respuesta contiene un token y los datos del usuario
        $response->assertJsonStructure(['token', 'user' => ['id', 'email']]);

        // 5. Opcional: Guardar el token para futuras aserciones o pruebas encadenadas
        // (Aunque para esta prueba unitaria, es más sobre la recepción del token)
        $token = $response->json('token');
        $this->assertNotNull($token);
    }

    /** @test */
    public function mobile_users_can_access_protected_routes_with_api_token(): void
    {
        // 1. Crear y autenticar un usuario para obtener un token
        $user = User::factory()->create([
            'email' => 'token_access_test@example.com',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('patient');
        $token = $user->createToken('TestToken')->plainTextToken;

        // 2. Simular una petición GET a una ruta protegida usando el token en el encabezado Authorization
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->getJson('/api/user'); // Usa la ruta compartida /api/user

        // 3. Afirmar que la petición fue exitosa y devolvió los datos del usuario
        $response->assertStatus(200);
        $response->assertJson(['id' => $user->id, 'email' => $user->email]);
    }

    /** @test */
    public function mobile_users_can_logout_by_revoking_their_api_token(): void
    {
        // 1. Crear y autenticar un usuario para obtener un token
        $user = User::factory()->create([
            'email' => 'token_logout_test@example.com',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('patient');
        $token = $user->createToken('LogoutToken')->plainTextToken;

        // 2. Simular la petición POST al endpoint de logout móvil para revocar el token
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->postJson('/api/mobile/logout'); // Apunta a la ruta POST /api/mobile/logout

        // 3. Afirmar que el logout fue exitoso
        $response->assertStatus(200);
        $response->assertJson(['message' => 'Cierre de sesión exitoso.']); // O el mensaje que devuelvas

        // 4. Intentar acceder a una ruta protegida con el token revocado
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->getJson('/api/user');

        // 5. Afirmar que la petición fue no autorizada (token revocado)
        $response->assertStatus(401);
    }

    /** @test */
    public function mobile_users_cannot_access_protected_routes_without_token(): void
    {
        // Intenta acceder a una ruta protegida sin token
        $response = $this->getJson('/api/user');

        // Debería devolver un 401 Unauthorized
        $response->assertStatus(401);
    }

    /** @test */
    public function mobile_login_fails_with_invalid_credentials(): void
    {
        $response = $this->postJson('/api/mobile/login', [
            'email' => 'nonexistent@example.com',
            'password' => 'wrongpassword',
            'device_name' => 'InvalidTest',
        ]);

        $response->assertStatus(422); // Unprocessable Entity por error de validación
        $response->assertJsonValidationErrors(['email']); // Afirmar que hay un error en el campo email
    }
}
