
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
      var update_url = BASE_URL+"ajax_chatgpt/delete/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(message) {

            window.location.href =CURRENT_URL;

          }
      );

    }

    event.preventDefault();
    });


    $j("body").on("click", ".copy_btn", function (e) {
        var id =  $j(this).data('chatgpt_query_id');

        var url = BASE_URL+"ajax_chatgpt/get_response/";
        crm.util.ajax_exec('main',  url, {id:id},
            function(value) {
              //console.log(value);
              navigator.clipboard.writeText(value);
            });
        event.preventDefault();
      });

});
</script>
