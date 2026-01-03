<?php
/**
 * Plugin Name: Custom Brands Grid for WooCommerce
 * Description: A powerful system to display WooCommerce brands with an admin settings panel.
 * Version: 2.3
 * Author: Abdulrahman Khaled
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1. ADMIN DASHBOARD & SETTINGS
 */
class Custom_Brands_Grid_Admin {

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	public function add_admin_menu() {
		add_menu_page('Brands Grid', 'Brands Grid', 'manage_options', 'custom-brands-grid', array( $this, 'settings_page' ), 'dashicons-grid-view', 56);
		add_submenu_page('custom-brands-grid', 'Shortcode Guide', 'Shortcode Guide', 'manage_options', 'brands-shortcode-guide', array( $this, 'guide_page' ));
	}

	public function register_settings() {
		$settings = array(
			'lcm_brands_grayscale', 'lcm_brands_radius', 'lcm_brands_shadow', 'lcm_brands_autoplay', 
			'lcm_single_brand_display', 'lcm_logo_h_desk', 'lcm_logo_h_tab', 'lcm_logo_h_mob', 
			'lcm_font_s_desk', 'lcm_font_s_tab', 'lcm_font_s_mob'
		);
		foreach($settings as $setting) {
			register_setting( 'lcm_brands_settings', $setting );
		}
	}

	public function settings_page() {
		?>
		<div class="wrap" style="background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-top: 20px; max-width: 800px;">
			<h1 style="font-weight: 800; color: #333; margin-bottom: 25px;">Brands Grid Settings</h1>
			<form method="post" action="options.php">
				<?php settings_fields( 'lcm_brands_settings' ); ?>
				
				<h2 style="border-bottom: 1px solid #eee; padding-bottom: 10px;">General Design</h2>
				<table class="form-table">
					<tr>
						<th scope="row">Grayscale Effect</th>
						<td>
							<input type="checkbox" name="lcm_brands_grayscale" value="1" <?php checked( 1, get_option( 'lcm_brands_grayscale', 1 ) ); ?> />
							<label>Enable black & white effect on logos (hover to color)</label>
						</td>
					</tr>
					<tr>
						<th scope="row">Shadow Effect</th>
						<td>
							<input type="checkbox" name="lcm_brands_shadow" value="1" <?php checked( 1, get_option( 'lcm_brands_shadow', 0 ) ); ?> />
							<label>Enable soft shadow on items</label>
						</td>
					</tr>
					<tr>
						<th scope="row">Border Radius</th>
						<td><input type="number" name="lcm_brands_radius" value="<?php echo esc_attr( get_option( 'lcm_brands_radius', 12 ) ); ?>" style="width: 80px;" /> px</td>
					</tr>
					<tr>
						<th scope="row">Carousel Autoplay Speed</th>
						<td><input type="number" name="lcm_brands_autoplay" value="<?php echo esc_attr( get_option( 'lcm_brands_autoplay', 4000 ) ); ?>" style="width: 100px;" /> ms</td>
					</tr>
				</table>

				<h2 style="border-bottom: 1px solid #eee; padding-bottom: 10px; margin-top: 30px;">Single Product Responsive Sizing</h2>
				<p class="description">Control sizing specifically for the brand logo and name on single product pages.</p>
				<table class="form-table">
					<tr style="background: #fdfdfd; font-weight: bold;"><td>Device</td><td>Logo Max Height (px)</td><td>Font Size (px)</td></tr>
					<tr>
						<th scope="row">Desktop</th>
						<td><input type="number" name="lcm_logo_h_desk" value="<?php echo esc_attr( get_option( 'lcm_logo_h_desk', 30 ) ); ?>" style="width: 80px;" /></td>
						<td><input type="number" name="lcm_font_s_desk" value="<?php echo esc_attr( get_option( 'lcm_font_s_desk', 11 ) ); ?>" style="width: 80px;" /></td>
					</tr>
					<tr>
						<th scope="row">Tablet</th>
						<td><input type="number" name="lcm_logo_h_tab" value="<?php echo esc_attr( get_option( 'lcm_logo_h_tab', 25 ) ); ?>" style="width: 80px;" /></td>
						<td><input type="number" name="lcm_font_s_tab" value="<?php echo esc_attr( get_option( 'lcm_font_s_tab', 10 ) ); ?>" style="width: 80px;" /></td>
					</tr>
					<tr>
						<th scope="row">Mobile</th>
						<td><input type="number" name="lcm_logo_h_mob" value="<?php echo esc_attr( get_option( 'lcm_logo_h_mob', 20 ) ); ?>" style="width: 80px;" /></td>
						<td><input type="number" name="lcm_font_s_mob" value="<?php echo esc_attr( get_option( 'lcm_font_s_mob', 9 ) ); ?>" style="width: 80px;" /></td>
					</tr>
				</table>

				<h2 style="border-bottom: 1px solid #eee; padding-bottom: 10px; margin-top: 30px;">Display Format</h2>
				<table class="form-table">
					<tr>
						<th scope="row">Single Product Display</th>
						<td>
							<select name="lcm_single_brand_display" style="width: 250px;">
								<option value="text" <?php selected( 'text', get_option( 'lcm_single_brand_display', 'text' ) ); ?>>Text Only (Default)</option>
								<option value="logo" <?php selected( 'logo', get_option( 'lcm_single_brand_display', 'text' ) ); ?>>Logo Only</option>
								<option value="both" <?php selected( 'both', get_option( 'lcm_single_brand_display', 'text' ) ); ?>>Logo and Text</option>
							</select>
						</td>
					</tr>
				</table>
				
				<?php submit_button( 'Save All Settings', 'primary', 'submit', true, array( 'style' => 'background: #333; border: none; padding: 10px 30px; font-weight: bold; border-radius: 5px;' ) ); ?>
			</form>
		</div>
		<?php
	}

