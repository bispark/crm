
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  $j('body').on('click','#select_all', function(event) {
    var is_select_all = this.checked;
    if(is_select_all) {
      $j('.parts-id-cbx').each(function (index, obj) {
        var trigger_click =  (is_select_all && this.checked === false) || (!is_select_all && this.checked === true)
        if (trigger_click) {
            $j(this).trigger('click');
        }
      });

    }
    else {
      var update_url = BASE_URL+"ajax_automated/unselect_all_entities/";
      crm.util.ajax_exec('main',  update_url, {key:CBX_VALUE_KEY},
          function(message) {
              //window.location.href =CURRENT_URL;
                $j('.parts-id-cbx').each(function (index, obj) {
                  if(this.checked === true) {
                    this.checked = false;
                  }
                });
                $j("#selected_part_ids_label").html("");
                $j("input[name='selected_part_ids']").val("");
                $j("#assign_part_group_btn_top").hide();
          }
      );
    }
 });

  $j('body').on('click','.parts-id-cbx', function(event) {
    var str = $j(this).attr('value');
    var arr = str.split("|");
    var key = "";
    var part_id = "";

    if(arr) {
      if(arr.length >=1) {
        key = arr[0];
      }
      if(arr.length >=2) {
        part_id = arr[1];
      }
    }

 if(!part_id || !key) {
   crm.util.alert_error('Something failed, no parts selected.');
 }




    var update_url = BASE_URL+"ajax_automated/toggle_entity_selection/";
    crm.util.ajax_exec('main',  update_url, {entity_id:part_id, key:key},
        function(message) {
          var n_selected_part_ids = 0;
          if(message) {
            var selected_part_ids = message.split("|");
            n_selected_part_ids = selected_part_ids.length;
          }

          $j("#selected_part_ids_label").html(n_selected_part_ids > 0 ? n_selected_part_ids+" selected": "");
          $j("input[name='selected_part_ids']").val(message);

          if(n_selected_part_ids > 0) {
            $j("#assign_part_group_btn_top").show();
          }
          else {
            $j("#assign_part_group_btn_top").hide();
          }
        }
    );
  });



    $j('.edit_assign_part_group_btn').off('click'); //not required as this one comes with page refresh
		$j('body').on('click','.edit_assign_part_group_btn',function(event) {



			var edit_url = BASE_URL+"admin/ajax_part_group/edit_assign_part_group/"+CBX_VALUE_KEY;

			crm.util.close_all_dlgs();

			crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
			event.preventDefault();
		});




		$j('.update_assign_part_group_dlg_btn').off('click'); //use on/off in 1.7
		$j('body').on('click','.update_assign_part_group_dlg_btn',function(event) {



			var update_url = BASE_URL+"admin/ajax_part_group/edit_assign_part_group/"+CBX_VALUE_KEY;
			crm.util.ajax_update('dlg', 'dlg_form', update_url,
					function() {
						window.location.href =CURRENT_URL;
					}
			);
			event.preventDefault();
		});
	});

</script>
