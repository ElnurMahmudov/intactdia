<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'AaKum_Shop_Metabox_Single_Upsell_Related' ) ) {
    class AaKum_Shop_Metabox_Single_Upsell_Related {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {

			add_filter( 'aakum_shop_product_custom_settings', array( $this, 'aakum_shop_product_custom_settings' ), 10 );

		}

        function aakum_shop_product_custom_settings( $options ) {

			$ct_dependency      = array ();
			$upsell_dependency  = array ( 'show-upsell', '==', 'true');
			$related_dependency = array ( 'show-related', '==', 'true');
			if( function_exists('aakum_shop_single_module_custom_template') ) {
				$ct_dependency['dependency'] 	= array ( 'product-template', '!=', 'custom-template');
				$upsell_dependency 				= array ( 'product-template|show-upsell', '!=|==', 'custom-template|true');
				$related_dependency 			= array ( 'product-template|show-related', '!=|==', 'custom-template|true');
			}

			$product_options = array (

				array_merge (
					array(
						'id'         => 'show-upsell',
						'type'       => 'select',
						'title'      => esc_html__('Show Upsell Products', 'aakum'),
						'class'      => 'chosen',
						'default'    => 'admin-option',
						'attributes' => array( 'data-depend-id' => 'show-upsell' ),
						'options'    => array(
							'admin-option' => esc_html__( 'Admin Option', 'aakum' ),
							'true'         => esc_html__( 'Show', 'aakum'),
							null           => esc_html__( 'Hide', 'aakum'),
						)
					),
					$ct_dependency
				),

				array(
					'id'         => 'upsell-column',
					'type'       => 'select',
					'title'      => esc_html__('Choose Upsell Column', 'aakum'),
					'class'      => 'chosen',
					'default'    => 4,
					'options'    => array(
						'admin-option' => esc_html__( 'Admin Option', 'aakum' ),
						1              => esc_html__( 'One Column', 'aakum' ),
						2              => esc_html__( 'Two Columns', 'aakum' ),
						3              => esc_html__( 'Three Columns', 'aakum' ),
						4              => esc_html__( 'Four Columns', 'aakum' ),
					),
					'dependency' => $upsell_dependency
				),

				array(
					'id'         => 'upsell-limit',
					'type'       => 'select',
					'title'      => esc_html__('Choose Upsell Limit', 'aakum'),
					'class'      => 'chosen',
					'default'    => 4,
					'options'    => array(
						'admin-option' => esc_html__( 'Admin Option', 'aakum' ),
						1              => esc_html__( 'One', 'aakum' ),
						2              => esc_html__( 'Two', 'aakum' ),
						3              => esc_html__( 'Three', 'aakum' ),
						4              => esc_html__( 'Four', 'aakum' ),
						5              => esc_html__( 'Five', 'aakum' ),
						6              => esc_html__( 'Six', 'aakum' ),
						7              => esc_html__( 'Seven', 'aakum' ),
						8              => esc_html__( 'Eight', 'aakum' ),
						9              => esc_html__( 'Nine', 'aakum' ),
						10              => esc_html__( 'Ten', 'aakum' ),
					),
					'dependency' => $upsell_dependency
				),

				array_merge (
					array(
						'id'         => 'show-related',
						'type'       => 'select',
						'title'      => esc_html__('Show Related Products', 'aakum'),
						'class'      => 'chosen',
						'default'    => 'admin-option',
						'attributes' => array( 'data-depend-id' => 'show-related' ),
						'options'    => array(
							'admin-option' => esc_html__( 'Admin Option', 'aakum' ),
							'true'         => esc_html__( 'Show', 'aakum'),
							null           => esc_html__( 'Hide', 'aakum'),
						)
					),
					$ct_dependency
				),

				array(
					'id'         => 'related-column',
					'type'       => 'select',
					'title'      => esc_html__('Choose Related Column', 'aakum'),
					'class'      => 'chosen',
					'default'    => 4,
					'options'    => array(
						'admin-option' => esc_html__( 'Admin Option', 'aakum' ),
						2              => esc_html__( 'Two Columns', 'aakum' ),
						3              => esc_html__( 'Three Columns', 'aakum' ),
						4              => esc_html__( 'Four Columns', 'aakum' ),
					),
					'dependency' => $related_dependency
				),

				array(
					'id'         => 'related-limit',
					'type'       => 'select',
					'title'      => esc_html__('Choose Related Limit', 'aakum'),
					'class'      => 'chosen',
					'default'    => 4,
					'options'    => array(
						'admin-option' => esc_html__( 'Admin Option', 'aakum' ),
						1              => esc_html__( 'One', 'aakum' ),
						2              => esc_html__( 'Two', 'aakum' ),
						3              => esc_html__( 'Three', 'aakum' ),
						4              => esc_html__( 'Four', 'aakum' ),
						5              => esc_html__( 'Five', 'aakum' ),
						6              => esc_html__( 'Six', 'aakum' ),
						7              => esc_html__( 'Seven', 'aakum' ),
						8              => esc_html__( 'Eight', 'aakum' ),
						9              => esc_html__( 'Nine', 'aakum' ),
						10              => esc_html__( 'Ten', 'aakum' ),
					),
					'dependency' => $related_dependency
				)

			);

			$options = array_merge( $options, $product_options );

			return $options;

		}

    }
}

AaKum_Shop_Metabox_Single_Upsell_Related::instance();