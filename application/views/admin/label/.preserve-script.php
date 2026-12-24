<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {
  init_label_template_changes();
  init_select_all();
  init_print_label_dlg();
  init_mutiple_label_print();

});

function init_label_template_changes() {
  $j('[name=label_template]').on('change', function() {
    var order_id = $j(this).data('order_id');
    if(!order_id) {
       crm.util.alert_error('Something failed, order identifier missing.');
    }
    var label_template_ids = $j(this).val();

    var update_url = BASE_URL+"admin/ajax_label/set_label_template/";
    crm.util.ajax_exec('main',  update_url, {label_template_ids:label_template_ids, order_id:order_id},
        function(message) {
          if(message) {
            crm.util.alert_error(message);
          }

        }
     );

    });
}

function init_select_all () {
  $j('body').on('click','#select_all', function(event) {
    var is_select_all = this.checked;
    if(is_select_all) {
      $j('.order-id-cbx').each(function (index, obj) {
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
                $j('.order-id-cbx').each(function (index, obj) {
                  if(this.checked === true) {
                    this.checked = false;
                  }
                });
                $j("#selected_order_ids_label").html("");
                $j("input[name='selected_order_ids']").val("");
          }
      );
    }
  });

  $j('body').on('click','.order-id-cbx', function(event) {
    var str = $j(this).attr('value');
    var arr = str.split("|");
    var key = "";
    var order_id = "";


    if(arr) {
      if(arr.length >=1) {
        key = arr[0];
      }
      if(arr.length >=2) {
        order_id = arr[1];
      }
    }

 if(!order_id || !key) {
   crm.util.alert_error('Something failed, no job selected.');
 }


    var update_url = BASE_URL+"ajax_automated/toggle_entity_selection/";
    //alert("key cust " + key + " = " + customer_id);
    crm.util.ajax_exec('main',  update_url, {entity_id:order_id, key:key},
        function(message) {
          var n_selected_order_ids = 0;
          if(message) {
            var selected_order_ids = message.split("|");
            n_selected_order_ids = selected_order_ids.length;
          }

          $j("#selected_order_ids_label").html(n_selected_order_ids > 0 ? n_selected_order_ids+" selected": "");
          $j("input[name='selected_order_ids']").val(message);

          if(n_selected_order_ids > 0) {
            $j("#print_labels_top").show();
          }
          else {
            $j("#print_labels_top").hide();
          }
        }
    );


  });

}

function init_mutiple_label_print() {
  $j('.print_labels_btn').off('click');

  $j('body').on('click','.print_labels_btn', function(event) {
    var selected_order_ids_str =   $j("input[name='selected_order_ids']").val();
    if(!selected_order_ids_str) {
      crm.util.alert_error('Select jobs for printing labels.');
      return;
    }
    var update_url = BASE_URL+"admin/ajax_label/print_labels/";
    crm.util.ajax_update('dlg', 'dlg_form', update_url,
        function(message) {
          //window.location.href =CURRENT_URL;
        }
    );
    event.preventDefault();



  });
}
function init_print_label_dlg () {
  $j('.print_label_btn').off('click');

  $j('body').on('click','.print_label_btn', function(event) {
    var edit_url = BASE_URL+"admin/ajax_label/print_label/";

    crm.util.close_all_dlgs();

    crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
    event.preventDefault();
  });




  $j('.update_print_dlg_btn').off('click');
  $j('body').on('click','.update_print_dlg_btn',function(event) {

    var update_url = BASE_URL+"admin/ajax_label/print_label/";
    crm.util.ajax_update('dlg', 'dlg_form', update_url,
        function(url) {
          //window.location.href =CURRENT_URL;
        }
    );
    event.preventDefault();
  });
}
/*
function update_products_field(order_id) {
  var update_url = BASE_URL+"admin/ajax_label/get_order_product_names/";
  crm.util.ajax_exec('main',  update_url, {order_id:order_id},
      function(product_names) {
      $j("#product_name").val(product_names);
      }
  );
}
*/

function update_label_templates_select_box(order_id) {
  var update_url = BASE_URL+"admin/ajax_label/get_label_template_select_options/";
  crm.util.ajax_exec('main',  update_url, {order_id:order_id},
      function(option_block) {
      $j("#label_template_id").html(option_block);
      }
  );
}
</script>
