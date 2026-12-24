
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

   init_show_hide_table_columns('show_latest_order_closed_date_column');
   init_show_hide_table_columns('show_latest_note_date_column');
   init_show_hide_table_columns('show_latest_message_date_column');


   //init_template_selection_block();
   if (typeof   init_template_selection_block === "function") {
     init_template_selection_block();
   } else {
     console.log("  init_template_selection_block is not defined.");
   }

    /////////////////
    $j('body').on('click','#select_all', function(event) {
      var is_select_all = this.checked;
      if(is_select_all) {
        $j('.customer-id-cbx').each(function (index, obj) {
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
                  $j('.customer-id-cbx').each(function (index, obj) {
                    if(this.checked === true) {
                      this.checked = false;
                    }
                  });
                  $j("#selected_customer_ids_label").html("");
                  $j("input[name='selected_customer_ids']").val("");
            }
        );
      }
   });

    $j('body').on('click','.customer-id-cbx', function(event) {
      var str = $j(this).attr('value');
      var arr = str.split("|");
      var key = "";
      var customer_id = "";

      if(arr) {
        if(arr.length >=1) {
          key = arr[0];
        }
        if(arr.length >=2) {
          customer_id = arr[1];
        }
      }

   if(!customer_id || !key) {
     crm.util.alert_error('Something failed, no customer selected.');
   }




      var update_url = BASE_URL+"ajax_automated/toggle_entity_selection/";
      //alert("key cust " + key + " = " + customer_id);
      crm.util.ajax_exec('main',  update_url, {entity_id:customer_id, key:key},
          function(message) {
            var n_selected_customer_ids = 0;
            if(message) {
              var selected_customer_ids = message.split("|");
              n_selected_customer_ids = selected_customer_ids.length;
            }

            $j("#selected_customer_ids_label").html(n_selected_customer_ids > 0 ? n_selected_customer_ids+" selected": "");
            $j("input[name='selected_customer_ids']").val(message);
          }
      );


    //  event.preventDefault();
    });




});

function confirm_send_mail () {
  var message_template_id =   $j("#selected_message_template_id").val();
  //$j("#message_template_id").find(":selected").val();
  if(!message_template_id) {
    crm.util.alert_error('Select a message template.');
    return false;
  }
  var selected_customer_ids = $j("input[name='selected_customer_ids']").val();
  if(!selected_customer_ids) {
    crm.util.alert_error('Select customers.');
    return false;
  }

  return confirm('Are you sure you want to proceed with this action?');
}

function confirm_mail_action () {
  var selected_customer_ids = $j("input[name='selected_customer_ids']").val();
  if(!selected_customer_ids) {
    crm.util.alert_error('Select customers.');
    return false;
  }

  return confirm('Are you sure you want to proceed with this action?');
}

function schedule_action() {
  var selected_customer_ids = $j("input[name='selected_customer_ids']").val();
  if(!selected_customer_ids) {
    crm.util.alert_error('Select customers.');
    return false;
  }
  var schedule_block = document.getElementById('schedule_block');
  if(schedule_block) {
    var is_hidden = schedule_block.offsetParent === null;
    schedule_block.style.display = is_hidden ? 'flex' : 'none';
    var schedule_btn_label = document.getElementById('schedule_btn_label');

    if(schedule_btn_label) {
      schedule_btn_label.innerHTML = is_hidden ? 'Send' : 'Schedule';
    }
    if(!is_hidden) {
      return true; //submit
    }
  }

  return false;

}

function init_show_hide_table_columns (cbx_id) {
  $j('body').on('click','#'+cbx_id,function(event) {
     var settings_key = $j(this).attr('value');
  //  var is_checked = $j(this).is(":checked");
    //alert(settings_key);
    var update_url = BASE_URL+"ajax_automated/toggle_column_show_hide_setting/";

      crm.util.ajax_exec('main',  update_url, {'settings_key':settings_key},
          function(message) {
              window.location.href =CURRENT_URL;
          }
      );
  });


}
</script>
