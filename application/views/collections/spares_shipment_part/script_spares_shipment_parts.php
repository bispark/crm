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
      var update_url = BASE_URL+"ajax_collections/delete_spares_shipment_part/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(message) {

            window.location.href =CURRENT_URL;

          }
      );

    }

    event.preventDefault();
    });

    $j('.edit_btn').off('click');
    $j('body').on('click','.edit_btn', function(event) {
      var spares_shipment_id = $j(this).data('spares_shipment_id');
      var id = $j(this).data('id');

      if(!spares_shipment_id) {
        crm.util.alert_error('invalid spares shipment identifier');
        return;
      }


      var edit_url = BASE_URL+"ajax_collections/edit_spares_shipment_part/" + spares_shipment_id+'/'+id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });




    $j('.update_spares_shipment_part_dlg_btn').off('click');
    $j('body').on('click','.update_spares_shipment_part_dlg_btn',function(event) {
      var spares_shipment_id = $j(this).data('spares_shipment_id');
      var id = $j(this).data('id');

      if(!spares_shipment_id) {
        crm.util.alert_error('invalid spares shipment identifier');
        return;
      }



      var update_url = BASE_URL+"ajax_collections/edit_spares_shipment_part/" + spares_shipment_id+'/'+id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });



});

</script>
