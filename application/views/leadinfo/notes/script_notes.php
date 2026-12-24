
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  $j('.delete_leadinfo_note_btn').off('click'); //not required as this one comes with page refresh
    $j('body').on('click', '.delete_leadinfo_note_btn', function(event) {
      var id = $j(this).attr("data-note_id");
      if(!id) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var update_url = BASE_URL+"ajax_leadinfo_note/delete/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(message) {
            window.location.href =CURRENT_URL;
          }
      );

    }

    event.preventDefault();
    });



    $j('.edit_leadinfo_note_btn').off('click');
    $j('body').on('click','.edit_leadinfo_note_btn', function(event) {
      var leadinfo_details_id = $j(this).attr("data-leadinfo_details_id");
      var id = $j(this).attr("data-note_id");

      var edit_url = BASE_URL+"ajax_leadinfo_note/edit/"+leadinfo_details_id+"/"+id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });




    $j('.update_leadinfo_note_dlg_btn').off('click');
    $j('body').on('click','.update_leadinfo_note_dlg_btn',function(event) {
      var leadinfo_details_id = $j(this).attr("data-leadinfo_details_id");
      var id = $j(this).attr("data-note_id");


      var update_url = BASE_URL+"ajax_leadinfo_note/edit/"+leadinfo_details_id+"/"+id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });

});
</script>
