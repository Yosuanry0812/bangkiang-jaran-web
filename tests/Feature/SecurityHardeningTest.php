<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_mengirim_header_keamanan(): void
    {
        $response = $this->get('https://localhost/login')->assertOk();

        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Strict-Transport-Security');
        $this->assertStringContainsString("frame-ancestors 'self'", $response->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString('camera=(self)', $response->headers->get('Permissions-Policy'));
    }

    public function test_ganti_email_wajib_password_saat_ini(): void
    {
        $user = User::factory()->create(['role' => 'wisatawan']);

        $this->actingAs($user)->patch('/profile', ['email' => 'baru@example.test'])
            ->assertSessionHasErrors('current_password');
        $this->assertSame($user->email, $user->fresh()->email);
    }

    public function test_tebakan_password_dari_banyak_ip_tetap_dibatasi_per_akun(): void
    {
        $user = User::factory()->create(['role' => 'wisatawan']);
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);

        for ($i = 1; $i <= 20; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => "203.0.113.{$i}"])
                ->post('/login', ['login' => $user->email, 'password' => 'salah']);
        }
        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.7'])
            ->post('/login', ['login' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_pustaka_dari_cdn_memakai_pemeriksaan_integritas(): void
    {
        foreach (glob(resource_path('views/{layouts,pengelola/scan}/*.blade.php'), GLOB_BRACE) as $file) {
            preg_match_all('~<(?:script|link)[^>]+(?:cdnjs\.cloudflare\.com|cdn\.jsdelivr\.net|unpkg\.com)[^>]*>~', file_get_contents($file), $tags);
            foreach ($tags[0] as $tag) {
                $this->assertStringContainsString('integrity="sha384-', $tag, basename($file));
            }
        }
    }

    public function test_header_host_dari_klien_tidak_dipercaya(): void
    {
        $this->get('/login', ['X-Forwarded-Host' => 'penyusup.example'])
            ->assertOk()
            ->assertDontSee('penyusup.example');
    }

    public function test_masa_sesi_dibatasi(): void
    {
        $this->assertLessThanOrEqual(1440, config('session.lifetime'));
    }

    public function test_ganti_password_mencabut_sesi_perangkat_lain(): void
    {
        config(['session.driver' => 'database']);
        $user = User::factory()->create(['role' => 'wisatawan']);
        DB::table('sessions')->insert(['id' => 'sesi-lain', 'user_id' => $user->id, 'payload' => '', 'last_activity' => time()]);

        $this->actingAs($user)->put('/password', [
            'current_password' => 'password', 'password' => 'sandi-baru-123', 'password_confirmation' => 'sandi-baru-123',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('sessions', ['id' => 'sesi-lain']);
    }

    public function test_seeder_di_produksi_tidak_memakai_password_bawaan_dan_tidak_menimpa(): void
    {
        $this->app['env'] = 'production';
        (new DatabaseSeeder())->run();

        $admin = User::where('email', 'pengelola@bangkiangjaran.com')->firstOrFail();
        foreach (['password', 'Password123', 'pengelola123', 'admin123'] as $guess) {
            $this->assertFalse(Hash::check($guess, $admin->password));
        }

        (new DatabaseSeeder())->run();
        $this->assertSame($admin->password, $admin->fresh()->password);
    }
}