	public function guide_page() {
		?>
		<div class="wrap" style="max-width: 900px;">
			<h1 style="font-weight: 800; margin-bottom: 20px;">Shortcode Guide</h1>
			<div style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
				<h3>[brands_grid columns="4" hide_empty="1"]</h3>
				<p>Displays brands in a clean grid layout.</p>
				<h3 style="margin-top:20px;">[brands_carousel items="5" hide_empty="1"]</h3>
				<p>Displays brands in a modern sliding carousel.</p>
			</div>
		</div>
		<?php
	}
}
new Custom_Brands_Grid_Admin();

/**
 * 2. CORE FUNCTIONS
 */
function lcm_get_brands_data( $atts ) {
	$args = shortcode_atts( array( 'hide_empty' => '0', 'orderby' => 'name', 'order' => 'ASC', 'number' => '' ), $atts );
	return get_terms( array( 'taxonomy' => 'product_brand', 'hide_empty' => (bool)$args['hide_empty'], 'orderby' => $args['orderby'], 'order' => $args['order'], 'number' => $args['number'] ) );
}

/**
 * 3. SINGLE PRODUCT INTEGRATION
 */
add_filter( 'woocommerce_product_brands_output', function( $output, $terms, $post_id ) {
	$display = get_option( 'lcm_single_brand_display', 'text' );
	if ( 'text' === $display || empty( $terms ) ) return $output;

	$taxonomy = get_taxonomy( 'product_brand' );
	$label    = ( count( $terms ) > 1 ) ? $taxonomy->labels->name : $taxonomy->labels->singular_name;

	$html = '<div class="lcm-single-product-brands" style="margin-top: 15px; display: flex; align-items: flex-start; gap: 8px;">';
	$html .= '<span style="font-weight: bold; margin-top: 2px; font-size: 13px;">' . esc_html( $label ) . ': </span>';
	$html .= '<div style="display: flex; flex-wrap: wrap; gap: 10px;">';
	
	foreach ( $terms as $term ) {
		$img_id = get_term_meta( $term->term_id, 'thumbnail_id', true );
		$img_url = $img_id ? wp_get_attachment_image_url( $img_id, 'full' ) : wc_placeholder_img_src();
		$html .= '<a href="' . esc_url( get_term_link( $term ) ) . '" class="lcm-single-brand-item" style="display: inline-flex; flex-direction: column; align-items: center; text-decoration: none !important; color: inherit; width: auto; min-width: 40px;">';
		if ( in_array($display, array('logo', 'both')) ) {
			$html .= '<img src="' . esc_url( $img_url ) . '" class="lcm-single-logo-img" style="object-fit: contain; margin-bottom: 2px; border-radius: 2px; display: block; border: none !important;">';
		}
		if ( 'both' === $display ) {
			$html .= '<span class="lcm-single-brand-name" style="font-weight: 600; line-height: 1.1; text-align: center; border: none !important;">' . esc_html( $term->name ) . '</span>';
		}
		$html .= '</a>';
	}
	$html .= '</div></div>';
	return $html;
}, 20, 3 );

