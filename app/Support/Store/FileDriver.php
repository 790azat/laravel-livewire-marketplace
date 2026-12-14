<?php

namespace App\Support\Store;

class FileDriver implements Driver
{
    public function __construct(private string $path) {}

    public function get(string $key): ?array
    {
        $file = $this->file($key);

        return is_file($file) ? json_decode(file_get_contents($file), true) : null;
    }

    public function put(string $key, array $data): void
    {
        if (! is_dir($this->path)) {
            mkdir($this->path, 0775, true);
        }
        file_put_contents($this->file($key), json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX);
    }

    private function file(string $key): string
    {
        return rtrim($this->path, '/').'/'.$key.'.json';
    }
}
