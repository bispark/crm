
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
      var update_url = BASE_URL+"admin/ajax_core_product_group/delete/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(message) {

            window.location.href =CURRENT_URL;

          }
      );

    }

    event.preventDefault();
    });



    $j('.edit_core_product_group_btn').off('click');
    $j('body').on('click','.edit_core_product_group_btn', function(event) {
        var id = $j(this).data('id');



      var edit_url = BASE_URL+"admin/ajax_core_product_group/edit/"+id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });




    $j('.update_dlg_btn').off('click');
    $j('body').on('click','.update_dlg_btn',function(event) {
        var id = $j(this).data('id');


      var update_url = BASE_URL+"admin/ajax_core_product_group/edit/"+id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });

});
</script>
