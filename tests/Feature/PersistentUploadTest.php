<?php

namespace Tests\Feature;

use App\Services\PersistentFiles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PersistentUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Storage::fake('private');
        config(['filesystems.persist_uploads' => true]);
    }

    public function test_berkas_besar_dipulihkan_utuh_setelah_hilang_dari_disk(): void
    {
        $content = random_bytes(2 * 1024 * 1024 + 123);
        Storage::disk('private')->put('bukti/a.jpg', $content);
        PersistentFiles::save('private', 'bukti/a.jpg');
        Storage::disk('private')->delete('bukti/a.jpg');

        $this->assertSame(3, DB::table('berkas_simpanan')->count());
        $this->assertTrue(PersistentFiles::ensure('private', 'bukti/a.jpg'));
        $this->assertSame($content, Storage::disk('private')->get('bukti/a.jpg'));
    }

    public function test_foto_galeri_yang_hilang_tetap_bisa_diakses_lewat_storage(): void
    {
        Storage::disk('public')->put('galeri/baru.jpg', 'isi-foto');
        PersistentFiles::save('public', 'galeri/baru.jpg');
        Storage::disk('public')->delete('galeri/baru.jpg');

        $this->get('/storage/galeri/baru.jpg')->assertOk();
        $this->assertSame('isi-foto', Storage::disk('public')->get('galeri/baru.jpg'));
        $this->get('/storage/galeri/tidak-ada.jpg')->assertNotFound();
    }

    public function test_hapus_menghilangkan_salinan_dan_fitur_nonaktif_tidak_menyimpan(): void
    {
        Storage::disk('public')->put('galeri/x.jpg', 'x');
        PersistentFiles::save('public', 'galeri/x.jpg');
        PersistentFiles::forget('public', 'galeri/x.jpg');
        $this->assertSame(0, DB::table('berkas_simpanan')->count());

        config(['filesystems.persist_uploads' => false]);
        PersistentFiles::save('public', 'galeri/x.jpg');
        $this->assertSame(0, DB::table('berkas_simpanan')->count());
    }
}
