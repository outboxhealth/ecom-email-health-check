=== Email Health Check & Log for WooCommerce – SPF, DKIM, DMARC & Alerts ===
Contributors: engahmeds3ed
Tags: woocommerce, email log, deliverability, dkim, dmarc
Requires at least: 5.0
Requires PHP: 7.4
Tested up to: 7.2
Stable tag: 1.13.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Email log, SPF/DKIM/DMARC checks and failure alerts. Find out why WooCommerce order emails go to spam or never arrive.

== Description ==

**WooCommerce emails not sending, or going to spam? Find out why, and fix it.**

Email Health Check looks at how your WordPress or WooCommerce site sends email and tells you what is wrong in plain language: SPF, DKIM and DMARC problems, mail sent through plain PHP mail, a blacklisted server IP, missing reverse DNS, order emails that are switched off or stuck behind unpaid orders, and more. It also keeps an email log of what your site sends. It is free, needs no account, and sends no email content or personal data to any service. The only outside lookups involving your server are DNS queries: a server IP blacklist check and a reverse DNS (PTR) check of its IP address, which run only when your site sends mail directly from your server, and, when a "How to fix this" panel is shown, a reverse DNS lookup of your server's IP address and a name server lookup of your sending domain, to name your host and DNS provider (see External services).

= What it does not do =

* It is **not an SMTP plugin** and does not send your email for you. It works next to whichever plugin or mail service you already use.
* **The email log does not see every email.** Mail that skips WordPress's `wp_mail()` function, or that another plugin takes over before WordPress sends it, may not appear in the email log.
* **No account, no upsell banners or nags, no tracking and no analytics.** It makes no HTTP requests of its own and sends nothing to the plugin's authors; the only outside lookups are the DNS queries described under External services. The only prompt it ever shows is one dismissible request for a review, on its own screens, to administrators only, and only after a test email went through or a report came back with at least one passing check and no failures or warnings, at least a day after install.
* **Only plain text links, and only two kinds:** one small link, "Follow the Pro plan", to a waiting list page for a possible future Pro version (in the footer of its own screen and on its row in the Plugins list), and a plain text link to a guide on outboxhealth.com in the "How to fix this" panel of a failing or warning SPF, DKIM or DMARC check. The plugin never requests anything for them and sends nothing; they can be hidden with the `ecehc_show_pro_link` and `ecehc_show_guide_links` filters. Nothing in this free plugin is removed or locked.
* **Nothing bundled:** no third-party libraries, fonts or scripts, only the plugin's own code.

= What data it touches =

* **The checks** read your site's own settings and look up the public DNS records of your sending domain through your server's own DNS resolver. The lookups that involve your server are the IP blacklist check and the reverse DNS (PTR) check of its IP address, which run only when your site sends mail directly from your server, and, whichever SMTP plugin you use, the host and DNS provider lookups that run only when a "How to fix this" panel is shown (see External services).
* **The email log** keeps the time, source, status, WooCommerce email type, the order number for WooCommerce order emails, the recipient's domain, a partly hidden address such as j***@example.com and an error message with addresses hidden. Never the subject or the message. It is kept for 7 days by default (choose 1, 3 or 7), can be turned off or cleared, and is removed when you uninstall the plugin.
* **The Emails for this order panel** reads the order's status, completion time, whether it has a billing email and whether the Completed order email is enabled for it, and looks once in the plugin's own email log, to say when a Completed order email is missing from the log. None of this is stored again or sent anywhere.
* **A stored flag** records, as a timestamp in one option, that a report once came back with at least one passing check and no failures or warnings. It is used only to decide when to show the review request and is never sent anywhere.
* **A test email** goes only to the address you type (or the site admin address if you leave it blank).
* Nothing is sent to the plugin's authors.

= Diagnose =

