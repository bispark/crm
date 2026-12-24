
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  $j('.delete_enquiry_note_btn').off('click'); //not required as this one comes with page refresh
    $j('body').on('click', '.delete_enquiry_note_btn', function(event) {
      var id = $j(this).attr("data-note_id");
      if(!id) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var update_url = BASE_URL+"ajax_enquiry_note/delete/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(message) {
            window.location.href =CURRENT_URL;
          }
      );

    }

    event.preventDefault();
    });



    $j('.edit_enquiry_note_btn').off('click');
    $j('body').on('click','.edit_enquiry_note_btn', function(event) {
      var enquiry_id = $j(this).attr("data-enquiry_id");
      var id = $j(this).attr("data-note_id");

      var edit_url = BASE_URL+"ajax_enquiry_note/edit/"+enquiry_id+"/"+id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });




    $j('.update_enquiry_note_dlg_btn').off('click');
    $j('body').on('click','.update_enquiry_note_dlg_btn',function(event) {
      var enquiry_id = $j(this).attr("data-enquiry_id");
      var id = $j(this).attr("data-note_id");


      var update_url = BASE_URL+"ajax_enquiry_note/edit/"+enquiry_id+"/"+id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });

});
</script>
