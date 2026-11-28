# Discord Replica

A Discord-style chat application in PHP, with a Ratchet WebSocket server for real-time messaging. Built as a two-person learning project.

---

## What it is

A working chat app: register an account, log in, find other users by search, and message them in real time. There's a settings page for account details and a session-based login with cookies.

The interesting part isn't the UI — it's the WebSocket layer. Messages don't poll; they're pushed over a persistent connection handled by a Ratchet server running separately from the PHP pages, with PDO handling the database on both sides.

---

## Tech stack

| Layer | Stack |
|---|---|
| Backend | PHP 8, MySQL via PDO |
| Real-time | Ratchet (`cboden/ratchet`), a PHP WebSocket server |
| Frontend | Vanilla JavaScript, CSS, no framework |
| Dev tooling | Composer, BrowserSync |

---

## Who built what

This was a two-person project, and the full git history reflects it:

| | Commits | Lines changed |
|---|---|---|
| **Gurjant Bains** | 34 | +3,457 / −477 |
| **Rajdeep** | 17 | +810 / −92 |

Roughly four-fifths of the code by volume is Gurjant's, and the split follows the architecture closely.

**Gurjant Bains** built the backend and the real-time layer: the PDO connection and every handler in `Backend/` (login, register, logout, user search, message fetch), the Ratchet WebSocket server in `src/Chat.php` and `bin/server.php`, and the core client logic in `script/index.js` and `script/Chat.js`.

**Rajdeep** built the authentication flow and its interface, and worked across the frontend more broadly: `register.php`, `script/register.js`, `css/register.css` and `css/setting.css` as lead author; `css/login.css` and `script/register.js` jointly; plus commits in `index.php`, `header.php`, `login.php`, `login.js` and `css/index.css`. The show/hide password control on both auth pages and the display-name field were his.

---

## Running it

**Requirements:** PHP 8+, Composer, MySQL, and optionally Node for BrowserSync.

**1. Install PHP dependencies**

```bash
composer install
```

**2. Create the database**

Create a MySQL database named `discord_replica`, then set your credentials in `Backend/connection.php`. The file ships with `root` and an empty password, which is what XAMPP defaults to locally.

**3. Create the tables**

The app expects at least a `users` table with `username`, `email`, `password` and `name` columns.

**4. Start the WebSocket server**

```bash
php bin/server.php
```

This runs separately from the web server and must stay running for messages to work.

**5. Serve the PHP pages**

Put the project under your Apache or XAMPP web root and open it in a browser. There's a `browserSync command.txt` with the live-reload command if you want it during development.

---

## Known limitations

- **Database credentials are hardcoded** in `Backend/connection.php` as `root` with an empty password. That's fine for a local XAMPP setup and wrong for anything public — this should read from environment variables before it's ever deployed.
- **`Backend/index.php` seeds fake users.** It calls `randomuser.me` in a loop of 200 to populate the database for testing, and `die()`s on any fetch failure. It's a dev utility, not part of the app.
- **No tests and no migrations.** The schema is created by hand.
- **Built to learn, not to ship.** The session handling, error handling and validation would all need work before this faced real users.

---

## Note

Gurjant built the backend, the WebSocket server and the core chat logic. I built the authentication flow and worked across the rest of the frontend — pages, styling and the password and display-name controls.
