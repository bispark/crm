
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {
  init_show_hide_blocked_users();

  

  $j('.toggle_status_btn').off('click'); //not required as this one comes with page refresh
    $j('body').on('click','.toggle_status_btn', function(event) {
      var id = $j(this).data('id');


      if(!id) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var update_url = BASE_URL+"admin/ajax_user/toggle_status/";
      if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(message) {

            window.location.href =CURRENT_URL;

          }
      );

    }

    event.preventDefault();
    });

    $j('.edit_account_btn').off('click'); //not required as this one comes with page refresh
		$j('body').on('click','.edit_account_btn',function(event) {
			var btn_id = $j(this).attr('id');

			var id = btn_id ? btn_id.replace("edit_account_btn_", "") : '';

			var edit_url = BASE_URL+"admin/ajax_user/edit/"+id;

			crm.util.close_all_dlgs();

			crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
			event.preventDefault();
		});




		$j('.update_dlg_btn').off('click'); //use on/off in 1.7
		$j('body').on('click','.update_dlg_btn',function(event) {
			var btn_id = $j(this).attr('id');
			var id = btn_id.replace("update_dlg_btn_", "");


			var update_url = BASE_URL+"admin/ajax_user/edit/"+id;
			crm.util.ajax_update('dlg', 'dlg_form', update_url,
					function() {
						window.location.href =CURRENT_URL;
					}
			);
			event.preventDefault();
		});
	});


  function init_show_hide_blocked_users () {
    $j('body').on('click','#hide_blocked_users',function(event) {
       var settings_key = $j(this).attr('value');
      var update_url = BASE_URL+"admin/ajax_user/toggle_hide_blocked_users_setting/";

        crm.util.ajax_exec('main',  update_url, {'settings_key':settings_key},
            function(message) {
                window.location.href =CURRENT_URL;
            }
        );
    });


  }


</script>
