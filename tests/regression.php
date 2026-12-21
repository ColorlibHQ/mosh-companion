<?php
/**
 * Regression test. Not part of the release zip.
 *
 *   wp eval-file wp-content/plugins/mosh-companion/tests/regression.php
 *
 * Needs a throwaway site with the Mosh theme, Elementor and this plugin.
 * Checks marked [fix] fail on 1.0.
 */

define( 'LAB_SLUG', 'mosh-companion' );
defined( 'ABSPATH' ) || exit;

global $lab_failed, $lab_total; // WP-CLI includes this file inside a function.
$lab_failed = 0;
$lab_total  = 0;

function lab_check( $label, $ok, $got = '' ) {
	global $lab_failed, $lab_total;
	++$lab_total;
	$lab_failed += $ok ? 0 : 1;
	echo ( $ok ? 'ok    ' : 'FAIL  ' ) . $label . ( $ok || '' === $got ? '' : '  got: ' . substr( trim( is_string( $got ) ? $got : wp_json_encode( $got ) ), 0, 200 ) ) . "\n";
}

// Render one widget the way a page does.
function lab_widget( $type, $settings ) {
	$element = \Elementor\Plugin::$instance->elements_manager->create_element_instance( array( 'id' => 'lab' . wp_rand( 1000, 9999 ), 'elType' => 'widget', 'widgetType' => $type, 'settings' => $settings, 'elements' => array() ) );
	ob_start();
	$element->print_element();
	return ob_get_clean();
}

// Answer every request here and count them.
$lab_requests = 0;
$lab_answer   = array( 'code' => 400, 'body' => '' );
add_filter( 'pre_http_request', static function () use ( &$lab_requests, &$lab_answer ) {
	++$lab_requests;
	return array( 'headers' => array(), 'cookies' => array(), 'filename' => null, 'response' => array( 'code' => $lab_answer['code'], 'message' => '' ), 'body' => $lab_answer['body'] );
} );
$lab_instagram = static function ( $token, $calls ) use ( &$lab_requests ) {
	$api = Wpzoom_Instagram_Widget_API::getInstance();
	$api->set_access_token( $token );
	$lab_requests = 0;
	for ( $i = 0; $i < $calls; $i++ ) {
		$result = $api->get_items( '6', '400' );
	}
	return array( $lab_requests, $result );
};

list( $lab_n, $lab_r ) = $lab_instagram( '', 2 );
lab_check( '[fix] Instagram: no request without a token', 0 === $lab_n && false === $lab_r, $lab_n );
list( $lab_n, $lab_r ) = $lab_instagram( 'lab-error-' . wp_rand(), 3 );
lab_check( '[fix] Instagram: an error is remembered', 1 === $lab_n && false === $lab_r, $lab_n );
$lab_answer = array( 'code' => 200, 'body' => wp_json_encode( array( 'data' => array( array( 'link' => 'https://example.com/', 'user' => array( 'username' => 'lab' ), 'images' => array( 'low_resolution' => array( 'url' => 'https://example.com/a.jpg' ), 'standard_resolution' => array( 'url' => 'https://example.com/b.jpg' ), 'thumbnail' => array( 'url' => 'https://example.com/c.jpg' ) ), 'likes' => array( 'count' => 1 ), 'comments' => array( 'count' => 2 ) ) ) ) ) );
list( $lab_n, $lab_r ) = $lab_instagram( 'lab-good-' . wp_rand(), 3 );
lab_check( '[fix] Instagram: pictures are fetched once', 1 === $lab_n, $lab_n );
lab_check( 'Instagram: pictures are returned', is_array( $lab_r ) && 'lab' === $lab_r['username'] && 1 === count( $lab_r['items'] ), $lab_r );

