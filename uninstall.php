<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
delete_option( 'honar_toc_options' );
delete_post_meta_by_key( '_honar_toc_mode' );
delete_option( 'honar_toc_el' );
delete_option( 'honar_toc_ver' );
