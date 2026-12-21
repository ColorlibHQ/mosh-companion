<?php
if ( ! defined( 'WPINC' ) ) {
	die;
}
/**
 * @Packge     : Mosh Companion
 * @Version    : 1.0
 * @Author     : Colorlib
 * @Author     URI : http://colorlib.com/wp/
 *
 */

// Section Heading
function mosh_section_heading( $title = '', $subtitle = '' ) {
	?>
	<div class="container">
		<div class="row">
			<div class="col-12">
				<div class="section-heading text-center">
					<?php
					// Sub title
					if ( $subtitle ) {
						echo '<p>' . esc_html( $subtitle ) . '</p>';
					}
					// Title
					if ( $title ) {
						echo '<h2>' . esc_html( $title ) . '</h2>';
					}
					?>
				</div>
			</div>
		</div>
	</div>
	<?php
}

// Enqueue scripts
add_action( 'wp_enqueue_scripts', 'mosh_companion_frontend_scripts' );
function mosh_companion_frontend_scripts() {

	wp_enqueue_script( 'mosh-companion-script', plugins_url( '../js/loadmore-ajax.js', __FILE__ ), array( 'jquery' ), MOSH_COMPANION_VERSION, true );

}

/**
 * Filter the rich text of the Elementor widgets.
 *
 * The theme's mosh_get_textareahtml_output() formats text and does not sanitize it.
 * Allows what a post may contain, plus embedded maps and players and the links of
 * messengers. Run it before shortcodes are expanded, so that contact forms stay intact.
 *
 * @param string $html Text from a widget setting.
 * @return string
 */
function mosh_companion_kses( $html ) {
	$allowed           = wp_kses_allowed_html( 'post' );
	$allowed['iframe'] = array_fill_keys( array( 'src', 'width', 'height', 'style', 'class', 'title', 'name', 'frameborder', 'scrolling', 'allow', 'allowfullscreen', 'loading', 'referrerpolicy', 'id' ), true );
	$allowed['source'] = array_fill_keys( array( 'src', 'type', 'media', 'srcset', 'sizes' ), true );

	// wp_kses() removes only the tags. Without this the code between them would show as text.
	$html = preg_replace( '@<(script|style)[^>]*?>.*?</\\1>@si', '', (string) $html );

	return wp_kses( $html, $allowed, array_merge( wp_allowed_protocols(), array( 'skype', 'whatsapp', 'viber', 'tg' ) ) );
}
