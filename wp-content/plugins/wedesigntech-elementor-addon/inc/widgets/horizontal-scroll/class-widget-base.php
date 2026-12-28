<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class WeDesignTech_Widget_Base_Horizontal_Scroll {

	private static $_instance = null;

	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}

		return self::$_instance;
	}

	function __construct() {
		// Initialize depandant class
		$this->cc_style = new WeDesignTech_Common_Controls_Style();
	}

	public function name() {
		return 'wdt-horizontal-scroll';
	}

	public function title() {
		return esc_html__( 'Horizontal Scroll', 'wdt-elementor-addon' );
	}

	public function icon() {
		return 'eicon-apps';
	}

	public function init_styles() {
		return array (
            $this->name() =>  WEDESIGNTECH_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/horizontal-scroll/assets/css/style.css',	
		);
	}

	public function init_inline_styles() {
		return array ();
	}

	public function init_scripts() {
		return array (
			'gsap' =>  WEDESIGNTECH_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/horizontal-scroll/assets/gsap/gsap.min.js',
            'ScrollTrigger' =>  WEDESIGNTECH_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/horizontal-scroll/assets/gsap/ScrollTrigger.min.js',
			$this->name() => WEDESIGNTECH_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/horizontal-scroll/assets/js/script.js',
		);
	}

	public function create_elementor_controls($elementor_object) {

        $elementor_object->start_controls_section( 'wdt_section_features', array(
        'label' => esc_html__( 'Content', 'wdt-elementor-addon'),
        ) );

            $repeater = new \Elementor\Repeater();

			$repeater->add_control( 
				'content_type', 
				array(
				'type'    => \Elementor\Controls_Manager::SELECT2,
				'label'   => esc_html__( 'Content Type', 'wdt-elementor-addon' ),
				'default' => 'default',
				'options' => array(
					'default'  => esc_html__( 'Default', 'wdt-elementor-addon' ),
					'template' => esc_html__( 'Template', 'wdt-elementor-addon' ),
				)
			));

			$repeater->add_control(
				'content_template', 
				array(
				'label'     => esc_html__( 'Select Template', 'wdt-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'options'   => $elementor_object->get_elementor_page_list(),
				'condition' => array (
					'content_type' => 'template'
				)
			));

            $repeater->add_control(
                'list_title',
                array(
                    'type'    => \Elementor\Controls_Manager::TEXT,
                    'label' => esc_html__( 'Title', 'wdt-elementor-addon' ),
                    'default' => 'Sample Title'
                )
            );

            $repeater->add_control(
                'list_sub_title',
                array(
                    'type'    => \Elementor\Controls_Manager::TEXT,
                    'label' => esc_html__( 'Sub Title', 'wdt-elementor-addon' ),
                    'default' => 'Sample Sub Title',
					'condition' => array (
						'content_type' => 'default'
					)
                )
            );

            $repeater->add_control(
                'list_content',
                array(
                    'type' => \Elementor\Controls_Manager::WYSIWYG,
                    'label' => esc_html__( 'Description', 'wdt-elementor-addon' ),
                    'default' => 'Sample Description',
					'condition' => array (
						'content_type' => 'default'
					)
                )
                
            );

            $repeater->add_control(
                'image',
                array(
                    'type' => \Elementor\Controls_Manager::MEDIA,
                    'label' => esc_html__( 'Image', 'wdt-elementor-addon' ),
                    'default' => array(
                        'url' => \Elementor\Utils::get_placeholder_image_src(),
                    ),
                )
            );

            $repeater->add_control(
                'list_icon',
                array(
                    'type' => \Elementor\Controls_Manager::ICONS,
                    'label' => esc_html__( 'Icon', 'wdt-elementor-addon' ),
                    'default' => array( 'value' => 'fas fa-check', 'library' => 'fa-solid' ),
					'condition' => array (
						'content_type' => 'default'
					)
                )
            );

            $repeater->add_control(
                'button',
                array(
                    'type'    => \Elementor\Controls_Manager::TEXT,
                    'label' => esc_html__( 'Button text', 'wdt-elementor-addon' ),
                    'default' => 'Click Here',
					'condition' => array (
						'content_type' => 'default'
					)
                )
            );

            $repeater->add_control(
                'button_link', 
					array(
							'label' => esc_html__( 'Link', 'wdt-elementor-addon' ),
							'type' => \Elementor\Controls_Manager::URL,
							'placeholder' => esc_html__( 'https://your-link.com', 'wdt-elementor-addon' ),
							'options' => array( 'url', 'is_external', 'nofollow' ),
							'default' => array(
								'url' => '#',
								'is_external' => false,
								'nofollow' => false,
							
							),
							'label_block' => true,
							'condition' => array (
								'content_type' => 'default'
							)
					)
            );

            $elementor_object->add_control( 'features_content', array(
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'label'       => esc_html__('Banner Items', 'wdt-elementor-addon'),
                'description' => esc_html__('Banner Items', 'wdt-elementor-addon' ),
                'fields'      => $repeater->get_controls(),
                'default' => array (
                    array (
                        'list_title'     => esc_html__('Sed ut perspiciatis', 'wdt-elementor-addon' ),
                        'list_sub_title'     => esc_html__('Unde omnis iste', 'wdt-elementor-addon' ),
                        'list_content'     => esc_html__('when Gregor Samsa woke from troubled dreams, he found himself transformed in his bed into a horrible vermin.', 'wdt-elementor-addon' ),
                        'list_icon' => array( 'value' => 'fas fa-check', 'library' => 'fa-solid' ),
                        'button' => esc_html__('Click Here', 'wdt-elementor-addon' ),
                        'button_link' => array( 'value' => '#' )
                    ),
                    array (
                        'list_title'     => esc_html__('Lorem ipsum dolor', 'wdt-elementor-addon' ),
                        'list_sub_title'     => esc_html__('Nemo enim ipsam', 'wdt-elementor-addon' ),
                        'list_content'     => esc_html__('He lay on his armour-like back, and if he lifted his head a little he could see his brown belly', 'wdt-elementor-addon' ),
                        'list_icon' => array( 'value' => 'fas fa-check', 'library' => 'fa-solid' ),
                        'button' => esc_html__('Click Here', 'wdt-elementor-addon' ),
                        'button_link' => array( 'value' => '#' )
                    ),
                    array (
                        'list_title'     => esc_html__('Li Europan lingues', 'wdt-elementor-addon' ),
                        'list_sub_title'     => esc_html__('The European languages', 'wdt-elementor-addon' ),
                        'list_content'     => esc_html__('The bedding was hardly able to cover it and seemed ready to slide off any moment.', 'wdt-elementor-addon' ),
                        'list_icon' => array( 'value' => 'fas fa-check', 'library' => 'fa-solid' ),
                        'button' => esc_html__('Click Here', 'wdt-elementor-addon' ),
                        'button_link' => array( 'value' => '#' )
                    ),
                    array (
                        'list_title'     => esc_html__('Far far away', 'wdt-elementor-addon' ),
                        'list_sub_title'     => esc_html__('One morning, when', 'wdt-elementor-addon' ),
                        'list_content'     => esc_html__('His many legs, pitifully thin compared with the size of the rest of him, waved about helplessly as he looked.', 'wdt-elementor-addon' ),
                        'list_icon' => array( 'value' => 'fas fa-check', 'library' => 'fa-solid' ),
                        'button' => esc_html__('Click Here', 'wdt-elementor-addon' ),
                        'button_link' => array( 'value' => '#' )
                    ),
                    array (
                        'list_title'     => esc_html__('A wonderful serenity', 'wdt-elementor-addon' ),
                        'list_sub_title'     => esc_html__('The quick, brown', 'wdt-elementor-addon' ),
                        'list_content'     => esc_html__('Nulla consequat massa quis enim. Donec pede justo, fringilla vel, aliquet nec, vulputate eget, arcu.', 'wdt-elementor-addon' ),
                        'list_icon' => array( 'value' => 'fas fa-check', 'library' => 'fa-solid' ),
                        'button' => esc_html__('Click Here', 'wdt-elementor-addon' ),
                        'button_link' => array( 'value' => '#' )
                    )         
                ),
                'title_field' => '{{{list_title}}}'
            ) );

        $elementor_object->end_controls_section();

		$elementor_object->start_controls_section(
			'wdt_item_style_section',
			array (
				'label' => esc_html__( 'Item', 'wdt-elementor-addon' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$elementor_object->add_control(
			'text_align',
			array(
				'label' => esc_html__( 'Alignment', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => array(
					'left' => array(
						'title' => esc_html__( 'Left', 'wdt-elementor-addon' ),
						'icon' => 'eicon-text-align-left',
					),
	
					'center' => array(
						'title' => esc_html__( 'Center', 'wdt-elementor-addon' ),
						'icon' => 'eicon-text-align-center',
					),
											
					'right' => array(
						'title' => esc_html__( 'Right', 'wdt-elementor-addon' ),
						'icon' => 'eicon-text-align-right',
					),
						
				),
				'default' => 'center',
				'toggle' => true,
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-info, {{WRAPPER}} .wdt-horizontal-scroll-icon-wrapper' => 'text-align: {{VALUE}};',
					'{{WRAPPER}} .wdt-horizontal-scroll-image, {{WRAPPER}} .wdt-horizontal-scroll-icon-wrapper' => 'justify-content: {{VALUE}};',
					'{{WRAPPER}} .wdt-horizontal-scroll-info p' => 'text-align: {{VALUE}};',
				),
			)
				
		);

		$elementor_object->add_control(
			'vertical_align',
			array(
				'label' => esc_html__( 'Vertical Alignment', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => array(
					'flex-start' => array(
						'title' => esc_html__( 'Top', 'wdt-elementor-addon' ),
						'icon' => 'eicon-v-align-top',
					),
	
					'center' => array(
						'title' => esc_html__( 'Center', 'wdt-elementor-addon' ),
						'icon' => 'eicon-v-align-middle',
					),
											
					'flex-end' => array(
						'title' => esc_html__( 'Bottom', 'wdt-elementor-addon' ),
						'icon' => 'eicon-v-align-bottom',
					),
						
				),
				'default' => 'center',
				'toggle' => true,
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-info' => 'align-self: {{VALUE}};',
				),
			)
				
		);

		$elementor_object->add_control(
			'horizontal_align',
			array(
				'label' => esc_html__( 'Horizontal Alignment', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => array(
					'left' => array(
						'title' => esc_html__( 'Left', 'wdt-elementor-addon' ),
						'icon' => 'eicon-h-align-left',
					),
	
					'center' => array(
						'title' => esc_html__( 'Center', 'wdt-elementor-addon' ),
						'icon' => 'eicon-h-align-center',
					),
											
					'right' => array(
						'title' => esc_html__( 'Right', 'wdt-elementor-addon' ),
						'icon' => 'eicon-h-align-right',
					),
						
				),
				'default' => 'center',
				'toggle' => true,
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-info' => 'justify-self: {{VALUE}};',
				),
			)
				
		);

		$elementor_object->add_responsive_control(
			'item_margin',
			array (
				'label' => esc_html__( 'Margin', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array ( 'px', 'em', '%' ),
				'selectors' => array (
					'{{WRAPPER}} .wdt-horizontal-scroll-container' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$elementor_object->add_responsive_control(
			'item_padding',
			array (
				'label' => esc_html__( 'Padding', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array ( 'px', 'em', '%' ),
				'selectors' => array (
					'{{WRAPPER}} .wdt-horizontal-scroll-container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);	

		$elementor_object->start_controls_tabs(
			'style_tabs'
		);

		$elementor_object->start_controls_tab(
			'style_normal_tab',
			array(
				'label' => esc_html__( 'Normal', 'wdt-elementor-addon' ),
			)	
		);

		$elementor_object->add_control(
			'text_color',
			array(
				'label' => esc_html__( 'Color', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-container, {{WRAPPER}} .wdt-horizontal-scroll-container h4, {{WRAPPER}} .wdt-horizontal-scroll-container a, {{WRAPPER}} .wdt-horizontal-scroll-container h6' => 'color: {{VALUE}}',
				),
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name' => 'background',
				'types' =>  array('classic', 'gradient', 'video' ),
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-info',
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name' => 'border',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-container',
			)
				
		);

		$elementor_object->add_responsive_control(
			'item-border-radius',
			array (
				'label' => esc_html__( 'Border Radius', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array ( 'px', 'em', '%' ),
				'selectors' => array (
					'{{WRAPPER}} .wdt-horizontal-scroll-container' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name' => 'item-box_shadow',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-container',
			)
				
		);

		$elementor_object->end_controls_tab();

		$elementor_object->start_controls_tab(
			'style_hover_tab',
			array(
				'label' => esc_html__( 'Hover', 'wdt-elementor-addon' ),
			)	
		);

		$elementor_object->add_control(
			'text_color_hover',
			array(
				'label' => esc_html__( 'Color', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-container:hover, {{WRAPPER}} .wdt-horizontal-scroll-container:hover h4, {{WRAPPER}} .wdt-horizontal-scroll-container:hover a, {{WRAPPER}} .wdt-horizontal-scroll-container:hover h6' => 'color: {{VALUE}}',
				),
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name' => 'background_hover',
				'types' =>  array('classic', 'gradient', 'video' ),
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-info:hover',
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name' => 'border_hover',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-container:hover',
			)
				
		);

		$elementor_object->add_responsive_control(
			'item-border-radius_hover',
			array (
				'label' => esc_html__( 'Border Radius', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array ( 'px', 'em', '%' ),
				'selectors' => array (
					'{{WRAPPER}} .wdt-horizontal-scroll-container:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name' => 'item-box_shadow_hover',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-container:hover',
			)	
		);

		$elementor_object->end_controls_tab();

		$elementor_object->end_controls_tabs();

		$elementor_object->end_controls_section();

		//Title

		$elementor_object->start_controls_section(
			'wdt_title_style_section',
			array (
				'label' => esc_html__( 'Title', 'wdt-elementor-addon' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name' => 'title_typography',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-title h4',
			)
		);

		$elementor_object->add_responsive_control(
			'item_title_margin',
			array (
				'label' => esc_html__( 'Margin', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array ( 'px', 'em', '%' ),
				'selectors' => array (
					'{{WRAPPER}} .wdt-horizontal-scroll-title h4' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		
		$elementor_object->start_controls_tabs(
			'title_style_tabs'
		);

		$elementor_object->start_controls_tab(
			'title_normal_tab',
			array(
				'label' => esc_html__( 'Normal', 'wdt-elementor-addon' ),
			)	
		);

		$elementor_object->add_control(
			'title_color',
			array(
				'label' => esc_html__( 'Color', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-container h4' => 'color: {{VALUE}}',
				),
			)
		);

		$elementor_object->end_controls_tab();

		$elementor_object->start_controls_tab(
			'title_hover_tab',
			array(
				'label' => esc_html__( 'Normal', 'wdt-elementor-addon' ),
			)	
		);

		$elementor_object->add_control(
			'title_hover_color',
			array(
				'label' => esc_html__( 'Color', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-container:hover h4' => 'color: {{VALUE}}',
				),
			)
		);

		$elementor_object->end_controls_tab();

		$elementor_object->end_controls_tabs();

		$elementor_object->end_controls_section();

		//Subtitle

		$elementor_object->start_controls_section(
			'wdt_sub_title_style_section',
			array (
				'label' => esc_html__( 'Sub Title', 'wdt-elementor-addon' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name' => 'sub_title_typography',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-sub-title h6',
			)
		);

		$elementor_object->add_responsive_control(
			'item_sub_title_margin',
			array (
				'label' => esc_html__( 'Margin', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array ( 'px', 'em', '%' ),
				'selectors' => array (
					'{{WRAPPER}} .wdt-horizontal-scroll-sub-title h6' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);
		
		$elementor_object->start_controls_tabs(
			'sub_title_style_tabs'
		);

		$elementor_object->start_controls_tab(
			'sub_title_normal_tab',
			array(
				'label' => esc_html__( 'Normal', 'wdt-elementor-addon' ),
			)	
		);

		$elementor_object->add_control(
			'sub_title_color',
			array(
				'label' => esc_html__( 'Color', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-container h6' => 'color: {{VALUE}}',
				),
			)
		);

		$elementor_object->end_controls_tab();

		$elementor_object->start_controls_tab(
			'sub_title_hover_tab',
			array(
				'label' => esc_html__( 'Hover', 'wdt-elementor-addon' ),
			)	
		);

		$elementor_object->add_control(
			'sub_title_hover_color',
			array(
				'label' => esc_html__( 'Color', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-container:hover h6' => 'color: {{VALUE}}',
				),
			)
		);
		$elementor_object->end_controls_tab();

		$elementor_object->end_controls_tabs();

		$elementor_object->end_controls_section();


		//content 

		$elementor_object->start_controls_section(
			'wdt_content_style_section',
			array (
				'label' => esc_html__( 'Description', 'wdt-elementor-addon' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name' => 'content_typography',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-content',
			)	
		);

		$elementor_object->add_responsive_control(
			'item_content_margin',
			array (
				'label' => esc_html__( 'Margin', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array ( 'px', 'em', '%' ),
				'selectors' => array (
					'{{WRAPPER}} .wdt-horizontal-scroll-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$elementor_object->add_responsive_control(
			'item_content_padding',
			array (
				'label' => esc_html__( 'Padding', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array ( 'px', 'em', '%' ),
				'selectors' => array (
					'{{WRAPPER}} .wdt-horizontal-scroll-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);	

		$elementor_object->add_control(
			'content_text_align',
			array(
				'label' => esc_html__( 'Alignment', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => array(
					'left' => array(
						'title' => esc_html__( 'Left', 'wdt-elementor-addon' ),
						'icon' => 'eicon-text-align-left',
					),
	
					'center' => array(
						'title' => esc_html__( 'Center', 'wdt-elementor-addon' ),
						'icon' => 'eicon-text-align-center',
					),
											
					'right' => array(
						'title' => esc_html__( 'Right', 'wdt-elementor-addon' ),
						'icon' => 'eicon-text-align-right',
					),
						
			),
				'default' => '',
				'toggle' => true,
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-content' => 'text-align: {{VALUE}};',
				),
			)
				
		);
		
		$elementor_object->start_controls_tabs(
			'content_style_tabs'
		);

		$elementor_object->start_controls_tab(
			'content_normal_tab',
			array(
				'label' => esc_html__( 'Normal', 'wdt-elementor-addon' ),
			)	
		);

		$elementor_object->add_control(
			'content_color',
			array(
				'label' => esc_html__( 'Color', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-content' => 'color: {{VALUE}}',
				),
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name' => 'content_background',
				'types' =>  array('classic', 'gradient', 'video' ),
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-content',
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name' => 'content_border',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-content',
			)
				
		);

		$elementor_object->add_responsive_control(
			'item-content_border-radius',
			array (
				'label' => esc_html__( 'Border Radius', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array ( 'px', 'em', '%' ),
				'selectors' => array (
					'{{WRAPPER}} .wdt-horizontal-scroll-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name' => 'item-content_box_shadow',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-content',
			)
				
		);

		$elementor_object->end_controls_tab();

		$elementor_object->start_controls_tab(
			'content_hover_tab',
			array(
				'label' => esc_html__( 'Hover', 'wdt-elementor-addon' ),
			)	
		);

		$elementor_object->add_control(
			'content_hover_color',
			array(
				'label' => esc_html__( 'Color', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-content:hover' => 'color: {{VALUE}}',
				),
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name' => 'content_hover_background',
				'types' =>  array('classic', 'gradient', 'video' ),
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-content:hover',
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name' => 'content_hover_border',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-content:hover',
			)
				
		);

		$elementor_object->add_responsive_control(
			'item-content-hover-border-radius',
			array (
				'label' => esc_html__( 'Border Radius', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array ( 'px', 'em', '%' ),
				'selectors' => array (
					'{{WRAPPER}} .wdt-horizontal-scroll-content:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name' => 'item-content_hover_box_shadow',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-content:hover',
			)
				
		);

		$elementor_object->end_controls_tab();

		$elementor_object->end_controls_tabs();

		$elementor_object->end_controls_section();


		//icon

		$elementor_object->start_controls_section(
			'wdt_icon_style_section',
			array (
				'label' => esc_html__( 'Icon', 'wdt-elementor-addon' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$elementor_object->add_responsive_control(
			'icon-font-size',
			array(
				'label' => esc_html__( 'Icon Size', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array('px', '%', 'em', 'rem', 'custom'),
				'range' => array(
					'px' => array(
						'min' => 0,
						'max' => 1000,
						'step' => 5,
					),
					'%' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$elementor_object->add_responsive_control(
			'icon-width',
			array(
				'label' => esc_html__( 'Icon Width', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array('px', '%', 'em', 'rem', 'custom'),
				'range' => array(
					'px' => array(
						'min' => 0,
						'max' => 1000,
						'step' => 5,
					),
					'%' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-icon' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		
		$elementor_object->add_responsive_control(
			'icon-height',
			array(
				'label' => esc_html__( 'Icon Height', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array('px', '%', 'em', 'rem', 'custom'),
				'range' => array(
					'px' => array(
						'min' => 0,
						'max' => 1000,
						'step' => 5,
					),
					'%' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'default' => array(
					'unit' => 'px',
					'size' => 50,
				),
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-icon' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$elementor_object->add_responsive_control(
			'item_icon_margin',
			array (
				'label' => esc_html__( 'Margin', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array ( 'px', 'em', '%' ),
				'selectors' => array (
					'{{WRAPPER}} .wdt-horizontal-scroll-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$elementor_object->add_responsive_control(
			'item_icon_padding',
			array (
				'label' => esc_html__( 'Padding', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array ( 'px', 'em', '%' ),
				'selectors' => array (
					'{{WRAPPER}} .wdt-horizontal-scroll-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);	

		$elementor_object->start_controls_tabs(
			'icons_style_tabs'
		);

		$elementor_object->start_controls_tab(
			'icon_style_normal_tab',
			array(
				'label' => esc_html__( 'Normal', 'wdt-elementor-addon' ),
			)
		);

		$elementor_object->add_control(
			'icon_color',
			array(
				'label' => esc_html__( 'Color', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-icon i' => 'color: {{VALUE}}',
				),
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name' => 'icon_normal_background',
				'types' =>  array('classic', 'gradient', 'video' ),
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-icon',
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name' => 'icon_normal_border',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-icon',
			)	
		);

		$elementor_object->add_responsive_control(
			'item-icon-border-radius',
			array (
				'label' => esc_html__( 'Border Radius', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array ( 'px', 'em', '%' ),
				'selectors' => array (
					'{{WRAPPER}} .wdt-horizontal-scroll-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name' => 'item-icon_normal_box_shadow',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-icon',
			)	
		);

		$elementor_object->end_controls_tab();

		$elementor_object->start_controls_tab(
			'icon_style_hover_tab',
			array(
				'label' => esc_html__( 'Hover', 'wdt-elementor-addon' ),
			)
		);

		$elementor_object->add_control(
			'icon_hover_color',
			array(
				'label' => esc_html__( 'Color', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-icon:hover i' => 'color: {{VALUE}}',
				),
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name' => 'icon_hover_background',
				'types' =>  array('classic', 'gradient', 'video' ),
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-icon:hover',
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name' => 'icon_hover_border',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-icon:hover',
			)
				
		);

		$elementor_object->add_responsive_control(
			'item-icon-hover-border-radius',
			array (
				'label' => esc_html__( 'Border Radius', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array ( 'px', 'em', '%' ),
				'selectors' => array (
					'{{WRAPPER}} .wdt-horizontal-scroll-icon:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name' => 'item-icon_hover_box_shadow',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-icon:hover',
			)	
		);

		$elementor_object->end_controls_tab();


		$elementor_object->end_controls_tabs();
		

		$elementor_object->end_controls_section();

		//Button

		$elementor_object->start_controls_section(
			'wdt_button_style_section',
			array (
				'label' => esc_html__( 'Button', 'wdt-elementor-addon' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name' => 'button_typography',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-button-text span',
			)			
		);

		$elementor_object->add_control(
			'button_text_align',
			array(
				'label' => esc_html__( 'Alignment', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => array(
					'left' => array(
						'title' => esc_html__( 'Left', 'wdt-elementor-addon' ),
						'icon' => 'eicon-text-align-left',
					),
	
					'center' => array(
						'title' => esc_html__( 'Center', 'wdt-elementor-addon' ),
						'icon' => 'eicon-text-align-center',
					),
											
					'right' => array(
						'title' => esc_html__( 'Right', 'wdt-elementor-addon' ),
						'icon' => 'eicon-text-align-right',
					),
						
			),
				'default' => '',
				'toggle' => true,
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-button' => 'text-align: {{VALUE}};',
				),
			)
				
		);

		$elementor_object->add_responsive_control(
			'button_margin',
			array (
				'label' => esc_html__( 'Margin', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array ( 'px', 'em', '%' ),
				'selectors' => array (
					'{{WRAPPER}} .wdt-horizontal-scroll-button a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$elementor_object->add_responsive_control(
			'button_padding',
			array (
				'label' => esc_html__( 'Padding', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array ( 'px', 'em', '%' ),
				'selectors' => array (
					'{{WRAPPER}} .wdt-horizontal-scroll-button a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);	

		$elementor_object->start_controls_tabs(
			'button_style_tabs'
		);

		$elementor_object->start_controls_tab(
			'button_style_normal_tab',
			array(
				'label' => esc_html__( 'Normal', 'wdt-elementor-addon' ),
			)
		);

		$elementor_object->add_control(
			'button_color',
			array(
				'label' => esc_html__( 'Color', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-button a' => 'background-color: {{VALUE}}',
				),
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name' => 'button_normal_background',
				'types' =>  array('classic', 'gradient', 'video' ),
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-button a',
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name' => 'button_normal_border',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-button a',
			)
		);

		$elementor_object->add_responsive_control(
			'item-button-border-radius',
			array (
				'label' => esc_html__( 'Border Radius', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array ( 'px', 'em', '%' ),
				'selectors' => array (
					'{{WRAPPER}} .wdt-horizontal-scroll-button a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name' => 'item_button_normal_box_shadow',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-button a',
			)
				
		);

		$elementor_object->end_controls_tab();

		$elementor_object->start_controls_tab(
			'button_style_hover_tab',
			array(
				'label' => esc_html__( 'Hover', 'wdt-elementor-addon' ),
			)
		);

		$elementor_object->add_control(
			'button_hover_color',
			array(
				'label' => esc_html__( 'Color', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .wdt-horizontal-scroll-button a:hover' => 'background-color: {{VALUE}}',
				),
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name' => 'button_hover_background',
				'types' =>  array('classic', 'gradient', 'video' ),
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-button a:hover',
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name' => 'button_hover_border',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-button a:hover',
			)
		);

		$elementor_object->add_responsive_control(
			'item-button-hover-border-radius',
			array (
				'label' => esc_html__( 'Border Radius', 'wdt-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array ( 'px', 'em', '%' ),
				'selectors' => array (
					'{{WRAPPER}} .wdt-horizontal-scroll-button a:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name' => 'item_button_hover_box_shadow',
				'selector' => '{{WRAPPER}} .wdt-horizontal-scroll-button a:hover',
			)
				
		);

		$elementor_object->end_controls_tab();

		$elementor_object->end_controls_tabs();

		$elementor_object->end_controls_section();

    }

	public function render_html($widget_object, $settings) {

		if($widget_object->widget_type != 'elementor') {
			return;
		}

		$output  = '';
		$settings['module_id'] = $widget_object->get_id();

		$output .= '<div class="wdt-horizontal-scroll-holder horizontalscrollcontainer-'.$settings['module_id'].'" data-id="'.$settings['module_id'].'">';

					foreach ( $settings['features_content'] as $index => $item ) :
						$output .= '<div class="wdt-horizontal-scroll wdt-panel-'.$settings['module_id'].'">';

						if( $item['content_type'] == 'template' ) {
							$frontend = Elementor\Frontend::instance();
							$output .= $frontend->get_builder_content( $item['content_template'], true );
						} else {
							$output .='<div class="wdt-horizontal-scroll-container">';

								$output .= '<div class="wdt-horizontal-scroll-image">';
									$output .= '<img src="' . esc_url( $item['image']['url'] ) . '" alt="">';
								$output .= '</div>';

								$output .= '  <div class="wdt-horizontal-scroll-info">';

									if(!empty($item['list_icon']['value'])) {
										$output .= '  <div class="wdt-horizontal-scroll-icon-wrapper">';
											$output .= '  <div class="wdt-horizontal-scroll-icon">';
												$output .= ($item['list_icon']['library'] === 'svg') ? '<i>' : '';
														ob_start();
														\Elementor\Icons_Manager::render_icon( $item['list_icon'], [ 'aria-hidden' => 'true' ] );
														$contents = ob_get_contents();
														ob_end_clean();
														$output .= $contents;
												$output .= ($item['list_icon']['library'] === 'svg') ? '</i>' : '';
											$output .= '</div>';
										$output .= '</div>';
									}

									if(isset($item['list_sub_title']) && !empty($item['list_sub_title'])) {
										$output .= '<div class="wdt-horizontal-scroll-sub-title"><h6>' . $item['list_sub_title'] . '</h6></div>';
									}

									if(isset($item['list_title']) && !empty($item['list_title'])) {
									$output .= '<div class="wdt-horizontal-scroll-title"><h4>' . $item['list_title'] . '</h4></div>';
									}
							
									if(isset($item['list_content']) && !empty($item['list_content'])) {
										$output .= '<div class="wdt-horizontal-scroll-content">' . $item['list_content'] . '</div>';
									}
									

									$link_start = $link_end = '';
									if( !empty( $item['button_link']['url'] ) && $item['button'] !== '' ){
										$target = ( $item['button_link']['is_external'] == 'on' ) ? ' target="_blank" ' : '';
										$nofollow = ( $item['button_link']['nofollow'] == 'on' ) ? 'rel="nofollow" ' : '';
										$link_start = '<a href="'.esc_url( $item['button_link']['url'] ).'"'. $target . $nofollow.'>';
										$link_end = '</a>';
										$output .= '<div class="wdt-horizontal-scroll-button">' . $link_start . '<div class="wdt-horizontal-scroll-button-text"><span>' . $item['button'] . '</div></span>' . $link_end . '</div>' ;
									}
									
								$output .= '   </div>';

							$output .= '   </div>';
						}

						$output .= '</div>';
					endforeach;
	
		$output .= '</div>';

        return $output;

	}

}

if( !function_exists( 'wedesigntech_widget_base_horizontal_scroll' ) ) {
    function wedesigntech_widget_base_horizontal_scroll() {
        return WeDesignTech_Widget_Base_Horizontal_Scroll::instance();
    }
}