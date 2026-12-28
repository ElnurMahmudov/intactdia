<?php
    if( isset( $enable_404message ) && ( $enable_404message == 1 || $enable_404message == true )  ) {
        $class = $notfound_style;
        $class .= ( isset( $notfound_darkbg ) && ( $notfound_darkbg == 1 ) ) ? " wdt-dark-bg" :"";
    ?>
    <div class="wrapper <?php echo esc_attr( $class );?>">
        <div class="container">
            <div class="center-content-wrapper">
                <div class="center-content">
                    <div class="error-box square">
                    <img class="normal_logo" alt="<?php esc_html_e("404 error", 'aakum'); ?>" src="<?php echo esc_url(AAKUM_ROOT_URI.'/assets/images/404-img.png'); ?>"/>
                        <div class="error-box-inner">
                            <h2><?php esc_html_e("404 error", 'aakum'); ?></h2>
                            <h3><?php esc_html_e("Opps ! The Page Not Found.", 'aakum'); ?></h3>
                        </div>
                    </div>
                    <div class="wdt-hr-invisible-xsmall"></div>
                    <p><?php esc_html_e("We apologize for the inconvenience. You can use our search bar to find what you're looking for, or contact us for further assistance.", 'aakum'); ?></p>
                    <div class="wdt-hr-invisible-xsmall"></div>
                    <a class="wdt-button filled small" target="_self" href="<?php echo esc_url(home_url('/'));?>"><?php esc_html_e("Back to Home",'aakum');?></a>
                </div>
            </div>
        </div>
    </div><?php
}?>