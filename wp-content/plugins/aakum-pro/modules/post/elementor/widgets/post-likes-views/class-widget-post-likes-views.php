<?php
use AaKumElementor\Widgets\AaKumElementorWidgetBase;
use Elementor\Controls_Manager;
use Elementor\Utils;

class Elementor_Post_Likes_Views extends AaKumElementorWidgetBase {

    public function get_name() {
        return 'wdt-post-likes-views';
    }

    public function get_title() {
        return esc_html__('Post - Likes & Views', 'aakum-pro');
    }

    protected function register_controls() {

        $this->start_controls_section( 'wdt_section_general', array(
            'label' => esc_html__( 'General', 'aakum-pro'),
        ) );

            $this->add_control( 'style', array(
                'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__('Style', 'aakum-pro'),
                'default' => '',
                'options' => array(
                    ''  => esc_html__('Default', 'aakum-pro'),
                    'meta-elements-space'		 => esc_html__('Space', 'aakum-pro'),
                    'meta-elements-boxed'  		 => esc_html__('Boxed', 'aakum-pro'),
                    'meta-elements-boxed-curvy'  => esc_html__('Curvy', 'aakum-pro'),
                    'meta-elements-boxed-round'  => esc_html__('Round', 'aakum-pro'),
					'meta-elements-filled'  	 => esc_html__('Filled', 'aakum-pro'),
					'meta-elements-filled-curvy' => esc_html__('Filled Curvy', 'aakum-pro'),
					'meta-elements-filled-round' => esc_html__('Filled Round', 'aakum-pro'),
                ),
            ) );

            $this->add_control( 'el_class', array(
                'type'        => Controls_Manager::TEXT,
                'label'       => esc_html__('Extra class name', 'aakum-pro'),
                'description' => esc_html__('Style particular element differently - add a class name and refer to it in custom CSS', 'aakum-pro')
            ) );

        $this->end_controls_section();

    }

    protected function render() {

        $settings = $this->get_settings_for_display();

        extract($settings);

		$out = '';

        global $post;
        $post_id =  $post->ID;

        $template_args['post_ID'] = $post_id;

		$out .= '<div class="entry-likes-views-wrapper '.$style.' '.$el_class.'">';
            $out .= aakum_get_template_part( 'post', 'templates/post-extra/likes_views', '', $template_args );
		$out .= '</div>';

		echo $out;
	}

}