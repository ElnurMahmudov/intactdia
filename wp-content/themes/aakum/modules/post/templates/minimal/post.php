<?php
	$template_args['post_ID'] = $ID;
	$template_args['post_Style'] = $Post_Style;
	$template_args = array_merge( $template_args, aakum_single_post_params() ); ?>

    <?php aakum_template_part( 'post', 'templates/'.$Post_Style.'/parts/image', '', $template_args ); ?>

    <!-- Post Meta -->
    <div class="post-meta wdt-dark-bg">

    	<!-- Meta Left -->
    	<div class="meta-taxonomy-item">
			<span><?php echo esc_html__('Category ', 'aakum'); ?></span>
			<?php aakum_template_part( 'post', 'templates/'.$Post_Style.'/parts/category', '', $template_args ); ?>
    	</div><!-- Meta Left -->

		<!-- Meta Right -->
        <div class="meta-posted-item">
            <span><?php echo esc_html__('Date Posted ', 'aakum'); ?></span>
            <?php aakum_template_part( 'post', 'templates/'.$Post_Style.'/parts/date', '', $template_args ); ?>
            <?php aakum_template_part( 'post', 'templates/'.$Post_Style.'/parts/comment', '', $template_args ); ?>
        </div><!-- Meta Right -->

    </div><!-- Post Meta -->

    <!-- Post Dynamic -->
    <?php echo apply_filters( 'aakum_single_post_dynamic_template_part', aakum_get_template_part( 'post', 'templates/'.$Post_Style.'/parts/dynamic', '', $template_args ) ); ?><!-- Post Dynamic -->