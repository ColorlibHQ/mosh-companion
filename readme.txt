=== Plugin Name ===
Contributors: silkalns
Tags: woocommerce, widgets, plugin, demo, companion, home page, one page, parallax, social, portfolio, projects
Requires at least: 4.6
Tested up to: 7.2
Requires PHP: 5.6
Stable tag: 1.0.2
License: GPLv3 or later
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Mosh Companion is a companion plugin for Companion WordPress theme by Colorlib.com.
== Description ==

Companion Companion is a companion for Companion One Page WordPress theme by Colorlib.com. This plugin won't do anything for other free or premium WordPress themes and you need to download and install <a href="https://colorlib.com/wp/themes/mosh/" target="_blank">Companion</a>. If you are having problems with Companion theme or its companion plugin the fastest way to receive help is via our theme <a href="https://colorlib.com/wp/forums" target="_blank">support forum</a>.

This plugin will add necessary WordPress widgets and allow to import demo content which will help you to with website setup.

While Companion is a great one page WordPress theme it might not be for everyone therefore you might want to check other free <a href="https://colorlib.com/wp/themes/" target="_blank">WordPress themes</a> that are created by Colorlib.

= Plugin Options =

* Creates required WordPress widgets to be used in theme
* Creates demo(dummy) content for widgets to make them easier to use and understand how they work
* Provides an option to import demo(dummy) content.

= About Colorlib =

Colorlib is the best and by far the most popular source for free and premium WordPress themes. Our themes has been downloaded over 1,5 million times and are used by developers, webmasters and regular users all over the world. We believe in open source and that's why we have made our themes free to use for private and commercial use.

= Further Reading =

If you are new to WordPress but are dedicated to <a href="https://colorlib.com/wp/how-to-make-a-website/" target="_blank" >make a website</a> on your own Colorlib is the right place to start. Usually the trickiest part is to choose the right hosting because all hosting providers are not equal. We have outlined the best <a href="https://colorlib.com/wp/wordpress-hosting/" target="_blank"> WordPress hosting</a> providers and we hope you'll find them useful.


== Installation ==

This section describes how to install the plugin and get it working.

1. Upload the whole contents of the folder `shapely-companion` to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress dashboard
3. Enjoy using it :)


== Frequently Asked Questions ==

= What themes this plugin supports? =

Currently it works only with Companion theme.

= Am I obligated to use it? =

You can still use Companion theme without this plugin but you won't be able to import demo content and use theme specific widgets that you see on front page of theme demo.

== Changelog ==

= 1.0.2 =
* Security: a contributor could place content in a post that ran a script through the portfolio, the carousels or the load more button of this plugin.
* Security: the newsletter form loads the MailChimp script only for MailChimp sign-up addresses. Any other form address could make it run foreign code. Such forms are now sent the normal way.
* Security: rich text and shortcode fields of the widgets are filtered. Scripts, styles and forms pasted into them are removed; embedded maps, videos and contact form shortcodes still work.
* Security: the demo content no longer contains an Instagram token and a Google Maps key. If you imported the demo before, enter your own keys in the Customizer.
* Security: the contact form of the demo content sent its messages to a private address. It now uses the administrator address of your site. If you imported the demo before, check the "To" address under Contact > Contact Forms > Mail.
* Fixed: a fatal error with Elementor 3.26 and later.
* Fixed: the demo import found none of its images. They are on a working address again.
* Fixed: the Instagram widget no longer sends a request on every page view.
* Fixed: quotes in the Contact Info widget were shown with a backslash. Remove the backslashes from texts you saved before once.
* Fixed: the Latest Post widget changed the current post for everything after it.

= 1.0.0 =
* Initial release.
