#!/bin/bash
# Sample cron job setup for Coyote Pack session cleanup
# Save this as /etc/cron.d/coyote-cleanup or add to your crontab with 'crontab -e'

# Daily cleanup at 2 AM - removes sessions older than 24 hours
0 2 * * * www-data cd /var/www/coyote-pack && php cleanup-sessions.php >> /var/log/coyote-cleanup.log 2>&1

# Alternative: Run twice daily (2 AM and 2 PM)
# 0 2,14 * * * www-data cd /var/www/coyote-pack && php cleanup-sessions.php >> /var/log/coyote-cleanup.log 2>&1

# Alternative: Run every 6 hours with 72-hour session retention
# 0 */6 * * * www-data cd /var/www/coyote-pack && php cleanup-sessions.php 259200 >> /var/log/coyote-cleanup.log 2>&1

# Note: Replace 'www-data' with your web server user (apache, nginx, etc.)
# Note: Replace '/var/www/coyote-pack' with your actual installation path
# Note: Adjust log path as needed for your system
# Note: Make sure cleanup-sessions.php is executable: chmod +x cleanup-sessions.php

# MANUAL TESTING
# Run from command line to verify:
#   php /var/www/coyote-pack/cleanup-sessions.php
#   php /var/www/coyote-pack/cleanup-sessions.php 3600  # 1 hour threshold
#   php /var/www/coyote-pack/cleanup-sessions.php 604800  # 7 days threshold

# MONITORING (Optional)
# Add to logrotate config to rotate cleanup logs:
# /var/log/coyote-cleanup.log {
#     daily
#     rotate 30
#     compress
#     delaycompress
#     missingok
#     notifempty
# }

# API ALTERNATIVE (if cron is unavailable)
# Schedule a curl call instead:
#   curl -s "https://yoursite.com/api/index.php?a=cleanup-sessions"
# This can be done via external monitoring services or CI/CD pipelines
