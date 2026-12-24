
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {



    $j('.crm_customer_cbx').off('click');
    $j('body').on('click','.crm_customer_cbx',function(event) {
      var customer_id = $j(this).attr('value');



      var update_url = BASE_URL+"admin/ajax_setting/toggle_customer_exclude/";
      crm.util.ajax_exec('main',  update_url, {customer_id:customer_id},
          function(message) {}
      );


    //  event.preventDefault();
    });

    $j('.crm_order_item_cbx').off('click');
    $j('body').on('click','.crm_order_item_cbx',function(event) {
      var order_item_id = $j(this).attr('value');



      var update_url = BASE_URL+"admin/ajax_setting/toggle_order_item_exclude/";
      crm.util.ajax_exec('main',  update_url, {item_id:order_item_id},
          function(message) {}
      );


    });

    $j('.crm_parts_cbx').off('click');
    $j('body').on('click','.crm_parts_cbx',function(event) {
      var part_number = $j(this).attr('value');



      var update_url = BASE_URL+"admin/ajax_setting/toggle_part_number_exclude/";
      crm.util.ajax_exec('main',  update_url, {part_number:part_number},
          function(message) {}
      );


    });

    $j('.crm_tracking_number_cbx').off('click');
    $j('body').on('click','.crm_tracking_number_cbx',function(event) {
      var tracking_number = $j(this).attr('value');



      var update_url = BASE_URL+"admin/ajax_setting/toggle_tracking_number_exclude/";
      crm.util.ajax_exec('main',  update_url, {tracking_number:tracking_number},
          function(message) {}
      );


    });

    $j('body').on('click','.refresh-crm',function(event) {
      var time_in_hours = $j("#time_in_hours").val();
      var refresh_type = $j('[name="refresh_type"]:checked').val();

      if(time_in_hours < 0 || time_in_hours > 120) {
        alert("Duration (hours) should be positive, can not exceed 120.");
        return;
      }
      $j(".refresh-crm").prop('disabled', true);
    //  $j("#response-text").html("");
      var url = BASE_URL+"admin/ajax_setting/refresh_crm/"+time_in_hours + '/'+refresh_type;


    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  url, {},
          function(message) {
            window.location.href =CURRENT_URL;
          }
      );

    }




    });

});
</script>
