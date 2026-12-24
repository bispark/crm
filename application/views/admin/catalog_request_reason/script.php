
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  $j('.catalog_request_reason_delete_btn').off('click'); //not required as this one comes with page refresh
    $j('body').on('click','.catalog_request_reason_delete_btn', function(event) {
      var id = $j(this).data('id');


      if(!id) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var delete_url = BASE_URL+"admin/catalog_request_reason/delete/"+id;
    if(confirm ('Are you sure you want to proceed with this action?')) {
      window.location.href =delete_url;

    }

    event.preventDefault();
    });




});
</script>
