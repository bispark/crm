<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {
    $j('.activity_cbx').off('click');
    $j('body').on('click','.activity_cbx',function(event) {
      var page_view_id = $j(this).attr('value');



      var update_url = BASE_URL+"ajax_leadinfo_page_view/toggle_page_view_review/";
      crm.util.ajax_exec('main',  update_url, {id:page_view_id},
          function(message) {}
      );


    //  event.preventDefault();
    });


    $j('.delete_page_view_btn').off('click'); //not required as this one comes with page refresh
      $j('body').on('click','.delete_page_view_btn', function(event) {
        var page_view_id = $j(this).attr("data-page_view_id");

        if(!page_view_id) {
          crm.util.alert_error('invalid identifier');
          return;
        }
        var update_url = BASE_URL+"ajax_leadinfo_page_view/delete/";
        if(confirm ('Are you sure you want to proceed with this action?')) {
        crm.util.ajax_exec('main',  update_url, {id:page_view_id},
            function(message) {

              window.location.href =CURRENT_URL;

            }
        );

      }

      event.preventDefault();
      });

});
</script>
