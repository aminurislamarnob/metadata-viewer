=== Metadata Viewer ===
Contributors: pluginizelab, aminurislam01
Donate link: https://www.buymeacoffee.com/aiarnob
Tags: metadata, post meta, user meta, custom post type meta, meta viewer
Requires at least: 6.0
Stable tag: 2.2.6
Tested up to: 7.2
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A plugin or theme developer can view metadata by this plugin easily. 

== Description ==

The Metadata Viewer plugin displays metadata keys and values for posts (posts, pages, custom post types), users, comments, taxonomy terms, WooCommerce products, and WooCommerce orders directly in admin edit screens — and on the Dokan vendor dashboard. It also includes an integrated realtime search feature.
Install one lightweight plugin to inspect metadata across common WordPress and WooCommerce object types from their native edit pages.


= Features =
* 👉 Posts Metadata Viewer
* 👉 Custom Post Types Metadata Viewer
* 👉 Pages Metadata Viewer
* 👉 Users Metadata Viewer
* 👉 Comments Metadata Viewer
* 👉 Taxonomy Terms Metadata Viewer
* 👉 WooCommerce Products Metadata Viewer
* 👉 WooCommerce Orders Metadata Viewer
* 👉 Dokan vendor dashboard: order & product metadata viewers
* 👉 HPOS-aware WooCommerce Orders metadata handling (supports sync on/off modes)
* 👉 Unified metadata table UI and realtime search across supported screens

== Support ==
If you find this plugin useful, consider supporting its development through a [donation](https://www.buymeacoffee.com/aiarnob).

== Installation ==

= FOR STANDARD INSTALLATION: =
Installing this plugin is very easy just like any other WordPress plugin. Please follow these instructions:
1. In your WordPress admin panel, go to Plugins > New Plugin, search for "Metadata Viewer" and click on "Install Now"
2. Alternatively, download the plugin and upload the metadata-viewer.zip to your plugins directory, which usually is /wp-content/plugins/.
3. Activate the plugin from plugins page.

== Changelog ==

= 2.2.6 =
* Security release. Updating is recommended for all sites.
* Metadata panels now follow the viewer's permissions: protected keys (the ones that start with `_`) show to administrators, and to shop managers on WooCommerce content.
* The Dokan vendor dashboard panels now follow Dokan's order and product permissions and its "Hide Customer Info" setting.
* Added the `metadata_viewer_can_view_protected_metadata` and `metadata_viewer_visible_metadata` filters.

= 2.2.5 =
* Verified compatibility up to WordPress 7.2.
* Aligned plugin header requirements and GPLv2+ license metadata with `readme.txt`.
* Declared `dashicons` as an explicit admin stylesheet dependency.

= 2.2.4 =
* Applied `table-layout: fixed` to the metadata table via a dedicated `tbl-fixed` class to prevent column-width clashes with host themes/plugins.

= 2.2.3 =
* Refreshed the readme feature list and documentation.

= 2.2.2 =
* Added order and product metadata viewers on the Dokan vendor dashboard ("Order Details" and "Edit Product" pages).
* Introduced a template loader so viewer markup lives in `templates/` and is overridable via the `metadata_viewer_template` filter.
* Made the metadata table search icon filterable.

= 2.2.1 =
* Added taxonomy term metadata viewer on taxonomy edit screens.
* Added comment metadata viewer on `comment.php?action=editcomment`.
* Improved WooCommerce order metadata loading with HPOS-aware behavior for sync enabled/disabled modes.
* Improved UI consistency by matching taxonomy and comment metadata sections with existing metadata box/table design.
* Added shared helper methods for metadata rendering and screen detection.
* Updated plugin documentation and feature list.