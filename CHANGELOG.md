# Changelog

## 2026-12-31

- Security: `server/mu-plugins/sph-locked-users.php` temporarily blocks three user
  accounts (login, password reset, application passwords). To unblock: remove the
  login from the list and set a new password.

## 2026-12-24

- Fixed: static sitemaps had not been updated since 2026-12-08. WordPress 7.2
  returns empty XSL stylesheets and the generator treated that as an error;
  it no longer renders them (`server/bin/sitemap-gen.py`, `sitemap-worker.php`).
  The old stylesheet URLs answer 410 (`server/mu-plugins/sph-cache.php`).
- Fixed: search timed out on every request. `server/mu-plugins/sph-search.php`
  searches titles only, newest first (about 2 s).
- Docs: server paths and the source of truth in `README.md`, new `AGENTS.md`.
