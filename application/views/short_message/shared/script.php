
<script>

function encode_phone (str) {
  var uri_encoded = encodeURIComponent(str);
  return uri_encoded.replace(/\(/g, "%28").replace(/\)/g, "%29");

}



var $j = jQuery.noConflict();
$j(document).ready(function() {
  $j('#select_template').on('change', function() {

    var compose_to_phone = $j(this).data('compose-to-phone');
    if(!compose_to_phone) {
      compose_to_phone = '';
    }


    var template_id = $j(this).find(':selected').data('template-id') ;
    var message_type_id = $j(this).find(':selected').data('message-type-id') ;

    var url = BASE_URL+"ajax_short_message/load_template/" + message_type_id + "/" + template_id + "/" + encode_phone(compose_to_phone);

    crm.util.close_all_dlgs();

    crm.util.ajax_update('dlg', 'dlg_form', url, null, true);
    //clear selection
    $j(this).find(':selected').prop("selected", false);
    event.preventDefault();
  });

  $j('.delete_btn').off('click'); //not required as this one comes with page refresh
    $j('body').on('click', '.delete_btn', function(event) {
      var id = $j(this).data('message-id');


      if(!id) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var update_url = BASE_URL+"ajax_short_message/delete/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(message) {
            window.location.href =CURRENT_URL;
          }
      );

    }

    event.preventDefault();
    });



    $j('.edit_short_message_btn').off('click');
    $j('body').on('click','.edit_short_message_btn', function(event) {
      var id = $j(this).data('message-id');
      var compose_to_phone = $j(this).data('compose-to-phone');
      if(!compose_to_phone) {
        compose_to_phone = 'NONE';
      }

      var status_id = $j(this).data('status-id');
      if(!status_id) {
        status_id = 1;
      }

      var message_type_id = $j(this).data('message-type-id');
      if(!message_type_id) {
        alert('Invalid message type or the message type is not defined!');
        return;
      }
 //$j("#to_phone").trigger('blur');

      var edit_url = BASE_URL+"ajax_short_message/edit/" + message_type_id + "/" + status_id+"/"+ encode_phone(compose_to_phone) +"/"+id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });




    $j('.update_short_message_dlg_btn').off('click');
    $j('body').on('click','.update_short_message_dlg_btn',function(event) {

      var id = $j(this).data('message-id');
      var compose_to_phone = $j(this).data('compose-to-phone');
      if(!compose_to_phone) {
        compose_to_phone = 'NONE';
      }

      var status_id = $j(this).data('status-id');
      if(!status_id) {
        status_id = 1;
      }

      var message_type_id = $j(this).data('message-type-id');
      if(!message_type_id) {
        alert('Invalid message type or the message type is not defined!');
        return;
      }




      var update_url = BASE_URL+"ajax_short_message/edit/" + message_type_id + "/" + status_id+"/"+ encode_phone(compose_to_phone) +"/"+id;

      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            //window.location.href =CURRENT_URL;
            window.location.href = get_folder_url(status_id, message_type_id);
          }
      );
      event.preventDefault();
    });


    $j('body').on('click','.delete_sm_attachment_btn',function(event) {

      var id = $j(this).data('short_message_attachment_id');

      if(!id ) {
        crm.util.alert_error('invalid identifiers');
        return;
      }

      var update_url = BASE_URL+"ajax_short_message/delete_short_message_attachment/";

      if(confirm ('Are you sure you want to proceed with this action?')) {
        crm.util.ajax_exec('main',  update_url, {id: id},
            function(message) {
              //alert(message);
              if(message) {
                $j("#upload_block").html(message);
              }

            }
        );

      }

    });

});


function get_folder_url (status_id, message_type_id) {
	return "<?=site_url('short_message/index/')?>"+status_id + "/" + message_type_id;
}
</script>
