
			<script>

			var $j = jQuery.noConflict();
			$j(document).ready(function() {


			$j('.is_on_website_cbx').off('click');
	    $j('body').on('click','.is_on_website_cbx',function(event) {
	      var part_number = $j(this).attr('value');
				var is_checked = $j(this).is(":checked");




	      var update_url = BASE_URL+"ajax_part/set_is_on_website/";
	      crm.util.ajax_exec('main',  update_url, {part_number:part_number, is_on_website: is_checked ? <?=VALUE_YES?> : <?=VALUE_NO?> },
	          function(message) {
              window.location.href =CURRENT_URL;
						}
	      );
	    });
		});
			</script>
