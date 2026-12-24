
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {
  init_confirm_all_unconfirmed();

  $j('.action_btn').unbind('click'); //not required as this one comes with page refresh
    $j('.action_btn').bind('click',function(event) {
      var id = $j(this).data('id');
      var action = $j(this).data('action');


      if(!id || !action) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var update_url = BASE_URL+"admin/ajax_insurance_quote/confirm_quote/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id, action:action},
          function(message) {

            window.location.href =CURRENT_URL;

          }
      );

    }

    event.preventDefault();
    });

    ///////

    $j('.delete_btn').unbind('click'); //not required as this one comes with page refresh
      $j('.delete_btn').bind('click',function(event) {
        var id = $j(this).data('id');


        if(!id) {
          crm.util.alert_error('invalid identifier');
          return;
        }
        var update_url = BASE_URL+"admin/ajax_insurance_quote/delete/";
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

function init_confirm_all_unconfirmed () {

  $j('#confirm_all_unconfirmed').bind('click',function(event) {

    var update_url = BASE_URL+"admin/ajax_insurance_quote/confirm_all_unconfirmed/";
  if(confirm ('Are you sure you want to proceed with this action?')) {
    crm.util.ajax_exec('main',  update_url, {},
        function(message) {
          window.location.href =CURRENT_URL;

        }
    );

  }

  event.preventDefault();
  });


}

</script>