// Demo data.
$lab_demo = dirname( __DIR__ ) . '/inc/demo-data/';
$lab_demo = is_dir( $lab_demo ) ? $lab_demo : WP_PLUGIN_DIR . '/' . LAB_SLUG . '/inc/demo-data/';
$lab_name = strtok( LAB_SLUG, '-' );
$lab_dat  = unserialize( file_get_contents( $lab_demo . $lab_name . '-customizer.dat' ), array( 'allowed_classes' => false ) );
lab_check( 'demo: the Customizer file can be read', is_array( $lab_dat ) && $lab_name === $lab_dat['template'] );
lab_check( '[fix] demo: no Instagram token and no map key', '' === $lab_dat['mods'][ $lab_name . '_igaccess_token' ] && '' === $lab_dat['mods'][ $lab_name . '_map_apikey' ] );
$lab_xml = file_get_contents( $lab_demo . $lab_name . '-demo.xml' );
lab_check( '[fix] demo: no private mail address', ! preg_match( '/@(gmail|msn)\.com/', $lab_xml ) );
preg_match_all( '#<wp:meta_key><!\[CDATA\[_mail\]\]></wp:meta_key>\s*<wp:meta_value><!\[CDATA\[(.*?)\]\]></wp:meta_value>#s', $lab_xml, $lab_m );
$lab_to = array();
foreach ( $lab_m[1] as $lab_v ) {
	$lab_v    = @unserialize( $lab_v, array( 'allowed_classes' => false ) );
	$lab_to[] = is_array( $lab_v ) ? $lab_v['recipient'] : 'unreadable';
}
lab_check( '[fix] demo: every contact form writes to the site administrator', $lab_to && array( '[_site_admin_email]' ) === array_values( array_unique( $lab_to ) ) );
lab_check( '[fix] demo: no contact form sends from a foreign domain', ! preg_match( '/wordpress@(?!example\.com)/', $lab_xml ) );
lab_check( '[fix] demo: nothing is loaded from the old demo domain', false === strpos( $lab_xml . file_get_contents( $lab_demo . 'mosh-widgets-demo.json' ) . file_get_contents( $lab_demo . 'mosh-customizer.dat' ), 'spondan.com' ) );

// The import gives those forms a sender on this site's domain.
if ( ! class_exists( 'WPCF7_ContactFormTemplate' ) ) {
	eval( 'class WPCF7_ContactFormTemplate { static function from_email() { return "wordpress@this-site.test"; } }' );
}
$lab_id   = wp_insert_post( array( 'post_type' => 'wpcf7_contact_form', 'post_title' => 'Lab', 'post_status' => 'publish' ) );
$lab_mail = array( 'sender' => '[your-name] <wordpress@example.com>', 'body' => "It's a \\ \"test\"" );
update_post_meta( $lab_id, '_mail', wp_slash( $lab_mail ) );
if ( function_exists( $lab_name . '_set_demo_form_sender' ) ) {
	call_user_func( $lab_name . '_set_demo_form_sender' );
}
$lab_mail['sender'] = '[your-name] <' . WPCF7_ContactFormTemplate::from_email() . '>';
lab_check( '[fix] demo: the imported form gets a sender of this site, and nothing else changes', $lab_mail === get_post_meta( $lab_id, '_mail', true ), get_post_meta( $lab_id, '_mail', true ) );
wp_delete_post( $lab_id, true );

// Elementor 3.26 removed two classes that the widgets use.
$lab_bad = array();
$lab_n   = 0;
foreach ( \Elementor\Plugin::$instance->widgets_manager->get_widget_types() as $lab_name => $lab_type ) {
	if ( false === strpos( get_class( $lab_type ), 'Moshelementor' ) ) {
		continue;
	}
	++$lab_n;
	try {
		$lab_type->get_controls();
	} catch ( Throwable $e ) {
		$lab_bad[] = $lab_name . ': ' . $e->getMessage();
	}
}
lab_check( "[fix] all $lab_n widgets work with this Elementor version", $lab_n > 15 && ! $lab_bad, $lab_bad );
if ( $lab_bad ) { // The rest of the test renders widgets: stand in for the classes, as 1.0.2 does.
	eval( 'namespace Elementor; class Scheme_Color { const COLOR_1 = "1"; const COLOR_2 = "2"; static function get_type() { return "color"; } } class Scheme_Typography { const TYPOGRAPHY_1 = "1"; static function get_type() { return "typography"; } }' );
}

