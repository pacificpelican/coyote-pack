<?php
declare(strict_types=1);

/** Lightweight session garbage collection for PHP flat-file sessions. */
final class SessionCleaner
{
    public function __construct(private string $sessionDir)
    {
    }

    /**
     * Remove expired PHP session files.
     * @param int $maxAge Maximum session age in seconds (default 24 hours). PHP default is 1440 (24 mins).
     * @return array Summary with 'removed' count and 'errors' list.
     */
    public function cleanup(int $maxAge = 86400): array
    {
        if (!is_dir($this->sessionDir)) {
            return ['removed' => 0, 'errors' => [], 'skipped' => 'Directory does not exist'];
        }

        $now = time();
        $removed = 0;
        $errors = [];

        $pattern = $this->sessionDir . '/sess_*';
        foreach (glob($pattern, GLOB_NOSORT) as $file) {
            if (!is_file($file)) {
                continue;
            }
            $mtime = @filemtime($file);
            if ($mtime === false) {
                $errors[] = "Could not read mtime: $file";
                continue;
            }
            if ($now - $mtime >= $maxAge) {
                if (@unlink($file)) {
                    $removed++;
                } else {
                    $errors[] = "Could not delete: $file";
                }
            }
        }

        return ['removed' => $removed, 'errors' => $errors];
    }
}
