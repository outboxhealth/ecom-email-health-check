# Compatibility checks

What was tested, how, and how to repeat it before a release. The plugin headers
(`Tested up to`, `WC tested up to`) must only claim what was actually run.

## Last full run: 2026-10-10 (plugin 1.4.0 plus changes up to PR #104)

| Component | Version | Result |
|---|---|---|
| WordPress | 7.1.3 (latest at the time) | all checks, log, admin pages (rendered via PHP) |
| WooCommerce | 11.2.1 (latest at the time) | all checks, log, HPOS, admin pages (rendered via PHP) |
| PHP | 8.5 | no notices or deprecations from the plugin |

Method: a **throwaway site** (own table prefix, own folder, deleted afterwards), WordPress 7.1.3
with WooCommerce 11.2.1 and the plugin built from `develop`, driven with WP-CLI:

- `wp ehc check`: all 9 checks run (including the WooCommerce ones).
- HPOS: `FeaturesUtil::get_compatible_plugins_for_feature()` lists the plugin as compatible for
  `custom_order_tables` and `cart_checkout_blocks`; then `wp wc hpos enable`, 8 orders created
  (6 pending, 2 processing, dated 3 hours back): the Unpaid Orders check counted 6 against 2.
- WooCommerce emails: New order and Processing order emails triggered; the log recorded them as
  source **WooCommerce** with the right email type (the sends failed only because the CLI has no
  sendmail, which also proved the failed-status path).
- `AdminPage::render()` for the report shell, the synchronous report (`ecehc_sync=1`) and the Email Log tab
  rendered with no PHP notices or deprecations.

Not covered: the real wp-admin screens in a browser on WooCommerce 11 (only rendered through PHP), including
the background loading of the report (the AJAX path added in PR #104; only the PHP-rendered shell and the
`ecehc_sync=1` fallback were run), HPOS turned off with live orders, multisite, and the declared minimums:
WordPress 5.0, PHP 7.4 (only PHP 8.5 was run) and `WC requires at least: 8.0` are conservative claims that
were never run.

## WordPress 7.2 (2026-12-21)

Plugin Check began failing with `outdated_tested_upto_header` because WordPress 7.2 became the current version, so `Tested up to` moved from 7.1 to 7.2. This was a **reduced run**, not the full recipe:

| Component | Version | Result |
|---|---|---|
| WordPress | 7.2 | `wp ehc check`: all 9 checks ran; `wp ehc log` ran; the report rendered through PHP (`ecehc_sync=1`) with the Fix-first card |
| WooCommerce | 11.3.2 (present on the dev site) | the WooCommerce checks ran; a processing-order email was logged with source WooCommerce, type `customer_processing_order` and its order id (the send failed only because the CLI has no sendmail); the plugin is listed as compatible with `custom_order_tables` |
| PHP | 8.5 | no notices or deprecations from the plugin (the only notice was WooCommerce's own early translation load); `php tests/run.php`: 720 assertions, 0 failed |

Method: a throwaway site (own database and `ecehctmp_` prefix, own folder, both deleted afterwards) with the WordPress 7.2 files from the dev site, WooCommerce 11.3.2 and the plugin built from `develop`. Not run: the real wp-admin screens in a browser, HPOS orders created in bulk, Plugin Check beyond CI, multisite. `WC tested up to` (11.2) was **not** changed: WooCommerce 11.3.2 was only partly exercised.

## 1.11.0 release prep (2026-11-18)

The full recipe above was **not** repeated for 1.11.0, so `Tested up to` (7.1) and `WC tested up to` (11.2) were not changed. What did run: `php tests/run.php`, `php -l`, CI (PHP 7.4, 8.2, 8.4 and Plugin Check), and QA of both new features on the local site (WordPress 7.1.4, WooCommerce active, PHP 8.5.4) through the admin UI and filters. The real reverse DNS (PTR) and NS lookups were not exercised there because the local server IP is private and the mail domain has no NS records.

## How to repeat it (about 10 minutes)

1. Make a scratch site that does not touch your real one: a dedicated database, or an unmistakably unique
   table prefix (`wp config create --dbprefix=ecehctmp_ ...`) in a development database, in a temporary folder.
   Create its own `wp-config.php`; never reuse or edit the real site's.
2. `wp core install`, `wp plugin install woocommerce --activate`, copy the plugin
   (`git archive develop | tar -x -C wp-content/plugins/ecom-email-health-check`), activate it.
3. Run the steps above. Also run Plugin Check on a copy built with `.distignore` (see the release skill).
4. Delete the scratch site and its tables: inside the scratch install run `wp config get table_prefix` to confirm
   the prefix, then `wp db clean --yes` (it removes only the tables with that prefix), and delete the folder.
5. Update the headers and the table in this file.

## WordPress 7.2 and later

Re-run this on each WordPress beta/RC and on every WooCommerce major release, then bump the headers.

## Live preview (WordPress Playground)

`.wordpress-org/blueprints/blueprint.json` powers the "Live Preview" button on the WordPress.org listing (shown only to committers until the preview is set to public in the plugin's Advanced view). It installs and activates WooCommerce and the released plugin from wordpress.org, then opens the Email Health Check page. It skips WooCommerce's setup wizard and its one-time activation redirect, which would otherwise take over the landing page. To try a branch's blueprint, open `https://playground.wordpress.net/#` followed by the base64 of the file. It always installs the released version, not the branch code.

Seen in Playground with 1.14.1 (2027-01-01):

- Works: the report, the WooCommerce checks, "Send Test Email" (accepted by the sandbox; no real mail leaves it) and the Email Log entry for it.
- Misleading: Playground's `dns_get_record()` returns no records for any domain, so SPF and DMARC show "Fail" and the report leads with "Fix this first". The blacklist and reverse DNS checks say "Skipped on the command line" because Playground runs PHP as `cli`.

Keep the preview non-public on WordPress.org while those false failures show.
