# Painel WPP: WhatsApp instance dashboard

A self-hosted Laravel dashboard to connect and operate several WhatsApp numbers ("instances") through a [Baileys](https://github.com/WhiskeySockets/Baileys)-based REST API.

It ships with a **demo mode** that runs entirely on fictional data, so you can try every screen without a WhatsApp account or an external API.

![Overview page](docs/images/overview.png)

## The problem

Teams that serve customers through more than one WhatsApp number need a single place to see which numbers are online, reconnect them, find a conversation and send a message, without sharing API keys or calling REST endpoints by hand.

## Features

- Create, connect (QR code), disconnect and delete instances
- Contacts, groups, labels and WhatsApp profile for each instance
- Send text, images, video, audio, documents, presence updates and read receipts
- Two roles: **administrators** manage users and instances; **operators** view data and send messages
- Portuguese and English interface, detected from the browser and switchable
- Responsive layout with keyboard-accessible menus and dialogs

| Instances | Send message | Mobile |
|---|---|---|
| ![Instances page](docs/images/instances.png) | ![Message form](docs/images/message.png) | <img src="docs/images/mobile.png" alt="Instances page on a phone" width="220"> |

## Stack

PHP 8.3+, Laravel 12, Blade, Alpine.js, Tailwind CSS 3, Vite 7, SQLite by default (MySQL supported by Laravel's configuration), PHPUnit, GitHub Actions and Docker.

## Quick start (demo mode)

Requirements: PHP 8.3+ with SQLite, Composer and Node.js 22.

```bash
git clone https://github.com/Woschbrayan/painel-wpp.git
cd painel-wpp
composer install
npm ci && npm run build
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Open <http://localhost:8000> and sign in with `admin@example.com` or `operator@example.com`, password `password`. These accounts are only created while `WPP_DRIVER=demo`.

### With Docker

```bash
docker compose up --build
```

Open <http://localhost:8080>. The database and the generated application key are kept in the `app-data` volume.

## Connecting a real API

1. Set the variables below in `.env`.
2. Run `php artisan migrate`.
3. Create the first administrator: `php artisan app:create-admin you@example.com`. The same command promotes an existing user.

| Variable | Purpose |
|---|---|
| `WPP_DRIVER` | `demo` for fictional data, `http` for a real API |
| `WPP_API_URL` | Base URL of the API |
| `WPP_API_KEY` | Sent in the `x-api-key` header |
| `WPP_API_TIMEOUT` / `WPP_API_CONNECT_TIMEOUT` | Limits in seconds (15 / 5) |
| `WPP_MAX_UPLOAD_KB` | Largest attachment (16384). PHP's `upload_max_filesize` and `post_max_size` must allow it |

Do not reuse a demo database in production: the demo accounts have a public password.

<details>
<summary>API endpoints the dashboard expects</summary>

| Method | Endpoint |
|---|---|
| GET | `/instance/list`, `/instance/connect/{key}`, `/instance/qr/{key}`, `/instance/profile/{key}` |
| POST | `/instance/create` |
| DELETE | `/instance/logout/{key}`, `/instance/delete/{key}` |
| GET | `/chat/all/{key}`, `/group/all/{key}`, `/label/all/{key}` |
| POST | `/message/{text,image,video,audio,doc}/{key}`, `/message/set-presence/{key}`, `/message/send-seen/{key}` |

</details>

## Architecture

```
Controller ─► Form Request (validation)
     │
     └─► WhatsAppGateway (interface)
            ├─ HttpWhatsAppGateway   real API: timeouts, error mapping, typed data
            └─ DemoWhatsAppGateway   fictional data, no network
```

- Controllers depend on the `WhatsAppGateway` interface; `WPP_DRIVER` picks the implementation.
- API payloads become small read-only objects in `app/Data`, so views never depend on the raw JSON.
- Every failure is a `WhatsAppException`, turned into a message in one place (`bootstrap/app.php`). An API outage is never displayed as an empty list or a successful send.

## Tests

```bash
php artisan test
vendor/bin/pint --test
```

The suite covers the API client, instance and message flows, validation, permissions, authentication, demo mode and translations. HTTP calls are faked and unexpected requests make the tests fail. CI also audits dependencies, builds the assets and starts the Docker image.

## Security and privacy

- API credentials live only in environment variables and are never sent to the browser.
- There is no public registration; administrators create the accounts.
- Logins and message sending are rate limited, and uploads are restricted by extension and size.
- The dashboard does not store contacts or messages; they are read from the API on demand.

## Known limitations

- Baileys is **not** an official Meta product. Using it may violate WhatsApp's terms and get a number blocked. For business-critical use, prefer the official WhatsApp Business Platform.
- Every operator can access all instances; there is no per-instance permission.
- Messages are sent during the request, without a queue or history.
- Contacts are paginated in memory because the API returns the full list.

## Roadmap

- Queued sending with a message history and delivery status
- Per-instance permissions
- A driver for the official WhatsApp Business Platform