* **Email Health Report:** one page with a Pass, Warning or Fail status for each check. The page opens at once and the checks (including the DNS lookups) run in the background, so slow DNS never holds it up.
* **Getting-started checklist:** a short checklist for new installs (send a test email, fix the top failing check, look at the Email Log) that ticks itself off and can be hidden.
* **"Fix this first" summary:** the top of the report names the one check to fix first (failures before warnings, never a "Not checked" result) with a plain-language next step and a link to its "How to fix this" panel. When every check passes it says so. When the report loads in the background, the summary is also announced to screen readers.
* **Sending test:** send a test email to your own address or to any inbox you want to try (for example Gmail or Outlook), with an optional subject. The result shows right away, with the error if it failed.
* **Error hints:** for a few common errors (sign-in refused, cannot connect, PHP mail function, expired or revoked token or secret), the failed test notice and the Email Log add one suggested next step under the error. It does not know every error, and an unrecognised one gets no hint. The hint is worked out on your site when the page is shown. A mail plugin that does not report its errors through WordPress gets no hint, and neither may an error that was translated into a different language from the one you are viewing it in.
* **Copy support report:** a plain-text summary of your setup (versions, domains, check results, the detected mail provider, recent email counts and, if the blacklist check ran, your server IP address) to paste into a support ticket, with no passwords, message contents or full email addresses. Review it before posting it publicly.
* **SMTP / mail service:** warns when mail goes out through plain PHP mail, and names the plugin that handles your outgoing email when it finds one.
* **Sender address, SPF, DKIM and DMARC:** checked for the domain you actually send from, since that is what receivers verify.
* **Server IP blacklists:** when you send straight from your server (no SMTP service), your IP is looked up on the free DroneBL and PSBL lists.
* **Reverse DNS (PTR):** when you send straight from your server, its IP address needs a reverse DNS record that resolves back to the same address, which Gmail and Yahoo expect. Your server's own DNS resolver is asked for it; only your host can change it.
* **WooCommerce email setup:** flags turned-off key emails, a missing new-order recipient, an invalid From address and outdated theme overrides of WooCommerce email templates. It only reads your settings.
* **"WooCommerce emails not arriving?" panel (WooCommerce):** combines the results below and the last 7 days of the Email Log into the most likely cause and one next step: a broken WooCommerce email setting, recent failed WooCommerce emails, turned-off emails, unpaid orders, no mail service, a From address problem, missing DNS records or a blacklisted server. It says "most likely" because the checks cannot see inside a mailbox. It makes no requests of its own and stores nothing.
* **Unpaid orders (WooCommerce):** warns when many orders are stuck in "Pending payment" or "Failed". WooCommerce sends no order emails for those, so the real problem may be your payment gateway. Only order counts are read.

= Email log and failure alerts =

