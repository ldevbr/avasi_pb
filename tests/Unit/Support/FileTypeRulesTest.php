<?php

namespace Tests\Unit\Support;

use App\Support\FileTypeRules;
use PHPUnit\Framework\TestCase;

class FileTypeRulesTest extends TestCase
{
    public function test_blocks_executables_in_any_extension_segment(): void
    {
        $this->assertTrue(FileTypeRules::isBlocked('a.PHP'));
        $this->assertTrue(FileTypeRules::isBlocked('x.php.jpg'));
        $this->assertTrue(FileTypeRules::isBlocked('run.sh'));
        $this->assertTrue(FileTypeRules::isBlocked('.htaccess'));
        $this->assertFalse(FileTypeRules::isBlocked('foto.jpg'));
    }

    public function test_svg_and_html_are_never_inline(): void
    {
        $this->assertFalse(FileTypeRules::canPreviewInline('image/svg+xml'));
        $this->assertFalse(FileTypeRules::canPreviewInline('text/html'));
        $this->assertTrue(FileTypeRules::canPreviewInline('application/pdf'));
    }
}
