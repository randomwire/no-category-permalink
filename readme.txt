=== No Category Permalink ===
Contributors: randomwire
Donate link: https://ko-fi.com/randomwire
Tags: permalinks, categories, seo, url
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.8
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Removes the category base from your category permalinks.

== Description ==

By default, WordPress category URLs look like:
`example.com/category/news/`

This plugin removes the `/category/` base so your URLs become:
`example.com/news/`

**Features:**

* Cleaner, more SEO-friendly URLs
* Automatic 301 redirects from old URLs
* No settings required - works immediately on activation
* Lightweight with no database queries

**Important:** Avoid category slugs that conflict with page slugs or post names.

== Installation ==

1. Upload the plugin files to `/wp-content/plugins/no-category-permalink/`
2. Activate the plugin
3. Go to Settings > Permalinks and click "Save Changes" to flush rewrite rules
4. Your category URLs will now exclude `/category/`

== Frequently Asked Questions ==

= Will this break my existing category links? =

No. Old URLs with `/category/` automatically redirect to new URLs with 301 (permanent) redirects.

= What if I have a page with the same slug as a category? =

WordPress will prioritize pages over categories. Avoid slug conflicts between pages and categories.

= Does this work with custom taxonomies? =

No, this plugin only affects the built-in category taxonomy. Tag and custom taxonomy support may be added in a future release.

= Do I need to update my internal links? =

Old links will redirect automatically, but updating internal links to use the new format is recommended for best performance.

== Changelog ==

= 1.0.8 =
* Fixed: old category URLs redirect again when the post permalinks start with fixed text and Category base is empty (broken in 1.0.7).

= 1.0.7 =
* Fixed: category links no longer lead to "not found" when the post permalinks start with fixed text (e.g. /archives/%post_id%) and Category base is empty. WordPress then puts that text before the category base, and the plugin removed only the base. Old URLs in that form (e.g. /archives/category/news/) now redirect too.
* Fixed: a Category base entered with a slash in front (e.g. /cat) is now removed from category links too.

= 1.0.6 =
* Fixed: old category URLs with the base (e.g. /category/news/) now really 301-redirect to the new URL, including /page/N/ and feed URLs. Before, the old URLs no longer reached the plugin's redirect and WordPress sent visitors to whichever post it guessed from the slug.

= 1.0.5 =
* Updated the bundled Plugin Update Checker library to 6.0 (newer Markdown parser for release notes, a security precaution).
* Tested with WordPress 7.1.
* Packaging uses the current shared build script.

= 1.0.4 =
* Prepared plugin for WordPress.org plugin directory submission
* Updated plugin header metadata and documentation

= 1.0.3 =
* Code simplification

= 1.0.0 =
* Initial public release
* Removes category base from URLs
* Automatic 301 redirects for old URLs

== Upgrade Notice ==

= 1.0.4 =
WordPress.org release. Recommended update for all users.

= 1.0.0 =
First stable release.
