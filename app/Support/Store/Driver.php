<?php

namespace App\Support\Store;

interface Driver
{
    /** The decoded document, or null when it does not exist yet. */
    public function get(string $key): ?array;

    public function put(string $key, array $data): void;
}
