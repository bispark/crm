
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {


    $j('body').on('click','.refresh-shipments',function(event) {

      $j(".refresh-shipments").prop('disabled', true);
      $j("#response-text").html("");
      var url = BASE_URL+"ajax_collections/refresh_recent_shipments/";
      var ok_cb = function(message) {
        $j(".refresh-shipments").prop('disabled', false);
        if(message == 'refresh') {
          window.location.href =CURRENT_URL;
        }
        else {
          $j("#response-text").html(message);
        }
      };

      var error_cb = function(message) {
        $j(".refresh-shipments").prop('disabled', false);
        $j("#response-text").html(message);
      };

      crm.util.ajax_exec('main',  url, {},ok_cb, error_cb);

    });



    ///////////

    $j('.edit_btn').off('click');
    $j('body').on('click','.edit_btn', function(event) {
      var id = $j(this).data('spares_shipment_id');


      var edit_url = BASE_URL+"ajax_collections/edit_spares_shipment/"+id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);

      event.preventDefault();
    });




    $j('.update_dlg_btn').off('click');
    $j('body').on('click','.update_dlg_btn',function(event) {
      var id = $j(this).data('spares_shipment_id');


      var update_url = BASE_URL+"ajax_collections/edit_spares_shipment/"+id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =SPARES_SHIPMENT_UPDATE_URL;
          }
      );
      event.preventDefault();
    });

    ////////////////
    $j('.delete_btn').off('click'); //not required as this one comes with page refresh
      $j('body').on('click','.delete_btn', function(event) {
        var spares_shipment_id = $j(this).attr("data-spares_shipment_id");

        if(!spares_shipment_id) {
          crm.util.alert_error('invalid identifier');
          return;
        }
        var update_url = BASE_URL+"ajax_collections/delete_spares_shipment/";
        if(confirm ('Are you sure you want to proceed with this action?')) {
        crm.util.ajax_exec('main',  update_url, {id:spares_shipment_id},
            function(message) {

              window.location.href =CURRENT_URL;

            }
        );

      }

      event.preventDefault();
      });



});

</script>
