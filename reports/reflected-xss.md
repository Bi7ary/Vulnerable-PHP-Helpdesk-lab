# Reflected XSS — search.php

- Severity / CVSS vector: Medium-High — AV:N/AC:L/PR:L/UI:R/S:C/C:L/I:L/A:N (~6.1)
- Affected file and parameter: `search.php`, GET parameter `q`

## Description
The search box echoes the query back into the page ("Results for: ...") without
any output encoding, so HTML/JavaScript in `q` is parsed and executed by the
victim's browser.

## Vulnerable code (why it happens)
```php
// search.php
$q = $_GET['q'] ?? '';
...
echo "<p>Results for: $q</p>";   // $q inserted raw into HTML
```
There is no call to `htmlspecialchars()` (the app's own `e()` helper) before
`$q` is written to the response.

## Steps to reproduce
1. Log in as `user` / `password123`.
2. Visit:
   `http://127.0.0.1:8080/search.php?q=<script>alert(document.cookie)</script>`
3. The script executes immediately on page load, popping an alert with the
   session cookie (screenshot: `search-xss.png`).
4. Real-world variant: send this URL to the admin in a support message; when
   they open it, their cookie is sent to an attacker-controlled endpoint
   instead of `alert()`.

## Impact
Session hijacking, phishing inside a trusted page, or forced actions in the
victim's session (CSRF-style) — all without needing credentials, only a click.

## Remediation
```diff
- echo "<p>Results for: $q</p>";
+ echo '<p>Results for: '.e($q).'</p>';
```
`e()` wraps `htmlspecialchars($s, ENT_QUOTES, 'UTF-8')`, so `<`, `>`, `"` and
`'` are encoded and the browser renders them as text, not markup.

## Retest on the fixed version
`http://127.0.0.1:8081/search.php?q=<script>alert(1)</script>` shows the
literal text `<script>alert(1)</script>` on the page; no alert fires.
