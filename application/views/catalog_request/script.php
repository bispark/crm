
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

init_hide_non_stannp_catalogue_requests();
init_individual_entity_selection();
init_select_all();


  ///////////

  $j('body').on('blur', '#cemc_id', function(event) {
    var id = $j("#cemc_id").val();

    if(!id) {
      return;
    }

    var update_url = BASE_URL+"ajax_catalog_request/get_entity_details/";
    crm.util.ajax_exec('main',  update_url, {cemc_id:id},
        function(message) {
          message = message.trim();
          if(!message) {
            return;
          }
          var o = JSON.parse(message);

          if(!$j("#first_name").val() && o.first_name) {
            $j("#first_name").val( o.first_name);
          }
          if(!$j("#last_name").val() && o.last_name) {
            $j("#last_name").val( o.last_name);
          }
          if(!$j("#address1").val() && o.address1) {
            $j("#address1").val( o.address1);
          }
          if(!$j("#address2").val() && o.address2) {
            $j("#address2").val( o.address2);
          }
          if(!$j("#city").val() && o.city) {
            $j("#city").val( o.city);
          }
          if(!$j("#state").val() && o.state) {
            $j("#state").val( o.state);
          }
          if(!$j("#postcode").val() && o.postcode) {
            $j("#postcode").val( o.postcode);
          }
          if(!$j("#country").val() && o.country) {
            $j("#country").val( o.country);
          }
          if(!$j("#company").val() && o.company) {
            $j("#company").val( o.company);
          }

        }
    );

    event.preventDefault();
  });

  $j('.delete_catalog_request_btn').unbind('click'); //not required as this one comes with page refresh
    $j('.delete_catalog_request_btn').bind('click',function(event) {
      var id = $j(this).data('id');


      if(!id) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var update_url = BASE_URL+"ajax_catalog_request/delete/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(message) {

            window.location.href =CURRENT_URL;

          }
      );

    }

    event.preventDefault();
    });

    init_single_catalog_request_btns();
    init_multiple_catalog_request_btns();



});

function init_single_catalog_request_btns () {
  $j('.edit_single_catalog_request_btn').off('click');
  $j('body').on('click','.edit_single_catalog_request_btn', function(event) {
    var id = $j(this).data('id');

    var customer_id = $j(this).data('customer_id');
    var enquiry_id = $j(this).data('enquiry_id');
    var contact_id = $j(this).data('contact_id');
    var marketing_lead_id = $j(this).data('marketing_lead_id');

    customer_id = customer_id ? customer_id+"": ""; //convert to string
    enquiry_id = enquiry_id ? enquiry_id+"": ""; //convert to string
    marketing_lead_id = marketing_lead_id ? marketing_lead_id+"": ""; //convert to string
    contact_id = contact_id ? contact_id+"": ""; //convert to string


    var edit_url = BASE_URL+"ajax_catalog_request/edit_single/"+id;
    if(customer_id || enquiry_id || marketing_lead_id || contact_id) {
      var arg_id = customer_id;
      if(contact_id) {
        arg_id = contact_id;
      }
      if(enquiry_id) {
        arg_id = enquiry_id;
      }
      if(marketing_lead_id) {
        arg_id = marketing_lead_id;
      }
      if(contact_id) {
        arg_id = contact_id;
      }

      edit_url = BASE_URL+"ajax_catalog_request/add_new_catalog_request_with_customer_id/"+arg_id;
    }


    crm.util.close_all_dlgs();

    crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);

    event.preventDefault();
  });




  $j('.update_single_catalog_request_dlg_btn').off('click');
  $j('body').on('click','.update_single_catalog_request_dlg_btn',function(event) {
    var id = $j(this).data('id');


    var update_url = BASE_URL+"ajax_catalog_request/edit_single/"+id;
    crm.util.ajax_update('dlg', 'dlg_form', update_url,
        function() {
          if (typeof MODAL_REFRESH_TYPE !== 'undefined' && MODAL_REFRESH_TYPE == 'close_on_update') {

              var modal_elem = document.getElementById('crm_dlg');
              var modal_inst = bootstrap.Modal.getInstance(modal_elem);
              modal_inst.hide();
              if(typeof UPDATE_SINGLE_CATALOG_REQUEST_CALLBACK !== 'undefined' && UPDATE_SINGLE_CATALOG_REQUEST_CALLBACK ) {
                UPDATE_SINGLE_CATALOG_REQUEST_CALLBACK();
              }
          }
          else {
            window.location.href =CURRENT_URL;
          }

        }
    );
    event.preventDefault();
  });

}

