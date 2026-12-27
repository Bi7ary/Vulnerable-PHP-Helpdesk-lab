# Blind SQL Injection (boolean-based) — check.php

- Severity / CVSS vector: High — AV:N/AC:L/PR:L/UI:N/S:U/C:H/I:N/A:N (~7.1)
- Affected file and parameter: `check.php`, GET parameter `id`

## Description
`check.php` only ever returns "Ticket exists." or "Ticket not found.", with
no data and no SQL error shown — but `id` is still concatenated into the
query, so the true/false response itself can be used as a one-bit oracle to
extract arbitrary data.

## Vulnerable code (why it happens)
```php
// check.php
$id = $_GET['id'] ?? '1';
$r = $db->query("SELECT id FROM tickets WHERE id=$id");
$found = $r->num_rows > 0;
echo $found ? '<p>Ticket exists.</p>' : '<p>Ticket not found.</p>';
```

## Steps to reproduce
1. Confirm the condition is evaluated inside SQL, not just PHP:
   - `check.php?id=1 AND 1=1` → "Ticket exists."
   - `check.php?id=1 AND 1=2` → "Ticket not found."
2. Ask yes/no questions about other tables:
   `check.php?id=1 AND (SELECT username FROM users WHERE id=1)='admin'`
   → "Ticket exists." confirms the guess.
3. Automate character-by-character extraction of the admin hash with a
   binary search, e.g. for each position `i`:
   `id=1 AND ASCII(SUBSTRING((SELECT password FROM users WHERE
   username='admin'),{i},1)) > {mid}`
   A small Python script (`scripts/blind_extract.py`) narrows `mid` with
   binary search per character and reconstructs the full hash without ever
   seeing it directly.

## Impact
Even a page that returns no error and no visible data can leak any value in
the database, one bit at a time — it's slower than the UNION-based SQLi but
not meaningfully less dangerous, and harder to spot in logs/WAFs tuned only
for error-based payloads.

## Remediation
```diff
- $r = $db->query("SELECT id FROM tickets WHERE id=$id");
- $found = $r->num_rows > 0;
+ $n = (int)$id;
+ $st = $db->prepare('SELECT id FROM tickets WHERE id=?');
+ $st->bind_param('i', $n);
+ $st->execute();
+ $r = $st->get_result();
+ $found = $r->num_rows > 0;
```
Casting to `(int)` and using a bound parameter means only a genuine integer
ever reaches the query, closing off the boolean oracle entirely.

## Retest on the fixed version
`check.php?id=1 AND 1=1` and `check.php?id=1 AND 1=2` on `8081` both behave
identically to `check.php?id=999` (not found) or `check.php?id=1` (exists)
— the injected SQL has no effect, it's just truncated to the leading `1`.
