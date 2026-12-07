<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class DeployIgnoreTest extends TestCase
{
    // Pola "vendor" tanpa "/" di depan ikut membuang public/js/vendor dan resources/views/vendor.
    public function test_hanya_folder_vendor_di_akar_yang_dikecualikan_dari_deploy(): void
    {
        $lines = array_map('trim', file(__DIR__.'/../../.vercelignore'));

        $this->assertNotContains('vendor', $lines);
        $this->assertContains('/vendor', $lines);
    }
}
