<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Menyimpan salinan unggahan di database untuk hosting yang disknya sementara.
 * Aktif hanya bila PERSIST_UPLOADS=true; selain itu semua method tidak melakukan apa-apa.
 */
class PersistentFiles
{
    private const TABLE = 'berkas_simpanan';

    private const CHUNK = 786432; // 768 KB biner, sekitar 1 MB setelah base64

    public static function enabled(): bool
    {
        return (bool) config('filesystems.persist_uploads');
    }

    public static function save(string $disk, string $path): void
    {
        if (! self::enabled()) {
            return;
        }

        $content = Storage::disk($disk)->get($path);
        if ($content === null) {
            throw new \RuntimeException('Berkas unggahan tidak dapat dibaca.');
        }

        DB::transaction(function () use ($disk, $path, $content) {
            self::forget($disk, $path);
            foreach (str_split($content, self::CHUNK) as $part => $chunk) {
                DB::table(self::TABLE)->insert([
                    'disk' => $disk, 'path' => $path, 'bagian' => $part, 'isi' => base64_encode($chunk),
                ]);
            }
        });
    }

    /** Pastikan berkas ada di disk; ambil dari database bila hilang. */
    public static function ensure(string $disk, string $path): bool
    {
        $storage = Storage::disk($disk);
        if ($storage->exists($path)) {
            return true;
        }
        if (! self::enabled()) {
            return false;
        }

        $parts = DB::table(self::TABLE)->where(['disk' => $disk, 'path' => $path])->orderBy('bagian')->pluck('isi');
        if ($parts->isEmpty()) {
            return false;
        }

        return (bool) $storage->put($path, $parts->map(fn (string $part) => base64_decode($part))->implode(''));
    }

    public static function forget(string $disk, string $path): void
    {
        if (self::enabled()) {
            DB::table(self::TABLE)->where(['disk' => $disk, 'path' => $path])->delete();
        }
    }
}
