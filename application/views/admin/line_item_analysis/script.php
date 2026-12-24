
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {





    $j('.edit_part_group_btn').off('click');
    $j('body').on('click','.edit_part_group_btn', function(event) {
        var id = $j(this).data('id');



      var edit_url = BASE_URL+"admin/ajax_part_group/edit_vehicle_types/"+id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });




    $j('.update_dlg_btn').off('click');
    $j('body').on('click','.update_dlg_btn',function(event) {
        var id = $j(this).data('id');


      var update_url = BASE_URL+"admin/ajax_part_group/edit_vehicle_types/"+id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });

});
</script>
