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
	if( $title || $subtitle ) :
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
	endif;
}

// Enqueue scripts
add_action( 'wp_enqueue_scripts', 'mosh_companion_frontend_scripts', 99 );
function mosh_companion_frontend_scripts() {

	wp_enqueue_script( 'mosh-companion-script', plugins_url( '../js/loadmore-ajax.js', __FILE__ ), array( 'masonry', 'mosh-ui-js' ), '1.0-s2', true );

}
// 
add_action( 'wp_ajax_mosh_portfolio_ajax', 'mosh_portfolio_ajax' );

add_action( 'wp_ajax_nopriv_mosh_portfolio_ajax', 'mosh_portfolio_ajax' );
function mosh_portfolio_ajax( ){

	// The page sends its own portfolio items back, and page caches rule out a nonce. So take
	// only the expected shape, escape all of it, and do not answer as an HTML page.
	header( 'Content-Type: text/plain; charset=' . get_option( 'blog_charset' ) );

	ob_start();

	if( !empty( $_POST['elsettings'] ) && is_array( $_POST['elsettings'] ) ):


		$offset = isset( $_POST['postNumber'] ) && is_scalar( $_POST['postNumber'] ) ? absint( $_POST['postNumber'] ) : 0;
		$items  = array_slice( wp_unslash( $_POST['elsettings'] ), $offset );

	    $i = 0;
	    foreach( $items as $val ):

	    if( !is_array( $val ) ){
	        continue;
	    }
	    foreach( array( 'label', 'title', 'sub-title', 'sub-title-url' ) as $key ){
	        $val[$key] = isset( $val[$key] ) && is_scalar( $val[$key] ) ? (string) $val[$key] : '';
	    }
	    if( !isset( $val['img']['url'] ) || !is_string( $val['img']['url'] ) ){
	        $val['img'] = array( 'url' => '' );
	    }

	    $tagclass = sanitize_title_with_dashes( $val['label'] );
	    $i++;
	?>
	<div class="single_gallery_item <?php echo esc_attr( $tagclass ); ?>">
	    <?php 
	    if( !empty( $val['img']['url'] ) ){
	        echo '<img src="'.esc_url( $val['img']['url'] ).'" />';
	    }
	    ?>
	    <div class="gallery-hover-overlay d-flex align-items-center justify-content-center">
	        <div class="port-hover-text text-center">
	            <?php 
	            if( !empty( $val['title'] ) ){
	                echo mosh_heading_tag(
	                    array(
	                        'tag'  => 'h4',
	                        'text' => esc_html( $val['title'] )
	                    )
	                );
	            }

	            if( !empty( $val['sub-title-url'] ) &&  !empty( $val['sub-title'] ) ){
	                echo '<a href="'.esc_url( $val['sub-title-url'] ).'">'.esc_html( $val['sub-title'] ).'</a>';
	            }else{
	                echo '<p>'.esc_html( $val['sub-title'] ).'</p>';
	            }
	            ?>
	            
	        </div>
	    </div>
	</div>

	<?php 

	if( !empty( $_POST['postIncrNumber'] ) ){

	    if( $i == $_POST['postIncrNumber'] ){
	        break;
	    }
	}
	    endforeach;
	endif;
	echo ob_get_clean();
	die();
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
