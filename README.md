# Royal Donation

<p align="center">
  <img src="assets/images/royal-donation-772x250.jpg" alt="Royal Donation Banner" width="772">
</p>

<p align="center">
  <a href="https://github.com/Royal-Technologies/royal-donation/releases"><img src="https://img.shields.io/badge/version-26.12.01-e2136e.svg" alt="Version"></a>
  <img src="https://img.shields.io/badge/Price-100%25%20Free%20%26%20Open%20Source-brightgreen.svg" alt="100% Free">
  <img src="https://img.shields.io/badge/license-GPL--2.0%2B-green.svg" alt="License">
  <img src="https://img.shields.io/badge/WordPress-5.8%2B-blue.svg" alt="WordPress">
  <img src="https://img.shields.io/badge/PHP-7.4%2B-purple.svg" alt="PHP">
  <img src="https://img.shields.io/badge/Auto--Updates-Supported-success.svg" alt="Auto-Updates">
</p>

---

## Overview

**Royal Donation** is a free, open-source WordPress donation and fundraising plugin developed by [Royal Technologies](https://www.royaltechbd.com). It enables charities, educational institutions, mosques, NGOs, and community websites to launch dedicated fundraising campaigns, accept tokenized bKash payments, and track contributions from an integrated analytics dashboard.

---

## Key Features

- **Campaign Funds (`royal_fund`):** Create individual fundraising campaigns with target goals, automatic raised amount tracking, live progress bars, custom per-fund notification emails, and copy-ready shortcodes.
- **Flexible Shortcode:** Embed `[royal_donation_form]` anywhere for general donations or `[royal_donation_form fund_id="123"]` to link donations directly to a campaign fund.
- **bKash Tokenized Checkout:** Built-in integration for bKash Tokenized Checkout (`Sandbox` and `Live` modes) with automatic callback verification, transaction ID (`TrxID`) recording, and success/cancel URL redirection.
- **Analytics Dashboard & Printable Reports:** View Total Collected, Total Donations, Today's Collection, Monthly Collection, 7-day collection bar charts, Top Funds breakdown (Chart.js), and printable fund-wise summary tables (DataTables).
- **Donation History Log:** Searchable, sortable admin table tracking donor name, phone, email, amount, payment method, `TrxID`, target fund, and payment status.
- **Customizable Form Appearance & Emails:** Configure currency symbols, minimum donation amounts, form colors, and personalized donor confirmation email templates with dynamic placeholders.
- **Native WordPress Auto-Updates:** Automatically checks `Royal-Technologies/royal-donation` for new releases and supports 1-click updates right inside WordPress Admin.

---

## Installation

### From GitHub Releases (Recommended)
1. Download `royal-donation.zip` from [GitHub Releases](https://github.com/Royal-Technologies/royal-donation/releases).
2. In your WordPress Admin panel, go to **Plugins &rarr; Add New &rarr; Upload Plugin**.
3. Choose `royal-donation.zip`, click **Install Now**, and then **Activate Plugin**.

### Via Git Clone
```bash
cd wp-content/plugins/
git clone https://github.com/Royal-Technologies/royal-donation.git
```

---

## Quick Setup

1. Navigate to **Royal Donation &rarr; Settings** in WordPress Admin.
2. Under **General**, set your minimum donation amount, redirect/cancel URLs, currency symbol, company details, and donor email template.
3. Under **Style & Color**, customize your donation form palette.
4. Under **Payment Gateway**, enable **bKash**, choose `Sandbox` or `Live`, and enter your bKash API credentials.
5. Create campaigns under **Royal Donation &rarr; Funds** and embed `[royal_donation_form]` or `[royal_donation_form fund_id="ID"]` into your pages.

---

## Automatic Updates

Royal Donation connects directly to this public GitHub repository (`https://github.com/Royal-Technologies/royal-donation`):
- WordPress automatically checks `royal-donation.json` for new versions.
- When a new release is published, an update notice appears under **Plugins &rarr; Installed Plugins** with full changelog details in **View Details**.
- You can enable WordPress **Automatic Updates** to keep the plugin updated seamlessly.

---

## License & Credits

- **License:** GPLv2 or later
- **Author:** [Royal Technologies](https://www.royaltechbd.com)
- **Repository:** [https://github.com/Royal-Technologies/royal-donation](https://github.com/Royal-Technologies/royal-donation)
