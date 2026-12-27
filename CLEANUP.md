# Session Cleanup Documentation

## Overview

The application uses PHP's session garbage collection to remove expired files from `/data/sessions/`. Sessions are retained for 24 hours. Normal PHP garbage collection remains enabled, and the API also forces a collection on approximately 1 out of every 100 requests so cleanup continues even when the runtime's default GC probability is ineffective.

## Usage

### 1. **CLI Script** (Recommended for cron)

Run the CLI script directly:

```bash
php cleanup-sessions.php [maxAge]
```

**Parameters:**
- `maxAge` (optional): Session max age in seconds. Default: 86400 (24 hours)
- Valid range: 60 to 31,536,000 seconds

**Example:**
```bash
# Clean sessions older than 24 hours
php cleanup-sessions.php

# Clean sessions older than 7 days
php cleanup-sessions.php 604800

# Clean sessions older than 1 hour
php cleanup-sessions.php 3600
```

**Exit codes:**
- `0`: Success (cleaned or nothing to clean)
- `1`: Error (see stderr output)

## 2. Automation with Cron

Add to your crontab to run daily at 2 AM:

```bash
0 2 * * * cd /path/to/coyote-pack && php cleanup-sessions.php >> /var/log/coyote-cleanup.log 2>&1
```

Or to run weekly:

```bash
0 2 * * 0 cd /path/to/coyote-pack && php cleanup-sessions.php 604800 >> /var/log/coyote-cleanup.log 2>&1
```

## Features

- **Lightweight**: Uses glob and filemtime; no database queries
- **Safe**: Uses PHP's active session handler for automatic cleanup
- **Logged**: Returns count of files removed and any errors
- **Configurable**: Adjust age threshold per execution
- **Automatic fallback**: Forces PHP garbage collection on approximately 1% of API requests
- **Error-tolerant**: Reports errors but doesn't stop on individual failures

## Implementation Details

- **SessionCleaner** class: Core cleanup logic in `src/SessionCleaner.php`
- **CLI entry point**: `cleanup-sessions.php` in root directory
- **Automatic cleanup**: `/public/api/index.php` sets a 24-hour lifetime and periodically calls `session_gc()`

## Security Notes

- Cleanup is not exposed through an HTTP action.
- The root-level CLI script is not included in the public web directory.
- Use cron with the web-server user if additional scheduled cleanup is desired.

## Recommended Schedule

- **Development**: Automatic request-based cleanup is normally sufficient
- **Staging/Production**: Automatic cleanup with an optional daily cron run
- **High-traffic sites**: Every 4-6 hours with a 48-72 hour age threshold
