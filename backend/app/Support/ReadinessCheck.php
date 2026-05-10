<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Lightweight readiness probes used by setup, health, and CI scripts.
 *
 * Each probe returns ['ok' => bool, 'message' => string]. The ReadinessReportService
 * (R1) wraps these into a single human-readable status block; CLI commands
 * print them verbatim during one-click startup. Probes must never expose
 * passwords, file paths, or stack traces in their messages.
 */
final class ReadinessCheck
{
    /**
     * @return array{ok:bool,message:string}
     */
    public static function database(): array
    {
        try {
            DB::connection()->getPdo();

            return ['ok' => true, 'message' => 'Database connection works.'];
        } catch (Throwable $e) {
            return ['ok' => false, 'message' => 'Database is unreachable.'];
        }
    }

    /**
     * @return array{ok:bool,message:string}
     */
    public static function redis(): array
    {
        try {
            $reply = Redis::connection()->ping();
            $ok = is_string($reply) ? str_contains(strtoupper($reply), 'PONG') : (bool) $reply;

            return $ok
                ? ['ok' => true, 'message' => 'Redis connection works.']
                : ['ok' => false, 'message' => 'Redis did not respond to ping.'];
        } catch (Throwable $e) {
            return ['ok' => false, 'message' => 'Redis is unreachable.'];
        }
    }

    /**
     * @return array{ok:bool,message:string}
     */
    public static function storageWritable(): array
    {
        try {
            $disk = Storage::disk('local');
            $probe = 'readiness/'.uniqid('probe_', true).'.txt';
            $disk->put($probe, 'ok');
            $disk->delete($probe);

            return ['ok' => true, 'message' => 'Local storage is writable.'];
        } catch (Throwable $e) {
            return ['ok' => false, 'message' => 'Local storage is not writable.'];
        }
    }

    /**
     * @return array<string,array{ok:bool,message:string}>
     */
    public static function all(): array
    {
        return [
            'database' => self::database(),
            'redis' => self::redis(),
            'storage' => self::storageWritable(),
        ];
    }
}
