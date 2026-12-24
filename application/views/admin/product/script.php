
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  $j('.delete_product_btn').unbind('click'); //not required as this one comes with page refresh
    $j('.delete_product_btn').bind('click',function(event) {
      var id = $j(this).data('id');


      if(!id) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var update_url = BASE_URL+"admin/ajax_product/delete/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(message) {

            window.location.href =CURRENT_URL;

          }
      );

    }

    event.preventDefault();
    });



    $j('.edit_product_btn').off('click');
    $j('body').on('click','.edit_product_btn', function(event) {
      var id = $j(this).data('id');
      var edit_url = BASE_URL+"admin/ajax_product/edit/"+id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });




    $j('.update_product_dlg_btn').off('click');
    $j('body').on('click','.update_product_dlg_btn',function(event) {
      var id = $j(this).data('id');


      var update_url = BASE_URL+"admin/ajax_product/edit/"+id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });

});

function vehicle_type_and_sequence_hint(part_number) {
  var exec_url = BASE_URL+"admin/ajax_product/get_product_sequence_and_vehicle_type/";
  crm.util.ajax_exec('main',  exec_url, {part_number:part_number},
      function(message) {
          var o = JSON.parse(message);
          $j("#info_sequence").html(o.sequence_hint ? o.sequence_hint : '');
          $j("#vehicle_type_label").html(o.vehicle_type ? o.vehicle_type : '');

      }
  );
}
</script>
