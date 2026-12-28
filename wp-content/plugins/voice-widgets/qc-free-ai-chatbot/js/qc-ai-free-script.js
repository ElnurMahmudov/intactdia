(function($) {
    'use strict';

	jQuery(document).ready(function($){

		$( window ).on( "load", function() {

			var data = {
				'action': 'qc_voice_free_ai_function_first_sld_ajax',
				'security': qc_voice_free_ai_ajax_nonce
			};

	        jQuery.post(qc_voice_free_ai_ajaxurl, data, function (response) {

	        	$('.qc_voice_free_ai_loading').remove();

	          // 	$('.qc_voice_free_ai-grid').find('.qc_voice_free_ai-card').html(response);
	           	$('.qc_voice_free_ai-grid').find('.qc_voice_free_ai-card').append(response);


	        });

		});


	});


})(jQuery);