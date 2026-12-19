<?php
/**
 * ویجت المنتور: فهرست مطالب هنرگرافیک
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Honar_TOC_Elementor_Widget extends Widget_Base {

	public function get_name() {
		return 'honar_toc_widget';
	}

	public function get_title() {
		return __( 'Honar Table of Contents', 'honar-toc' );
	}

	public function get_icon() {
		return 'eicon-table-of-contents';
	}

	public function get_categories() {
		return array( 'honar-toc-cat', 'general' );
	}

	public function get_keywords() {
		return array( 'toc', 'table of contents', 'honar', __( 'Table of Contents', 'honar-toc' ) );
	}

	public function get_style_depends() {
		return array( 'honar-toc-elementor' );
	}

	public function get_script_depends() {
		return array( 'honar-toc-elementor' );
	}

	protected function register_controls() {
		$d = Honar_TOC::el_opts();

		/* ---------------- محتوا: بخش‌ها ---------------- */
		$this->start_controls_section( 'sec_items', array( 'label' => __( 'Headings and sections', 'honar-toc' ) ) );

		$r = new Repeater();
		$r->add_control( 't_title', array( 'label' => __( 'Title', 'honar-toc' ), 'type' => Controls_Manager::TEXT, 'default' => __( 'New heading', 'honar-toc' ), 'label_block' => true, 'dynamic' => array( 'active' => true ) ) );
		$r->add_control(
			't_show',
			array(
				'label'        => __( '✅ Show in table of contents', 'honar-toc' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'honar-toc' ),
				'label_off'    => __( 'No', 'honar-toc' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);
		$r->add_control(
			't_tag',
			array(
				'label'   => __( 'Heading tag', 'honar-toc' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => array(
					'h1'   => 'H1',
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'h5'   => 'H5',
					'h6'   => 'H6',
					'div'  => 'div',
					'p'    => 'p',
					'span' => 'span',
				),
			)
		);
		$r->add_control(
			't_level',
			array(
				'label'   => __( 'Level in the list', 'honar-toc' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'auto',
				'options' => array(
					'auto' => __( 'Automatic (from tag)', 'honar-toc' ),
					'1'    => __( 'Level 1 (main)', 'honar-toc' ),
					'2'    => __( 'Level 2 (sub item)', 'honar-toc' ),
					'3'    => __( 'Level 3', 'honar-toc' ),
				),
			)
		);
		$r->add_control( 't_desc', array( 'label' => __( 'Description shown under the item', 'honar-toc' ), 'type' => Controls_Manager::TEXTAREA, 'rows' => 2, 'dynamic' => array( 'active' => true ) ) );
		$r->add_control( 't_anchor', array( 'label' => __( 'Anchor ID (optional)', 'honar-toc' ), 'type' => Controls_Manager::TEXT, 'description' => __( 'Usually left empty. In manual list mode the row links to the matching heading on the page; the row text can be the heading or part of it.', 'honar-toc' ), 'label_block' => true ) );
		$r->add_control( 't_content', array( 'label' => __( 'Section text (optional)', 'honar-toc' ), 'type' => Controls_Manager::WYSIWYG ) );

		$this->add_control(
			'items',
			array(
				'type'        => Controls_Manager::REPEATER,
				'condition'   => array( 'mode' => array( 'both', 'toc' ) ),
				'fields'      => $r->get_controls(),
				'title_field' => '{{{ t_show === "yes" ? "✅" : "⬜" }}} {{{ t_tag.toUpperCase() }}} — {{{ t_title }}}',
				'default'     => array(
					array( 't_title' => __( 'Introduction', 'honar-toc' ), 't_tag' => 'h2', 't_desc' => __( 'A short overview of the topic', 'honar-toc' ) ),
					array( 't_title' => __( 'Features', 'honar-toc' ), 't_tag' => 'h2', 't_desc' => '' ),
					array( 't_title' => __( 'More details', 'honar-toc' ), 't_tag' => 'h3', 't_desc' => '' ),
				),
			)
		);
		$this->end_controls_section();

		/* ---------------- محتوا: تنظیمات ---------------- */
		$this->start_controls_section( 'sec_opts', array( 'label' => __( 'List settings', 'honar-toc' ) ) );
		$this->add_control(
			'mode',
			array(
				'label'   => __( 'Display mode', 'honar-toc' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'toc',
				'options' => array(
					'both' => __( 'List plus headings and text', 'honar-toc' ),
					'toc'  => __( 'Manual list (links to matching headings)', 'honar-toc' ),
					'auto' => __( 'Automatic: from selected Heading widgets', 'honar-toc' ),
					'text' => __( 'Automatic: from headings in Text Editor widgets', 'honar-toc' ),
				),
			)
		);
		$this->add_control( 'auto_note', array( 'type' => Controls_Manager::RAW_HTML, 'raw' => __( 'Select each Heading widget, open the Honar TOC section and enable Show in table of contents. Click Update to build the list.', 'honar-toc' ), 'content_classes' => 'elementor-panel-alert elementor-panel-alert-info', 'condition' => array( 'mode' => 'auto' ) ) );
		$this->add_control( 'tx_levels', array( 'label' => __( 'Tags to include', 'honar-toc' ), 'type' => Controls_Manager::SELECT2, 'multiple' => true, 'label_block' => true, 'options' => array( 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6' ), 'default' => array( 'h2', 'h3' ), 'condition' => array( 'mode' => 'text' ) ) );
		$this->add_control( 'tx_exclude', array( 'label' => __( 'Headings to exclude (one per line)', 'honar-toc' ), 'type' => Controls_Manager::TEXTAREA, 'rows' => 3, 'description' => __( 'Type the heading text exactly. Wildcards work: Questions*', 'honar-toc' ), 'condition' => array( 'mode' => 'text' ) ) );
		$this->add_control( 'tx_desc', array( 'label' => __( 'Descriptions (one per line: heading | description)', 'honar-toc' ), 'type' => Controls_Manager::TEXTAREA, 'rows' => 4, 'description' => __( 'Example: Technical details | Size, resolution and formats', 'honar-toc' ), 'condition' => array( 'mode' => 'text' ) ) );
		$this->add_control( 'show_title', array( 'label' => __( 'Show list title', 'honar-toc' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ) );
		$this->add_control( 'toc_title', array( 'label' => __( 'List title', 'honar-toc' ), 'type' => Controls_Manager::TEXT, 'default' => __( 'Table of Contents', 'honar-toc' ), 'condition' => array( 'show_title' => 'yes' ) ) );
		$this->add_control( 'collapsible', array( 'label' => __( 'Collapsible list', 'honar-toc' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => $d['collapsible'] ? 'yes' : '' ) );
		$this->add_control( 'start_open', array( 'label' => __( 'Open by default', 'honar-toc' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => $d['start_open'] ? 'yes' : '', 'condition' => array( 'collapsible' => 'yes' ) ) );
		$this->add_control(
			'num_style',
			array(
				'label'   => __( 'Numbering', 'honar-toc' ),
				'type'    => Controls_Manager::SELECT,
				'default' => $d['num_style'],
				'options' => array(
					'fa'   => __( 'Persian (۱, ۲, ۳)', 'honar-toc' ),
					'en'   => __( 'Latin (1, 2, 3)', 'honar-toc' ),
					'none' => __( 'No numbers', 'honar-toc' ),
				),
			)
		);
		$this->add_control( 'show_desc', array( 'label' => __( 'Show item descriptions', 'honar-toc' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => $d['show_desc'] ? 'yes' : '' ) );
		$this->add_control( 'spy', array( 'label' => __( 'Highlight the current section while scrolling', 'honar-toc' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => $d['spy'] ? 'yes' : '' ) );
		$this->add_control( 'offset', array( 'label' => __( 'Scroll top offset (px)', 'honar-toc' ), 'type' => Controls_Manager::NUMBER, 'default' => (int) $d['offset'], 'min' => 0, 'max' => 400, 'description' => __( 'Enter the height of your sticky header, if any.', 'honar-toc' ) ) );
		$this->end_controls_section();

		/* ---------------- استایل: کادر ---------------- */
		$this->start_controls_section( 'st_box', array( 'label' => __( 'List box', 'honar-toc' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'c_bg', array( 'label' => __( 'Background color', 'honar-toc' ), 'type' => Controls_Manager::COLOR, 'default' => $d['c_bg'], 'selectors' => array( '{{WRAPPER}} .honar-etoc' => 'background-color:{{VALUE}};' ) ) );
		$this->add_control( 'c_a', array( 'label' => __( 'Primary color (top bar and active)', 'honar-toc' ), 'type' => Controls_Manager::COLOR, 'default' => $d['c_a'], 'selectors' => array( '{{WRAPPER}} .honar-etoc' => '--honar-a:{{VALUE}};' ) ) );
		$this->add_control( 'c_b', array( 'label' => __( 'Secondary color', 'honar-toc' ), 'type' => Controls_Manager::COLOR, 'default' => $d['c_b'], 'selectors' => array( '{{WRAPPER}} .honar-etoc' => '--honar-b:{{VALUE}};' ) ) );
		$this->add_control( 'top_bar', array( 'label' => __( 'Colored top bar', 'honar-toc' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes', 'prefix_class' => 'honar-bar-' ) );
		$this->add_group_control( Group_Control_Border::get_type(), array( 'name' => 'box_border', 'selector' => '{{WRAPPER}} .honar-etoc', 'fields_options' => array( 'border' => array( 'default' => 'solid' ), 'width' => array( 'default' => array( 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true ) ), 'color' => array( 'default' => $d['c_border'] ) ) ) );
		$this->add_responsive_control( 'box_radius', array( 'label' => __( 'Corner radius', 'honar-toc' ), 'type' => Controls_Manager::DIMENSIONS, 'size_units' => array( 'px', '%' ), 'default' => array( 'top' => '14', 'right' => '14', 'bottom' => '14', 'left' => '14', 'unit' => 'px', 'isLinked' => true ), 'selectors' => array( '{{WRAPPER}} .honar-etoc' => 'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_responsive_control( 'box_pad', array( 'label' => __( 'Padding', 'honar-toc' ), 'type' => Controls_Manager::DIMENSIONS, 'size_units' => array( 'px', 'em' ), 'default' => array( 'top' => '22', 'right' => '24', 'bottom' => '20', 'left' => '24', 'unit' => 'px', 'isLinked' => false ), 'selectors' => array( '{{WRAPPER}} .honar-etoc' => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_group_control( Group_Control_Box_Shadow::get_type(), array( 'name' => 'box_shadow', 'selector' => '{{WRAPPER}} .honar-etoc', 'fields_options' => array( 'box_shadow_type' => array( 'default' => 'yes' ), 'box_shadow' => array( 'default' => array( 'horizontal' => 0, 'vertical' => 8, 'blur' => 28, 'spread' => 0, 'color' => 'rgba(20,25,40,0.07)' ) ) ) ) );
		$this->end_controls_section();

		/* ---------------- استایل: عنوان فهرست ---------------- */
		$this->start_controls_section( 'st_title', array( 'label' => __( 'List title', 'honar-toc' ), 'tab' => Controls_Manager::TAB_STYLE, 'condition' => array( 'show_title' => 'yes' ) ) );
		$this->add_control( 'c_title', array( 'label' => __( 'Color', 'honar-toc' ), 'type' => Controls_Manager::COLOR, 'default' => $d['c_title'], 'selectors' => array( '{{WRAPPER}} .honar-etoc__title' => 'color:{{VALUE}};' ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'ty_title', 'selector' => '{{WRAPPER}} .honar-etoc__title' ) );
		$this->end_controls_section();

		/* ---------------- استایل: آیتم‌ها ---------------- */
		$this->start_controls_section( 'st_items', array( 'label' => __( 'List items', 'honar-toc' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'c_link', array( 'label' => __( 'Text color', 'honar-toc' ), 'type' => Controls_Manager::COLOR, 'default' => $d['c_link'], 'selectors' => array( '{{WRAPPER}} .honar-etoc__t' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'c_hover', array( 'label' => __( 'Hover and active color', 'honar-toc' ), 'type' => Controls_Manager::COLOR, 'default' => $d['c_hover'], 'selectors' => array( '{{WRAPPER}} .honar-etoc a:hover .honar-etoc__t, {{WRAPPER}} .honar-etoc a.is-active .honar-etoc__t' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'c_item_bg_hover', array( 'label' => __( 'Hover and active background', 'honar-toc' ), 'type' => Controls_Manager::COLOR, 'default' => '#FFF4F4', 'selectors' => array( '{{WRAPPER}} .honar-etoc a:hover, {{WRAPPER}} .honar-etoc a.is-active' => 'background-color:{{VALUE}};' ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'ty_item', 'selector' => '{{WRAPPER}} .honar-etoc__t' ) );
		$this->add_control( 'c_desc', array( 'label' => __( 'Description color', 'honar-toc' ), 'type' => Controls_Manager::COLOR, 'default' => $d['c_desc'], 'separator' => 'before', 'selectors' => array( '{{WRAPPER}} .honar-etoc__d' => 'color:{{VALUE}};' ), 'condition' => array( 'show_desc' => 'yes' ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'ty_desc', 'selector' => '{{WRAPPER}} .honar-etoc__d', 'condition' => array( 'show_desc' => 'yes' ) ) );
		$this->add_control( 'c_div', array( 'label' => __( 'Divider color', 'honar-toc' ), 'type' => Controls_Manager::COLOR, 'default' => '#F1F2F5', 'separator' => 'before', 'selectors' => array( '{{WRAPPER}} .honar-etoc li' => 'border-color:{{VALUE}};' ) ) );
		$this->add_responsive_control( 'gap', array( 'label' => __( 'Vertical item spacing (px)', 'honar-toc' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 30 ) ), 'default' => array( 'size' => 10 ), 'selectors' => array( '{{WRAPPER}} .honar-etoc li > a' => 'padding-block:{{SIZE}}px;' ) ) );
		$this->end_controls_section();

		/* ---------------- استایل: شماره ---------------- */
		$this->start_controls_section( 'st_num', array( 'label' => __( 'Number badge', 'honar-toc' ), 'tab' => Controls_Manager::TAB_STYLE, 'condition' => array( 'num_style!' => 'none' ) ) );
		$this->add_control( 'c_num', array( 'label' => __( 'Number color', 'honar-toc' ), 'type' => Controls_Manager::COLOR, 'default' => $d['c_num'], 'selectors' => array( '{{WRAPPER}} .honar-etoc__n' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'c_num_bg', array( 'label' => __( 'Background', 'honar-toc' ), 'type' => Controls_Manager::COLOR, 'default' => $d['c_num_bg'], 'selectors' => array( '{{WRAPPER}} .honar-etoc__n' => 'background-color:{{VALUE}};' ) ) );
		$this->add_control( 'c_num_act', array( 'label' => __( 'Active number color', 'honar-toc' ), 'type' => Controls_Manager::COLOR, 'default' => '#FFFFFF', 'selectors' => array( '{{WRAPPER}} .honar-etoc a:hover .honar-etoc__n, {{WRAPPER}} .honar-etoc a.is-active .honar-etoc__n' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'c_num_bg_act', array( 'label' => __( 'Active number background', 'honar-toc' ), 'type' => Controls_Manager::COLOR, 'default' => '#D7282F', 'selectors' => array( '{{WRAPPER}} .honar-etoc a:hover .honar-etoc__n, {{WRAPPER}} .honar-etoc a.is-active .honar-etoc__n' => 'background-color:{{VALUE}};' ) ) );
		$this->add_control( 'num_size', array( 'label' => __( 'Badge size (px)', 'honar-toc' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 20, 'max' => 56 ) ), 'default' => array( 'size' => 32 ), 'selectors' => array( '{{WRAPPER}} .honar-etoc__n' => 'min-width:{{SIZE}}px;height:{{SIZE}}px;' ) ) );
		$this->add_control( 'num_radius', array( 'label' => __( 'Badge radius (px)', 'honar-toc' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 40 ) ), 'default' => array( 'size' => 10 ), 'selectors' => array( '{{WRAPPER}} .honar-etoc__n' => 'border-radius:{{SIZE}}px;' ) ) );
		$this->end_controls_section();

		/* ---------------- استایل: عنوان‌های بخش‌ها ---------------- */
		$this->start_controls_section( 'st_heads', array( 'label' => __( 'Section headings and text', 'honar-toc' ), 'tab' => Controls_Manager::TAB_STYLE, 'condition' => array( 'mode' => 'both' ) ) );
		$this->add_control( 'c_h', array( 'label' => __( 'Heading color', 'honar-toc' ), 'type' => Controls_Manager::COLOR, 'default' => '#1F2430', 'selectors' => array( '{{WRAPPER}} .honar-etoc-h' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'c_h_line', array( 'label' => __( 'Heading side line color', 'honar-toc' ), 'type' => Controls_Manager::COLOR, 'default' => '#F2B705', 'selectors' => array( '{{WRAPPER}} .honar-etoc-h' => 'border-inline-start-color:{{VALUE}};' ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'ty_h', 'selector' => '{{WRAPPER}} .honar-etoc-h' ) );
		$this->add_control( 'c_txt', array( 'label' => __( 'Text color', 'honar-toc' ), 'type' => Controls_Manager::COLOR, 'default' => '#3A3F4B', 'separator' => 'before', 'selectors' => array( '{{WRAPPER}} .honar-etoc-c' => 'color:{{VALUE}};' ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'ty_txt', 'selector' => '{{WRAPPER}} .honar-etoc-c' ) );
		$this->end_controls_section();
	}

	private static function slug( $text, $n, array $used ) {
		$s = function_exists( 'mb_strtolower' ) ? mb_strtolower( $text, 'UTF-8' ) : strtolower( $text );
		$s = trim( preg_replace( '/[^\p{L}\p{N}\p{M}_]+/u', '-', $s ), '-' );
		if ( function_exists( 'mb_substr' ) ) {
			$s = rtrim( mb_substr( $s, 0, 80, 'UTF-8' ), '-' );
		}
		$base = '' !== $s ? $s : 'honar-sec-' . $n;
		$id   = $base;
		$i    = 2;
		while ( isset( $used[ $id ] ) ) {
			$id = $base . '-' . $i++;
		}
		return $id;
	}

	private static function collect_text( $s ) {
		$pid = 0;
		$doc = \Elementor\Plugin::$instance->documents->get_current();
		if ( $doc ) {
			$pid = (int) $doc->get_main_id();
		}
		if ( ! $pid ) {
			$pid = (int) get_queried_object_id();
		}
		if ( ! $pid ) {
			$pid = (int) get_the_ID();
		}
		$raw  = $pid ? get_post_meta( $pid, '_elementor_data', true ) : '';
		$data = is_string( $raw ) ? json_decode( $raw, true ) : $raw;
		if ( ! is_array( $data ) ) {
			return array();
		}
		$want = array_map( 'strval', (array) ( $s['tx_levels'] ?? array( 'h2', 'h3' ) ) );
		$ex   = array_filter( array_map( 'trim', preg_split( '/\R/u', (string) ( $s['tx_exclude'] ?? '' ) ) ) );
		$dm   = array();
		foreach ( preg_split( '/\R/u', (string) ( $s['tx_desc'] ?? '' ) ) as $ln ) {
			$pp = explode( '|', $ln, 2 );
			if ( 2 === count( $pp ) && '' !== trim( $pp[0] ) ) {
				$dm[ trim( $pp[0] ) ] = trim( $pp[1] );
			}
		}
		$rows = array();
		$used = array();
		$walk = function ( $els ) use ( &$walk, &$rows, &$used, $want, $ex, $dm ) {
			foreach ( (array) $els as $e ) {
				if ( ! is_array( $e ) ) {
					continue;
				}
				if ( 'widget' === ( $e['elType'] ?? '' ) && 'text-editor' === ( $e['widgetType'] ?? '' ) && ! empty( $e['settings']['editor'] ) && is_string( $e['settings']['editor'] ) ) {
					preg_match_all( '/<h([1-6])([^>]*)>(.*?)<\/h\1>/is', $e['settings']['editor'], $mm, PREG_SET_ORDER );
					foreach ( $mm as $m ) {
						$text = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $m[3] ), ENT_QUOTES, 'UTF-8' ) ) );
						if ( '' === $text ) {
							continue;
						}
						if ( preg_match( '/\sid=([\"\'])(.*?)\1/i', $m[2], $im ) ) {
							$id          = $im[2];
							$used[ $id ] = 1;
						} else {
							$id = Honar_TOC::hslug( $text, $used );
						}
						if ( ! in_array( 'h' . $m[1], $want, true ) ) {
							continue;
						}
						$skip = false;
						foreach ( $ex as $pat ) {
							if ( preg_match( '/^' . str_replace( '\*', '.*', preg_quote( $pat, '/' ) ) . '$/iu', $text ) ) {
								$skip = true;
								break;
							}
						}
						if ( $skip ) {
							continue;
						}
						$rows[] = array(
							'title' => $text,
							'tag'   => 'h' . $m[1],
							'id'    => $id,
							'lvl'   => 1,
							'show'  => true,
							'desc'  => $dm[ $text ] ?? '',
							'html'  => '',
						);
					}
				}
				if ( ! empty( $e['elements'] ) ) {
					$walk( $e['elements'] );
				}
			}
		};
		$walk( $data );
		/* سطح نسبی: کوچک‌ترین تگ = سطح ۱ */
		$tags = array_values( array_unique( array_map( function ( $r ) {
			return (int) substr( $r['tag'], 1 );
		}, $rows ) ) );
		sort( $tags );
		foreach ( $rows as $k => $r ) {
			$pos                = array_search( (int) substr( $r['tag'], 1 ), $tags, true );
			$rows[ $k ]['lvl'] = min( 3, 1 + (int) $pos );
		}
		return $rows;
	}

	private static function collect_page() {
		$pid = 0;
		$doc = \Elementor\Plugin::$instance->documents->get_current();
		if ( $doc ) {
			$pid = (int) $doc->get_main_id();
		}
		if ( ! $pid ) {
			$pid = (int) get_queried_object_id();
		}
		if ( ! $pid ) {
			$pid = (int) get_the_ID();
		}
		$raw  = $pid ? get_post_meta( $pid, '_elementor_data', true ) : '';
		$data = is_string( $raw ) ? json_decode( $raw, true ) : $raw;
		$rows = array();
		if ( ! is_array( $data ) ) {
			return $rows;
		}
		$tags = array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p', 'span' );
		$walk = function ( $els ) use ( &$walk, &$rows, $tags ) {
			foreach ( (array) $els as $e ) {
				if ( ! is_array( $e ) ) {
					continue;
				}
				if ( 'widget' === ( $e['elType'] ?? '' ) && 'heading' === ( $e['widgetType'] ?? '' ) ) {
					$st = isset( $e['settings'] ) && is_array( $e['settings'] ) ? $e['settings'] : array();
					if ( 'yes' === ( $st['honar_in_toc'] ?? '' ) ) {
						$title = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( (string) ( $st['title'] ?? '' ) ), ENT_QUOTES, 'UTF-8' ) ) );
						if ( '' !== $title ) {
							$tag = in_array( $st['header_size'] ?? 'h2', $tags, true ) ? $st['header_size'] : 'h2';
							$cid = ! empty( $st['_element_id'] ) ? sanitize_title_with_dashes( $st['_element_id'] ) : '';
							$lv  = $st['honar_level'] ?? 'auto';
							if ( 'auto' === $lv ) {
								$lv = 'h3' === $tag ? 2 : ( in_array( $tag, array( 'h4', 'h5', 'h6' ), true ) ? 3 : 1 );
							}
							$rows[] = array(
								'title' => $title,
								'tag'   => $tag,
								'id'    => '' !== $cid ? $cid : 'honar-' . $e['id'],
								'lvl'   => max( 1, min( 3, (int) $lv ) ),
								'show'  => true,
								'desc'  => trim( (string) ( $st['honar_desc'] ?? '' ) ),
								'html'  => '',
							);
						}
					}
				}
				if ( ! empty( $e['elements'] ) ) {
					$walk( $e['elements'] );
				}
			}
		};
		$walk( $data );
		return $rows;
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$auto  = in_array( $s['mode'], array( 'auto', 'text' ), true );
		$items = ( ! $auto && ! empty( $s['items'] ) ) ? $s['items'] : array();
		if ( ! $items && ! $auto ) {
			return;
		}

		$tags   = array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p', 'span' );
		$map    = array();
		if ( 'toc' === $s['mode'] ) {
			foreach ( self::collect_text( array( 'tx_levels' => array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ) ) ) as $hr ) {
				if ( ! isset( $map[ $hr['title'] ] ) ) {
					$map[ $hr['title'] ] = $hr['id'];
				}
			}
		}
		$used   = array();
		$rows   = array();
		$n      = 0;
		foreach ( $items as $it ) {
			$title = isset( $it['t_title'] ) ? trim( wp_strip_all_tags( $it['t_title'] ) ) : '';
			if ( '' === $title ) {
				continue;
			}
			++$n;
			$tag = in_array( $it['t_tag'] ?? 'h2', $tags, true ) ? $it['t_tag'] : 'h2';
			$a   = isset( $it['t_anchor'] ) ? sanitize_title_with_dashes( $it['t_anchor'] ) : '';
			$norm = trim( preg_replace( '/\s+/u', ' ', $title ) );
			$id   = '' !== $a ? $a : ( isset( $map[ $norm ] ) ? $map[ $norm ] : self::slug( $title, $n, $used ) );
			$used[ $id ] = 1;

			$lv = $it['t_level'] ?? 'auto';
			if ( 'auto' === $lv ) {
				$lv = in_array( $tag, array( 'h3' ), true ) ? 2 : ( in_array( $tag, array( 'h4', 'h5', 'h6' ), true ) ? 3 : 1 );
			}
			$rows[] = array(
				'title' => $title,
				'tag'   => $tag,
				'id'    => $id,
				'lvl'   => max( 1, min( 3, (int) $lv ) ),
				'show'  => 'yes' === ( $it['t_show'] ?? 'yes' ),
				'desc'  => trim( (string) ( $it['t_desc'] ?? '' ) ),
				'html'  => $it['t_content'] ?? '',
			);
		}

		if ( $auto ) {
			$rows = 'text' === $s['mode'] ? self::collect_text( $s ) : self::collect_page();
			if ( ! $rows ) {
				if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
					echo '<div class="honar-etoc-empty">' . esc_html__( 'No headings found. Check the display mode and heading tags, then click Update.', 'honar-toc' ) . '</div>';
				}
				return;
			}
		}

		/* شماره‌گذاری */
		$c = array( 0, 0, 0 );
		foreach ( $rows as $k => $r ) {
			if ( ! $r['show'] ) {
				continue;
			}
			$l = $r['lvl'] - 1;
			++$c[ $l ];
			for ( $j = $l + 1; $j < 3; $j++ ) {
				$c[ $j ] = 0;
			}
			$parts = array();
			for ( $j = 0; $j <= $l; $j++ ) {
				if ( $c[ $j ] > 0 ) {
					$parts[] = $c[ $j ];
				}
			}
			$num = implode( '.', $parts );
			if ( 'fa' === $s['num_style'] ) {
				$num = strtr( $num, array( '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹', '.' => '٫' ) );
			}
			$rows[ $k ]['num'] = $num;
		}

		$list = '';
		foreach ( $rows as $r ) {
			if ( ! $r['show'] ) {
				continue;
			}
			$list .= '<li class="honar-etoc__li lvl-' . (int) $r['lvl'] . '"><a href="#' . esc_attr( $r['id'] ) . '">';
			if ( 'none' !== $s['num_style'] ) {
				$list .= '<span class="honar-etoc__n">' . esc_html( $r['num'] ) . '</span>';
			}
			$list .= '<span class="honar-etoc__x"><span class="honar-etoc__t">' . esc_html( $r['title'] ) . '</span>';
			if ( 'yes' === $s['show_desc'] && '' !== $r['desc'] ) {
				$list .= '<span class="honar-etoc__d">' . esc_html( $r['desc'] ) . '</span>';
			}
			$list .= '</span></a></li>';
		}

		$title = trim( (string) $s['toc_title'] );
		$label = '' !== $title ? $title : __( 'Table of Contents', 'honar-toc' );
		$off   = (int) ( '' === $s['offset'] ? 80 : $s['offset'] );
		$attr  = ' data-spy="' . ( 'yes' === $s['spy'] ? '1' : '0' ) . '" data-offset="' . $off . '"';
		$cls   = esc_attr( 'honar-etoc honar-etoc--' . $s['num_style'] );

		echo '<div class="honar-etoc-wrap" style="--honar-off:' . (int) $off . 'px">';

		if ( $list ) {
			if ( 'yes' === $s['collapsible'] ) {
				echo '<nav class="' . $cls . '" aria-label="' . esc_attr( $label ) . '"' . $attr . '><details' . ( 'yes' === $s['start_open'] ? ' open' : '' ) . '><summary class="honar-etoc__title">' . esc_html( $label ) . '</summary><ol class="honar-etoc__list">' . $list . '</ol></details></nav>'; // phpcs:ignore
			} else {
				echo '<nav class="' . $cls . '" aria-label="' . esc_attr( $label ) . '"' . $attr . '>' . ( 'yes' === $s['show_title'] ? '<div class="honar-etoc__title">' . esc_html( $label ) . '</div>' : '' ) . '<ol class="honar-etoc__list">' . $list . '</ol></nav>'; // phpcs:ignore
			}
		}

		if ( 'both' === $s['mode'] ) {
			echo '<div class="honar-etoc-sections">';
			foreach ( $rows as $r ) {
				/* ردیف بدون متن، تیتر خالی تکراری نمی‌سازد؛ لینک به تیتر موجود صفحه می‌رود */
				if ( '' === trim( (string) $r['html'] ) ) {
					continue;
				}
				echo '<section class="honar-etoc-sec">';
				echo '<' . tag_escape( $r['tag'] ) . ' id="' . esc_attr( $r['id'] ) . '" class="honar-etoc-h honar-toc-ignore">' . esc_html( $r['title'] ) . '</' . tag_escape( $r['tag'] ) . '>';
				if ( '' !== trim( wp_strip_all_tags( (string) $r['html'] ) ) ) {
					echo '<div class="honar-etoc-c">' . wp_kses_post( $this->parse_text_editor( $r['html'] ) ) . '</div>';
				}
				echo '</section>';
			}
			echo '</div>';
		}

		echo '</div>';
	}
}