// Rich text and shortcode fields.
add_shortcode( 'lab_form', static function () { return '<form class="lab"><input type="text" name="lab"></form>'; } );
$lab_text = '<p>Our <b>office</b> [lab_form]</p><iframe src="https://example.com/map" width="100"></iframe><form data-marker="1"></form>';
$lab_html = lab_widget( 'mosh-contact', array( 'form_shortcode' => '[lab_form]<form data-marker="2"></form>', 'contactinfo' => array( array( 'label' => $lab_text ) ) ) );
lab_check( '[fix] contact: tags that a post may not contain are removed', false === strpos( $lab_html, 'data-marker' ) );
lab_check( 'contact: shortcodes still print their form', 2 === substr_count( $lab_html, '<form class="lab">' ), $lab_html );
lab_check( 'contact: an embedded map is kept', false !== strpos( $lab_html, '<iframe src="https://example.com/map"' ) );
$lab_html = lab_widget( 'mosh-contact', array( 'form_shortcode' => '', 'contactinfo' => array( array( 'label' => '<p>Hi</p><style>.lab-code{color:red}</style><script>var labCode=1;</script><a href="whatsapp://send?phone=1">chat</a> <video controls><source src="https://example.com/a.mp4" type="video/mp4"></video>' ) ) ) );
lab_check( 'contact: code between style and script tags does not show as text', false === strpos( strip_tags( preg_replace( '@<(script|style)[^>]*>.*?</\\1>@si', '', $lab_html ) ), 'lab' ), $lab_html );
lab_check( 'contact: messenger links and videos are kept', false !== strpos( $lab_html, 'href="whatsapp://send?phone=1"' ) && false !== strpos( $lab_html, '<source src="https://example.com/a.mp4"' ), $lab_html );

// MailChimp's script asks the form address for a script.
$lab_mc = static function ( $url ) {
	wp_dequeue_script( 'mc-validate' );
	wp_register_script( 'mc-validate', 'https://example.com/x.js', array(), '1', true );
	$html = lab_widget( 'mosh-subscribe', array( 'acurl' => array( 'url' => $url ) ) );
	// MailChimp's script takes the first form of the page with this id, so no other form may have it.
	return array( wp_script_is( 'mc-validate', 'enqueued' ), false !== strpos( $html, 'action="' . esc_url( trim( $url ) ) . '"' ), false !== strpos( $html, '"mc-embedded-subscribe-form"' ) );
};
lab_check( 'newsletter: a MailChimp address gets the MailChimp script', array( true, true, true ) === $lab_mc( ' https://lab.us1.list-manage.com/subscribe/post?u=1&id=2' ) );
lab_check( 'newsletter: numbered MailChimp hosts too', array( true, true, true ) === $lab_mc( '//lab.us1.list-manage1.com/subscribe/post?u=1' ) );
foreach ( array( 'https://example.com/signup', 'https://list-manage.com.example.com/x', 'https://example.com/.list-manage.com', 'https://lab.us1.list-manage.com/track/click?u=1&id=2', 'https://lab.list-manage12.com/subscribe/post?u=1' ) as $lab_u ) {
	lab_check( "[fix] newsletter: $lab_u does not", array( false, true, false ) === $lab_mc( $lab_u ), $lab_mc( $lab_u ) );
}

// Drafts. The Elementor editor renders widgets in an admin request.
$lab_ids = array();
foreach ( array( 'draft', 'publish' ) as $lab_status ) {
	$lab_ids[] = wp_insert_post( array( 'post_type' => 'mosh-portfolio', 'post_title' => "Lab $lab_status item", 'post_content' => 'x', 'post_status' => $lab_status ) );
}
set_current_screen( 'dashboard' );
$lab_html = do_shortcode( '[moshfolio limit="20"]' );
lab_check( '[fix] portfolio: no drafts in the editor', false === strpos( $lab_html, 'Lab draft item' ), $lab_html );
lab_check( 'portfolio: published items are listed', false !== strpos( $lab_html, 'Lab publish item' ), $lab_html );
array_map( static function ( $id ) { wp_delete_post( $id, true ); }, $lab_ids );

// Browsers must fetch the changed scripts.
$GLOBALS['current_screen'] = null;
do_action( 'wp_enqueue_scripts' );
$lab_old = array();
foreach ( array( 'mosh-companion-script', 'owl-carousel', 'isotope', 'mosh-companion' ) as $lab_h ) {
	$lab_v = wp_scripts()->registered[ $lab_h ]->ver ?? 'missing';
	if ( MOSH_COMPANION_VERSION !== $lab_v || '1.0' === $lab_v ) {
		$lab_old[] = "$lab_h $lab_v";
	}
}
lab_check( '[fix] the changed scripts have a new version', ! $lab_old, $lab_old );

echo "\n" . ( $lab_total - $lab_failed ) . " of $lab_total checks passed\n";
exit( $lab_failed ? 1 : 0 );
