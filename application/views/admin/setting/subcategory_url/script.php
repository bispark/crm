
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {


    $j('.edit_subcategory_url_btn').off('click'); //not required as this one comes with page refresh
		$j('body').on('click','.edit_subcategory_url_btn',function(event) {
			var id = $j(this).data('id');


			var edit_url = BASE_URL+"admin/ajax_setting/edit_subcategory_url/"+id;

			crm.util.close_all_dlgs();

			crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
			event.preventDefault();
		});




		$j('.update_subcategory_url_dlg_btn').off('click'); //use on/off in 1.7
		$j('body').on('click','.update_subcategory_url_dlg_btn',function(event) {
			var id = $j(this).data('id');


			var update_url = BASE_URL+"admin/ajax_setting/edit_subcategory_url/"+id;
			crm.util.ajax_update('dlg', 'dlg_form', update_url,
					function() {
						window.location.href =CURRENT_URL;
					}
			);
			event.preventDefault();
		});
	});

</script>