* **Email Log and statistics:** emails your site sends through WordPress's `wp_mail()` function (WooCommerce, other plugins and WordPress itself) with its source, WooCommerce email type, status and error. For WooCommerce order emails the list also shows the order number, linked to the order for users who can open it (a dash if there is no order or WooCommerce cannot load it). Filter by source, status and WooCommerce email type, and see accepted and failed counts for the last 24 hours and 7 days. Only a partly hidden recipient address is stored, never the message. The recipient column comes from the To field only: Cc and Bcc are not recorded there, so the log cannot show whether a copy was included. You can shorten the retention, turn logging off or clear the log.
* **Emails for this order (WooCommerce):** a read-only panel on the order screen (classic and High-Performance Order Storage) that lists the emails logged for that order, newest first, with time, email type, partly hidden recipient, status and error. Shown only to administrators (users with the `manage_options` capability, which WooCommerce's Shop manager role does not have by default) while the email log is on. It lists up to the newest 20 emails for the order. Only emails sent after the panel was added are listed, and only for as long as the log keeps them. For an order marked Completed, it also says when the Completed order email is missing from the log although earlier ones were logged. That is a pointer to check, not proof the email was not sent. It makes no requests and stores only the order number in the existing log.
* **Failure alerts in wp-admin:** an "Email Health" dashboard widget and a Site Health test warn you when many emails fail, without needing email to work.
* **Site Health integration:** the same checks appear under Tools > Site Health. If the Email Log is on and another plugin or file has replaced WordPress's `wp_mail()` function, Site Health also says so, among the passed tests, because that mail may be missing from the log. It does not detect other ways mail can bypass the log.

= Fix =

* **"How to fix this" panels:** failing and warning SPF, DKIM, DMARC and Reverse DNS (PTR) checks show a "How to fix this" panel; for SPF and DMARC it includes a copy-paste DNS record where your provider documents one, for DKIM it says where to generate the record, and all three link to the provider's setup guide where there is one.
* **Detected hosting:** the panel names your web host when it recognises it (WP Engine, Kinsta, Pantheon, Flywheel, GoDaddy and WordPress.com from the host's own settings; SiteGround and Cloudways when the server's reverse DNS names them) and adds a short note on sending mail and editing DNS there. The note can be hidden if it is not your host.
* **DNS hosted at:** the panel names the DNS provider of your sending domain when its name servers are recognised (Cloudflare, GoDaddy, Namecheap, Squarespace, Amazon Route 53, Wix, WordPress.com, Hostinger, Bluehost, DigitalOcean), with a note on where records are edited and, for most, a link to the provider's own guide. When the DNS provider and your web host are the same company, one combined "Hosting and DNS" note is shown.

= WP-CLI =

* `wp ehc check` runs all checks (add `--format=json` for scripts). It exits with status 1 when any check fails. The server IP blacklist and reverse DNS checks need a web request, so from the command line they are skipped unless you set the IP with the `ecehc_server_ip` filter.
* `wp ehc log` lists recent logged emails (`--source`, `--status`, `--type`, `--limit`), and `wp ehc log --stats` shows accepted and failed counts for the last 24 hours and 7 days.

= For developers =

* The `ecehc_checks_completed` action fires after every run of the checks, with the results of each check. Together with the `ecehc_email_logged` action and the `ecehc_checks` filter and others, the hooks and the `ecehc_run_checks()` function are documented with a stability promise in `docs/extending.md` in the plugin's GitHub repository.

= Works with =

The plugin identifies the provider from the settings of WP Mail SMTP, FluentSMTP and Post SMTP, and gives setup guidance for SendGrid, Mailgun, Brevo, Postmark, Amazon SES, SparkPost, Mailjet, Elastic Email, Google Workspace and Microsoft 365. It also works with any other SMTP plugin, or with none.

WooCommerce is a trademark of Automattic Inc. This plugin is independent and is not affiliated with or endorsed by WooCommerce or Automattic.

== Installation ==

### Via WordPress Dashboard
1. Go to `Plugins > Add New` in your WordPress dashboard.
2. Search for "Email Health Check".
3. Click "Install Now" and then "Activate".

### Manual Installation
1. Download the plugin from the [WordPress.org Plugin Repository](https://wordpress.org/plugins/ecom-email-health-check/).
2. Unzip the file and upload the `ecom-email-health-check` folder to your `/wp-content/plugins/` directory.
3. Activate the plugin through the 'Plugins' menu in WordPress.

== Frequently Asked Questions ==

= Why are my WooCommerce emails not sending, or going to spam? =
The usual causes, all of which the Health Report checks:

* the site sends through plain PHP mail instead of an SMTP service;
* the SPF, DKIM or DMARC records for your From address are missing or wrong;
* the From address does not match your domain;
* the server's IP address is on a blacklist;
* the WooCommerce email is switched off or has no recipient;
* the order is stuck in "Pending payment", which sends no order email.

For SPF, DKIM and DMARC the report shows how to fix it for common mail providers. The Email Log then shows whether your emails are being accepted or failing.

= What problem does this plugin solve? =
Many hosting providers have poor email delivery configurations that can silently fail, leaving you and your customers in the dark. This plugin diagnoses those issues so you can address them.

= What does the plugin check? =
It checks for common issues like email sending failures, mail sent through plain PHP mail instead of SMTP, sender address misconfigurations, missing or incomplete SPF, DKIM and DMARC records, and (for WooCommerce stores) many orders stuck in "Pending payment".

= Do I need an SMTP plugin? =
Not to use this plugin. But if the report warns that your site sends through plain PHP mail, an SMTP plugin or a transactional email service is the usual fix, because authenticated email is far less likely to land in spam.

= What does "Not checked" mean? =
The plugin could not reach a conclusion, so it does not call it a failure. The most common case is DKIM: the key can only be found under a few common selector names, and many providers use their own. Check your provider's DNS instructions, or an online DKIM checker, to be sure.

= Why does the log say "Accepted" and not "Delivered"? =
WordPress can only tell that your mail system took the email without an error. Whether it reached the inbox depends on the receiving server, which this plugin cannot see.

= Which WordPress version does the Email Log need, and how much does it show? =
The plugin runs on WordPress 5.0 or newer, but the Email Log needs WordPress 5.9 or newer. On older versions nothing is logged, so there are no failure alerts and no "Emails for this order" panel. The Email Log tab lists up to the newest 100 emails that match your filters, 20 per page, and the order panel up to the newest 20 for that order, so an older entry can still be in the log without being listed.

= Can I get an alert by email or Slack when emails fail? =
No. Failure alerts appear only inside wp-admin: the "Email Health" dashboard widget for administrators and the "Recent email failures" test in Tools > Site Health. The plugin sends no alert email or message. Both need the Email Log to be on, and both flag a problem when, in the last 24 hours, at least 3 emails failed and failures are at least 10% of the logged emails. Developers can change these numbers with the `ecehc_alert_min_failures` and `ecehc_alert_min_rate` filters.

= Does the plugin's own test email appear in the log? =
Yes, while the Email Log is on. A test sent from the Health Report is logged like other emails, normally with this plugin's name as its source, and it counts in the accepted and failed numbers. As with any email, it may not appear if another plugin takes it over before WordPress sends it.

= Does it work without WooCommerce? =
Yes. The report, the email log and the alerts work on any WordPress site. The WooCommerce-specific parts (email types and the unpaid orders check) appear only when WooCommerce is active.

= How do I send a test WooCommerce email? =
Recent versions of WooCommerce have this built in: go to WooCommerce > Settings > Emails, pick an email and use its preview to send yourself a test copy. It uses your real From address and mail setup, and the Health Report has a button that opens that screen. While the email log is on, the test appears in the Email Log tab as a WooCommerce email.

= How does the plugin detect my SMTP plugin? =
It briefly runs the mail-configuration hooks (`phpmailer_init`) that other plugins register, on a temporary object that never sends anything, to see which ones switch WordPress to SMTP. This stays on your site: no data is sent to any external service. The result is saved for up to 12 hours, and the "Re-check" button refreshes it.

= Does the plugin store personal data? =
The Email Log keeps, for a few days (7 by default), the time of each email, which plugin sent it, its WooCommerce email type, the order number for WooCommerce order emails, whether it was accepted or failed, the recipient's email domain and a partly hidden address such as j***@example.com, and an error message with any addresses hidden. The order is shown only to administrators: in the Emails for this order panel on the order screen, and in the Order column of the Email Log tab. It never stores the message, its subject or a full email address. You can turn logging off, shorten the retention or clear the log in the Email Log tab. A suggestion for your privacy policy is added under Settings > Privacy.

= Does the email log slow down my site? =
Each email causes one small database insert. Entries older than the retention period (7 days by default) are deleted by a daily cleanup, which also trims the log to the newest 5,000 entries (developers can change this with the `ecehc_log_max_rows` filter). Between cleanups the log can briefly be larger. The Health Report opens at once and runs its checks, including the DNS lookups, in the background on the plugin's own screen. The same checks also run when you open Tools > Site Health or use WP-CLI.

= Can the email log stop or change my emails? =
Logging only observes. The hooks it uses (the `wp_mail` filter, `pre_wp_mail`, and WooCommerce's mail callback filter) hand back exactly what they receive, so this plugin does not change the subject, recipients, headers or attachments. Each email causes one small database insert, with no extra web request. If writing the log entry fails, the error is swallowed and the email is sent anyway. These points are covered by automated tests in the plugin's GitHub repository. Mail that skips WordPress's `wp_mail()` function, or that another plugin takes over before WordPress sends it, may not appear in the email log.

= What is removed when I uninstall the plugin? =
Deleting the plugin from the Plugins screen removes everything it stored: the email log table (`{prefix}ecehc_email_log`), its settings and schema version, the last test email result, the install date, the flag that a report once passed, the getting-started checklist flag, the cached lookups (SMTP detection, server IP blacklist, plugin names, log statistics, the detected host and the DNS provider), the daily log cleanup event, and the per-user records of the review request and the checklist. On a multisite network all of this is removed for every site (the per-user records are network-wide). The short-lived limits for test emails (transients) are removed too. If your site uses a persistent object cache, uninstall does not remove those limits; they expire on their own within 5 minutes. Deactivating the plugin does not remove anything.

= Does the plugin show ads, upsells or notices? =
No ads, no upsell banners and no tracking. There are exactly three things: one plain text link, "Follow the Pro plan", in the footer of the plugin's own screen and on its row in the Plugins list (hide it by returning false from the `ecehc_show_pro_link` filter), a plain text guide link in the "How to fix this" panel of a failing or warning SPF, DKIM or DMARC check (hide it by returning false from the `ecehc_show_guide_links` filter), and one dismissible request for a review, shown only to administrators, only on the plugin's own screens, and only after a test email went through or a report came back with at least one passing check and no failures or warnings, at least a day after install. "Maybe later" hides it for 30 days and works at most twice; "Done" hides it for good.

= Can I help translate the plugin? =
Yes, and thank you. Translations are done by the community on translate.wordpress.org: https://translate.wordpress.org/projects/wp-plugins/ecom-email-health-check/ . The plugin's texts can be translated, except the plain-text support report and the WP-CLI output, which stay in English on purpose. A draft Arabic translation is kept in the plugin's GitHub repository; it still needs a native speaker to review it and a translation editor to import it.

= Where do I get support? =
Please use the plugin's support forum on WordPress.org: https://wordpress.org/support/plugin/ecom-email-health-check/

== Screenshots ==

1. The Health Report: each check with a Pass, Warning, Fail or Not checked status and a plain-language message, next to the test email form and the link to WooCommerce's own email preview.
2. A failing SPF check opened to its "How to fix this" panel, which shows a copy-paste DNS record and a link to your mail provider's official guide where one is documented.
3. The Email Log tab: accepted and failed counts for the last 24 hours and 7 days, the last failure, and breakdowns by source and by WooCommerce email type.
4. The latest emails list with time, source, WooCommerce email type, partly hidden recipient, status and error, filterable by source, status and WooCommerce email type.
5. The "Email Health" dashboard widget showing a "Needs attention" status, the last 24 hours' counts and the last failure, inside wp-admin.
6. The "Recent email failures" test in Tools > Site Health, so a problem shows up without opening the plugin.

== External services ==

The "Server IP Blacklists" check sends DNS queries to the public blacklists DroneBL and PSBL. This happens only when your site does not send email through an SMTP plugin or mail service, and only when the checks run (when you open the plugin's report or Tools > Site Health, or from a developer's `wp ehc check` command or code calling `ecehc_run_checks()`; from the command line the blacklist and PTR checks are skipped unless the IP is set with the `ecehc_server_ip` filter). The answer is saved for about 12 hours (about 1 hour after a failed lookup; the Re-check button and a changed IP address also trigger a new lookup). The queries go through your server's own DNS resolver.

* What is sent: a DNS query for your web server's public IPv4 address (written in reverse, for example `4.3.2.1.dnsbl.dronebl.org`). The lists' operators can see that address and the address of your DNS resolver. No other data is sent.
* DroneBL: https://dronebl.org/ (terms: https://dronebl.org/docs/howtouse)
* PSBL: https://psbl.org/ (usage: https://psbl.org/howto)

Spamhaus is intentionally not queried, because its free service is limited to low-volume non-commercial use. Developers can change the lists with the `ecehc_dnsbl_zones` filter.

The "Reverse DNS (PTR)" check asks your server's own DNS resolver for the reverse DNS record of your server's IP address, and then for the address of up to three host names it returns. This happens under the same conditions as the blacklist check, and nothing is saved by that check. The "Detected hosting" note in the fix panel makes the same reverse DNS lookup of your server's IP address, regardless of which SMTP plugin you use, but only when a "How to fix this" panel is shown and your host was not already recognised from its own settings. It saves your server's IP address and the first host name it returns (or an empty result) for about 6 hours, or 10 minutes after a failed lookup (a WordPress transient, removed on uninstall and when you click Re-check). The queries go to ordinary DNS servers, not to a service of ours: whoever runs the reverse DNS zone for your IP (normally your host) and the DNS servers of the returned host name can see the queried address and the address of your DNS resolver. No other data is sent. The "DNS hosted at" note in the same panel asks your server's own DNS resolver for the name servers (NS records) of the domain of your From address (the site's domain if there is none), and of its parent domains one at a time if it has none, never the top-level domain; no query is made for public mailbox domains such as gmail.com. It also happens only when a "How to fix this" panel is shown. It saves that domain and up to four name server host names (or an empty result) for about 6 hours, or 10 minutes after a failed lookup (a WordPress transient, removed on uninstall and when you click Re-check). The queries go to ordinary DNS servers, not to a service of ours: the DNS servers for your domain can see the queried name and the address of your DNS resolver. No other data is sent.

**Pro waiting list link (outboxhealth.com).** The plugin shows one plain text link, "Follow the Pro plan", to https://outboxhealth.com/waitlist/ in the footer of its own screen and on its row in the Plugins list. The plugin makes no request to that site and sends it no data. outboxhealth.com receives a visit only if you click the link, and is covered by its own privacy policy: https://outboxhealth.com/privacy/. To hide the link, return false from the `ecehc_show_pro_link` filter.

**Guide links (outboxhealth.com).** The "How to fix this" panel of a failing or warning SPF, DKIM or DMARC check shows a plain text link, "Plain-language guide (outboxhealth.com)", to a guide under https://outboxhealth.com/guides/. The plugin makes no request to that site and sends it no data. outboxhealth.com receives a visit only if you click the link, and is covered by its own privacy policy: https://outboxhealth.com/privacy/. To hide these links, return false from the `ecehc_show_guide_links` filter.

== Upgrade Notice ==

= 1.13.0 =
Site Health now says when another plugin or file has replaced WordPress's wp_mail() function, so the Email Log may miss mail. Also fixes the uninstall cleanup and clarifies the readme. No new requests, nothing new is stored, and no data leaves your site.

= 1.12.0 =
Adds a hint on the WooCommerce order screen when a Completed order email is missing from the log, and a note that Cc and Bcc are not recorded. No new requests, nothing new is stored, and no data leaves your site.

= 1.11.2 =
Clearer wording on what the Email Log can and cannot show. No code changes and no new requests; no data leaves your site.

= 1.11.1 =
Documentation and compatibility update, tested with WordPress 7.2. No code changes and no new requests; no data leaves your site.

= 1.11.0 =
The fix panel now names your web host and your DNS provider and says where to add records. It makes two more DNS lookups (your server's IP, your domain's name servers), only when a panel is shown, saved about 6 hours. Nothing is sent to us.

= 1.10.0 =
Adds a Reverse DNS (PTR) check, one extra DNS lookup of your server's IP when you send straight from your server, and plain text guide links in the fix panel of failing SPF, DKIM and DMARC checks. The plugin requests nothing for the links; hide them with a filter.

= 1.9.0 =
Adds an "Emails for this order" panel on WooCommerce orders and stores the order number in the email log (one database column is added automatically). The review request now appears only after something worked. No new requests; no data leaves your site.

= 1.8.0 =
Adds one plain text link, "Follow the Pro plan", on the plugin's own screen and its Plugins-list row. It can be hidden with a filter. No new settings, no new requests and no data leaves your site.

= 1.7.0 =
Adds a documented function for developers. No change for site owners: no new settings, no new requests and no data leaves your site.

= 1.6.0 =
Adds a "Fix this first" summary to the Health Report and a WooCommerce email diagnosis panel. No new settings, no new requests and no data leaves your site.

= 1.5.1 =
No change in how the plugin works. The description now says plainly what the plugin does not do and what data it touches, and the screenshots match the current screens.

= 1.5.0 =
The Health Report now opens at once and loads its checks in the background. You can send the test email to any address. Renamed to "Email Health Check & Log for WooCommerce". Adds an Arabic draft translation and WordPress and WooCommerce compatibility updates.

= 1.4.0 =
Fixes the SMTP / Mail Service check, which always passed since 1.3.0, so the server IP blacklist check runs again. Adds a WooCommerce email setup check, WP-CLI commands, a copy support report button, a getting-started checklist and WooCommerce HPOS compatibility.

= 1.3.0 =
Adds an Email Log tab with statistics and failure alerts, plus a server IP blacklist check. The log needs WordPress 5.9+, adds one small database table and stores only a partly hidden recipient, never the message. Turn it off or clear it any time.

= 1.2.0 =
Adds an SMTP / mail service check, a Site Health test, fix guidance for SPF, DKIM and DMARC, and an unpaid orders check. These checks now use your From address domain, and a different From domain is a warning, not a failure.

= 1.1.1 =
Adds DKIM and DMARC checks and smarter SPF validation. Removes links to a discontinued website.

= 1.1.0 =
The health report no longer sends an email each time it loads. Send a test email to see the "Basic Email Functionality" result. Requires PHP 7.4+.

== Changelog ==

= Unreleased =

* New: a failed test email and failed entries in the Email Log show a suggested next step for a few common errors. Other errors get no hint. It replaces the line that blamed hosting providers for every failed test.

= 1.13.0 =

* New: Site Health shows an informational line when `wp_mail()` is not WordPress's own function, naming the plugin that replaces it where it can be found, and says the Email Log may miss mail it handles. It only reads which file defines `wp_mail()`; no path is printed, nothing is stored and no request is made.
* Fix: uninstalling now also removes the test email rate limit transients on every site of a network.
* Docs: the readme now states the log requirements (WordPress 5.9), who sees the order panel, the list limits, the failure alert rules and that the test email is logged.

= 1.12.0 =

* New: on a WooCommerce order screen, the "Emails for this order" panel now says when an order was marked Completed and no Completed order email is in the log. It is a pointer to check, not proof that the email was not sent. It stays silent when the order was completed less than an hour ago, has no billing email, has the Completed order email turned off (including per order through WooCommerce filters), already has the email logged, or when the log has never held a Completed order email before that time (for example because it was off). It makes no requests and stores nothing new.
* Docs: the Email Log screen and the readme now say that Cc and Bcc are not recorded: the recipient column comes from the To field only.
* Docs: the readme's list of what the plugin touches now describes what the new order-screen hint reads.

= 1.11.2 =

* Docs: the Email Log screen and the readme now say that mail that skips `wp_mail()`, or that another plugin takes over before WordPress sends it, may not appear in the log, and no longer imply that every email is logged.

= 1.11.1 =

* Docs: the readme now says that warnings, not only failures, and the Reverse DNS (PTR) check get a "How to fix this" panel, which parts of the panel include a copy-paste DNS record (SPF and DMARC) and that the DKIM panel says where to generate the record.
* Docs: External services now says the blacklist and reverse DNS lookups run whenever the checks run (report, Site Health, `wp ehc check`, `ecehc_run_checks()`), and that they are skipped on the command line unless the IP is set with the `ecehc_server_ip` filter.
* Compatibility: tested up to WordPress 7.2.

= 1.11.0 =

* New: the "How to fix this" panel names the DNS provider of your sending domain ("DNS hosted at") when its name servers are recognised, with a note on where records are edited and, where available, a link to the provider's own guide; one combined note is shown when it is also your web host. The name servers are looked up only when a panel is shown, and are saved for about 6 hours (10 minutes after a failed lookup). New filter `ecehc_detected_dns_provider`.
* New: the "How to fix this" panel names your web host when it recognises it (from the host's own constants, or the reverse DNS name of your server's IP address) and adds a short note on sending mail and editing DNS there, which you can hide. The reverse DNS name is looked up only when a panel is shown and the host is not recognised from its own settings, and is saved for about 6 hours (10 minutes after a failed lookup). New filter `ecehc_detected_host`.

= 1.10.0 =
* New: a "Reverse DNS (PTR)" check. When your site sends email straight from your server, Gmail and Yahoo expect the server's IP address to have a reverse DNS record that resolves back to the same address. The check says Pass, Warning (a generic name that contains the IP, or a name that does not resolve back) or Fail (no record), and "Not checked" when you use an SMTP plugin or mail service, when the IP cannot be determined, or when DNS is unavailable. It asks your server's own DNS resolver for the PTR record of the server IP and the address of up to three host names it returns; nothing is saved or sent to us.
* New: a plain text link to a plain-language guide on outboxhealth.com in the "How to fix this" panel of a failing or warning SPF, DKIM or DMARC check, after the provider's own setup link. The plugin makes no request for it; the site is visited only if you click. Hide it with the `ecehc_show_guide_links` filter.
* Improved: the DMARC "How to fix this" panel now says what Gmail and Yahoo ask of senders of bulk email, and that spam rate, TLS and one-click unsubscribe are outside what this plugin can see.
* Improved: the copy support report now replaces your site's root folder and wp-content folder with [site] and [content] in check messages and labels, and is covered by automated tests of what it does and does not contain. Other folders in a message are not replaced, so review the text before sharing it.
* Changed: the readme and FAQ now describe both plain text links (the Pro waiting list link and the guide link) and the new DNS lookup under External services.
* Dev: new filter `ecehc_show_guide_links`; the `ecehc_server_ip` filter now applies to the reverse DNS check as well as the blacklist check; `ecehc_run_checks()` and the `ecehc_checks_completed` results gain one more entry, `ptr_record`, in the same shape. No existing hook, key or argument changed. More automated tests.

= 1.9.0 =
* New: an "Emails for this order" panel on the WooCommerce order screen (classic and High-Performance Order Storage). It lists the emails logged for that order with their status and error. It is read-only, shown only to administrators while the email log is on, and makes no requests.
* New: the email log now also stores the WooCommerce order number for order emails. One database column is added automatically on update; emails sent before the update are not linked to orders. The order number is removed with the rest of the log on uninstall.
* Changed: the review request now appears only after a test email went through or a Health Report came back with at least one passing check and no failures or warnings, and at least a day after install. The 7-day fallback is gone. A small flag (a timestamp in one option) records that a report once passed; it is removed on uninstall.
* Improved: accessibility of the admin screens. Results of the test email, re-check and log settings are announced to screen readers, tables have header cells and captions, decorative icons are hidden from screen readers, keyboard focus is visible on custom controls, and two colours were darkened for contrast. Details and what was not checked are in docs/accessibility.md in the GitHub repository.
* Improved: the Email Log settings now explain both limits: entries older than the chosen days and the newest 5,000 entries.
* Fixed: on a multisite network, uninstalling now also removes the last test email result and the cached lookups on every site, not only the site where the plugin is deleted.
* Fixed: a missing closing brace in the admin stylesheet stopped the style of the support report block from applying.
* Docs: new FAQ entries on what uninstall removes, whether the plugin shows ads or notices, and whether the email log can change or stop your emails; more specific screenshot captions.
* Dev: the rows passed to the `ecehc_log_row` filter and the `ecehc_email_logged` action gain an additive `order_id` key (0 when the email is not an order email). No existing key changed. More automated tests, including tests that the log never changes or blocks outgoing mail.

= 1.8.0 =
* New: one plain text link, "Follow the Pro plan", to the Pro waiting list in the footer of the plugin's own screen and on its row in the Plugins list. It is a link only: the plugin makes no request and sends nothing, and nothing in the free plugin changes or is locked. A Pro version is only being planned. Developers can hide the link with the `ecehc_show_pro_link` filter (documented in the hooks guide).
* No new settings, no new requests and no data leaves your site.

= 1.7.0 =
* New: developers can run the full set of checks from code with `ecehc_run_checks()`, for example from a scheduled job. The function is documented in the hooks guide (docs/extending.md in the GitHub repository). It sends nothing and stores no results; some lookups are cached for up to 12 hours.
* No change in what the plugin does for site owners.

= 1.6.0 =
* New: a "Fix this first" summary at the top of the Health Report names the most important problem and links to its fix. When the report loads in the background, the summary is also announced to screen readers.
* New: when WooCommerce is active, a "WooCommerce emails not arriving?" panel names the most likely cause and one next step. It uses the checks and the 7-day email log statistics the plugin already has; it makes no new requests and stores nothing new.
* New: developers get an `ecehc_checks_completed` action after every full check run, and a short guide to the plugin's hooks (docs/extending.md in the GitHub repository).

= 1.5.1 =
* Improved: the description says plainly what the plugin does not do (it is not an SMTP plugin, has no upsell banners, no tracking and nothing bundled) and what data it touches.
* Improved: new screenshots that match the current screens.
* No change in how the plugin works.

= 1.5.0 =
* New: the Health Report loads in the background, so the page opens at once while the DNS checks run. Without JavaScript, or if the request fails, it falls back to loading in the page, and a retry link appears.
* New: send the test email to any address, with an optional subject. The address is shown partly hidden in notices, and test emails are limited to 5 every 5 minutes.
* New: translation-ready, with a template (.pot) and an Arabic draft translation.
* Changed: the plugin is now named "Email Health Check & Log for WooCommerce" and its tags, description and FAQ are rewritten to describe it better. The plugin folder, settings and data are unchanged.
* Improved: tested with WooCommerce 11.2 and WordPress 7.1.
* Improved: the support report describes exactly what it contains.
* Improved: a sixth screenshot, a new banner and a refreshed readme.
* Developer: dependency-free unit tests (`php tests/run.php`), Plugin Check and lint in continuous integration, and a more resilient deploy workflow.

= 1.4.0 =
* Fix: the "SMTP / Mail Service" check always passed since 1.3.0, because it counted the email log's own mail hook as a mail service. It now warns again when your site uses plain PHP mail, and the server IP blacklist check is no longer skipped by mistake.
* New: "WooCommerce Email Setup" check. Flags turned-off key emails (new order, processing, completed), a missing new-order recipient, an invalid From address and outdated theme overrides of WooCommerce email templates. It only reads your settings.
* New: "Copy support report" button with a preview: a plain-text summary of your setup to paste into a support ticket, with no passwords, message contents or full email addresses.
* New: getting-started checklist for newly activated sites (send a test email, fix the top failing check, look at the Email Log). It ticks itself off and can be hidden.
* New: WP-CLI commands `wp ehc check` (exits with status 1 when a check fails) and `wp ehc log` (with `--stats`).
* New: a link from the Health Report to WooCommerce's own email preview and "send a test email".
* New: a single, dismissible request for a WordPress.org review, shown only on this plugin's screens ("Maybe later" works at most twice).
* New: declares compatibility with WooCommerce High-Performance Order Storage and the Cart and Checkout blocks, and adds the WooCommerce version headers.
* Improved: readme with a clearer description, FAQ and screenshots.

= 1.3.0 =
* New: "Email Log" tab. Records every email your site sends (WooCommerce, other plugins and WordPress itself) with its source, WooCommerce email type, status (accepted or failed) and error, and lets you filter by source, status and WooCommerce email type. Needs WordPress 5.9+. It stores a partly hidden recipient address and never the message, subject or full address, in a new table `{prefix}ecehc_email_log`.
* New: email statistics for the last 24 hours and 7 days: accepted and failed counts, failure rate, a breakdown by source and by WooCommerce email type, and the last failure.
* New: log settings in the Email Log tab: turn logging off, keep entries for 1, 3 or 7 days (7 by default), or clear the log.
* New: failure alerts inside wp-admin: an "Email Health" dashboard widget and a "Recent email failures" Site Health test, with no email needed. Thresholds can be changed with the `ecehc_alert_min_failures` and `ecehc_alert_min_rate` filters.
* New: "Server IP Blacklists" check. When your site sends mail directly (no SMTP plugin or mail service), it looks your server's IP up on the free DroneBL and PSBL blacklists. See "External services" for exactly what is sent.
* Dev: new hooks `ecehc_enable_email_log`, `ecehc_log_row`, `ecehc_email_logged`, `ecehc_log_retention_days`, `ecehc_log_max_rows`, `ecehc_dnsbl_zones` and `ecehc_server_ip`.

= 1.2.0 =
* New: "SMTP / Mail Service" check. Warns when your site seems to send email through plain PHP mail, and names the plugin that handles your outgoing email. The detection result is saved for up to 12 hours; use the new "Re-check" button to refresh it.
* New: the email checks appear as a test on Tools > Site Health.
* New: failing SPF, DKIM and DMARC checks show a "How to fix this" panel with a copy-paste record where one is documented, and a link to your mail provider's official setup guide (Mailgun, Mailjet, Elastic Email, Google, Microsoft 365, SendGrid, Brevo, Postmark, Amazon SES, SparkPost).
* New: "Unpaid Orders" check for WooCommerce stores. Warns when many recent orders are stuck in "Pending payment" or "Failed", since WooCommerce sends no order emails for those. Only order counts are read.
* Change: SPF, DKIM and DMARC are now checked for the domain of your From address instead of always the site domain. The report says which domain was checked.
* Change: "Sender Address Check" shows a warning, not a failure, when the From domain differs from the site domain, and a failure when it is a public mailbox such as gmail.com.
* Fix: no more "your SPF record does not include X" warning for providers that don't use a root-domain include (Postmark, SendGrid, Brevo, Amazon SES, SparkPost).
* Fix: a domain with no TXT records is reported as "No SPF record" instead of "DNS lookup failed".

= 1.1.1 =
* New: DKIM check (tries common selectors; shows "Not checked" if your provider uses a custom one).
* New: DMARC check, with a note when the policy is "none".
* New: SPF check detects your SMTP service (WP Mail SMTP, Post SMTP, FluentSMTP) and warns if it is missing from your SPF record.
* New: "Warning" and "Not checked" statuses, so uncertain results are no longer reported as failures.
* Fix: DNS names that don't exist are treated as "no record" instead of "DNS unavailable".
* Removed: links and call-to-action boxes pointing to a discontinued website.

= 1.1.0 =
* Fix: the report no longer sends emails to test@example.com on every page view; "Basic Email Functionality" now reflects your last test email, with the send time and any mail error.
* Fix: "Sender Address Check" now uses the effective From address (WooCommerce setting and `wp_mail_from` filter) instead of the admin email.
* Fix: SPF check shows "Not checked" when DNS lookups are unavailable instead of a false failure; flags multiple SPF records and records that authorize no sender.
* Fix: only a leading "www." is stripped when detecting the site domain.
* Fix: the "Health Check" link on the Plugins page now opens the dashboard.
* Fix: activation redirect no longer interrupts bulk activation.
* Fix: escaped remaining admin output and moved inline styles to the stylesheet; stylesheet is versioned with the plugin version.
* Dev: restructured into namespaced classes with one class per check; added the `ecehc_checks` filter. Requires PHP 7.4+.

= 1.0.2 =
* UI Enhancements

= 1.0.1 =
* Test plugin deployment automation.

= 1.0.0 =
* Initial release.