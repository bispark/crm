
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {


  $j('.delete_btn').off('click'); //not required as this one comes with page refresh
    $j('body').on('click', '.delete_btn', function(event) {
      var btn_id = $j(this).attr('id');

      var id = btn_id ? btn_id.replace("delete_btn_", "") : '';
      if(!id) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var update_url = BASE_URL+"ajax_core_request/delete_supplier_request/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(core_request) {
            window.location.href =CURRENT_URL;
          }
      );

    }

    event.preventDefault();
    });


    $j('.edit_btn').off('click');
    $j('body').on('click','.edit_btn', function(event) {
      var customer_id = $j(this).data('customer-id');
      var id = $j(this).data('core-request-id');
      var status_id = $j(this).data('status-id');
      if(!status_id) {
        status_id = 1;
      }



      var edit_url = BASE_URL+"ajax_core_request/edit/"+status_id+"/"+customer_id+"/"+id;
      if(!customer_id) {
        edit_url = BASE_URL+"ajax_core_request/edit/"+status_id;
      }

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });






    $j('.update_dlg_btn').off('click');
    $j('body').on('click','.update_dlg_btn',function(event) {
      var customer_id = $j(this).data('customer-id');
      var id = $j(this).data('core-request-id');
      var status_id = $j(this).data('status-id');
      if(!status_id) {
        status_id = 1;
      }

      var update_url = BASE_URL+"ajax_core_request/edit/"+status_id+"/"+customer_id+"/"+id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });

    ///////////

    $j('body').on('click','.supplier-id-cbx', function(event) {
      var supplier_id = $j(this).attr('value');



      var update_url = BASE_URL+"ajax_core_request/toggle_supplier_selection/";
      crm.util.ajax_exec('main',  update_url, {supplier_id:supplier_id},
          function(message) {
            $j("input[name='selected_supplier_ids']").val(message);
          }
      );


    //  event.preventDefault();
    });

    //////////




    $j('body').on('click','.next-page-link', function(event) {

      var page = $j(this).data('page');
      var next_page = page*1 + 1;

      var url = BASE_URL+"ajax_core_request/get_supplier_table/"+next_page;


      crm.util.ajax_exec('supplier_table_block',  url, {},
          function(message) {
            $j("#supplier_table_block").html(message);
          }
      );

      event.preventDefault();
    });
    $j('body').on('click','.prev-page-link', function(event) {

      var page = $j(this).data('page');
      var prev_page = page*1 - 1;

      var url = BASE_URL+"ajax_core_request/get_supplier_table/"+prev_page;

      crm.util.ajax_exec('supplier_table_block',  url, {},
          function(message) {
            $j("#supplier_table_block").html(message);
          }
      );

      event.preventDefault();
    });


    //////////
    $j('.edit_supplier_request_btn').off('click');
    $j('body').on('click','.edit_supplier_request_btn', function(event) {
        var id = $j(this).data('supplier-request-id');

      var edit_url = BASE_URL+"ajax_core_request/edit_supplier_request/"+id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });


    $j('.update_supplier_request_btn').off('click');
    $j('body').on('click','.update_supplier_request_btn', function(event) {
      var id = $j(this).data('supplier-request-id');


      var update_url = BASE_URL+"ajax_core_request/edit_supplier_request/"+id;

      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });

});
</script>
