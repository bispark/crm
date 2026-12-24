
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {
  $j('#select_template').on('change', function() {
    var customer_id = $j(this).find(':selected').data('customer-id');
    var enquiry_id = $j(this).find(':selected').data('enquiry-id');
    var entity_type = customer_id ? 'customer': 'enquiry';
    var entity_id = customer_id ? customer_id: enquiry_id;
    if(!entity_id) {
      crm.util.alert_error('invalid entity identifier');
      return;
    }

    var template_id = $j(this).find(':selected').data('template-id') ;
    var url = BASE_URL+"ajax_message/load_template/"+entity_type +"/"+entity_id+"/"+template_id;

    crm.util.close_all_dlgs();

    crm.util.ajax_update('dlg', 'dlg_form', url, null, true);
    //clear selection
    $j(this).find(':selected').prop("selected", false);
    event.preventDefault();
  });

  $j('.delete_btn').off('click'); //not required as this one comes with page refresh
    $j('body').on('click', '.delete_btn', function(event) {
      var id = $j(this).data('id');


      if(!id) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var update_url = BASE_URL+"ajax_message/delete/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(message) {
            window.location.href =CURRENT_URL;
          }
      );

    }

    event.preventDefault();
    });


    $j('.edit_btn').off('click');
    $j('body').on('click','.edit_btn', function(event) {
      var customer_id = $j(this).data('customer-id');
      var enquiry_id = $j(this).data('enquiry-id');
      var id = $j(this).data('message-id');
      var status_id = $j(this).data('status-id');
      if(!status_id) {
        status_id = 1;
      }
      var entity_type = customer_id ? 'customer': 'enquiry';
      var entity_id = customer_id ? customer_id: enquiry_id;
      if(!entity_id) {
        crm.util.alert_error('invalid entity identifier');
        return;
      }


      var edit_url = BASE_URL+"ajax_message/edit/"+status_id+"/"+entity_type + "/" +entity_id +"/"+id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });




    $j('.update_dlg_btn').off('click');
    $j('body').on('click','.update_dlg_btn',function(event) {
      var customer_id = $j(this).data('customer-id');
      var enquiry_id = $j(this).data('enquiry-id');
      var id = $j(this).data('message-id');

      var status_id = $j(this).data('status-id');
      if(!status_id) {
        status_id = 1;
      }
      var entity_type = customer_id ? 'customer': 'enquiry';
      var entity_id = customer_id ? customer_id: enquiry_id;
      if(!entity_id) {
        crm.util.alert_error('invalid entity identifier');
        return;
      }



      var update_url = BASE_URL+"ajax_message/edit/"+status_id+"/"+entity_type + "/" +entity_id +"/"+id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });

});
</script>
