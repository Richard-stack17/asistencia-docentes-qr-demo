<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Log;

class DebugHelper
{
    /**
     * Logs state snapshot using the configured default log channel (stderr on Vercel).
     */
    public static function logState(string $context, array $data): void
    {
        Log::debug("DEBUG_STATE [{$context}]", $data);
    }

    public static function getJsonState(array $data): string
    {
        return json_encode($data, JSON_PRETTY_PRINT);
    }
}