function init_multiple_catalog_request_btns () {
  $j('.edit_multiple_catalog_request_btn').off('click');
  $j('body').on('click','.edit_multiple_catalog_request_btn', function(event) {

    var edit_url = BASE_URL+"ajax_catalog_request/edit_multiple/";


    crm.util.close_all_dlgs();

    crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);

    event.preventDefault();
  });


  $j('.update_multiple_catalog_request_dlg_btn').off('click');
  $j('body').on('click','.update_multiple_catalog_request_dlg_btn',function(event) {

    var update_url = BASE_URL+"ajax_catalog_request/edit_multiple/";
    crm.util.ajax_update('dlg', 'dlg_form', update_url,
        function() {
          window.location.href =CURRENT_URL;
        }
    );
    event.preventDefault();
  });

}


function init_select_all() {
  $j('body').on('click','#select_all', function(event) {

    var is_select_all = this.checked;
    var n_items = $j('.catalog-request-id-cbx').length;
    if(is_select_all) {
      var total_items = 0;
      var entity_ids = [];

      $j('.catalog-request-id-cbx').each(function (index, obj) {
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
                $j('.catalog-request-id-cbx').each(function (index, obj) {
                  if(this.checked === true) {
                    this.checked = false;
                  }
                });

                $j("#selected_catalog_request_ids_label").html("");
                $j("input[name='selected_catalog_request_ids']").val("");

                $j("#send_to_stannp_top").hide();
                $j("#delete_catalog_requests_top").hide();
          }
      );
    }
 });

}

function init_individual_entity_selection () {
  $j('body').on('click','.catalog-request-id-cbx', function(event) {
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
  var n_selected_catalog_request_ids = 0;
  if(message) {
    var selected_catalog_request_ids = message.split("|");
    n_selected_catalog_request_ids = selected_catalog_request_ids.length;
  }

  $j("#selected_catalog_request_ids_label").html(n_selected_catalog_request_ids > 0 ? n_selected_catalog_request_ids+" selected": "");
  $j("input[name='selected_catalog_request_ids']").val(message);
  if(n_selected_catalog_request_ids > 0) {
    $j("#send_to_stannp_top").show();
    $j("#delete_catalog_requests_top").show();
  }
  else {
    $j("#send_to_stannp_top").hide();
    $j("#delete_catalog_requests_top").hide();
  }
}


function confirm_stannp_action () {

  var selected_catalog_request_ids = $j("input[name='selected_catalog_request_ids']").val();
  if(!selected_catalog_request_ids) {
    crm.util.alert_error('Select catalogue requests.');
    return false;
  }

  return confirm('Are you sure you want to proceed with this action?');
}


function confirm_bulk_delete_action () {

  var selected_catalog_request_ids = $j("input[name='selected_catalog_request_ids']").val();
  if(!selected_catalog_request_ids) {
    crm.util.alert_error('Select catalogue requests to be deleted.');
    return false;
  }

  return confirm('Are you sure you want to proceed with this action?');
}

function init_hide_non_stannp_catalogue_requests () {

  $j('body').on('click','#hide_non_stannp_catalog_requests',function(event) {
     var settings_key = $j(this).attr('value');

    var update_url = BASE_URL+"ajax_catalog_request/toggle_hide_non_stannp_catalog_requests_setting/";

      crm.util.ajax_exec('main',  update_url, {},
          function(message) {
              window.location.href =CURRENT_URL;
          }
      );
  });


}

</script>
