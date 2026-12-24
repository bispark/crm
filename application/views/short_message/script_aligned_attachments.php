<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {



    $j('.edit_uploaded_order_id_btn').off('click');
    $j('body').on('click','.edit_uploaded_order_id_btn', function(event) {
      var short_message_attachment_id = $j(this).data("short_message_attachment_id");



      var edit_url = BASE_URL+"ajax_short_message_attachment/upload_to_fixably/"+short_message_attachment_id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });

    $j('.update_uploaded_order_id_btn').off('click');
    $j('body').on('click','.update_uploaded_order_id_btn',function(event) {
      var short_message_attachment_id = $j(this).data("short_message_attachment_id");

      $j(".update_uploaded_order_id_btn").prop('disabled', true);
      $j(".cancel_uploaded_order_id_btn").prop('disabled', true);
      
      var update_url = BASE_URL+"ajax_short_message_attachment/upload_to_fixably/"+short_message_attachment_id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });

  });
</script>
