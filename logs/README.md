# Logs Directory

This directory stores application logs for debugging purposes.

## M-PESA Callback Logs

When M-PESA payments are processed, callback data is logged here:
- File: `mpesa_callback.log`
- Format: Timestamped JSON responses

## Security

- This directory is protected by `.htaccess`
- Web access is denied
- Only server-side scripts can write here

## Maintenance

Regularly clean old logs to save disk space.
