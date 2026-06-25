# Scriptlodge Promail for Magento 2

Integrates Magento 2 with the [Promail](https://www.deal1.ch/) shipping API for order submission, tracking status, and product synchronization.

## Features

- **Orders** — submit shipped orders to Promail for fulfillment
- **Tracking** — poll Promail for tracking numbers and status updates
- **Email notifications** — send customers a tracking email when a code is available
- **Products** — sync catalog SKUs to Promail (Swisstrusty)
- **On-save product queueing** — saving a product marks it for the next product cron run
- **Encrypted credentials** — API key and private key stored with Magento's encrypted backend model

## Requirements

- PHP `^8.1`
- Magento Open Source / Adobe Commerce `2.4.6+` (`magento/framework` `>=103.0.0`; see `composer.json`)

## Installation

```bash
composer require scriptlodge/module-promail
bin/magento module:enable Scriptlodge_Promail
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento setup:static-content:deploy -f
```

## Configuration

Open **Stores → Configuration → Scriptlodge → Promail Tracking**.

### General

| Setting | Description |
|---------|-------------|
| **Enabled** | Turn the integration on or off. |
| **API Key** | Promail partner API key, stored encrypted. Re-save after upgrading from releases that stored the key in plain text. |
| **Private Key** | Promail partner private key, stored encrypted. |
| **Email** | Partner email registered with Promail. |

### Synchronization

| Setting | Description |
|---------|-------------|
| **Restrict to Store Views** | Limit order and product sync to selected store views. Leave empty to include all stores. |

### Email configuration

| Setting | Description |
|---------|-------------|
| **Email Template For Promail Tracking Code** | Template used when sending tracking notifications. |
| **Send Tracking Email Copy To** | Comma-separated addresses that receive a copy of each tracking email. |

## Cron jobs

| Job | Default schedule | Description |
|-----|------------------|-------------|
| `scriptlodge_promail_order_tracking_sync` | Every 10 minutes | Submits new shipped orders to Promail. |
| `scriptlodge_promail_order_tracking_email_send` | Every 30 minutes | Fetches tracking updates and sends customer emails. |
| `scriptlodge_promail_product_sync` | Every 50 minutes | Syncs queued products to Promail. |

## License

Open Software License v. 3.0 (OSL-3.0). See [LICENSE.txt](LICENSE.txt).