/**
 * 4. DYNAMIC STYLING
 */
add_action('wp_head', function() {
	$radius = intval( get_option('lcm_brands_radius', 12) );
	$shadow = get_option('lcm_brands_shadow', 0);
	$gray   = get_option('lcm_brands_grayscale', 1);
	
	$lh_desk = intval( get_option('lcm_logo_h_desk', 30) ) ?: 30;
	$lh_tab  = intval( get_option('lcm_logo_h_tab', 25) ) ?: 25;
	$lh_mob  = intval( get_option('lcm_logo_h_mob', 20) ) ?: 20;
	$fs_desk = intval( get_option('lcm_font_s_desk', 11) ) ?: 11;
	$fs_tab  = intval( get_option('lcm_font_s_tab', 10) ) ?: 10;
	$fs_mob  = intval( get_option('lcm_font_s_mob', 9) ) ?: 9;
	?>
	<style id="lcm-brands-final-css">
		/* --- Single Product Branding --- */
		.lcm-single-product-brands .lcm-single-logo-img { height: <?php echo $lh_desk; ?>px !important; width: auto !important; max-width: 100% !important; display: block !important; margin: 0 auto !important; }
		.lcm-single-product-brands .lcm-single-brand-name { font-size: <?php echo $fs_desk; ?>px !important; line-height: 1.2 !important; display: block !important; }

		@media (max-width: 1024px) {
			.lcm-single-product-brands .lcm-single-logo-img { height: <?php echo $lh_tab; ?>px !important; }
			.lcm-single-product-brands .lcm-single-brand-name { font-size: <?php echo $fs_tab; ?>px !important; }
		}
		@media (max-width: 767px) {
			.lcm-single-product-brands .lcm-single-logo-img { height: <?php echo $lh_mob; ?>px !important; }
			.lcm-single-product-brands .lcm-single-brand-name { font-size: <?php echo $fs_mob; ?>px !important; }
		}

		/* --- Grid & Carousel --- */
		.lcm-brand-item {
			display: flex !important; flex-direction: column !important; align-items: center !important; justify-content: center !important;
			padding: 15px 10px !important; border: 1px solid #eee !important; border-radius: <?php echo $radius; ?>px !important;
			background: #fff !important; box-shadow: <?php echo $shadow ? '0 10px 30px rgba(0,0,0,0.04)' : 'none'; ?> !important; transition: all 0.4s ease;
			text-decoration: none !important; margin: 5px !important; height: calc(100% - 10px) !important;
		}
		.lcm-brand-item:hover { transform: translateY(-8px) !important; }
		.lcm-brand-logo { width: 100% !important; height: 90px !important; display: flex !important; align-items: center !important; justify-content: center !important; margin-bottom: 12px !important; transition: 0.4s; <?php if($gray): ?>filter: grayscale(100%); opacity: 0.7;<?php endif; ?> }
		.lcm-brand-item:hover .lcm-brand-logo { filter: grayscale(0%) !important; opacity: 1 !important; transform: scale(1.1) !important; }
		.lcm-brand-logo img { max-width: 85% !important; max-height: 85% !important; object-fit: contain !important; }
		.lcm-brand-name { font-weight: 700 !important; color: #333 !important; font-size: 14px !important; text-align: center !important; }

		.swiper-button-next, .swiper-button-prev { background: #fff !important; width: 40px !important; height: 40px !important; border-radius: 50% !important; border: 1px solid #eee !important; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
		.lcm-brands-grid { display: grid !important; gap: 15px !important; margin: 30px 0 !important; }
		@media (max-width: 767px) { .lcm-brands-grid { grid-template-columns: repeat(2, 1fr) !important; } }
	</style>
	<?php
}, 999);

/**
 * 5. SHORTCODES
 */
add_shortcode( 'brands_grid', function( $atts ) {
	$terms = lcm_get_brands_data( $atts );
	if ( empty( $terms ) || is_wp_error( $terms ) ) return '';
	$cols = shortcode_atts( array('columns' => '4'), $atts )['columns'];
	ob_start(); ?>
	<div class="lcm-brands-grid" style="grid-template-columns: repeat(<?php echo esc_attr($cols); ?>, 1fr);">
		<?php foreach ( $terms as $term ) : 
			$img = get_term_meta( $term->term_id, 'thumbnail_id', true );
			$url = $img ? wp_get_attachment_image_url( $img, 'full' ) : wc_placeholder_img_src(); ?>
			<a href="<?php echo esc_url( get_term_link( $term ) ); ?>" class="lcm-brand-item">
				<div class="lcm-brand-logo"><img src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $term->name ); ?>"></div>
				<span class="lcm-brand-name"><?php echo esc_html( $term->name ); ?></span>
			</a>
		<?php endforeach; ?>
	</div>
	<?php return ob_get_clean();
} );

add_shortcode( 'brands_carousel', function( $atts ) {
	$terms = lcm_get_brands_data( $atts );
	if ( empty( $terms ) || is_wp_error( $terms ) ) return '';
	wp_enqueue_style( 'swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css' );
	wp_enqueue_script( 'swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true );
	$uid = uniqid('br_');
	$items = shortcode_atts( array('items' => '5'), $atts )['items'];
	$speed = get_option('lcm_brands_autoplay', 4000);
	ob_start(); ?>
	<div class="lcm-carousel-wrapper" style="padding: 20px 10px; position: relative;">
		<div class="swiper <?php echo esc_attr($uid); ?>">
			<div class="swiper-wrapper">
				<?php foreach ( $terms as $term ) : 
					$img = get_term_meta( $term->term_id, 'thumbnail_id', true );
					$url = $img ? wp_get_attachment_image_url( $img, 'full' ) : wc_placeholder_img_src(); ?>
					<div class="swiper-slide"><a href="<?php echo esc_url( get_term_link( $term ) ); ?>" class="lcm-brand-item"><div class="lcm-brand-logo"><img src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $term->name ); ?>"></div><span class="lcm-brand-name"><?php echo esc_html( $term->name ); ?></span></a></div>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="swiper-button-prev <?php echo $uid; ?>-prev"></div><div class="swiper-button-next <?php echo $uid; ?>-next"></div>
	</div>
	<script>
		document.addEventListener('DOMContentLoaded', function() {
			new Swiper('.<?php echo $uid; ?>', {
				slidesPerView: 2, spaceBetween: 10, loop: true,
				navigation: { nextEl: '.<?php echo $uid; ?>-next', prevEl: '.<?php echo $uid; ?>-prev' },
				breakpoints: { 768: { slidesPerView: 4 }, 1024: { slidesPerView: <?php echo esc_attr($items); ?> } },
				autoplay: { delay: <?php echo $speed; ?> }
			});
		});
	</script>
	<?php return ob_get_clean();
} );
