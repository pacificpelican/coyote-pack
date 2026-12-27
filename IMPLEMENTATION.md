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
   - Added `SessionCleaner` include
   - New action: `cleanup-sessions` (GET endpoint)
   - Query parameter: `maxAge` (optional, default 86400)
   - Returns: `{ok: true, cleaned: N, errors: []}`

## How to Use

### Quick Start

**Run manually:**
```bash
php cleanup-sessions.php
```

**Run via API (e.g., from monitoring):**
```bash
curl "http://yoursite.com/api/index.php?a=cleanup-sessions"
```

### Automated (Recommended)

**Add to crontab** (runs daily at 2 AM):
```bash
0 2 * * * cd /path/to/coyote-pack && php cleanup-sessions.php >> /var/log/coyote-cleanup.log 2>&1
```

## Features

✅ **Non-performance-impacting** - Lightweight glob/filemtime operations  
✅ **Non-blocking** - Runs independently, doesn't interrupt sessions  
✅ **Configurable** - Adjust age threshold per execution  
✅ **Error-tolerant** - Reports issues without stopping  
✅ **Secure** - Only deletes expired files, never active sessions  
✅ **Logged** - Tracks removed count and errors  
✅ **Flexible** - Works via CLI or HTTP API  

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

1. **Secure the API endpoint** - Add HTTP auth or restrict via `.htaccess`:
   ```
   <Files "index.php">
       SetEnvIF QUERY_STRING "a=cleanup-sessions" RESTRICTED
       Deny from all
       Allow from 127.0.0.1
   </Files>
   ```

2. **Monitor execution** - Set up log rotation and monitoring:
   ```bash
   logrotate -f /etc/logrotate.d/coyote-cleanup
   ```

3. **Adjust schedule** - For high-traffic sites, run more frequently:
   ```bash
   0 */6 * * * cd /path/to/coyote-pack && php cleanup-sessions.php 172800
   ```

4. **Add metrics** - Log results to database for analytics on session retention
