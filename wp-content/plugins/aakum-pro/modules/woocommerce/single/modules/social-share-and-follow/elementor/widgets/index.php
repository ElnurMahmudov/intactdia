<?php

namespace AaKumElementor\Widgets;
use AaKumElementor\Widgets\AaKum_Shop_Widget_Product_Summary;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;


class AaKum_Shop_Widget_Product_Summary_Extend extends AaKum_Shop_Widget_Product_Summary {

	function dynamic_register_controls() {

		$this->start_controls_section( 'product_summary_extend_section', array(
			'label' => esc_html__( 'Social Options', 'aakum-pro' ),
		) );

			$this->add_control( 'share_follow_type', array(
				'label'   => esc_html__( 'Share / Follow Type', 'aakum-pro' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'share',
				'options' => array(
					''       => esc_html__('None', 'aakum-pro'),
					'share'  => esc_html__('Share', 'aakum-pro'),
					'follow' => esc_html__('Follow', 'aakum-pro'),
				),
				'description' => esc_html__( 'Choose between Share / Follow you would like to use.', 'aakum-pro' ),
			) );

			$this->add_control( 'social_icon_style', array(
				'label'   => esc_html__( 'Social Icon Style', 'aakum-pro' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					'simple'        => esc_html__( 'Simple', 'aakum-pro' ),
					'bgfill'        => esc_html__( 'BG Fill', 'aakum-pro' ),
					'brdrfill'      => esc_html__( 'Border Fill', 'aakum-pro' ),
					'skin-bgfill'   => esc_html__( 'Skin BG Fill', 'aakum-pro' ),
					'skin-brdrfill' => esc_html__( 'Skin Border Fill', 'aakum-pro' ),
				),
				'description' => esc_html__( 'This option is applicable for all buttons used in product summary.', 'aakum-pro' ),
				'condition'   => array( 'share_follow_type' => array ('share', 'follow') )
			) );

			$this->add_control( 'social_icon_radius', array(
				'label'   => esc_html__( 'Social Icon Radius', 'aakum-pro' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					'square'  => esc_html__( 'Square', 'aakum-pro' ),
					'rounded' => esc_html__( 'Rounded', 'aakum-pro' ),
					'circle'  => esc_html__( 'Circle', 'aakum-pro' ),
				),
				'condition'   => array(
					'social_icon_style' => array ('bgfill', 'brdrfill', 'skin-bgfill', 'skin-brdrfill'),
					'share_follow_type' => array ('share', 'follow')
				),
			) );

			$this->add_control( 'social_icon_inline_alignment', array(
				'label'        => esc_html__( 'Social Icon Inline Alignment', 'aakum-pro' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'yes', 'aakum-pro' ),
				'label_off'    => esc_html__( 'no', 'aakum-pro' ),
				'default'      => '',
				'return_value' => 'true',
				'description'  => esc_html__( 'This option is applicable for all buttons used in product summary.', 'aakum-pro' ),
				'condition'   => array( 'share_follow_type' => array ('share', 'follow') )
			) );

		$this->end_controls_section();

	}

}