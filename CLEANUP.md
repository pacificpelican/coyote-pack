# Session Cleanup Documentation

## Overview

The session cleanup system removes expired PHP session files from `/data/sessions/` to prevent unbounded disk usage. It's designed to be non-performance-impacting and can run on a schedule.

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

### 2. **API Endpoint**

Call the HTTP endpoint (useful for health checks or manual triggers):

```
GET /api/index.php?a=cleanup-sessions[&maxAge=86400]
```

**Parameters:**
- `maxAge` (optional): Query parameter, default 86400
- Valid range: 60 to 31,536,000 seconds

**Response:**
```json
{
  "ok": true,
  "cleaned": 42,
  "errors": []
}
```

## Automation with Cron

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
- **Safe**: Only deletes files, doesn't interrupt active sessions
- **Logged**: Returns count of files removed and any errors
- **Configurable**: Adjust age threshold per execution
- **Non-blocking**: Runs independently with no session locking
- **Error-tolerant**: Reports errors but doesn't stop on individual failures

## Implementation Details

- **SessionCleaner** class: Core cleanup logic in `src/SessionCleaner.php`
- **CLI entry point**: `cleanup-sessions.php` in root directory
- **API integration**: Added `cleanup-sessions` action to `/public/api/index.php`

## Security Notes

The API endpoint has no authentication; consider:
- Restricting access via `.htaccess` or firewall rules
- Using a cron job instead (automatically authenticated)
- Adding HTTP auth if exposed to the internet
- Logging cleanup operations in your app

## Recommended Schedule

- **Development**: Run manually as needed
- **Staging/Production**: Daily at off-peak hours (2 AM recommended)
- **High-traffic sites**: Every 4-6 hours with a 48-72 hour age threshold
