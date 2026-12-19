<?php
/**
 * Plugin Name: Honar TOC - Persian Table of Contents
 * Description: Automatic table of contents with Persian and RTL support, an Elementor widget and WooCommerce product descriptions.
 * Version: 1.6.1
 * Author: هنرگرافیک
 * Author URI: https://graphics4uart.ir
 * Text Domain: honar-toc
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HONAR_TOC_VER', '1.6.1' );
define( 'HONAR_TOC_URL', plugin_dir_url( __FILE__ ) );
define( 'HONAR_TOC_OPT', 'honar_toc_options' );
define( 'HONAR_TOC_EL', 'honar_toc_el' );
define( 'HONAR_TOC_DIR', plugin_dir_path( __FILE__ ) );

final class Honar_TOC {

	const MARK     = '<!--honar-toc-->';
	const MARK_OFF = '<!--honar-toc-off-->';

	private static $ov = array();

	/* ---------- تنظیمات ---------- */

	public static function defaults() {
		return array(
			'post_types'   => array( 'post', 'page', 'product' ),
			'position'     => 'before_first_heading',
			'min_headings' => 3,
			'levels'       => array( 2, 3, 4 ),
			'title'        => __( 'Table of Contents', 'honar-toc' ),
			'exclude'      => '',
			'collapsible'  => 1,
			'start_open'   => 1,
			'list_style'   => ( 0 === strpos( determine_locale(), 'fa' ) ? 'persian' : 'decimal' ),
			'width'        => 'full',
			'bg'           => '#f8f9fb',
			'border'       => '#e2e5ea',
			'title_color'  => '#1d2327',
			'link'         => '#2c3e50',
			'active'       => '#d63638',
			'radius'       => 10,
			'smooth'       => 1,
			'offset'       => 80,
			'spy'          => 1,
			'anchor_mode'  => 'text',
		);
	}

	public static function list_styles() {
		return array(
			'persian' => __( 'Persian digits (۱, ۲, ۳)', 'honar-toc' ),
			'decimal' => __( 'Latin digits (1, 2, 3)', 'honar-toc' ),
			'hier_fa' => __( 'Hierarchical, Persian (۱.۲)', 'honar-toc' ),
			'hier'    => __( 'Hierarchical, Latin (1.2)', 'honar-toc' ),
			'bullets' => __( 'Bullets', 'honar-toc' ),
			'none'    => __( 'No marker', 'honar-toc' ),
		);
	}

	public static function positions() {
		return array(
			'before_first_heading' => __( 'Before the first heading (recommended)', 'honar-toc' ),
			'top'                  => __( 'Top of content', 'honar-toc' ),
			'after_first_paragraph' => __( 'After the first paragraph', 'honar-toc' ),
			'bottom'               => __( 'End of content', 'honar-toc' ),
			'manual'               => __( 'Shortcode only', 'honar-toc' ),
		);
	}

	public static function opts() {
		return wp_parse_args( get_option( HONAR_TOC_OPT, array() ), self::defaults() );
	}

	public static function sanitize( $in ) {
		$d  = self::defaults();
		$in = is_array( $in ) ? $in : array();
		$o  = array();

		$pts             = array_keys( get_post_types( array( 'public' => true ) ) );
		$o['post_types'] = array_values( array_intersect( $pts, (array) ( $in['post_types'] ?? array() ) ) );
		$o['position']   = isset( $in['position'], self::positions()[ $in['position'] ] ) ? $in['position'] : $d['position'];
		$o['min_headings'] = max( 1, min( 50, (int) ( $in['min_headings'] ?? 3 ) ) );
		$lv              = array_values( array_intersect( range( 1, 6 ), array_map( 'intval', (array) ( $in['levels'] ?? array() ) ) ) );
		$o['levels']     = $lv ? $lv : $d['levels'];
		$o['title']      = sanitize_text_field( $in['title'] ?? '' );
		$o['exclude']    = sanitize_textarea_field( $in['exclude'] ?? '' );
		foreach ( array( 'collapsible', 'start_open', 'smooth', 'spy' ) as $k ) {
			$o[ $k ] = empty( $in[ $k ] ) ? 0 : 1;
		}
		$o['list_style']  = isset( $in['list_style'], self::list_styles()[ $in['list_style'] ] ) ? $in['list_style'] : $d['list_style'];
		$o['width']       = ( $in['width'] ?? '' ) === 'auto' ? 'auto' : 'full';
		foreach ( array( 'bg', 'border', 'title_color', 'link', 'active' ) as $k ) {
			$c       = sanitize_hex_color( $in[ $k ] ?? '' );
			$o[ $k ] = $c ? $c : $d[ $k ];
		}
		$o['radius']      = max( 0, min( 40, (int) ( $in['radius'] ?? 10 ) ) );
		$o['offset']      = max( 0, min( 500, (int) ( $in['offset'] ?? 80 ) ) );
		$o['anchor_mode'] = ( $in['anchor_mode'] ?? '' ) === 'numeric' ? 'numeric' : 'text';
		return $o;
	}


	/* ---------- گزینه‌های پیش‌فرض ویجت المنتور ---------- */

	public static function el_defaults() {
		return array(
			'enabled'     => 1,
			'c_bg'        => '#FFFFFF',
			'c_a'         => '#D7282F',
			'c_b'         => '#F2B705',
			'c_border'    => '#ECEDF1',
			'c_title'     => '#1F2430',
			'c_link'      => '#2B2F3A',
			'c_hover'     => '#D7282F',
			'c_desc'      => '#7A8191',
			'c_num'       => '#C4232A',
			'c_num_bg'    => '#FDECEC',
			'num_style'   => ( 0 === strpos( determine_locale(), 'fa' ) ? 'fa' : 'en' ),
			'collapsible' => 0,
			'start_open'  => 1,
			'show_desc'   => 1,
			'spy'         => 1,
			'offset'      => 80,
		);
	}

	public static function el_opts() {
		return wp_parse_args( get_option( HONAR_TOC_EL, array() ), self::el_defaults() );
	}

	public static function el_sanitize( $in ) {
		$d  = self::el_defaults();
		$in = is_array( $in ) ? $in : array();
		$o  = array();
		foreach ( array( 'enabled', 'collapsible', 'start_open', 'show_desc', 'spy' ) as $k ) {
			$o[ $k ] = empty( $in[ $k ] ) ? 0 : 1;
		}
		foreach ( array( 'c_bg', 'c_a', 'c_b', 'c_border', 'c_title', 'c_link', 'c_hover', 'c_desc', 'c_num', 'c_num_bg' ) as $k ) {
			$c       = sanitize_hex_color( $in[ $k ] ?? '' );
			$o[ $k ] = $c ? $c : $d[ $k ];
		}
		if ( ! empty( $in['reset_colors'] ) ) {
			foreach ( array( 'c_bg', 'c_a', 'c_b', 'c_border', 'c_title', 'c_link', 'c_hover', 'c_desc', 'c_num', 'c_num_bg' ) as $k ) {
				$o[ $k ] = $d[ $k ];
			}
		}
		$o['num_style'] = in_array( $in['num_style'] ?? '', array( 'fa', 'en', 'none' ), true ) ? $in['num_style'] : 'fa';
		$o['offset']    = max( 0, min( 400, (int) ( $in['offset'] ?? 80 ) ) );
		return $o;
	}


	public static function migrate() {
		if ( get_option( 'honar_toc_ver' ) === HONAR_TOC_VER ) {
			return;
		}
		$cur = get_option( HONAR_TOC_EL, null );
		if ( is_array( $cur ) ) {
			$old = array( '#fbf8f2' => '#FFFFFF', '#b5323a' => '#D7282F', '#d9b44a' => '#F2B705', '#e8dfcb' => '#ECEDF1', '#2e2a27' => '#1F2430', '#3a342f' => '#2B2F3A', '#8a7f73' => '#7A8191', '#8e2a30' => '#C4232A', '#f3e7cc' => '#FDECEC' );
			foreach ( array( 'c_bg', 'c_a', 'c_b', 'c_border', 'c_title', 'c_link', 'c_hover', 'c_desc', 'c_num', 'c_num_bg' ) as $k ) {
				$v = strtolower( (string) ( $cur[ $k ] ?? '' ) );
				if ( isset( $old[ $v ] ) ) {
					$cur[ $k ] = $old[ $v ];
				}
			}
			update_option( HONAR_TOC_EL, $cur );
		}
		update_option( 'honar_toc_ver', HONAR_TOC_VER, false );
	}

	/* ---------- راه‌اندازی ---------- */

	public static function init() {
		add_filter( 'the_content', array( __CLASS__, 'filter' ), 12 );
		add_shortcode( 'honar_toc', array( __CLASS__, 'sc' ) );
		add_shortcode( 'honar_toc_off', array( __CLASS__, 'sc_off' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'admin_assets' ) );
		add_action( 'add_meta_boxes', array( __CLASS__, 'metabox' ) );
		add_action( 'save_post', array( __CLASS__, 'save_meta' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array( __CLASS__, 'links' ) );
		add_filter( 'plugin_row_meta', array( __CLASS__, 'row_meta' ), 10, 2 );
		add_action( 'init', array( __CLASS__, 'migrate' ), 1 );
		add_action( 'init', array( __CLASS__, 'register_el_assets' ) );
		add_action( 'elementor/elements/categories_registered', array( __CLASS__, 'el_category' ) );
		add_action( 'elementor/widgets/register', array( __CLASS__, 'el_widget' ) );
		add_action( 'elementor/element/heading/section_title/after_section_end', array( __CLASS__, 'el_heading_controls' ) );
		add_action( 'elementor/frontend/widget/before_render', array( __CLASS__, 'el_target' ) );
		add_filter( 'elementor/widget/render_content', array( __CLASS__, 'el_text_ids' ), 10, 2 );
	}

	public static function register_el_assets() {
		wp_register_style( 'honar-toc-elementor', HONAR_TOC_URL . 'assets/elementor.css', array(), HONAR_TOC_VER );
		wp_register_script( 'honar-toc-elementor', HONAR_TOC_URL . 'assets/elementor.js', array(), HONAR_TOC_VER, true );
	}

	public static function el_category( $mgr ) {
		$mgr->add_category( 'honar-toc-cat', array( 'title' => __( 'Honar Graphic', 'honar-toc' ), 'icon' => 'eicon-table-of-contents' ) );
	}

	public static function el_heading_controls( $el ) {
		$el->start_controls_section( 'honar_toc_sec', array( 'label' => __( '🧭 Honar TOC', 'honar-toc' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );
		$el->add_control( 'honar_in_toc', array( 'label' => __( '✅ Show in table of contents', 'honar-toc' ), 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => '', 'description' => __( 'Used by the automatic mode of the Honar TOC widget.', 'honar-toc' ) ) );
		$el->add_control( 'honar_level', array( 'label' => __( 'Level in the list', 'honar-toc' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'auto', 'options' => array( 'auto' => __( 'Automatic (from tag)', 'honar-toc' ), '1' => __( 'Level 1 (main)', 'honar-toc' ), '2' => __( 'Level 2 (sub item)', 'honar-toc' ), '3' => __( 'Level 3', 'honar-toc' ) ), 'condition' => array( 'honar_in_toc' => 'yes' ) ) );
		$el->add_control( 'honar_desc', array( 'label' => __( 'Description shown under the item', 'honar-toc' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'rows' => 2, 'condition' => array( 'honar_in_toc' => 'yes' ) ) );
		$el->end_controls_section();
	}

	public static function el_target( $el ) {
		if ( 'heading' !== $el->get_name() || 'yes' !== $el->get_settings( 'honar_in_toc' ) ) {
			return;
		}
		$el->add_render_attribute( '_wrapper', 'class', 'honar-toc-target' );
		if ( '' === trim( (string) $el->get_settings( '_element_id' ) ) ) {
			$el->add_render_attribute( '_wrapper', 'id', 'honar-' . $el->get_id() );
		}
	}

	private static $tx_on   = null;
	private static $tx_used = array();

	public static function hslug( $text, array &$used ) {
		$s = function_exists( 'mb_strtolower' ) ? mb_strtolower( $text, 'UTF-8' ) : strtolower( $text );
		$s = trim( preg_replace( '/[^\p{L}\p{N}\p{M}_]+/u', '-', $s ), '-' );
		if ( function_exists( 'mb_substr' ) ) {
			$s = rtrim( mb_substr( $s, 0, 80, 'UTF-8' ), '-' );
		}
		$base = '' !== $s ? $s : 'honar-h';
		$id   = $base;
		$i    = 2;
		while ( isset( $used[ $id ] ) ) {
			$id = $base . '-' . $i++;
		}
		$used[ $id ] = 1;
		return $id;
	}

	public static function el_text_ids( $content, $widget ) {
		if ( 'text-editor' !== $widget->get_name() || false === stripos( $content, '<h' ) ) {
			return $content;
		}
		if ( null === self::$tx_on ) {
			$pid = (int) get_queried_object_id();
			$raw = $pid ? get_post_meta( $pid, '_elementor_data', true ) : '';
			$raw = is_string( $raw ) ? $raw : wp_json_encode( $raw );
			self::$tx_on = false !== strpos( $raw, 'honar_toc_widget' );
		}
		if ( ! self::$tx_on ) {
			return $content;
		}
		$out = preg_replace_callback(
			'/<h([1-6])([^>]*)>(.*?)<\/h\1>/is',
			function ( $m ) {
				$text = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $m[3] ), ENT_QUOTES, 'UTF-8' ) ) );
				if ( '' === $text ) {
					return $m[0];
				}
				if ( preg_match( '/\sid=([\"\'])(.*?)\1/i', $m[2], $im ) ) {
					self::$tx_used[ $im[2] ] = 1;
					return $m[0];
				}
				$id = self::hslug( $text, self::$tx_used );
				return '<h' . $m[1] . $m[2] . ' id="' . esc_attr( $id ) . '">' . $m[3] . '</h' . $m[1] . '>';
			},
			$content
		);
		return null === $out ? $content : $out;
	}

	public static function el_widget( $widgets ) {
		if ( ! self::el_opts()['enabled'] ) {
			return;
		}
		require_once HONAR_TOC_DIR . 'includes/elementor-widget.php';
		$widgets->register( new Honar_TOC_Elementor_Widget() );
	}

	public static function links( $l ) {
		array_unshift( $l, '<a href="' . esc_url( admin_url( 'options-general.php?page=honar-toc' ) ) . '">' . esc_html__( 'Settings', 'honar-toc' ) . '</a>' );
		return $l;
	}

	public static function row_meta( $l, $file ) {
		if ( plugin_basename( __FILE__ ) === $file ) {
			$l[] = '<a href="https://graphics4uart.ir" target="_blank" rel="noopener">' . esc_html__( 'Honar Graphic', 'honar-toc' ) . '</a>';
		}
		return $l;
	}

	/* ---------- شورت‌کدها ---------- */

	public static function sc( $atts ) {
		$a  = shortcode_atts(
			array( 'title' => null, 'levels' => null, 'collapsible' => null, 'start_open' => null, 'list' => null, 'min' => null, 'width' => null ),
			$atts,
			'honar_toc'
		);
		$ov = array();
		if ( null !== $a['title'] ) {
			$ov['title'] = sanitize_text_field( $a['title'] );
		}
		if ( null !== $a['levels'] ) {
			$l = array_values( array_intersect( range( 1, 6 ), array_map( 'intval', explode( ',', $a['levels'] ) ) ) );
			if ( $l ) {
				$ov['levels'] = $l;
			}
		}
		foreach ( array( 'collapsible', 'start_open' ) as $k ) {
			if ( null !== $a[ $k ] ) {
				$ov[ $k ] = in_array( strtolower( $a[ $k ] ), array( 'yes', '1', 'true', 'on' ), true ) ? 1 : 0;
			}
		}
		if ( null !== $a['list'] && isset( self::list_styles()[ $a['list'] ] ) ) {
			$ov['list_style'] = $a['list'];
		}
		if ( null !== $a['min'] ) {
			$ov['min_headings'] = max( 1, (int) $a['min'] );
		}
		if ( in_array( $a['width'], array( 'full', 'auto' ), true ) ) {
			$ov['width'] = $a['width'];
		}
		self::$ov = $ov;
		return self::MARK;
	}

	public static function sc_off() {
		return self::MARK_OFF;
	}

	/* ---------- هستهٔ افزونه ---------- */

	public static function filter( $content ) {
		if ( is_admin() || is_feed() || ! is_singular() || doing_action( 'wp_head' ) || doing_filter( 'get_the_excerpt' ) || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return $content;
		}
		$id = get_the_ID();
		if ( ! $id || (int) $id !== (int) get_queried_object_id() ) {
			return $content;
		}

		$clean = str_replace( array( self::MARK, self::MARK_OFF ), '', $content );
		if ( false === stripos( $content, '<h' ) ) {
			return $clean;
		}

		$meta   = get_post_meta( $id, '_honar_toc_mode', true );
		$off    = 'off' === $meta || false !== strpos( $content, self::MARK_OFF );
		$marker = false !== strpos( $content, self::MARK );
		$o      = self::opts();
		if ( $marker && self::$ov ) {
			$o = array_merge( $o, self::$ov );
		}
		$auto = 'manual' !== $o['position'] && ( 'on' === $meta || in_array( get_post_type( $id ), (array) $o['post_types'], true ) );
		if ( $off || ( ! $marker && ! $auto ) ) {
			return $clean;
		}

		list( $body, $items ) = self::anchors( str_replace( self::MARK_OFF, '', $content ), $o );
		$items = apply_filters( 'honar_toc_items', $items, $id );
		if ( count( $items ) < (int) $o['min_headings'] ) {
			return $clean;
		}

		$html = self::render( $items, $o );
		if ( ! empty( $o['spy'] ) ) {
			wp_enqueue_script( 'honar-toc' );
		}

		if ( $marker ) {
			$parts = explode( self::MARK, $body );
			return array_shift( $parts ) . $html . implode( '', $parts );
		}

		switch ( $o['position'] ) {
			case 'top':
				return $html . $body;
			case 'bottom':
				return $body . $html;
			case 'after_first_paragraph':
				$p = stripos( $body, '</p>' );
				return false === $p ? $html . $body : substr( $body, 0, $p + 4 ) . $html . substr( $body, $p + 4 );
			default:
				if ( preg_match( '/<h[1-6][\s>]/i', $body, $m, PREG_OFFSET_CAPTURE ) ) {
					return substr( $body, 0, $m[0][1] ) . $html . substr( $body, $m[0][1] );
				}
				return $html . $body;
		}
	}

	private static function anchors( $content, $o ) {
		$levels = array_map( 'intval', (array) $o['levels'] );
		$ex     = array_filter( array_map( 'trim', preg_split( '/\R/u', (string) $o['exclude'] ) ) );
		$items  = array();
		$used   = array();
		$n      = 0;

		$out = preg_replace_callback(
			'/<h([1-6])([^>]*)>(.*?)<\/h\1>/is',
			function ( $m ) use ( &$items, &$used, &$n, $levels, $o, $ex ) {
				$lvl = (int) $m[1];
				if ( ! in_array( $lvl, $levels, true ) ) {
					return $m[0];
				}
				$attrs = $m[2];
				if ( preg_match( '/class=["\'][^"\']*\bhonar-toc-ignore\b/i', $attrs ) ) {
					return $m[0];
				}
				$text = trim( html_entity_decode( wp_strip_all_tags( $m[3] ), ENT_QUOTES, 'UTF-8' ) );
				$text = trim( preg_replace( '/\s+/u', ' ', $text ) );
				if ( '' === $text ) {
					return $m[0];
				}
				foreach ( $ex as $pat ) {
					if ( preg_match( '/^' . str_replace( '\*', '.*', preg_quote( $pat, '/' ) ) . '$/iu', $text ) ) {
						return $m[0];
					}
				}
				++$n;
				if ( preg_match( '/\sid=(["\'])(.*?)\1/i', $attrs, $im ) ) {
					$id = $im[2];
				} else {
					$id     = self::slug( $text, $o['anchor_mode'], $n, $used );
					$attrs .= ' id="' . esc_attr( $id ) . '"';
				}
				$used[ $id ] = 1;
				$items[]     = array( 'lvl' => $lvl, 'id' => $id, 'text' => $text );
				return '<h' . $lvl . $attrs . '>' . $m[3] . '</h' . $lvl . '>';
			},
			$content
		);
		return array( null === $out ? $content : $out, $items );
	}

	private static function slug( $text, $mode, $n, $used ) {
		$base = 'honar-toc-' . $n;
		if ( 'numeric' !== $mode ) {
			$s = function_exists( 'mb_strtolower' ) ? mb_strtolower( $text, 'UTF-8' ) : strtolower( $text );
			$s = trim( preg_replace( '/[^\p{L}\p{N}\p{M}_]+/u', '-', $s ), '-' );
			if ( function_exists( 'mb_substr' ) ) {
				$s = rtrim( mb_substr( $s, 0, 80, 'UTF-8' ), '-' );
			}
			if ( '' !== $s ) {
				$base = $s;
			}
		}
		$id = $base;
		$i  = 2;
		while ( isset( $used[ $id ] ) ) {
			$id = $base . '-' . $i++;
		}
		return $id;
	}

	private static function render( $items, $o ) {
		$ls  = $o['list_style'];
		$tag = in_array( $ls, array( 'bullets', 'none' ), true ) ? 'ul' : 'ol';
		$min = min( array_column( $items, 'lvl' ) );
		$out = '';
		$prev = -1;
		foreach ( $items as $it ) {
			$d = max( 0, min( $it['lvl'] - $min, $prev + 1 ) );
			if ( $d > $prev ) {
				$out .= '<' . $tag . '>';
			} else {
				$out .= '</li>' . str_repeat( '</' . $tag . '></li>', $prev - $d );
			}
			$out .= '<li><a href="#' . esc_attr( $it['id'] ) . '">' . esc_html( $it['text'] ) . '</a>';
			$prev = $d;
		}
		$out .= '</li>' . str_repeat( '</' . $tag . '></li>', $prev ) . '</' . $tag . '>';

		$title = trim( (string) $o['title'] );
		$cls   = 'honar-toc honar-toc--' . $ls . ' honar-toc--w-' . $o['width'];
		$attr  = ' data-honar-toc data-spy="' . (int) ! empty( $o['spy'] ) . '" data-offset="' . (int) $o['offset'] . '"';

		if ( ! empty( $o['collapsible'] ) ) {
			$t = '' !== $title ? $title : __( 'Table of Contents', 'honar-toc' );
			return '<nav class="' . esc_attr( $cls ) . '" aria-label="' . esc_attr( $t ) . '"' . $attr . '><details' . ( ! empty( $o['start_open'] ) ? ' open' : '' ) . '><summary class="honar-toc__title">' . esc_html( $t ) . '</summary><div class="honar-toc__body">' . $out . '</div></details></nav>';
		}
		return '<nav class="' . esc_attr( $cls ) . '" aria-label="' . esc_attr( '' !== $title ? $title : __( 'Table of Contents', 'honar-toc' ) ) . '"' . $attr . '>' . ( '' !== $title ? '<div class="honar-toc__title">' . esc_html( $title ) . '</div>' : '' ) . '<div class="honar-toc__body">' . $out . '</div></nav>';
	}

	/* ---------- فایل‌های سمت سایت ---------- */

	public static function assets() {
		if ( ! is_singular() ) {
			return;
		}
		$o = self::opts();
		wp_enqueue_style( 'honar-toc', HONAR_TOC_URL . 'assets/front.css', array(), HONAR_TOC_VER );
		$css = ':root{--honar-bg:' . $o['bg'] . ';--honar-bd:' . $o['border'] . ';--honar-tt:' . $o['title_color'] . ';--honar-lk:' . $o['link'] . ';--honar-ac:' . $o['active'] . ';--honar-r:' . (int) $o['radius'] . 'px}';
		$css .= 'h1[id],h2[id],h3[id],h4[id],h5[id],h6[id]{scroll-margin-top:' . (int) $o['offset'] . 'px}';
		if ( ! empty( $o['smooth'] ) ) {
			$css .= 'html{scroll-behavior:smooth}@media (prefers-reduced-motion:reduce){html{scroll-behavior:auto}}';
		}
		wp_add_inline_style( 'honar-toc', $css );
		wp_register_script( 'honar-toc', HONAR_TOC_URL . 'assets/front.js', array(), HONAR_TOC_VER, true );
	}

	/* ---------- متاباکس ---------- */

	public static function metabox() {
		foreach ( get_post_types( array( 'public' => true ) ) as $pt ) {
			if ( 'attachment' !== $pt ) {
				add_meta_box( 'honar_toc_mb', __( '🧭 Table of Contents', 'honar-toc' ), array( __CLASS__, 'mb' ), $pt, 'side', 'default' );
			}
		}
	}

	public static function mb( $post ) {
		wp_nonce_field( 'honar_toc_mb', 'honar_toc_nonce' );
		$v = get_post_meta( $post->ID, '_honar_toc_mode', true );
		echo '<select name="honar_toc_mode" style="width:100%">';
		foreach ( array( '' => __( 'Default (use settings)', 'honar-toc' ), 'on' => __( 'Always show', 'honar-toc' ), 'off' => __( 'Disable for this item', 'honar-toc' ) ) as $k => $l ) {
			echo '<option value="' . esc_attr( $k ) . '"' . selected( $v, $k, false ) . '>' . esc_html( $l ) . '</option>';
		}
		echo '</select>';
	}

	public static function save_meta( $id ) {
		if ( ! isset( $_POST['honar_toc_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['honar_toc_nonce'] ) ), 'honar_toc_mb' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		$v = isset( $_POST['honar_toc_mode'] ) ? sanitize_key( wp_unslash( $_POST['honar_toc_mode'] ) ) : '';
		if ( in_array( $v, array( 'on', 'off' ), true ) ) {
			update_post_meta( $id, '_honar_toc_mode', $v );
		} else {
			delete_post_meta( $id, '_honar_toc_mode' );
		}
	}

	/* ---------- صفحهٔ تنظیمات ---------- */

	public static function menu() {
		add_options_page( __( 'Honar Table of Contents', 'honar-toc' ), __( 'Table of Contents', 'honar-toc' ), 'manage_options', 'honar-toc', array( __CLASS__, 'page' ) );
	}

	public static function register() {
		register_setting( 'honar_toc_group', HONAR_TOC_OPT, array( 'sanitize_callback' => array( __CLASS__, 'sanitize' ) ) );
		register_setting( 'honar_toc_group', HONAR_TOC_EL, array( 'sanitize_callback' => array( __CLASS__, 'el_sanitize' ) ) );
	}

	public static function admin_assets( $hook ) {
		if ( 'settings_page_honar-toc' !== $hook ) {
			return;
		}
		wp_enqueue_style( 'honar-toc-admin', HONAR_TOC_URL . 'assets/admin.css', array(), HONAR_TOC_VER );
		wp_enqueue_script( 'honar-toc-admin', HONAR_TOC_URL . 'assets/admin.js', array(), HONAR_TOC_VER, true );
		wp_localize_script( 'honar-toc-admin', 'honarTocAdmin', array( 'copied' => __( 'Copied', 'honar-toc' ) ) );
	}

	private static function copy( $code, $label = '' ) {
		return '<div class="honar-code"><code dir="ltr">' . esc_html( $code ) . '</code><button type="button" class="button honar-copy" data-copy="' . esc_attr( $code ) . '">' . esc_html__( 'Copy', 'honar-toc' ) . '</button></div>' . ( $label ? '<p class="description">' . esc_html( $label ) . '</p>' : '' );
	}

	private static function row( $label, $html ) {
		echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . $html . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}

	public static function page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$o  = self::opts();
		$n  = HONAR_TOC_OPT;
		$cb = function ( $k, $text ) use ( $o, $n ) {
			return '<label><input type="checkbox" name="' . $n . '[' . $k . ']" value="1"' . checked( ! empty( $o[ $k ] ), true, false ) . '> ' . esc_html( $text ) . '</label>';
		};
		$sel = function ( $k, $opts ) use ( $o, $n ) {
			$h = '<select name="' . $n . '[' . $k . ']">';
			foreach ( $opts as $v => $l ) {
				$h .= '<option value="' . esc_attr( $v ) . '"' . selected( $o[ $k ], $v, false ) . '>' . esc_html( $l ) . '</option>';
			}
			return $h . '</select>';
		};
		$num = function ( $k, $min, $max ) use ( $o, $n ) {
			return '<input type="number" class="small-text" min="' . $min . '" max="' . $max . '" name="' . $n . '[' . $k . ']" value="' . esc_attr( $o[ $k ] ) . '">';
		};
		$clr = function ( $k ) use ( $o, $n ) {
			return '<input type="color" name="' . $n . '[' . $k . ']" value="' . esc_attr( $o[ $k ] ) . '">';
		};
		?>
		<div class="wrap honar-wrap">
			<h1>🧭 <?php esc_html_e( 'Honar Table of Contents', 'honar-toc' ); ?> <span class="honar-ver"><?php echo esc_html( HONAR_TOC_VER ); ?></span></h1>
			<h2 class="nav-tab-wrapper">
				<a href="#general" class="nav-tab honar-tab" data-tab="general"><?php esc_html_e( 'General', 'honar-toc' ); ?></a>
				<a href="#design" class="nav-tab honar-tab" data-tab="design"><?php esc_html_e( 'Appearance', 'honar-toc' ); ?></a>
				<a href="#widget" class="nav-tab honar-tab" data-tab="widget"><?php esc_html_e( 'Elementor widget', 'honar-toc' ); ?></a>
				<a href="#advanced" class="nav-tab honar-tab" data-tab="advanced"><?php esc_html_e( 'Advanced', 'honar-toc' ); ?></a>
				<a href="#guide" class="nav-tab honar-tab" data-tab="guide"><?php esc_html_e( 'Help', 'honar-toc' ); ?></a>
			</h2>

			<form method="post" action="options.php">
				<?php settings_fields( 'honar_toc_group' ); ?>

				<div class="honar-pane" id="honar-pane-general"><table class="form-table" role="presentation">
					<?php
					$h = '';
					foreach ( get_post_types( array( 'public' => true ), 'objects' ) as $pt ) {
						if ( 'attachment' === $pt->name ) {
							continue;
						}
						$h .= '<label class="honar-inl"><input type="checkbox" name="' . $n . '[post_types][]" value="' . esc_attr( $pt->name ) . '"' . checked( in_array( $pt->name, (array) $o['post_types'], true ), true, false ) . '> ' . esc_html( $pt->labels->name ) . '</label>';
					}
					self::row( __( 'Insert automatically in', 'honar-toc' ), $h . '<p class="description">' . esc_html__( 'For single product pages, check Products.', 'honar-toc' ) . '</p>' );
					self::row( __( 'Position', 'honar-toc' ), $sel( 'position', self::positions() ) );
					self::row( __( 'Minimum number of headings', 'honar-toc' ), $num( 'min_headings', 1, 50 ) . '<p class="description">' . esc_html__( 'The list is hidden when there are fewer headings.', 'honar-toc' ) . '</p>' );
					$h = '';
					for ( $i = 1; $i <= 6; $i++ ) {
						$h .= '<label class="honar-inl"><input type="checkbox" name="' . $n . '[levels][]" value="' . $i . '"' . checked( in_array( $i, array_map( 'intval', (array) $o['levels'] ), true ), true, false ) . '> H' . $i . '</label>';
					}
					self::row( __( 'Heading levels', 'honar-toc' ), $h );
					self::row( __( 'List title', 'honar-toc' ), '<input type="text" class="regular-text" name="' . $n . '[title]" value="' . esc_attr( $o['title'] ) . '">' );
					self::row( __( 'Excluded headings', 'honar-toc' ), '<textarea class="large-text" rows="3" name="' . $n . '[exclude]">' . esc_textarea( $o['exclude'] ) . '</textarea><p class="description">' . esc_html__( 'One heading per line. Use * as a wildcard.', 'honar-toc' ) . '</p>' );
					?>
				</table></div>

				<div class="honar-pane" id="honar-pane-design"><table class="form-table" role="presentation">
					<?php
					self::row( __( 'Collapsible', 'honar-toc' ), $cb( 'collapsible', __( 'Open and close the list by clicking its title', 'honar-toc' ) ) . '<br>' . $cb( 'start_open', __( 'Open by default', 'honar-toc' ) ) );
					self::row( __( 'Numbering style', 'honar-toc' ), $sel( 'list_style', self::list_styles() ) );
					self::row( __( 'Box width', 'honar-toc' ), $sel( 'width', array( 'full' => __( 'Full width', 'honar-toc' ), 'auto' => __( 'Fit content', 'honar-toc' ) ) ) );
					self::row( __( 'Background color', 'honar-toc' ), $clr( 'bg' ) );
					self::row( __( 'Border color', 'honar-toc' ), $clr( 'border' ) );
					self::row( __( 'Title color', 'honar-toc' ), $clr( 'title_color' ) );
					self::row( __( 'Link color', 'honar-toc' ), $clr( 'link' ) );
					self::row( __( 'Active and hover color', 'honar-toc' ), $clr( 'active' ) );
					self::row( __( 'Corner radius (px)', 'honar-toc' ), $num( 'radius', 0, 40 ) );
					self::row( __( 'Scrolling', 'honar-toc' ), $cb( 'smooth', __( 'Smooth scrolling', 'honar-toc' ) ) . '<br>' . $cb( 'spy', __( 'Highlight the current section while scrolling', 'honar-toc' ) ) );
					self::row( __( 'Top offset (px)', 'honar-toc' ), $num( 'offset', 0, 500 ) . '<p class="description">' . esc_html__( 'Enter the height of your sticky header so headings are not hidden behind it.', 'honar-toc' ) . '</p>' );
					?>
				</table></div>

				<div class="honar-pane" id="honar-pane-advanced"><table class="form-table" role="presentation">
					<?php
					self::row( __( 'Heading anchor type', 'honar-toc' ), $sel( 'anchor_mode', array( 'text' => __( 'Text based (#table-of-contents)', 'honar-toc' ), 'numeric' => __( 'Numeric (#honar-toc-1)', 'honar-toc' ) ) ) . '<p class="description">' . esc_html__( 'Choose numeric anchors if text based links cause problems.', 'honar-toc' ) . '</p>' );
					?>
				</table></div>

				<div class="honar-pane" id="honar-pane-widget"><table class="form-table" role="presentation">
					<?php
					$e  = self::el_opts();
					$en = HONAR_TOC_EL;
					$ecb = function ( $k, $text ) use ( $e, $en ) {
						return '<label><input type="checkbox" name="' . $en . '[' . $k . ']" value="1"' . checked( ! empty( $e[ $k ] ), true, false ) . '> ' . esc_html( $text ) . '</label>';
					};
					$eclr = function ( $k ) use ( $e, $en ) {
						return '<input type="color" name="' . $en . '[' . $k . ']" value="' . esc_attr( $e[ $k ] ) . '">';
					};
					self::row( __( 'Elementor widget', 'honar-toc' ), $ecb( 'enabled', __( 'Enable the Honar TOC widget in Elementor', 'honar-toc' ) ) );
					self::row( __( 'Background color', 'honar-toc' ), $eclr( 'c_bg' ) );
					self::row( __( 'Border color', 'honar-toc' ), $eclr( 'c_border' ) );
					self::row( __( 'Primary color', 'honar-toc' ), $eclr( 'c_a' ) . '<p class="description">' . esc_html__( 'Top bar and active number', 'honar-toc' ) . '</p>' );
					self::row( __( 'Secondary color', 'honar-toc' ), $eclr( 'c_b' ) );
					self::row( __( 'List title color', 'honar-toc' ), $eclr( 'c_title' ) );
					self::row( __( 'Item text color', 'honar-toc' ), $eclr( 'c_link' ) );
					self::row( __( 'Hover and active color', 'honar-toc' ), $eclr( 'c_hover' ) );
					self::row( __( 'Description color', 'honar-toc' ), $eclr( 'c_desc' ) );
					self::row( __( 'Number color', 'honar-toc' ), $eclr( 'c_num' ) . ' &nbsp; ' . esc_html__( 'Background', 'honar-toc' ) . ': ' . $eclr( 'c_num_bg' ) );
					self::row( __( 'Reset colors', 'honar-toc' ), '<label><input type="checkbox" name="' . $en . '[reset_colors]" value="1"> ' . esc_html__( 'Restore the default palette after saving', 'honar-toc' ) . '</label>' );
					$h = '<select name="' . $en . '[num_style]">';
					foreach ( array( 'fa' => __( 'Persian (۱, ۲, ۳)', 'honar-toc' ), 'en' => __( 'Latin (1, 2, 3)', 'honar-toc' ), 'none' => __( 'No numbers', 'honar-toc' ) ) as $v => $l ) {
						$h .= '<option value="' . esc_attr( $v ) . '"' . selected( $e['num_style'], $v, false ) . '>' . esc_html( $l ) . '</option>';
					}
					self::row( __( 'Numbering', 'honar-toc' ), $h . '</select>' );
					self::row( __( 'Collapsible', 'honar-toc' ), $ecb( 'collapsible', __( 'Make it collapsible', 'honar-toc' ) ) . '<br>' . $ecb( 'start_open', __( 'Open by default', 'honar-toc' ) ) );
					self::row( __( 'Display', 'honar-toc' ), $ecb( 'show_desc', __( 'Show descriptions', 'honar-toc' ) ) . '<br>' . $ecb( 'spy', __( 'Highlight the current section while scrolling', 'honar-toc' ) ) );
					self::row( __( 'Top offset (px)', 'honar-toc' ), '<input type="number" class="small-text" min="0" max="400" name="' . $en . '[offset]" value="' . esc_attr( $e['offset'] ) . '"><p class="description">' . esc_html__( 'Sticky header height, used by all widgets.', 'honar-toc' ) . '</p>' );
					?>
				</table>
				<p class="description"><?php esc_html_e( 'These are widget defaults. Each widget can override them in Elementor.', 'honar-toc' ); ?></p></div>

				<div class="honar-save"><?php submit_button( __( 'Save settings', 'honar-toc' ) ); ?></div>
			</form>

			<div class="honar-pane" id="honar-pane-guide">
				<div class="honar-card">
					<h2><?php esc_html_e( 'Shortcodes', 'honar-toc' ); ?></h2>
					<?php
					echo self::copy( '[honar_toc]', __( 'Shows the list at this position with default settings', 'honar-toc' )); // phpcs:ignore
					echo self::copy( '[honar_toc title="Product contents" levels="2,3" collapsible="yes" start_open="no" list="decimal" min="2"]', __( 'Full example; every attribute is optional', 'honar-toc' )); // phpcs:ignore
					echo self::copy( '[honar_toc_off]', __( 'Disables the list for this content only', 'honar-toc' )); // phpcs:ignore
					?>
				</div>
				<div class="honar-card">
					<h2><?php esc_html_e( 'Quick start', 'honar-toc' ); ?></h2>
					<ol>
						<li><?php esc_html_e( 'Choose the post types and save the settings.', 'honar-toc' ); ?></li>
						<li><?php esc_html_e( 'Write your headings with H2 and H3.', 'honar-toc' ); ?></li>
						<li><?php esc_html_e( 'In Elementor, drag the Honar Table of Contents widget onto the page.', 'honar-toc' ); ?></li>
						<li><?php esc_html_e( 'Add the honar-toc-ignore class to skip a heading.', 'honar-toc' ); ?></li>
					</ol>
				</div>
			</div>
		</div>
		<?php
	}
}

Honar_TOC::init();
