# Changelog

## [26.12.24] - 2026-12-24
### Improved
- Updated About page to use the centralized Royal Hub Showcase client with 24h caching, offline fallback, live stats (`26+` plugins, `13+` Laravel suites), promo banner support, and updated brand hero layout.

All notable changes to **Royal Donation** will be documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), using the Royal Technologies date-based version scheme (`YY.MM.DD` / `YY.MM.DD.N`).

## [26.12.01.1] - 2026-12-01
### Improved
- **About Us Tab & GitHub README Design (`includes/class-settings.php`, `assets/css/admin.css`, `README.md`):** Redesigned the plugin Settings -> About Us view with a branded hero header, feature summary cards, and styled Royal Technologies contact cards (Royal Technologies, `D - 408, Housing Estate, Kushtia -7000`, `info@royaltechbd.com`, `https://www.royaltechbd.com`, `01552333272`), hid the unnecessary Save button on the About tab, and refreshed `README.md` with a structured Features table and Developer & Contact section.

## [26.12.01] - 2026-12-01
### Added
- **GitHub Auto-Updater (`includes/updater.php`, `royal-donation.json`):** Integrated WordPress native plugin update detection, auto-update toggle support, "View Details" popup metadata, and source folder normalization pointing to `https://github.com/Royal-Technologies/royal-donation`.
- **Plugin Branding Assets (`assets/images/`):** Created `royal-donation-icon-128x128.png`, `royal-donation-icon-256x256.png`, `royal-donation-772x250.jpg`, and `royal-donation-1544x500.jpg`.
- **GitHub Actions Release Workflow (`.github/workflows/release.yml`):** Automated WordPress-structured `royal-donation.zip` build and GitHub Release publishing on push to `main` or `v*` tags.
- **Documentation & Repository Metadata (`README.md`, `readme.txt`, `CHANGELOG.md`):** Added repository documentation, WordPress readme, and structured release changelog.

### Improved
- **Dynamic Version Sync (`royal-donation.php`, `includes/class-settings.php`, `includes/class-assets.php`):** Added `RD_VERSION` and `RD_FILE` constants in `royal-donation.php`, updated the Settings "About Us" tab to read `RD_VERSION`, and wired `RD_VERSION` into CSS/JS asset enqueues for clean cache busting.

## [25.12.24] - 2025-12-24
### Added
- Initial release of **Royal Donation** with custom `royal_fund` post type, `[royal_donation_form]` shortcode, fundraising progress bars, tokenized bKash payment integration (Sandbox & Live), Chart.js & DataTables admin dashboard with printable summary report, donation history log, customizable settings, and donor/admin email notifications.
