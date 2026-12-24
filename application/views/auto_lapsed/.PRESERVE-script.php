
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

   init_show_hide_table_columns('show_latest_order_closed_date_column');
   init_show_hide_table_columns('show_latest_note_date_column');
   init_show_hide_table_columns('show_latest_message_date_column');
   init_show_hide_table_columns('show_email_flow_template_column');
   init_show_hide_table_columns('show_schedule_date_column');
   init_customer_settings('hide_customers_having_sent_email_in_7days');
   init_customer_settings('show_gb_customers_only');





   init_sender_selection_block();
   init_set_email_flow();

   init_individual_entity_selection();
   init_select_all();

    /*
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


    });

*/


});


function init_select_all() {
  $j('body').on('click','#select_all', function(event) {

    var is_select_all = this.checked;
    var n_items = $j('.customer-id-cbx').length;
    if(is_select_all) {
      var total_items = 0;
      var entity_ids = [];

      $j('.customer-id-cbx').each(function (index, obj) {
        var str = $j(this).attr('value');
        var arr = str.split("|");
        var key = "";
        var entity_id = "";

        total_items++;


        if(arr) {
          if(arr.length >=1) {
            key = arr[0];
          }
          if(arr.length >=2) {
            entity_id = arr[1];
          }

          if(entity_id && key) {
            entity_ids.push(entity_id);
            $j(this).prop('checked', true);

          }
        }

        if(total_items >= n_items) {

          select_all_entities_cb(entity_ids, CBX_VALUE_KEY);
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

}

function init_individual_entity_selection () {
  $j('body').on('click','.customer-id-cbx', function(event) {
    var str = $j(this).attr('value');
    var arr = str.split("|");
    var key = "";
    var entity_id = "";

    if(arr) {
      if(arr.length >=1) {
        key = arr[0];
      }
      if(arr.length >=2) {
        entity_id = arr[1];
      }
    }

   if(!entity_id || !key) {
     crm.util.alert_error('Something failed, no entity selected.');
   }



    var update_url = BASE_URL+"ajax_automated/toggle_entity_selection/";
    //alert("key cust " + key + " = " + customer_id);
    crm.util.ajax_exec('main',  update_url, {entity_id:entity_id, key:key},
        function(message) {
            post_select_cb(message);
        }
    );
  });
}

function select_all_entities_cb(entity_ids, key) {
  var update_url = BASE_URL+"ajax_automated/select_all_entities/";

  crm.util.ajax_exec('main',  update_url, {entity_ids:entity_ids, key:key},
      function(message) {
        post_select_cb(message);
      }
  );
}

function post_select_cb(message) {
  var n_selected_customer_ids = 0;
  //console.log(message)
  if(message) {
    var selected_customer_ids = message.split("|");
    n_selected_customer_ids = selected_customer_ids.length;
  }

  $j("#selected_customer_ids_label").html(n_selected_customer_ids > 0 ? n_selected_customer_ids+" selected": "");
  $j("input[name='selected_customer_ids']").val(message);
}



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

function init_customer_settings (cbx_id) {
  $j('body').on('click','#'+cbx_id,function(event) {
     var settings_key = $j(this).attr('value');

    var update_url = BASE_URL+"ajax_automated/toggle_hide_customers_setting/";

      crm.util.ajax_exec('main',  update_url, {'settings_key':settings_key},
          function(message) {
              window.location.href =CURRENT_URL;
          }
      );
  });
}



function init_sender_selection_block () {


 $j('body').on('change', '#sender_id', function (e) {
   var selected_sender_id = this.value;
   $j("#selected_sender_id").val(selected_sender_id);
});
}

function init_set_email_flow () {

  $j('.edit_customer_email_flow_btn').off('click');
  $j('body').on('click','.edit_customer_email_flow_btn', function(event) {


    var customer_id = $j(this).data('customer_id');

    var bulk_action = !customer_id;
    if(bulk_action) {
      var selected_customer_ids = $j("input[name='selected_customer_ids']").val();
      if(!selected_customer_ids) {
        crm.util.alert_error('Select customers.');
        return false;
      }
    }



    var edit_url = bulk_action ?
    BASE_URL+"ajax_auto_lapsed/edit_customer_email_flow_bulk/" + CBX_VALUE_KEY :
    BASE_URL+"ajax_auto_lapsed/edit_customer_email_flow/"+customer_id ;


    crm.util.close_all_dlgs();

    crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);

    event.preventDefault();
  });




  $j('.update_customer_email_flow_btn').off('click');
  $j('body').on('click','.update_customer_email_flow_btn',function(event) {

    var customer_id = $j(this).data('customer_id');

    var update_url = customer_id ? BASE_URL+"ajax_auto_lapsed/edit_customer_email_flow/"+customer_id :
    BASE_URL+"ajax_auto_lapsed/edit_customer_email_flow_bulk/" + CBX_VALUE_KEY;
    crm.util.ajax_update('dlg', 'dlg_form', update_url,
        function() {
          window.location.href =CURRENT_URL;
        }
    );
    event.preventDefault();
  });

  $j('body').on('change', '#email_flow_id', function (e) {
     var selected_email_flow_id = this.value;
     if(!selected_email_flow_id) {
       $j('#email_flow_templates_block').hide();
     }
     else {
       var required_select_block_cls =  ".email_flow_template_select_block_"+selected_email_flow_id;
       $j(".email_flow_template_select_block").hide();
       $j(required_select_block_cls).show();
       $j('#email_flow_templates_block').show();
       console.log($j('#email_flow_template_id')[0].selectedIndex);
       $j('#email_flow_template_id')[0].selectedIndex = 0;
     }

 });

}
</script>
