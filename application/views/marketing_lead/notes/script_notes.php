
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  $j('.delete_marketing_lead_note_btn').off('click'); //not required as this one comes with page refresh
    $j('body').on('click', '.delete_marketing_lead_note_btn', function(event) {
      var id = $j(this).attr("data-note_id");
      if(!id) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var update_url = BASE_URL+"ajax_marketing_lead_note/delete/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(message) {
            window.location.href =CURRENT_URL;
          }
      );

    }

    event.preventDefault();
    });



    $j('.edit_marketing_lead_note_btn').off('click');
    $j('body').on('click','.edit_marketing_lead_note_btn', function(event) {
      var marketing_lead_id = $j(this).attr("data-marketing_lead_id");
      var id = $j(this).attr("data-note_id");

      var edit_url = BASE_URL+"ajax_marketing_lead_note/edit/"+marketing_lead_id+"/"+id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });




    $j('.update_marketing_lead_note_dlg_btn').off('click');
    $j('body').on('click','.update_marketing_lead_note_dlg_btn',function(event) {
      var marketing_lead_id = $j(this).attr("data-marketing_lead_id");
      var id = $j(this).attr("data-note_id");


      var update_url = BASE_URL+"ajax_marketing_lead_note/edit/"+marketing_lead_id+"/"+id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });

});
</script>
