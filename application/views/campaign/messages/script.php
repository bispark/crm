
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {



    $j('.edit_emails_btn').off('click');
    $j('body').on('click','.edit_emails_btn', function(event) {
      var campaign_id = $j(this).data("campaign_id");



      var edit_url = BASE_URL+"ajax_campaign_message/edit_emails/"+campaign_id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });

    $j('.update_emails_btn').off('click');
    $j('body').on('click','.update_emails_btn',function(event) {
      var campaign_id = $j(this).data("campaign_id");


      var update_url = BASE_URL+"ajax_campaign_message/edit_emails/"+campaign_id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });


    $j('.delete_btn').off('click'); //not required as this one comes with page refresh
      $j('body').on('click','.delete_btn', function(event) {
        var message_id = $j(this).data("id");

        if(!message_id) {
          crm.util.alert_error('invalid identifier');
          return;
        }
        var update_url = BASE_URL+"ajax_campaign_message/delete/";
        if(confirm ('Are you sure you want to proceed with this action?')) {
        crm.util.ajax_exec('main',  update_url, {id:message_id},
            function(message) {

              window.location.href =CURRENT_URL;

            }
        );

      }

      event.preventDefault();
      });

});
</script>
