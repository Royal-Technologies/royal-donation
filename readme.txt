=== Royal Donation ===
Contributors: royaltechbd
Donate link: https://www.royaltechbd.com/
Tags: donation, fundraising, bkash, charity, wordpress donation
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 26.12.24
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Royal Donation is a free WordPress donation and fundraising plugin with dedicated campaign funds, bKash tokenized checkout, analytics dashboard, and donor email confirmations.

== Description ==

**Royal Donation** empowers WordPress websites, charities, mosques, madrasas, NGOs, and community organizations to accept online donations effortlessly. Create dedicated fundraising campaigns with progress bars, embed sleek donation forms via shortcode, accept bKash tokenized payments, and track every contribution from a centralized dashboard.

### Key Features
* **Campaign Funds (`royal_fund` CPT):** Create individual fundraising campaigns with target goals, automatic raised totals, progress bars, custom notification emails, and copy-ready shortcodes.
* **Shortcode Embedding:** Use `[royal_donation_form]` for general donations or `[royal_donation_form fund_id="ID"]` for specific campaigns.
* **bKash Tokenized Checkout:** Built-in bKash integration supporting both Sandbox testing and Live production credentials with automatic callback verification and TrxID logging.
* **Donation Dashboard & Reports:** Track total collected amount, total donations, today's collection, monthly collection, 7-day Chart.js bar graphs, top funds chart, and printable fund-wise summary reports.
* **Donation History:** Searchable and sortable DataTables log of all transactions including donor contact info, fund, TrxID, and payment status.
* **Customizable Styling & Emails:** Customize form colors, currency symbols, minimum donation rules, redirect URLs, and donor confirmation email templates.
* **GitHub Auto-Updates:** Native WordPress update notifications and 1-click upgrades directly from `Royal-Technologies/royal-donation`.

== Installation ==

1. Download `royal-donation.zip` from [GitHub Releases](https://github.com/Royal-Technologies/royal-donation/releases).
2. In WordPress Admin, navigate to **Plugins -> Add New -> Upload Plugin** and upload `royal-donation.zip`.
3. Activate the plugin through the **Plugins** menu in WordPress.
4. Go to **Royal Donation -> Settings** to configure your currency, company info, and bKash API credentials.
5. Add `[royal_donation_form]` (or `[royal_donation_form fund_id="123"]` from **Royal Donation -> Funds**) to any page or post.

== Frequently Asked Questions ==

= How do I display a donation form on a page? =

Add the shortcode `[royal_donation_form]` to any page or post for general donations, or copy a fund's specific shortcode `[royal_donation_form fund_id="123"]` from **Royal Donation -> Funds**.

= Does Royal Donation support automatic updates? =

Yes. Royal Donation includes a built-in updater linked to the public GitHub repository (`https://github.com/Royal-Technologies/royal-donation`) and supports WordPress native automatic updates.

= Can I test bKash before going live? =

Yes. Under **Royal Donation -> Settings -> Payment Gateway**, switch Mode to **Sandbox** and enter your bKash sandbox credentials before switching to **Live**.

== Changelog ==

= 26.12.24 =
* Improvement: Updated About page to use the centralized Royal Hub Showcase client with 24h caching, offline fallback, live stats (26+ plugins, 13+ Laravel suites), promo banner support, and updated brand hero layout.

= 26.12.01.1 =
* Improvement: Redesigned the Settings -> About Us tab (`includes/class-settings.php`, `assets/css/admin.css`) with a modern hero header, key feature cards, and Royal Technologies contact details, and updated `README.md` with the full Developer & Contact table.

= 26.12.01 =
* Feature: Added GitHub Releases auto-updater (`includes/updater.php` & `royal-donation.json`) enabling native WordPress update checks, auto-updates, and the "View Details" modal from `Royal-Technologies/royal-donation`.
* Feature: Added custom plugin icon (`128x128`, `256x256`) and banner (`772x250`, `1544x500`) branding assets under `assets/images/`, plus `.github/workflows/release.yml` for automated release zip packaging.
* Improvement: Added `RD_VERSION` and `RD_FILE` constants in `royal-donation.php`, dynamic version display in `includes/class-settings.php`, versioned asset enqueues in `includes/class-assets.php`, and created `readme.txt`, `CHANGELOG.md`, and `README.md`.

= 25.12.24 =
* Feature: Initial plugin release with Funds CPT, `[royal_donation_form]` shortcode, progress tracking, bKash tokenized payment gateway (Sandbox & Live), Chart.js & DataTables dashboard with print view, donation history table, settings panel, and donor/admin email notifications.
