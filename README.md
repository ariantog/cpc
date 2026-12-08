# Gym hybrid / HYROX race tracker

Laravel app for RFID-driven station races: a **public live leaderboard**, **admin** event setup, and a **signed webhook** for reader gateways.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan db:seed
```

Default admin: `admin@gym.test` / `password`

Run app: `php artisan serve`  
Run queue worker for production webhooks: `php artisan queue:work`

## Usage

1. Log in → **Events** → create event (station names + reader IDs per station).
2. **Gateway keys** → create a key; copy `key_id` and `secret` once.
3. Register participants (name + RFID tag) on the event page.
4. **Go live** on the event, then send scans to the webhook.
5. Public board: `/` or `/events/{id}/leaderboard`.

## RFID webhook

`POST /api/rfid/reads`  
`Content-Type: application/json`

Headers:

- `X-Race-Key-Id` — gateway key id
- `X-Race-Timestamp` — Unix seconds (UTC)
- `X-Race-Signature` — `v1=` + `HMAC-SHA256(secret, "v1:{timestamp}:" + SHA256(raw_body))`

Body:

```json
{
  "reader_id": "1",
  "tag_id": "E20034120178F0123456",
  "read_at": "2026-12-08T14:32:01Z",
  "nonce": "optional-uuid"
}
```

Each reader maps to one station: first scan = time in (reader 1 also starts the race), second scan = time out.

Public JSON (polling): `GET /api/events/{event}/leaderboard`

## Tests

```bash
./vendor/bin/pest
```

See `AGENTS.md` for agent/maintainer workflow expectations.