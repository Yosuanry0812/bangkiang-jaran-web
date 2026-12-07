<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNotificationMarkupTest extends TestCase
{
    use RefreshDatabase;

    public function test_atribut_notifikasi_tidak_terpotong_tanda_kutip(): void
    {
        $manager = User::factory()->create(['role' => 'pengelola']);

        $html = $this->actingAs($manager)->get(route('pengelola.dashboard'))->assertOk()->getContent();

        // Nilai atribut harus memuat ekspresi utuh sampai .replace(...).
        $this->assertMatchesRegularExpression('/:aria-label="[^"]*\.replace\(\':count\', count\)"/', $html);
        $this->assertMatchesRegularExpression('/x-text="loading \?[^"]*\.replace\(\':count\', count\)"/', $html);
    }
}
