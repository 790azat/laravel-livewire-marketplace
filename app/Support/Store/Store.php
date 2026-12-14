<?php

namespace App\Support\Store;

/**
 * Tiny document store: one JSON document per key, memoised per request.
 */
class Store
{
    private static array $memo = [];

    private static array $failed = [];

    private static ?Driver $driver = null;

    public static function driver(): Driver
    {
        return self::$driver ??= ($token = config('marketplace.blob_token'))
            ? new BlobDriver($token)
            : new FileDriver(config('marketplace.data_path'));
    }

    public static function get(string $key, callable $default): array
    {
        if (! array_key_exists($key, self::$memo)) {
            try {
                self::$memo[$key] = self::driver()->get($key);
            } catch (\Throwable $e) {
                report($e);
                self::$failed[$key] = true;

                return $default();
            }
        }

        return self::$memo[$key] ?? $default();
    }

    public static function put(string $key, array $data): void
    {
        // Never overwrite stored data with defaults after a failed read.
        if (self::$failed[$key] ?? false) {
            throw new \RuntimeException("Хранилище недоступно, изменения не сохранены. Попробуйте ещё раз.");
        }
        self::driver()->put($key, $data);
        self::$memo[$key] = $data;
    }

    /** Forget memoised documents and the driver (used by tests). */
    public static function flush(): void
    {
        self::$memo = [];
        self::$failed = [];
        self::$driver = null;
    }
}
