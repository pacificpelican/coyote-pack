# Session Cleanup Implementation Summary

## What Was Added

A lightweight, non-blocking session cleanup system for Coyote Pack that removes expired PHP session files from `/data/sessions/`.

### New Files

1. **[src/SessionCleaner.php](src/SessionCleaner.php)** - Core cleanup class
   - `cleanup(int $maxAge)` method removes sessions older than specified age
   - Returns summary with count of removed files and any errors
   - Uses glob and filemtime (no database queries, minimal overhead)

2. **[cleanup-sessions.php](cleanup-sessions.php)** - CLI entry point
   - Executable from command line or cron
   - Optional parameter: session max age in seconds (default: 86400 = 24 hours)
   - Logs output with timestamps
   - Exit codes: 0 = success, 1 = error

3. **[CLEANUP.md](CLEANUP.md)** - Full documentation
   - Usage instructions for both CLI and API
   - Cron setup examples
   - Configuration guidance

### Modified Files

1. **[public/api/index.php](public/api/index.php)**
   - Sets the PHP session garbage-collection lifetime to 24 hours
   - Forces PHP session garbage collection on approximately 1 out of 100 requests
   - Does not expose a public cleanup endpoint

## How to Use

### Quick Start

**Run manually:**
```bash
php cleanup-sessions.php
```

### Automated (Recommended)

**Add to crontab** (runs daily at 2 AM):
```bash
0 2 * * * cd /path/to/coyote-pack && php cleanup-sessions.php >> /var/log/coyote-cleanup.log 2>&1
```

## Features

✅ **Automatic fallback** - Approximately 1% of requests force native PHP GC
✅ **Low overhead** - Expensive session scanning happens infrequently
✅ **Configurable** - CLI age threshold remains adjustable per execution
✅ **Error-tolerant** - CLI reports issues without stopping
✅ **Secure** - Cleanup is not exposed as an unauthenticated API action
✅ **Logged** - CLI tracks removed count and errors
✅ **Flexible** - Works automatically or through CLI/cron

## Configuration

No config changes needed. The system uses:
- Session directory: `/data/sessions/` (auto-detected)
- Default retention: 24 hours
- Validation: 60 seconds to 1 year per execution

## Example Output

**CLI execution:**
```
[2026-12-27 11:32:48] Cleaned 12 expired session(s)
```

**API response:**
```json
{
  "ok": true,
  "cleaned": 12,
  "errors": []
}
```

## Testing

All files validated:
```
✓ src/SessionCleaner.php - No syntax errors
✓ cleanup-sessions.php - No syntax errors
✓ public/api/index.php - No syntax errors
✓ SessionCleaner class - Functional test passed
```

## Next Steps (Optional)

Consider these enhancements for production:

1. **Monitor execution** - Set up log rotation and monitoring:
   ```bash
   logrotate -f /etc/logrotate.d/coyote-cleanup
   ```

2. **Adjust schedule** - For high-traffic sites, run more frequently:
   ```bash
   0 */6 * * * cd /path/to/coyote-pack && php cleanup-sessions.php 172800
   ```

3. **Add metrics** - Log results to database for analytics on session retention
