<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>

<?php
if(  ! post_password_required() && ( comments_open() || get_comments_number() ) ) { ?>
	<!-- Entry Comment -->
		<div class="single-entry-comments">
		<div class="comment-wrap"><?php
			comments_popup_link(
				esc_html__('0 Comments', 'aakum'),
				esc_html__('1 Comment', 'aakum'),
				esc_html__('% Comments', 'aakum'),
				'',
				esc_html__('Comments Off', 'aakum')
			); ?>
		</div>
	</div><!-- Entry Comment --><?php
}
?>