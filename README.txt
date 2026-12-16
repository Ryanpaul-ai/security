SECURITY LAB - INTEGRATED PROJECT
=================================

URLS
----
Main chooser:       http://localhost/security-lab/
Unsecured lab:      http://localhost/security-lab/unsecured/
Secured lab:        http://localhost/security-lab/secured/

FLOW
----
Each environment has its own login page. After successful login, the user is
redirected to that environment's comment section. Direct access to the comment
section is blocked unless the matching environment session is authenticated.

DATABASES
---------
Unsecured login:    login_lab_unsecured
Unsecured comments: comment_lab_unsecured
Secured login:      login_lab_secured
Secured comments:   comment_lab_secured

The connection settings preserve the supplied host (127.0.0.1), user (root),
blank password, and port (3308).

IMPORTANT DATABASE EXPECTATIONS
-------------------------------
Login tables:
- Both login databases must have a `users` table.
- The unsecured login code expects a plaintext `password` column, matching
  the supplied original unsecured login query.
- The secured login code expects the `password` column to contain hashes
  generated with PHP password_hash(), matching the supplied password_verify().

Comment tables:
- Both comment databases must have a `comments` table with at least:
  `id`, `username`, `comment`, and `created_at`.
- The code uses the logged-in username from the session when storing comments.

SECURITY DEMONSTRATION NOTES
----------------------------
The unsecured environment intentionally retains SQL injection and unsafe
HTML output behavior for a LOCAL classroom demonstration only.
Do not expose it to the public internet or use real credentials/data.

The secured environment uses a prepared statement for login and comment
insertion, password_verify() for password checking, and htmlspecialchars()
when displaying comments.

INSTALL
-------
1. Back up your existing login-lab and comment-lab folders.
2. Extract this `security-lab` folder into C:\\wamp64\\www\\
3. Confirm the four databases listed above exist in MySQL and that the
   configured MySQL port is still 3308.
4. Visit http://localhost/security-lab/

If your WAMP MySQL port differs, update db_login.php and db_comment.php
inside both environment folders.
