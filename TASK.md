# Interview Task: Authenticated System Settings Client

## Overview

You have been given a small API and client that retrieves system settings by code. The **system settings endpoint is already protected**: requests must include a valid API key. Your task is to **configure the Node.js client** so it sends the correct credential and you can read the required settings.

You do **not** need to modify `php-mock-server/server.php` for this assignment (the mock server is already set up to enforce authentication).

## What You Have

- **`php-mock-server/server.php`** — Standalone PHP mock API. `GET /api/ping` is open. `GET /api/system-settings?code=X` or `?codes[]=X&codes[]=Y` requires an **`X-API-Key`** header.
- **`client/index.js`** — Node.js script that fetches system settings. It expects **`MOCK_API_KEY`** in the environment so it can match the server.
- **`php-mock-server/mock_settings.php`** — Mock data used by the server (same HTTP responses as before).

## Test Codes (Mock Data)

The mock server returns fake data for these codes. Use them when testing:

| Code   | Name              |
|--------|-------------------|
| SS0019 | Feature Flag A    |
| SS0020 | Feature Flag B    |
| SS0021 | Max Upload Size   |
| SS0036 | AI System Prompt  |
| SS0099 | Debug Mode        |

Requesting an unknown code returns `null` for that code in the response (e.g. `SS9999` → `"SS9999": null`).

## Your Task

1. **Make authenticated requests succeed from the client.**
   - The server validates **`X-API-Key`**. Align your **`MOCK_API_KEY`** environment variable with what the server expects (inspect the mock server configuration if needed).
   - Ensure `client/index.js` runs successfully and returns JSON for the codes you request.

2. **Submit your answers.** When your client works, report the **`value` field** for:
   - **SS0020** (Feature Flag B)
   - **SS0021** (Max Upload Size)

   Update the default codes in `client/index.js` (or pass **`SS0020`** and **`SS0021`** on the command line) so the client fetches those two codes for your submission.

## Deliverables

- Working **`client/index.js`** (and any small adjustments you need) so that authenticated calls return `200` and the expected `data` payload.
- The two **values** for SS0020 and SS0021 as your completed answers.
- Brief notes on how you determined the API key / headers and how to run/test (commands and env vars).

## Notes

- Use environment variables for secrets (**`MOCK_API_KEY`**, optional **`API_BASE`**). Do not commit real credentials or a populated `.env` to source control.
- If the PHP server is not using `MOCK_API_KEY` from the environment, it uses a **default key** for local development—see `server.php`.
- See **SETUP_GUIDE.md** for how to run the test environment.
