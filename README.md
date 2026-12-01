# Royal Donation

<p align="center">
  <img src="assets/images/royal-donation-772x250.jpg" alt="Royal Donation Banner" width="772">
</p>

<p align="center">
  <a href="https://github.com/Royal-Technologies/royal-donation/releases"><img src="https://img.shields.io/badge/version-26.12.01.1-e2136e.svg" alt="Version"></a>
  <img src="https://img.shields.io/badge/Price-100%25%20Free%20%26%20Open%20Source-brightgreen.svg" alt="100% Free">
  <img src="https://img.shields.io/badge/license-GPL--2.0%2B-green.svg" alt="License">
  <img src="https://img.shields.io/badge/WordPress-5.8%2B-blue.svg" alt="WordPress">
  <img src="https://img.shields.io/badge/PHP-7.4%2B-purple.svg" alt="PHP">
  <img src="https://img.shields.io/badge/Auto--Updates-Supported-success.svg" alt="Auto-Updates">
</p>

<p align="center">
  <strong>WordPress Fundraising, Campaign Goals &amp; bKash Donation Plugin</strong><br>
  Developed by <a href="https://www.royaltechbd.com"><strong>Royal Technologies</strong></a>
</p>

---

## Overview

**Royal Donation** is a free, open-source WordPress donation and fundraising plugin built for charities, mosques, educational institutions, NGOs, and community platforms. Create dedicated fundraising campaigns with progress bars, accept tokenized bKash payments, automate donor confirmation emails, and monitor collections from an integrated analytics dashboard.

---

## Key Features

| Feature | Description |
| :--- | :--- |
| **Campaign Funds (`royal_fund`)** | Create individual fundraising campaigns with target amounts, auto-updated raised totals, live progress bars, custom notification emails, and copy-ready shortcodes. |
| **Flexible Shortcodes** | Embed `[royal_donation_form]` for general donations or `[royal_donation_form fund_id="123"]` to connect payments to a specific campaign fund. |
| **bKash Tokenized Checkout** | Built-in bKash payment gateway (`Sandbox` & `Live` modes) with callback verification, `TrxID` recording, and success/cancel redirects. |
| **Analytics Dashboard & Print View** | Track Total Collected, Total Donations, Today's Collection, Monthly Collection, 7-day & Top Funds charts (Chart.js), and printable fund summary reports (DataTables). |
| **Donation History Log** | Searchable and sortable admin history table displaying donor name, phone, email, amount, payment method, `TrxID`, target fund, and status. |
| **Custom Appearance & Emails** | Configure currency symbols, minimum donation rules, color palette, and donor confirmation email templates with dynamic placeholders. |
| **GitHub Auto-Updates** | Native WordPress update notifications, "View Details" modal, and 1-click automatic updates directly from `Royal-Technologies/royal-donation`. |

---

## Installation

### From GitHub Releases (Recommended)
1. Download `royal-donation.zip` from [GitHub Releases](https://github.com/Royal-Technologies/royal-donation/releases).
2. In WordPress Admin, navigate to **Plugins &rarr; Add New &rarr; Upload Plugin**.
3. Select `royal-donation.zip`, click **Install Now**, and then **Activate Plugin**.

### Via Git Clone
```bash
cd wp-content/plugins/
git clone https://github.com/Royal-Technologies/royal-donation.git
```

---

## Quick Setup

1. Go to **Royal Donation &rarr; Settings** in WordPress Admin.
2. Under **General**, configure minimum donation amount, success/cancel URLs, currency symbol, company details, and the donor email template.
3. Under **Style & Color**, customize your donation form colors.
4. Under **Payment Gateway**, enable **bKash**, choose `Sandbox` or `Live`, and save your bKash API credentials.
5. Create campaign funds under **Royal Donation &rarr; Funds** and embed `[royal_donation_form]` or `[royal_donation_form fund_id="ID"]` on your pages.

---

## Automatic Updates

> [!TIP]
> Royal Donation integrates natively with WordPress Plugin Updates via `royal-donation.json` and GitHub Releases.

- WordPress automatically checks `https://raw.githubusercontent.com/Royal-Technologies/royal-donation/main/royal-donation.json` for new versions.
- When a new release is published, an update prompt appears under **Plugins &rarr; Installed Plugins** with full release notes inside **View Details**.
- You can enable **Automatic Updates** right from the WordPress Plugins table so your site always runs the latest release.

---

## Developer & Contact

| | Contact Information |
| :--- | :--- |
| **Organization** | **Royal Technologies** |
| **Address** | D - 408, Housing Estate, Kushtia -7000 |
| **Email** | [info@royaltechbd.com](mailto:info@royaltechbd.com) |
| **Website** | [https://www.royaltechbd.com](https://www.royaltechbd.com) |
| **Phone** | [01552333272](tel:01552333272) |

---

<p align="center">
  <strong>License:</strong> GPLv2 or later &bull;
  <strong>Repository:</strong> <a href="https://github.com/Royal-Technologies/royal-donation">Royal-Technologies/royal-donation</a><br>
  Made with ❤️ by <a href="https://www.royaltechbd.com">Royal Technologies</a>
</p>
