
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  $j('.delete_contact_btn').unbind('click'); //not required as this one comes with page refresh
    $j('.delete_contact_btn').bind('click',function(event) {
      var id = $j(this).data('id');


      if(!id) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var update_url = BASE_URL+"ajax_contact/delete/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(message) {

            window.location.href =CURRENT_URL;

          }
      );

    }

    event.preventDefault();
    });



    $j('.edit_contact_btn').off('click');
    $j('body').on('click','.edit_contact_btn', function(event) {
      var id = $j(this).data('id');

      var phone = $j(this).data('phone');
      phone = phone ? phone+"": ""; //convert to string


      var edit_url = BASE_URL+"ajax_contact/edit/"+id;
      if(phone) {
        //remove disallowed character
        phone = phone.replace("+", 'plus');
        edit_url = BASE_URL+"ajax_contact/add_new_contact_with_phone/"+phone;
      }

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });




    $j('.update_contact_dlg_btn').off('click');
    $j('body').on('click','.update_contact_dlg_btn',function(event) {
      var id = $j(this).data('id');


      var update_url = BASE_URL+"ajax_contact/edit/"+id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });

});
</script>
