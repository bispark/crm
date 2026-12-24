
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {
    $j('.activity_cbx').off('click');
    $j('body').on('click','.activity_cbx',function(event) {
      var page_id = $j(this).attr('value');



      var update_url = BASE_URL+"ajax_session_page/toggle_activity_review/";
      crm.util.ajax_exec('main',  update_url, {id:page_id},
          function(message) {}
      );


    //  event.preventDefault();
    });


    $j('.delete_session_page_btn').off('click'); //not required as this one comes with page refresh
      $j('body').on('click','.delete_session_page_btn', function(event) {
        var page_id = $j(this).attr("data-session_page_id");

        if(!page_id) {
          crm.util.alert_error('invalid identifier');
          return;
        }
        var update_url = BASE_URL+"ajax_session_page/delete/";
        if(confirm ('Are you sure you want to proceed with this action?')) {
        crm.util.ajax_exec('main',  update_url, {id:page_id},
            function(message) {

              window.location.href =CURRENT_URL;

            }
        );

      }

      event.preventDefault();
      });

});
</script>
