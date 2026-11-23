<?php

namespace Tests\Unit\Config;

use Tests\TestCase;

class FilesystemDisksTest extends TestCase
{
    public function test_private_and_public_disks_point_to_their_buckets(): void
    {
        $this->assertSame('s3', config('filesystems.default'));
        $this->assertSame('private', config('filesystems.disks.s3.bucket'));
        $this->assertSame('public', config('filesystems.disks.s3-public.bucket'));
        $this->assertSame('public', config('filesystems.disks.s3-public.visibility'));
        $this->assertTrue(config('filesystems.disks.s3.use_path_style_endpoint'));
    }
}
