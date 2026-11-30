<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

final class VoipcomChat
{
    public static function isEnabled(): bool
    {
        return (bool) config('services.n8n.chat.enabled', false)
            && ! File::exists(self::disabledFile());
    }

    public static function disable(): void
    {
        File::ensureDirectoryExists(dirname(self::disabledFile()));
        File::put(self::disabledFile(), now()->toIso8601String().PHP_EOL);
    }

    public static function enable(): void
    {
        File::delete(self::disabledFile());
    }

    public static function disabledFile(): string
    {
        return storage_path('framework/voipcom-chat.disabled');
    }
}
