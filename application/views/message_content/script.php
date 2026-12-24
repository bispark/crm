
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  $j('.delete_btn').unbind('click'); //not required as this one comes with page refresh
    $j('.delete_btn').bind('click',function(event) {
      var id = $j(this).data('id');


      if(!id) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var update_url = BASE_URL+"ajax_message_content/delete/";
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
      var id = $j(this).data('id');

      var edit_url = BASE_URL+"ajax_message_content/edit/"+id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });




    $j('.update_dlg_btn').off('click');
    $j('body').on('click','.update_dlg_btn',function(event) {
      var id = $j(this).data('id');

      var update_url = BASE_URL+"ajax_message_content/edit/"+id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });

    $j("body").on("click", ".copy_btn", function (e) {
        var id =  $j(this).data('message_content_id');
        var url = BASE_URL+"ajax_message_content/get_content/";
        crm.util.ajax_exec('main',  url, {id:id},
            function(value) {
              //console.log(value);
              navigator.clipboard.writeText(value);
            });
        event.preventDefault();
      });

});
</script>
