
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  $j('.delete_btn').off('click'); //not required as this one comes with page refresh
    $j('body').on('click','.delete_btn', function(event) {
      var btn_id = $j(this).attr('id');

      var id = btn_id ? btn_id.replace("delete_btn_", "") : '';
      if(!id) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var delete_url = BASE_URL+"admin/callback_result_tag/delete/"+id;
    if(confirm ('Are you sure you want to proceed with this action?')) {
      window.location.href =delete_url;

    }

    event.preventDefault();
    });




});
</script>
