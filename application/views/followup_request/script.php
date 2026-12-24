
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  $j('body').on('blur','#order_id', function(event) {

    var order_id = $j("#order_id").val();
    if(!order_id) {
      crm.util.alert_error('Input a valid order number.');
      return false;
    }

    var url = BASE_URL+"ajax_followup_request/get_engineer_product_block/";
    crm.util.ajax_exec('main',  url, {order_id:order_id},
        function(message) {

            $j('#engineer_product_block').html(message);

        }
    );

  });

  $j('.delete_btn').unbind('click'); //not required as this one comes with page refresh
    $j('.delete_btn').bind('click',function(event) {
      var id = $j(this).data('id');
      if(!id) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var update_url = BASE_URL+"ajax_followup_request/delete/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(message) {
            window.location.href =CURRENT_URL;
          }
      );

    }

    event.preventDefault();
    });



    $j('.edit_followup_request_btn').off('click');
    $j('body').on('click','.edit_followup_request_btn', function(event) {
      window.dlg_open = true;
      var id = $j(this).data('id');

      var edit_url = BASE_URL+"ajax_followup_request/edit/"+id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();

    });




    $j('.update_dlg_btn').off('click');
    $j('body').on('click','.update_dlg_btn',function(event) {
      var id = $j(this).data('id');

      var update_url = BASE_URL+"ajax_followup_request/edit/"+id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });

    $j('.cancel_dlg_btn').off('click');
    $j('body').on('click','.cancel_dlg_btn',function(event) {
      window.dlg_open = false;
    });




});
</script>
