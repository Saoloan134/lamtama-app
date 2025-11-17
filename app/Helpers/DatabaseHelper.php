<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class DatabaseHelper
{
    public static function isConnected(): bool
    {
        try {
            DB::connection()->getPdo();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public static function safeQuery(callable $callback, $default = null)
    {
        try {
            if (self::isConnected()) {
                return $callback();
            }
        } catch (\Exception $e) {
            \Log::warning('Database query failed: ' . $e->getMessage());
        }
        
        return $default;
    }
}
