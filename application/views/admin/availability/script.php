
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  $j('.delete_btn').unbind('click'); //not required as this one comes with page refresh
    $j('.delete_btn').bind('click',function(event) {
      var id = $j(this).data('id');


      if(!id) {
        crm.util.alert_error('invalid availability identifier');
        return;
      }
      var update_url = BASE_URL+"admin/ajax_availability/delete/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(message) {

            window.location.href =CURRENT_URL;

          }
      );

    }

    event.preventDefault();
    });



    $j('.edit_availability_btn').off('click');
    $j('body').on('click','.edit_availability_btn', function(event) {
        var id = $j(this).data('id');
        var user_id = $j(this).data('user_id');
        if(!user_id) {
          crm.util.alert_error('invalid user identifier');
          return;
        }
        var default_date_ts = $j(this).data('default_date_ts');
        if(!default_date_ts) {
          default_date_ts = 0;
        }


      var edit_url = BASE_URL+"admin/ajax_availability/edit/"+user_id + '/' + default_date_ts +'/'+id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });




    $j('.update_dlg_btn').off('click');
    $j('body').on('click','.update_dlg_btn',function(event) {
        var id = $j(this).data('id');
        var user_id = $j(this).data('user_id');
        if(!user_id) {
          crm.util.alert_error('invalid user identifier');
          return;
        }

          var default_date_ts = $j(this).data('default_date_ts');
          if(!default_date_ts) {
            default_date_ts = 0;
          }


      var update_url = BASE_URL+"admin/ajax_availability/edit/"+user_id + '/'+default_date_ts + '/'+ id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });

     $j('body').on('change','input[type=radio][name=status_id]',function(event) {
       if(this.value == AVAILABILITIS_OTHER) {
         $j("#reason_txt_block").show();
       }
       else {
         $j("#reason_txt_block").hide();
       }

     });



});
</script>
