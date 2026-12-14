<?php

namespace Tests;

use App\Support\Store\Store;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\File;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Every test gets its own empty document store.
        $path = sys_get_temp_dir().'/marketplace-test-'.getmypid();
        File::deleteDirectory($path);
        config(['marketplace.data_path' => $path, 'marketplace.blob_token' => null]);
        Store::flush();
    }
}
