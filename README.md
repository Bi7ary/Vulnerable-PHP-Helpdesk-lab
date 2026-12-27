# Deskline: intentionally vulnerable helpdesk lab

A small PHP/MariaDB support-ticket application, built deliberately insecure
for hands-on web security practice. It ships two identical copies: one
carrying four real vulnerabilities (reflected XSS, stored XSS, UNION-based
SQL injection, and blind SQL injection), and one with each bug fixed —
so the two can be compared line by line. Each vulnerability has a full PoC
write-up under `reports/`, with the vulnerable code, exploitation steps,
impact, and the exact fix applied.

> **Warning:** this app is vulnerable on purpose. Run it locally only. Never deploy it.

## Run with Docker
    docker compose up --build
Vulnerable: http://127.0.0.1:8080/login.php. Fixed: http://127.0.0.1:8081/login.php.
Reset the database: `docker compose down -v`.

## Run with XAMPP
1. Set `Listen 127.0.0.1:80` in httpd.conf so others on your network can't reach the lab.
2. Copy `vulnerable/` and `fixed/` into `htdocs/`.
3. Import `db.sql` once in phpMyAdmin.
4. Open http://127.0.0.1/vulnerable/login.php

Login: `user` / `password123`. The `admin` account is the target; the login page states this as the goal.

## Vulnerabilities (spoilers)
| Type | Where | Root cause | Test payload |
|---|---|---|---|
| Reflected XSS | `search.php?q=` | `q` echoed without encoding | `<script>alert(1)</script>` |
| Stored XSS | reply box in `ticket.php` | reply body printed raw; cookie lacks HttpOnly | `<img src=x onerror=alert(document.cookie)>` |
| In-band SQLi (UNION) | `index.php?status=` | string concatenated into SQL | `' UNION SELECT id,username,password FROM users-- -` |
| Blind SQLi (boolean) | `check.php?id=` | number concatenated into SQL | `1 AND 1=1` vs `1 AND 1=2` |

Compare `vulnerable/` with `fixed/` to see each fix.

## Extras in this repo
- `scripts/blind_extract.py` — recovers the admin password hash purely via the
  blind SQLi oracle in `check.php` (binary search, no direct data access).
- `wordlist.txt` — small list for cracking the recovered hash with
  `hashcat -m 1400 -a 0 hash.txt wordlist.txt`, completing the chain from
  SQLi to an admin login.
- `reports/` — a filled PoC write-up for each vulnerability, plus
  `TEMPLATE.md` for adding more.

## Full solve
See `WALKTHROUGH.md` for a step-by-step solution to all four bugs,
including schema enumeration via `information_schema` for the SQLi — delete
it first if you want the repo to stay a challenge for others rather than a
worked solution.
