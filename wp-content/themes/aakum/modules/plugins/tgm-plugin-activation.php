<?php
/**
 * Recommends plugins for use with the theme via the TGMA Script
 *
 * @package AaKum WordPress theme
 */

function aakum_tgmpa_plugins_register() {

	$plugins_list = array(
        array(
            'name'               => esc_html__('AaKum Plus', 'aakum'),
            'slug'               => 'aakum-plus',
            'source'             => AAKUM_MODULE_DIR . '/plugins/aakum-plus.zip',
            'required'           => true,
            'version'            => '1.0.1',
            'force_activation'   => false,
            'force_deactivation' => false,
        ),
        array(
            'name'               => esc_html__('AaKum Pro', 'aakum'),
            'slug'               => 'aakum-pro',
            'source'             => AAKUM_MODULE_DIR . '/plugins/aakum-pro.zip',
            'required'           => true,
            'version'            => '1.0.0',
            'force_activation'   => false,
            'force_deactivation' => false,
        ),
        array(
            'name'     => esc_html__('Elementor', 'aakum'),
            'slug'     => 'elementor',
            'required' => true,
        ),
        array(
            'name'               => esc_html__('WeDesignTech Elementor Addon', 'aakum'),
            'slug'               => 'wedesigntech-elementor-addon',
            'source'             => AAKUM_MODULE_DIR . '/plugins/wedesigntech-elementor-addon.zip',
            'required'           => true,
            'version'            => '1.0.1',
            'force_activation'   => false,
            'force_deactivation' => false,
        ),
        array(
            'name'               => esc_html__('WeDesignTech Portfolio', 'aakum'),
            'slug'               => 'wedesigntech-portfolio',
            'source'             => AAKUM_MODULE_DIR . '/plugins/wedesigntech-portfolio.zip',
            'required'           => true,
            'version'            => '1.0.0',
            'force_activation'   => false,
            'force_deactivation' => false,
        ),
        array(
            'name'     => esc_html__('Contact Form 7', 'aakum'),
            'slug'     => 'contact-form-7',
            'required' => true,
        ),
        array(
            'name'               => esc_html__('WDT Demo Importer', 'aakum'),
            'slug'               => 'wdt-demo-importer',
            'source'             => AAKUM_MODULE_DIR . '/plugins/wdt-demo-importer.zip',
            'required'           => true,
            'version'            => '1.0.0',
            'force_activation'   => false,
            'force_deactivation' => false,
        )
	);

    $plugins = apply_filters('aakum_required_plugins_list', $plugins_list);

	// Register notice
	tgmpa( $plugins, array(
		'id'           => 'aakum_theme',
		'domain'       => 'aakum',
		'menu'         => 'install-required-plugins',
		'has_notices'  => true,
		'is_automatic' => true,
		'dismissable'  => true,
	) );

}
add_action( 'tgmpa_register', 'aakum_tgmpa_plugins_register' );