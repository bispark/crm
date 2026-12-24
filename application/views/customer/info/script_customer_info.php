
<script>

var ORDER_VIEW_URL = "<?=isset($order_view_url) ? $order_view_url : ''?>";

var $j = jQuery.noConflict();
$j(document).ready(function() {


    $j('.edit_btn').off('click');
    $j('body').on('click','.edit_btn', function(event) {
      var customer_id = $j(this).attr("data-customer_id");


      var edit_url = BASE_URL+"ajax_customer_info/edit/"+customer_id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);

      event.preventDefault();
    });




    $j('.update_dlg_btn').off('click');
    $j('body').on('click','.update_dlg_btn',function(event) {
      var customer_id = $j(this).attr("data-customer_id");
      crm.util.block_div('crm_dlg');


      var update_url = BASE_URL+"ajax_customer_info/edit/"+customer_id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });

    ////////////////
    $j('.delete_linked_account_btn').off('click'); //not required as this one comes with page refresh
      $j('body').on('click','.delete_linked_account_btn', function(event) {
        var linked_account_id = $j(this).attr("data-linked_account_id");

        if(!linked_account_id) {
          crm.util.alert_error('invalid identifier');
          return;
        }
        var update_url = BASE_URL+"ajax_customer_info/delete_linked_account/";
        if(confirm ('Are you sure you want to proceed with this action?')) {
        crm.util.ajax_exec('main',  update_url, {id:linked_account_id},
            function(message) {

              window.location.href =CURRENT_URL;

            }
        );

      }

      event.preventDefault();
      });


    $j('.edit_linked_account_btn').off('click');
    $j('body').on('click','.edit_linked_account_btn', function(event) {
      var customer_id = $j(this).attr("data-customer_id");



      var edit_url = BASE_URL+"ajax_customer_info/edit_linked_account/"+customer_id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });

    $j('.update_linked_account_dlg_btn').off('click');
    $j('body').on('click','.update_linked_account_dlg_btn',function(event) {
      var customer_id = $j(this).attr("data-customer_id");


      var update_url = BASE_URL+"ajax_customer_info/edit_linked_account/"+customer_id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });



    ////////////////
    $j('.create_new_order_btn').off('click'); //not required as this one comes with page refresh
      $j('body').on('click','.create_new_order_btn', function(event) {
        var customer_id = $j(this).data("customer_id");

        if(!customer_id) {
          crm.util.alert_error('invalid customer identifier');
          return;
        }
        var update_url = BASE_URL+"ajax_customer_info/create_new_fixably_order/";
        crm.util.ajax_exec('main',  update_url, {customer_id:customer_id},
            function(order_id) {
              //console.log(order_id);

              if(order_id) {
                window.open(ORDER_VIEW_URL+order_id);
              }


            }
        );


      event.preventDefault();
      });




});
</script>
