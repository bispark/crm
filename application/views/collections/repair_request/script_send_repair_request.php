
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  

        $j('.edit_send_repair_request_btn').off('click');
        $j('body').on('click','.edit_send_repair_request_btn', function(event) {

          var order_id = $j(this).data('order_id');
          var edit_url = BASE_URL+"ajax_repair_request/send_repair_request_form/"+order_id;

          crm.util.close_all_dlgs();

          crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
          event.preventDefault();
        });




        $j('.update_send_repair_request_btn').off('click');
        $j('body').on('click','.update_send_repair_request_btn',function(event) {

          var order_id = $j(this).data('order_id');

          var update_url = BASE_URL+"ajax_repair_request/send_repair_request_form/"+order_id;
          crm.util.ajax_update('dlg', 'dlg_form', update_url,
              function() {
                window.location.href =CURRENT_URL;
              }
          );
          event.preventDefault();
        });


});
</script>
