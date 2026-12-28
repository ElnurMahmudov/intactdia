                    <?php do_action( 'aakum_hook_sections_after' ); ?>
                </div><!-- ** Container End ** -->
            </div><!-- **Main - End ** -->

            <?php do_action( 'aakum_hook_content_after' ); ?>

            <!-- **Footer** -->
            <?php do_action( 'aakum_footer' ); ?>
            <div class="dmca">
                <a href="//www.dmca.com/Protection/Status.aspx?ID=8e031547-f675-4221-bea0-f54c50c7b784" title="DMCA.com Protection Status" class="dmca-badge"> 
                    <img src ="https://images.dmca.com/Badges/dmca_protected_sml_120ab.png?ID=8e031547-f675-4221-bea0-f54c50c7b784"  alt="DMCA.com Protection Status" />
                </a>
                <script src="https://images.dmca.com/Badges/DMCABadgeHelper.min.js"> </script>
            </div>
            <!-- **Footer - End** -->
        </div><!-- **Inner Wrapper - End** -->

    </div><!-- **Wrapper - End** -->

    <?php
        // Hook to add additional content before body tag closed.
        do_action( 'aakum_hook_bottom' );
	    wp_footer(); ?>
</body>
</html>