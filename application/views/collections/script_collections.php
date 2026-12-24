
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {


      $j('body').on('click','.crm_order_cbx',function(event) {
        var order_id = $j(this).val();

        var url = BASE_URL+"ajax_collections/toggle_collection_arranged/";
        var ok_cb = function(message) {
        };

        var error_cb = function(message) {
        };

        crm.util.ajax_exec('main',  url, {order_id:order_id},ok_cb, error_cb);

      });


            $j('.edit_internal_reference_btn').off('click');
            $j('body').on('click','.edit_internal_reference_btn', function(event) {
              var order_id = $j(this).data('order_id');


              var edit_url = BASE_URL+"ajax_collections/edit_internal_reference/"+order_id;

              crm.util.close_all_dlgs();

              crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);

              event.preventDefault();
            });




            $j('.update_dlg_btn_intgernal_reference').off('click');
            $j('body').on('click','.update_dlg_btn_intgernal_reference',function(event) {
              var order_id = $j(this).data('order_id');


              var update_url = BASE_URL+"ajax_collections/edit_internal_reference/"+order_id;
              crm.util.ajax_update('dlg', 'dlg_form', update_url,
                  function() {
                    window.location.href =CURRENT_URL;
                  }
              );
              event.preventDefault();
            });




});


function refresh_collection_table () {
  var exec_url = BASE_URL+"ajax_collections/get_collection_table_block/";
  //'none' to avoid loading indicator
  crm.util.ajax_exec('none',  exec_url, {},
      function(message) {
        $j("#collection_table_block").html(message);
      }
  );
}
</script>
