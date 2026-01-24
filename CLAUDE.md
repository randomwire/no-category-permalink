# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

This is a WordPress plugin that removes the category base (e.g., `/category/`) from category permalinks. It transforms URLs like `mysite.com/category/my-category/` into `mysite.com/my-category/`.

## Testing

This plugin runs within WordPress and requires manual testing in a WordPress environment:

1. Activate the plugin in WordPress admin (Plugins > Installed Plugins)
2. Visit a category page to verify the URL has no category base
3. Test old URLs with category base redirect properly (301)
4. Test nested categories (e.g., `/parent/child/` instead of `/category/parent/child/`)

## Architecture

The plugin is a single-file implementation (`no-category-permalink.php`) using a single class:

**No_Category_Permalink** - Main plugin class with these responsibilities:
- `category_rewrite_rules()` - Generates custom rewrite rules for each category without the base prefix
- `remove_category_base()` - Filters category links to strip the base from generated URLs
- `redirect_old_category_url()` - Handles 301 redirects from old URLs (with base) to new URLs
- `get_category_path()` - Recursively builds full path for nested categories
- `maybe_flush_rules()` - Auto-flushes rewrite rules on version change (no admin action needed)

## Key Implementation Details

- Rewrite rules are generated per-category (supports pagination and feeds)
- Parent/child hierarchy is preserved in URLs via recursive path building
- Only affects the built-in `category` taxonomy, not custom taxonomies
- Uses version tracking (`no_category_permalink_version` option) to auto-flush rules on updates
- Cleanup on deactivation removes the version option and flushes rules
