SonicMail Installer

Manual installation steps (for buyers):

1. Upload the `modules/sonicmail` folder into your Perfex `modules/` directory.
2. Ensure the webserver user has write permissions on application/cache/ and modules/sonicmail/migrations if used.
3. Go to Perfex Admin -> Setup -> Modules and activate SonicMail.
4. Run database migrations automatically or manually by including migrations/001_create_tables.php
5. Configure a system cron to run the queue processor:
   wget -q -O - "https://yourperfexdomain.com/admin/sonicmail/cron/send" >/dev/null 2>&1
6. For IMAP inbox fetching, create a cron to call the mailbox fetcher once per 5 minutes (when implemented).
