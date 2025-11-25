SonicMail User Manual (Summary)

Overview:
SonicMail adds Email Marketing and Email Management capabilities into Perfex CRM.

Quick Start:
- Activate module from Admin -> Setup -> Modules
- Create an SMTP account under Settings -> SonicMail -> SMTP Accounts
- Create an email template under SonicMail -> Templates
- Create a campaign, pick template, select recipients (leads/customers), then Save -> Schedule or Send.

Cron Jobs:
- Queue sender (recommended every 1-5 minutes)
- Mailbox fetcher (every 1-5 minutes for active mailboxes)
- Automation runner (every 1 minute recommended)

Support & Troubleshooting:
- Ensure SPF/DKIM configured on your sending domain for deliverability.
- If emails fail, check /application/logs/ for email debug output.
