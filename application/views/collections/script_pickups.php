
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {



      $j('.edit_btn_pickup').off('click');
      $j('body').on('click','.edit_btn_pickup', function(event) {
        var order_id = $j(this).data('order_id');
        var id = $j(this).data('id');


        var edit_url = BASE_URL+"ajax_collections/edit_pickup/"+id;
        if(order_id) {
          edit_url = BASE_URL+"ajax_collections/edit_pickup_for_order_id/"+order_id;
        }

        crm.util.close_all_dlgs();

        crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);

        event.preventDefault();
      });




      $j('.update_dlg_btn_pickup').off('click');
      $j('body').on('click','.update_dlg_btn_pickup',function(event) {
        var id = $j(this).data('id');


        var update_url = BASE_URL+"ajax_collections/edit_pickup/"+id;
        crm.util.ajax_update('dlg', 'dlg_form', update_url,
            function() {
              window.location.href =PICKUPS_UPDATE_URL;
            }
        );
        event.preventDefault();
      });

      $j('.delete_btn_pickup').off('click'); //not required as this one comes with page refresh
        $j('body').on('click','.delete_btn_pickup', function(event) {
          var id = $j(this).data("id");

          if(!id) {
            crm.util.alert_error('invalid identifier');
            return;
          }
          var update_url = BASE_URL+"ajax_collections/delete_pickup/";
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

function get_address_details_for_order_id(order_id) {
  var url = BASE_URL+"ajax_collections/get_address_details_for_order_id/";

  crm.util.ajax_exec('main',  url, {order_id:order_id},
      function(message) {
          //console.log(message);
          var o = JSON.parse(message);
        //  console.log(o);
          $j("#phone").val(o.phone ? o.phone : '');
          $j("#company").val(o.company ? o.company : '');
          $j("#contact_name").val(o.contact_name ? o.contact_name : '');
          $j("#address1").val(o.address1 ? o.address1 : '');
          $j("#address2").val(o.address2 ? o.address2 : '');
          $j("#city").val(o.city ? o.city : '');
          $j("#state").val(o.state ? o.state : '');
          $j("#postcode").val(o.postcode ? o.postcode : '');
          $j("#collection_reference").val(order_id);

      }
  );

}
</script>
