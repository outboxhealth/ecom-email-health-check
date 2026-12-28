# Email Health Check & Log for WooCommerce – SPF, DKIM, DMARC & Alerts

[![WordPress Plugin Version](https://img.shields.io/wordpress/plugin/v/ecom-email-health-check.svg)](https://wordpress.org/plugins/ecom-email-health-check/)
[![License](https://img.shields.io/github/license/outboxhealth/ecom-email-health-check)](LICENSE)

Email log, SPF/DKIM/DMARC checks and failure alerts. Find out why WooCommerce order emails go to spam or never arrive.

> This is the development repository. The released plugin lives on [WordPress.org](https://wordpress.org/plugins/ecom-email-health-check/); its description and FAQ are in [`readme.txt`](readme.txt), which this page mirrors.

## The problem

WooCommerce emails not sending, or landing in spam? Many hosts have poor email setups that fail silently, so you and your customers never find out why an order confirmation did not arrive.

## What it does

Email Health Check looks at how your WordPress or WooCommerce site sends email and tells you what is wrong in plain language: SPF, DKIM and DMARC problems, mail sent through plain PHP mail, a blacklisted server IP, missing reverse DNS, order emails that are switched off or stuck behind unpaid orders, and more. It also keeps an email log of what your site sends. It is free, needs no account, and sends no email content or personal data to any service. The only outside lookups involving your server are DNS queries: a server IP blacklist check and a reverse DNS (PTR) check of its IP address, which run only when your site sends mail directly from your server, and, when a "How to fix this" panel is shown, a reverse DNS lookup of your server's IP address and a name server lookup of your sending domain, to name your host and DNS provider (see "External services" in [`readme.txt`](readme.txt)).

### What it does not do

* It is **not an SMTP plugin** and does not send your email for you; it works next to whichever plugin or mail service you use.
* **The email log does not see every email.** Mail that skips WordPress's `wp_mail()` function, or that another plugin takes over before WordPress sends it, may not appear in the email log.
* **No account, no upsell banners or nags, no tracking and no analytics.** It makes no HTTP requests of its own and sends nothing to the plugin's authors; the only outside lookups are the DNS queries described under External services. The only prompt it ever shows is one dismissible request for a review, on its own screens, to administrators only, and only after a test email went through or a report came back with at least one passing check and no failures or warnings, at least a day after install.
* **Only plain text links, and only two kinds:** one small link, "Follow the Pro plan", to a waiting list page for a possible future Pro version (in the footer of its own screen and on its row in the Plugins list), and a plain text link to a guide on outboxhealth.com in the "How to fix this" panel of a failing SPF, DKIM or DMARC check. The plugin never requests anything for them and sends nothing; they can be hidden with the `ecehc_show_pro_link` and `ecehc_show_guide_links` filters. Nothing in this free plugin is removed or locked.
* **Nothing bundled:** no third-party libraries, fonts or scripts, only the plugin's own code.

### What data it touches

* **The checks** read your site's own settings and look up the public DNS records of your sending domain through your server's own DNS resolver. The lookups that involve your server are the IP blacklist check and the reverse DNS (PTR) check of its IP address, which run only when your site sends mail directly from your server, and, whichever SMTP plugin you use, the host and DNS provider lookups that run only when a "How to fix this" panel is shown (see "External services" in [`readme.txt`](readme.txt)).
* **The email log** keeps the time, source, status, WooCommerce email type, the order number for WooCommerce order emails, the recipient's domain, a partly hidden address such as j***@example.com and an error message with addresses hidden. Never the subject or the message. Kept 7 days by default (1, 3 or 7), can be turned off or cleared, and removed on uninstall.
* **The Emails for this order panel** reads the order's status, completion time, whether it has a billing email and whether the Completed order email is enabled for it, and looks once in the plugin's own email log, to say when a Completed order email is missing from the log. None of this is stored again or sent anywhere.
* **A stored flag** records, as a timestamp in one option, that a report once came back with at least one passing check and no failures or warnings. It is used only to decide when to show the review request and is never sent anywhere.
* **A test email** goes only to the address you type (or the site admin address if you leave it blank).
* Nothing is sent to the plugin's authors.

### Diagnose

* **Email Health Report:** one page with a Pass, Warning or Fail status for each check. The page opens at once and the checks (including the DNS lookups) run in the background.
* **"Fix this first" summary** at the top of the report: the one check to fix first (failures before warnings, never a "Not checked" result) with a plain-language next step and a link to its "How to fix this" panel.
* **Getting-started checklist** for new installs, and **Copy support report** (versions, domains, check results; no passwords, message contents or full email addresses).
* **Sending test** to your own address or any inbox you want to try, with an optional subject.
* **SMTP / mail service:** warns when mail goes out through plain PHP mail, and names the plugin that handles your outgoing email.
* **Sender address, SPF, DKIM and DMARC**, checked for the domain you actually send from.
* **Server IP blacklists** (DroneBL and PSBL) when you send straight from your server.
* **Reverse DNS (PTR)** of your server's IP address, which should resolve back to the same address, when you send straight from your server.
* **"WooCommerce emails not arriving?" panel** (WooCommerce only): combines the results and the last 7 days of the Email Log into the most likely cause and one next step. It makes no requests of its own and stores nothing.
* **WooCommerce email setup** (turned-off emails, recipient, From address, outdated theme overrides) and **unpaid orders** (WooCommerce sends no order email for "Pending payment" or "Failed" orders).

### Email log and failure alerts

* **Email Log and statistics:** emails your site sends through WordPress's `wp_mail()` function, with source, WooCommerce email type, status and error (for WooCommerce order emails also the order number, linked to the order for users who can open it; a dash if there is no order or WooCommerce cannot load it); filters; accepted and failed counts for 24 hours and 7 days. Only a partly hidden recipient address is stored, never the message. The recipient column comes from the To field only: Cc and Bcc are not recorded there, so the log cannot show whether a copy was included. Retention, switching off and clearing are in the Email Log tab. The log needs WordPress 5.9 or newer and lists up to the newest 100 emails that match the filters, 20 per page. A test sent from the Health Report is logged too, normally with this plugin's name as its source. If the log is on and another plugin or file has replaced `wp_mail()`, Tools > Site Health says so among the passed tests, because that mail may be missing from the log. It does not detect other ways mail can bypass the log.
* **Error hints:** for a few common errors (sign-in refused, cannot connect, PHP mail function, expired or revoked token or secret, message not accepted by the server), the failed test notice, the Email Log and the Emails for this order panel add one suggested next step under the error. It does not know every error, and an unrecognised one gets no hint. The hint is worked out on your site when the page is shown. A mail plugin that does not report its errors through WordPress gets no hint, and neither may an error that was translated into a different language from the one you are viewing it in.
* **Emails for this order** (WooCommerce): a read-only panel on the order screen (classic and High-Performance Order Storage) that lists the emails logged for that order, newest first, with time, email type, partly hidden recipient, status and error. Shown only to administrators (users with the `manage_options` capability, which WooCommerce's Shop manager role does not have by default) while the email log is on. It lists up to the newest 20 emails for the order. Only emails sent after the panel was added are listed, and only for as long as the log keeps them. For an order marked Completed, it also says when the Completed order email is missing from the log although earlier ones were logged. That is a pointer to check, not proof the email was not sent. It makes no requests and stores only the order number in the existing log.
* **Failure alerts in wp-admin:** an "Email Health" dashboard widget and a Site Health test. Alerts appear only in wp-admin, never by email. They show when, in the last 24 hours, at least 3 emails failed and failures are at least 10% of the logged emails (filters `ecehc_alert_min_failures`, `ecehc_alert_min_rate`).

### Fix

* **"How to fix this" panels:** a copy-paste DNS record where the provider documents one, and a link to the provider's official guide (SendGrid, Mailgun, Brevo, Postmark, Amazon SES, SparkPost, Mailjet, Elastic Email, Google Workspace, Microsoft 365).
* **Detected hosting:** the panel names your web host when it recognises it (WP Engine, Kinsta, Pantheon, Flywheel, GoDaddy and WordPress.com from the host's own settings; SiteGround and Cloudways when the server's reverse DNS names them) and adds a short note on sending mail and editing DNS there. The note can be hidden if it is not your host.
* **DNS hosted at:** the panel names the DNS provider of your sending domain when its name servers are recognised (Cloudflare, GoDaddy, Namecheap, Squarespace, Amazon Route 53, Wix, WordPress.com, Hostinger, Bluehost, DigitalOcean), with a note on where records are edited and, for most, a link to the provider's own guide. When the DNS provider and your web host are the same company, one combined "Hosting and DNS" note is shown.

### For developers

The `ecehc_checks_completed` action fires after every run of the checks, with the results of each check. With the `ecehc_email_logged` action and the filters, the supported hooks, the `ecehc_run_checks()` function and a stability promise are in [`docs/extending.md`](docs/extending.md).

### WP-CLI

```
wp ehc check            # runs all checks, exit status 1 if one fails (--format=json for scripts)
wp ehc log              # recent logged emails (--source --status --type --limit)
wp ehc log --stats      # accepted and failed counts for 24 hours and 7 days
```

## Screenshots

| | |
|---|---|
| ![The Health Report: each check with a Pass, Warning, Fail or Not checked status, next to the test email form](.wordpress-org/screenshot-1.png) | ![A failing SPF check opened to its How to fix this panel with a copy-paste DNS record](.wordpress-org/screenshot-2.png) |
| ![The Email Log tab: accepted and failed counts for 24 hours and 7 days, by source and WooCommerce email type](.wordpress-org/screenshot-3.png) | ![The latest emails list with partly hidden recipients, status and error, with filters](.wordpress-org/screenshot-4.png) |
| ![The Email Health dashboard widget showing Needs attention and the last failure](.wordpress-org/screenshot-5.png) | ![The Recent email failures test in Tools > Site Health](.wordpress-org/screenshot-6.png) |

## FAQ

The full FAQ is in [`readme.txt`](readme.txt). Four answers that matter for trust:

**Does the email log slow down my site?** Each email causes one small database insert. Entries older than the retention period (7 days by default) are deleted by a daily cleanup, which also trims the log to the newest 5,000 entries (change with the `ecehc_log_max_rows` filter). Between cleanups the log can briefly be larger. The Health Report opens at once and runs its checks, including the DNS lookups, in the background on the plugin's own screen. The same checks also run when you open Tools > Site Health or use WP-CLI.

**Can the email log stop or change my emails?** Logging only observes. The hooks it uses (the `wp_mail` filter, `pre_wp_mail`, and WooCommerce's mail callback filter) hand back exactly what they receive, so this plugin does not change the subject, recipients, headers or attachments. Each email causes one small database insert, with no extra web request. If writing the log entry fails, the error is swallowed and the email is sent anyway. These points are covered by the dependency-free tests in `tests/MailSafetyTest.php`. Mail that skips WordPress's `wp_mail()` function, or that another plugin takes over before WordPress sends it, may not appear in the email log.

**What is removed when I uninstall the plugin?** Deleting the plugin removes everything it stored: the email log table (`{prefix}ecehc_email_log`), its settings and schema version, the last test email result, the install date, the flag that a report once passed, the getting-started checklist flag, the cached lookups (SMTP detection, server IP blacklist, plugin names, log statistics, the detected host and the DNS provider), the daily log cleanup event, and the per-user records of the review request and the checklist. On multisite all of this is removed for every site (the per-user records are network-wide). The short-lived limits for test emails (transients) are removed too. If your site uses a persistent object cache, uninstall does not remove those limits; they expire on their own within 5 minutes. Deactivating removes nothing.

**Does the plugin show ads, upsells or notices?** No ads, no upsell banners and no tracking. Exactly three things: one plain text link, "Follow the Pro plan" (footer of its own screen and its Plugins-list row; hide it with the `ecehc_show_pro_link` filter), plain text guide links in the "How to fix this" panel of a failing SPF, DKIM or DMARC check (hide them with the `ecehc_show_guide_links` filter), and one dismissible review request, only for administrators, only on its own screens, and only after a test email went through or a report came back with at least one passing check and no failures or warnings, at least a day after install ("Maybe later" hides it for 30 days, at most twice).

## Installation

Search for "Email Health Check" under `Plugins > Add New` and click Install and Activate, or download it from the [WordPress.org plugin page](https://wordpress.org/plugins/ecom-email-health-check/) and upload the `ecom-email-health-check` folder to `/wp-content/plugins/`. After activation the plugin opens its own top-level **Email Health Check** menu.

## Development

* PHP 7.4+ and WordPress 5.0+ (the email log needs WordPress 5.9+). No build step, no Composer or npm.
* Namespace `CodeSir\EmailHealthCheck`, PSR-4 autoloaded from `includes/`. Layout and conventions: [`CLAUDE.md`](CLAUDE.md).
* Hooks for add-ons and other developers (a stability promise, the `ecehc_checks_completed` action after every check run, filters, and the `ecehc_run_checks()` function): [`docs/extending.md`](docs/extending.md).
* Tests for the pure logic need nothing installed: `php tests/run.php` (add a test for every bug fix).
* Before a release run the official [Plugin Check](https://wordpress.org/plugins/plugin-check/) on a copy built with `.distignore`, and follow [`docs/compatibility.md`](docs/compatibility.md). The `Checks` workflow does lint, tests and Plugin Check on every pull request.
* Git flow: pull requests go to `develop`; a release is a `develop` to `trunk` pull request followed by a tag, which deploys to WordPress.org.
* Translations: `languages/ecom-email-health-check.pot`; community translations happen on [translate.wordpress.org](https://translate.wordpress.org/projects/wp-plugins/ecom-email-health-check/).

## Contributing

Bug reports, feature requests and pull requests are welcome: please open an issue on this repository first. Support questions are best asked in the [plugin's support forum](https://wordpress.org/support/plugin/ecom-email-health-check/).

## License

GPL v2.0 or later. See the [LICENSE](LICENSE) file.
