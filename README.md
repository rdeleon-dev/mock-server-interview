# Interview Task: System Settings API (authenticated client)

Mock interview homework assignment. The mock API already requires an API key; your job is to **match it from the Node client** and submit the SS0020 / SS0021 values per **TASK.md**. See **SETUP_GUIDE.md** for running the environment.

## Quick Start

1. **Start API:** `cd php-mock-server` → `php -S localhost:8000 server.php`
2. **Run client:** `cd client` → `npm install` → set `MOCK_API_KEY` to match the server → `node index.js`

## Contents

| Path | Description |
|------|-------------|
| `TASK.md` | Assignment instructions |
| `SETUP_GUIDE.md` | Step-by-step setup for Node.js and terminal beginners |
| `php-mock-server/server.php` | Standalone mock API (auth enforced on system-settings) |
| `php-mock-server/mock_settings.php` | Mock setting rows (loaded by the server) |
| `client/index.js` | Node.js client to fetch settings by code |
