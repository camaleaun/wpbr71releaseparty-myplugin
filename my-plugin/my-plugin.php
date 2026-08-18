<?php
/**
 * Plugin Name: My Plugin
 */

function my_plugin_register_icons() {
    if (!function_exists('wp_register_icon_collection')) {
      return;
    }
	wp_register_icon_collection(
		'my-plugin',
		array(
			'label' => __( 'My Plugin Icons', 'my-plugin' ),
		)
	);
	wp_register_icon(
		'my-plugin/star',
		array(
			'label'   => __( 'Star', 'my-plugin' ),
			'content' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2l2.9 6.9 7.1.6-5.4 4.7 1.6 7L12 18l-6.2 3.2 1.6-7L2 9.5l7.1-.6z" /></svg>',
		)
	);
	wp_register_icon(
		'my-plugin/heart',
		array(
			'label'     => __( 'Heart', 'my-plugin' ),
			'file_path' => plugin_dir_path( __FILE__ ) . 'icons/heart.svg',
		)
	);
}
add_action( 'init', 'my_plugin_register_icons' );

function my_plugin_unregister_icon_collection() {
	// wp_unregister_icon_collection( 'core' );
}
add_action( 'init', 'my_plugin_unregister_icon_collection', 20 );

function my_plugin_unregister_icon() {
	// wp_unregister_icon( 'core/star-filled' );
}
add_action( 'init', 'my_plugin_unregister_icon', 20 );
