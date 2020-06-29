=== Falang ===
Contributors: sbouey
Donate link: www.faboba.com/falangw/
Tags: multilanguage, multilingual, bilingual, language, translation, international, localization, multi language, wpml, polylang
Requires at least: 4.7
Tested up to: 5.4.2
Requires PHP: 5.6
Stable tag: 1.3
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Falang is the easiest multilanguage plugin you can use to translate a wordpress site.

== Description ==

Falang is a multilanguage plugin for wordpress. It's allows you to translate an exisiting wordpress site to other languages.
Support natively woocommerce (product, variation, category,tag,attribute...)

Concept :
- Support all languages supported by Wordpress (rtl and ltr)
- Translate Post, Menus, Categories to other language from the component.
- You can use Yandex to help you in the translation.(more system comming)
- Display default language if the content is not translated.
- Language switcher widget configurable to display flags and/or language name
- Language code directly in the url.
- Translate posts and terms permalinks
- No  extra tables created.
- Falang is not for wordpress multisite.

== Installation ==

1 - Upload the entire falang folder to the `/wp-content/plugins/` directory.
2 - Activate the plugin through the 'Plugins' menu in WordPress.
3 - Add languages
4 - Set the default language (main language of your site)
5 - Add the widget Language switcher to your site
6 - Translate to other language your post / menus ...

== Frequently Asked Questions ==

= Is Falang Translate free? =
Yes but without on site support.

= Where to find help ? =
* First time users should read [Falang - Documentation](https://www.faboba.com/falangw/), which explains the basics with a lot of screenshots.


== Screenshots ==

1. The Post Listing translation panel
2. The Post translation edition.
3. The Language Listing panel.

== Changelog ==
=1.3 (29/06/2020)
 add display category and tag translation in wp admin
 nav_menu_item is set translatable by default on install
 post_tag is set translatable by default on install
 woocommerce reformat attribute page translation
 woocommerce display atribute translation in table
 atachement is translatable
 change term translation page display
 change menu translation page display
 change posts/.... translation page display
 taxonomy can be saved even if not enabled in settings
 fix bug on woocommerce endpoint translation
 fix warning message on save settings

=1.2.3 (05/06/2020)
* fix short description display
* fix preview url in post/product
* fix excerpt translation problem
* add debug display for post
* fix language list target on post page

=1.2.2 (02/06/2020)
* add woocommerce short description support
* post_excerpt translation changed to textarea

=1.2.1  (01/06/2020)
* add Divi support.
* add woocommerce attributes support
* fix post_name save now sanitized
* fix rewrite_rules problem
* fix update settings warning

=1.2 (12/05/2020)
* add print_language_switch action (display switcher by code in template)
* add language image on post translation page
* change source and target position
* add hide source on post translation page
* add filter by language in widget
* add first activation notice
* modify display in translation page

=1.1 (28/04/2020)
* add wpml compatiblity for string translation <3.2 and >3.2
* add filter by string context
* add string group filtering
* add display string translated and not not translated
* fix publish on post
* fix option slash save
* fix string delete

=1.0.7 (17/04/2020)
* improve options translation speed and memory
* fix 404 when show_slug is on
* fix post notice translation.
* add page_on_front to option translation

=1.0.6(30/03/2020)
* add ID column to the post,term,menu translation page
* fix display problem on post/page/woocommerce product page.....
* fix bug on page to display published status
* fix display for block content loose <p>
* fix display on text input view in wp_editor


=1.0.5
* add post type filter in post translation page.

=1.0.4
* fix frontend warning and notice
* fix backend translate menu display
* fix backend translate title display
* fix backend previous value for custom menu translation

=1.0.3
* fix warning on settings page
* fix Walker Dropdown walk message argument
* fix button display on post translation page
* compatible with Wordpress 5.3
* fix notice on term list translation page

=1.0.2
* Add Falang icon
* Remove edit/delete row action for post with specific language
* widget echo missing on title

= 1.0.1
* change Author to entreprise name

= 1.0.0
* Refactor add language page
* use select2 to show flags in the list
* Add confirmation message on language delete.

= 0.9.3
* Fix bug when show slug for main language slug was set to false
* Fix save settings translate option

= 0.9.2
* Fix post meta translation
* Add term filter on term translation page
* Add display translation on term translation page
* Add translation status on term translation page
* Add menu filter on menu translation page
* Add display translation on menu translation page
* Add translation status on menu translation page

= 0.9.1 =
* Fix yandex translation call for non english default language
* Fix iso code
* Fix khmer iso code
* Add language flag on Header table
* Fix posts page default language
* Fix pages page default language
* Add filter by post_title in posts translation page
* Add published display in posts translation page
* Add translation or native title display in posts translation page

= 0.9 =
* Initial release

== Upgrade Notice ==

No notice yet.