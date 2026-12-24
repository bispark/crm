
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {



    $j('body').on('click','.refresh-call-logs',function(event) {

      $j(".refresh-call-logs").prop('disabled', true);
      $j("#response-text").html("");
      var url = BASE_URL+"ajax_call_log/refresh/";
      var refresh_ids = $j("#refresh_ids").html();
      //alert(refresh_ids);
      var args = {ids_str:refresh_ids};
      var ok_cb = function(message) {
        $j(".refresh-call-logs").prop('disabled', false);
        if(message == 'refresh') {
          window.location.href =CURRENT_URL;
        }
        else {
          $j("#response-text").html(message);
        }
      };

      var error_cb = function(message) {
        $j(".refresh-call-logs").prop('disabled', false);
        $j("#response-text").html('<div class="alert alert-danger alert-dismissible  fade show" >'
        + message
         + '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
      };

      crm.util.ajax_exec('main',  url, args,ok_cb, error_cb);

    });



    ///////////

    $j('.delete_btn').off('click'); //not required as this one comes with page refresh
      $j('body').on('click','.delete_btn', function(event) {
        var id = $j(this).data('id');


        if(!id) {
          crm.util.alert_error('invalid identifier');
          return;
        }
        var update_url = BASE_URL+"ajax_call_log/delete/";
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
