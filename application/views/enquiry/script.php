
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  init_enquiry_completion_status_filters();

  $j('.delete_enquiry_btn').unbind('click'); //not required as this one comes with page refresh
    $j('.delete_enquiry_btn').bind('click',function(event) {
      var id = $j(this).data('id');
      if(!id) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var update_url = BASE_URL+"ajax_enquiry/delete/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(message) {

            window.location.href =CURRENT_URL;

          }
      );

    }

    event.preventDefault();
    });



    $j('.edit_enquiry_btn').off('click');
    $j('body').on('click','.edit_enquiry_btn', function(event) {

      var id = $j(this).data('id');
      var edit_url = BASE_URL+"ajax_enquiry/edit/"+id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });




    $j('.update_enquriy_dlg_btn').off('click');
    $j('body').on('click','.update_enquriy_dlg_btn',function(event) {

      var id = $j(this).data('id');

      var update_url = BASE_URL+"ajax_enquiry/edit/"+id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });

});


function init_enquiry_completion_status_filters () {
  $j('body').on('click','[name=enquiry_completion_status]',function(event) {
     var completion_status_filter = $j(this).attr('value');

    var update_url = BASE_URL+"ajax_enquiry/set_enquiry_completion_status_filter/";

      crm.util.ajax_exec('main',  update_url, {'completion_status_filter':completion_status_filter},
          function(message) {
              window.location.href =CURRENT_URL;
          }
      );
  });


}



</script>
