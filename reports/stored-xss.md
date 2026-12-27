# Stored XSS — ticket replies

- Severity / CVSS vector: High — AV:N/AC:L/PR:L/UI:N/S:C/C:H/I:H/A:N (~8.0)
- Affected file and parameter: `ticket.php`, POST parameter `body`

## Description
Ticket replies are saved to the `replies` table as-is and later printed
without encoding when the ticket is viewed, so a malicious reply executes in
the browser of every user (including an admin) who opens that ticket.

## Vulnerable code (why it happens)
```php
// ticket.php
foreach ($db->query(...) as $r) {
  echo '<div class="t"><b>'.e($r['username']).'</b><br>'.$r['body'].'</div>';
}
```
`$r['username']` is encoded, but `$r['body']` — the attacker-controlled
reply text — is concatenated raw. The session cookie also lacks the
`HttpOnly` flag, so JavaScript can read it.

## Steps to reproduce
1. Log in as `user`, open ticket `#1`.
2. In the reply box submit:
   `<img src=x onerror=alert(document.cookie)>`
3. The alert fires immediately, and again every time anyone re-opens the
   ticket, because the payload is stored, not reflected (screenshot:
   `stored-xss.png`).
4. In a real deployment the payload would `fetch()` the cookie to an
   attacker server instead of alerting it.

## Impact
Any user — including an administrator who reviews tickets — who opens the
ticket has their session stolen, enabling full account takeover without
phishing a password.

## Remediation
```diff
- echo '<div class="t"><b>'.e($r['username']).'</b><br>'.$r['body'].'</div>';
+ echo '<div class="t"><b>'.e($r['username']).'</b><br>'.nl2br(e($r['body'])).'</div>';
```
plus setting the session cookie's `HttpOnly` flag so that even a missed XSS
can't read it via JavaScript.

## Retest on the fixed version
Submitting the same payload on `8081` stores and displays the literal
`<img src=x onerror=alert(document.cookie)>` text; no script executes, and
`document.cookie` in devtools no longer lists the session cookie's name.
