#!/usr/bin/env php
<?php
declare(strict_types=1);

/**
 * Session cleanup CLI script.
 * Usage: php cleanup-sessions.php [maxAge]
 *   maxAge: Maximum session age in seconds (default: 86400 = 24 hours)
 * 
 * Suitable for cron:
 *   0 2 * * * php /path/to/cleanup-sessions.php >> /var/log/coyote-cleanup.log 2>&1
 */

require __DIR__ . '/src/SessionCleaner.php';

$maxAge = (int)($argv[1] ?? 86400);

if ($maxAge < 60 || $maxAge > 31536000) {
    fprintf(STDERR, "Error: maxAge must be 60 to 31536000 seconds\n");
    exit(1);
}

$root = __DIR__;
$sessionDir = $root . '/data/sessions';

if (!is_dir($sessionDir)) {
    fprintf(STDERR, "Warning: Session directory does not exist: $sessionDir\n");
    exit(0);
}

$cleaner = new SessionCleaner($sessionDir);
$result = $cleaner->cleanup($maxAge);

$timestamp = gmdate('Y-m-d H:i:s');
printf("[%s] Cleaned %d expired session(s)\n", $timestamp, $result['removed']);

if (!empty($result['errors'])) {
    foreach ($result['errors'] as $error) {
        fprintf(STDERR, "[%s] Warning: %s\n", $timestamp, $error);
    }
}

exit($result['removed'] > 0 || empty($result['errors']) ? 0 : 1);
