<?php

namespace App\Libraries;

class SatusehatRequestMetrics
{
    public static function initialize(string $environment): bool
    {
        $directory = WRITEPATH . 'logs';
        if (! is_dir($directory) && ! @mkdir($directory, 0775, true) && ! is_dir($directory)) {
            log_message('error', 'Folder metrik SATUSEHAT gagal dibuat.');
            return false;
        }

        $file = @fopen(self::path($environment, time()), 'ab');
        if ($file === false) {
            log_message('error', 'File metrik SATUSEHAT gagal dibuat. Periksa izin writable/logs.');
            return false;
        }

        fclose($file);
        return true;
    }

    public static function record(string $environment, int $startedAt, bool $oauth, int $status, string $source = 'Unknown'): void
    {
        $file = self::path($environment, $startedAt);
        $source = preg_match('/\A[A-Za-z]+:[A-Za-z]+(?::[A-Za-z]+(?:\+[A-Za-z]+)*)?\z/', $source) ? $source : 'Unknown';
        $line = sprintf("%d %d %d %s\n", $startedAt, $oauth, $status, $source);
        $stream = @fopen($file, 'c+b');
        if ($stream === false) {
            log_message('error', 'Metrik permintaan SATUSEHAT gagal dicatat.');
            return;
        }

        $written = false;
        if (flock($stream, LOCK_EX)) {
            $stat = fstat($stream);
            $hour = intdiv($startedAt, 3600) * 3600;
            if ($stat !== false && ($stat['mtime'] >= $hour || ftruncate($stream, 0)) && fseek($stream, 0, SEEK_END) === 0) {
                $written = fwrite($stream, $line) === strlen($line) && fflush($stream);
            }
            flock($stream, LOCK_UN);
        }
        fclose($stream);

        if (! $written) {
            log_message('error', 'Metrik permintaan SATUSEHAT gagal dicatat.');
        }
    }

    public static function summarize(string $environment, int $start, int $end): array
    {
        $minutes = [];
        $available = self::initialize($environment);
        $rollingHits = 0;
        $firstHour = intdiv($start, 3600) * 3600;

        for ($hour = $firstHour; $hour <= $end; $hour += 3600) {
            $path = self::path($environment, $hour);
            if (! is_file($path)) {
                continue;
            }

            $file = @fopen($path, 'rb');
            if ($file === false) {
                $available = false;
                continue;
            }

            if (! flock($file, LOCK_SH)) {
                fclose($file);
                $available = false;
                continue;
            }

            while (($line = fgets($file)) !== false) {
                if (! preg_match('/\A(\d+) ([01]) (\d+)(?: ([A-Za-z:+]+))?\s*\z/', $line, $parts)) {
                    $available = false;
                    continue;
                }

                $time = (int) $parts[1];
                $oauth = (int) $parts[2];
                $status = (int) $parts[3];
                $source = $parts[4] ?? 'Unknown';
                if ($time < $start || $time > $end) {
                    continue;
                }

                $minute = intdiv($time, 60) * 60;
                $minutes[$minute] ??= ['hits' => 0, 'fhir429' => 0, 'oauth429' => 0, 'sources' => []];
                if ($oauth === 0) {
                    $minutes[$minute]['hits']++;
                    $minutes[$minute]['sources'][$source] = ($minutes[$minute]['sources'][$source] ?? 0) + 1;
                    $rollingHits += $time > $end - 60 ? 1 : 0;
                }

                if ($status === 429) {
                    $minutes[$minute][$oauth === 1 ? 'oauth429' : 'fhir429']++;
                }
            }

            flock($file, LOCK_UN);
            fclose($file);
        }

        return ['minutes' => $minutes, 'available' => $available, 'rollingHits' => $rollingHits];
    }

    private static function path(string $environment, int $time): string
    {
        return WRITEPATH . 'logs/satusehat-http-' . hash('sha256', $environment) . '-' . gmdate('H', $time) . '.log';
    }
}
