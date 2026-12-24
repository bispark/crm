
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  $j('.delete_worksheet_btn').unbind('click'); //not required as this one comes with page refresh
    $j('.delete_worksheet_btn').bind('click',function(event) {
      var id = $j(this).data('id');


      if(!id) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var update_url = BASE_URL+"admin/ajax_worksheet/delete/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(message) {

            window.location.href =CURRENT_URL;

          }
      );

    }

    event.preventDefault();
    });



});
</script>
