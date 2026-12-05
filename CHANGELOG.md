# Changelog

## 1.0.6 - 2026-12-05

- Fixed: old category URLs with the base (e.g. `/category/news/`) now really 301-redirect to the new URL, including `/page/N/` and feed URLs. The plugin replaced WordPress's category rewrite rules without keeping rules for the old base, so those URLs never reached the redirect and WordPress redirected to whichever post it guessed from the slug instead.

## 1.0.5 - 2026-12-05

- Updated the bundled Plugin Update Checker library to 6.0 (newer Markdown parser for release notes, a security precaution).
- Tested with WordPress 7.1.
- Packaging uses the current shared build script.

## 1.0.4 - 2026-05-28

- Prepared plugin for WordPress.org plugin directory submission
- Updated plugin header metadata and documentation

## 1.0.3

- Code simplification

## 1.0.0 - 2026-01-23

- Initial public release
- Removes category base from permalinks
- Supports nested/subcategories
- Automatic 301 redirects from old URLs
- Auto-flushes rewrite rules on activation
