# Setup Guide: Running the Interview Task Environment

This guide walks you through running the API and client so you can complete the authenticated client task. If you are new to the terminal or Node.js, follow the steps in order.

---

## Prerequisites

1. **PHP** (7.4 or 8.x) — Check by opening a terminal and typing:
   ```
   php -v
   ```
   If you see a version number, PHP is installed. If not, install PHP from [php.net](https://www.php.net/downloads) or your package manager.

2. **Node.js** (v16 or newer) — Check by typing:
   ```
   node -v
   ```
   If you see a version number, Node.js is installed. If not, download from [nodejs.org](https://nodejs.org/).

---

## What is a Terminal / Console?

The **terminal** (or **command prompt** on Windows, **PowerShell**, or **Terminal** on Mac) is a text-based way to run commands. You type a command and press Enter.

- **Windows**: Open PowerShell or Command Prompt (search for "PowerShell" or "cmd" in the Start menu).
- **Mac**: Open Terminal (search for "Terminal" in Spotlight).
- **VS Code / Cursor**: You can open a terminal inside the editor with `` Ctrl+` `` or via **Terminal → New Terminal**.

---

## Why No Laravel?

The **`php-mock-server/server.php`** file is a standalone PHP script. It does not use Laravel, Composer, or a database. Here's how it works:

- **PHP's built-in web server** (`php -S localhost:8000 server.php`) starts a simple HTTP server. The `server.php` argument tells PHP to use that file as a *router*: every incoming request is passed to the script.
- The script reads the request URL, parses query parameters, and returns JSON directly using `echo` and `header()`. No framework, no ORM—just plain PHP.
- Mock data is loaded from **`mock_settings.php`**, so there is no database. This lets you run and test the API with only PHP installed.

---

## Step 1: Start the API Server (PHP)

The mock API server runs with PHP’s built-in web server. No database or Laravel setup is required.

1. Open a terminal.
2. Go to the `php-mock-server` folder:
   ```
   cd interview-task/php-mock-server
   ```
   (Adjust the path if your project is in a different location.)

3. Start the server:
   ```
   php -S localhost:8000 server.php
   ```

4. You should see something like:
   ```
   PHP 8.x Development Server (http://localhost:8000) started
   ```

5. Leave this terminal open. The server is now running. To stop it, press `Ctrl+C`.

**Quick tests:**

- **Health check (no API key):** Open a browser and go to `http://localhost:8000/api/ping`, or run:
  ```
  curl http://localhost:8000/api/ping
  ```
  You should see `{"status":"ok",...}`.

- **System settings without key:** You should get **401**:
  ```
  curl "http://localhost:8000/api/system-settings?codes[]=SS0036"
  ```

- **System settings with key:** Set the same key the server expects (see `server.php` or `MOCK_API_KEY`). Example if using the dev default:
  ```
  curl -H "X-API-Key: dev-interview-key-mock" "http://localhost:8000/api/system-settings?codes[]=SS0036"
  ```
  You should see JSON with `data` and the setting for that code.

---

## Step 2: Install Node.js Dependencies

The client uses Node.js and the `node-fetch` package. You only need to install dependencies once.

1. Open a **new** terminal (keep the PHP server running in the first one).
2. Go to the `client` folder:
   ```
   cd interview-task/client
   ```

3. Install dependencies:
   ```
   npm install
   ```

4. You should see packages being installed. When it finishes, you’re ready to run the client.

---

## Step 3: Run the Client

Set **`MOCK_API_KEY`** to match the mock server (read `server.php` or set `MOCK_API_KEY` when starting PHP).

**Windows (PowerShell):**
```
$env:MOCK_API_KEY="dev-interview-key-mock"
node index.js
```

**Mac / Linux:**
```
export MOCK_API_KEY=dev-interview-key-mock
node index.js
```

By default the client requests **SS0036** and **SS0019**; change the defaults in `index.js` or pass **SS0020** / **SS0021** for the TASK deliverable (see TASK.md).

**Other examples:**

- Single code:
  ```
  node index.js SS0036
  ```

- Multiple codes:
  ```
  node index.js SS0019 SS0020 SS0036
  ```

Or use the npm scripts:

```
npm run fetch
npm run fetch:single
npm run fetch:multi
npm run fetch:answer
```

If `API_BASE` differs (e.g. different port), set it before running:
```
set API_BASE=http://localhost:8080/api
```
(On Mac/Linux, use `export API_BASE=...`.)

---

## Step 4: Verify Behavior

1. Start the PHP server (Step 1).
2. **Without** `MOCK_API_KEY`, running `node index.js` should fail with a clear error.
3. **With** the correct `MOCK_API_KEY`, you should get **200** and JSON with `data` containing the requested codes.

---

## Troubleshooting

| Problem | What to try |
|--------|-------------|
| `php` not found | Add PHP to your system PATH, or use the full path to `php.exe`. |
| `node` not found | Install Node.js from [nodejs.org](https://nodejs.org/). |
| `npm install` fails | Make sure you’re in the `client` folder and have internet access. |
| Port 8000 already in use | Use a different port: `php -S localhost:8080 server.php`, then set `API_BASE=http://localhost:8080/api` when running the client. |
| Client gets connection refused | Ensure the PHP server is running and the URL/port match. |
| 401 from API | `X-API-Key` missing or wrong; align `MOCK_API_KEY` with `server.php` / server environment. |

---

## Summary

1. Terminal 1: `cd php-mock-server` → `php -S localhost:8000 server.php`
2. Terminal 2: `cd client` → `npm install` → set `MOCK_API_KEY` → `node index.js`

Good luck with the task.
