
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {
  init_country_filter();
  init_show_hide_enquiries_having_no_email_address('hide_enquiries_having_no_email_address');
  init_show_hide_enquiries_having_email_address('hide_enquiries_having_email_address');
  init_show_hide_enquiries_linked_to_customers('hide_enquiries_linked_to_customers');

  init_individual_entity_selection();
  init_select_all();

  if (typeof   init_template_selection_block === "function") {
    init_template_selection_block();
  } else {
    console.log("  init_template_selection_block is not defined.");
  }

  init_lapsed_enquiry_note();




    $j('.show-enquiry-btn').off('click');
    $j('body').on('click','.show-enquiry-btn', function(event) {
      var id = $j(this).data("id");


      var edit_url = BASE_URL+"ajax_automated/show_enquiry_message/"+id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });



});


function init_select_all() {
  $j('body').on('click','#select_all', function(event) {

    var is_select_all = this.checked;
    var n_items = $j('.enquiry-id-cbx').length;
    if(is_select_all) {
      var total_items = 0;
      var entity_ids = [];

      $j('.enquiry-id-cbx').each(function (index, obj) {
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
            if(this.checked === false) {
              entity_ids.push(entity_id);
              $j(this).prop('checked', true);
            }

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
              $j('.enquiry-id-cbx').each(function (index, obj) {
                if(this.checked === true) {
                  this.checked = false;
                }
              });
              $j("#selected_enquiry_ids_label").html("");
              $j("input[name='selected_enquiry_ids']").val("");
          }
      );
    }
 });

}

function init_individual_entity_selection () {
  $j('body').on('click','.enquiry-id-cbx', function(event) {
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
  var n_selected_enquiry_ids = 0;
  if(message) {
    var selected_enquiry_ids = message.split("|");
    n_selected_enquiry_ids = selected_enquiry_ids.length;
  }

  $j("#selected_enquiry_ids_label").html(n_selected_enquiry_ids > 0 ? n_selected_enquiry_ids+" selected": "");
  $j("input[name='selected_enquiry_ids']").val(message);
}


function confirm_send_mail () {
  var message_template_id =   $j("#selected_message_template_id").val();
  //$j("#message_template_id").find(":selected").val();
  if(!message_template_id) {
    crm.util.alert_error('Select an email template.');
    return false;
  }
  var selected_enquiry_ids = $j("input[name='selected_enquiry_ids']").val();
  if(!selected_enquiry_ids) {
    crm.util.alert_error('Select enquiries.');
    return false;
  }

  return confirm('Are you sure you want to proceed with this action?');
}

function confirm_mail_action () {
  var selected_enquiry_ids = $j("input[name='selected_enquiry_ids']").val();
  if(!selected_enquiry_ids) {
    crm.util.alert_error('Select enquiries.');
    return false;
  }

  return confirm('Are you sure you want to proceed with this action?');
}

function schedule_action(suffix) {
  var selected_enquiry_ids = $j("input[name='selected_enquiry_ids']").val();
  if(!selected_enquiry_ids) {
    crm.util.alert_error('Select enquiries.');
    return false;
  }
  var schedule_block = document.getElementById('schedule_block_'+suffix);
  if(schedule_block) {
    var is_hidden = schedule_block.offsetParent === null;
    schedule_block.style.display = is_hidden ? 'flex' : 'none';
    var schedule_btn_label = document.getElementById('schedule_btn_label_'+suffix);

    if(schedule_btn_label) {
      schedule_btn_label.innerHTML = is_hidden ? 'Send' : 'Schedule';
    }
    if(!is_hidden) {
      return true; //submit
    }
  }

  return false;

}

function init_country_filter () {
  $j('body').on('change','#country_filter',function(event) {
     var country_filter = $j(this).val();
    var update_url = BASE_URL+"ajax_automated/set_enquiries_country_filter/";

      crm.util.ajax_exec('main',  update_url, {'country_filter':country_filter},
          function(message) {
              window.location.href =CURRENT_URL;
          }
      );
  });

}

function init_show_hide_enquiries_having_no_email_address (cbx_id) {
  $j('body').on('click','#'+cbx_id,function(event) {
     var settings_key = $j(this).attr('value');
    var update_url = BASE_URL+"ajax_automated/toggle_hide_enquiries_having_no_email_address/";

      crm.util.ajax_exec('main',  update_url, {'settings_key':settings_key},
          function(message) {
              window.location.href =CURRENT_URL;
          }
      );
  });

}

function init_show_hide_enquiries_having_email_address (cbx_id) {
  $j('body').on('click','#'+cbx_id,function(event) {
     var settings_key = $j(this).attr('value');
    var update_url = BASE_URL+"ajax_automated/toggle_hide_enquiries_having_email_address/";

      crm.util.ajax_exec('main',  update_url, {'settings_key':settings_key},
          function(message) {
              window.location.href =CURRENT_URL;
          }
      );
  });

}
function init_show_hide_enquiries_linked_to_customers (cbx_id) {
  $j('body').on('click','#'+cbx_id,function(event) {
     var settings_key = $j(this).attr('value');
    var update_url = BASE_URL+"ajax_automated/toggle_hide_enquiries_linked_to_customers/";

      crm.util.ajax_exec('main',  update_url, {'settings_key':settings_key},
          function(message) {
              window.location.href =CURRENT_URL;
          }
      );
  });

}

function init_lapsed_enquiry_note () {
  $j('.edit_lapsed_enquiry_note_btn').off('click');
  $j('body').on('click','.edit_lapsed_enquiry_note_btn', function(event) {
    var enquiry_id = $j(this).data("enquiry_id");
    if(!enquiry_id) {
      crm.util.alert_error('Something failed, enquiry identifier missing.');
      return;
    }



    var edit_url = BASE_URL+"ajax_automated/edit_lapsed_enquiry_note/"+enquiry_id;

    crm.util.close_all_dlgs();

    crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
    event.preventDefault();
  });

  $j('.update_lapsed_enquiry_note_btn').off('click');
  $j('body').on('click','.update_lapsed_enquiry_note_btn',function(event) {
    var enquiry_id = $j(this).data("enquiry_id");
    if(!enquiry_id) {
      crm.util.alert_error('Something failed, enquiry identifier missing.');
      return;
    }


    var update_url = BASE_URL+"ajax_automated/edit_lapsed_enquiry_note/"+enquiry_id;
    crm.util.ajax_update('dlg', 'dlg_form', update_url,
        function() {
          window.location.href =CURRENT_URL;
        }
    );
    event.preventDefault();
  });

}


</script>
