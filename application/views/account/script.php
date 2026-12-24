<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {


  $j("a.delete_btn").on("click", function (e) {
      var update_url = BASE_URL+"ajax_account/delete_avatar/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {},
          function(message) {

            window.location.href =CURRENT_URL;

          }
      );

    }

    event.preventDefault();
    });
  });


</script>
