
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {



   init_sender_selection_block();
   init_set_catalog_flow();
  init_customer_settings();

  init_individual_entity_selection();
  init_select_all();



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


function confirm_catalog_action () {
  var selected_customer_ids = $j("input[name='selected_customer_ids']").val();
  if(!selected_customer_ids) {
    crm.util.alert_error('Select customers.');
    return false;
  }

  return confirm('Are you sure you want to proceed with this action?');
}

function init_sender_selection_block () {


 $j('body').on('change', '#sender_id', function (e) {
   var selected_sender_id = this.value;
   $j("#selected_sender_id").val(selected_sender_id);
});
}

function init_set_catalog_flow () {

  $j('.edit_customer_catalog_flow_btn').off('click');
  $j('body').on('click','.edit_customer_catalog_flow_btn', function(event) {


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
    BASE_URL+"ajax_auto_lapsed_catalog/edit_customer_catalog_flow_bulk/" + CBX_VALUE_KEY :
    BASE_URL+"ajax_auto_lapsed_catalog/edit_customer_catalog_flow/"+customer_id ;


    crm.util.close_all_dlgs();

    crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);

    event.preventDefault();
  });




  $j('.update_customer_catalog_flow_btn').off('click');
  $j('body').on('click','.update_customer_catalog_flow_btn',function(event) {

    var customer_id = $j(this).data('customer_id');

    var update_url = customer_id ? BASE_URL+"ajax_auto_lapsed_catalog/edit_customer_catalog_flow/"+customer_id :
    BASE_URL+"ajax_auto_lapsed_catalog/edit_customer_catalog_flow_bulk/" + CBX_VALUE_KEY;
    crm.util.ajax_update('dlg', 'dlg_form', update_url,
        function() {
          window.location.href =CURRENT_URL;
        }
    );
    event.preventDefault();
  });

  $j('body').on('change', '#catalog_flow_id', function (e) {
     var selected_catalog_flow_id = this.value;
     if(!selected_catalog_flow_id) {
       $j('#catalog_flow_templates_block').hide();
     }
     else {
       var required_select_block_cls =  ".catalog_flow_template_select_block_"+selected_catalog_flow_id;
       $j(".catalog_flow_template_select_block").hide();
       $j(required_select_block_cls).show();
       $j('#catalog_flow_templates_block').show();
       console.log($j('#catalog_flow_template_id')[0].selectedIndex);
       $j('#catalog_flow_template_id')[0].selectedIndex = 0;
     }

 });

}

function init_customer_settings () {
  $j('body').on('click','.toggle_customer_settings',function(event) {
     var settings_key = $j(this).attr('value');

    var update_url = BASE_URL+"ajax_auto_lapsed_catalog/toggle_customers_setting/";

      crm.util.ajax_exec('main',  update_url, {settings_key: settings_key},
          function(message) {
              window.location.href =CURRENT_URL;
          }
      );
  });


}
</script>
