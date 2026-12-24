
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  $j('body').on('click','.crm_core_product_cbx',function(event) {
  	var core_product_id = $j(this).val();

  	var url = BASE_URL+"ajax_core_product/toggle_core_product_completed/";
  	var ok_cb = function(message) {
      window.location.href =CURRENT_URL;
  	};

  	var error_cb = function(message) {
        crm.util.alert_error(message);
  	};

  	crm.util.ajax_exec('main',  url, {core_product_id:core_product_id},ok_cb, error_cb);

  });


  init_show_hide_filter('show_completed');
  init_core_product_edit();
  init_assign_job_ber();

  $j('.delete_btn').unbind('click'); //not required as this one comes with page refresh
    $j('.delete_btn').bind('click',function(event) {
      var id = $j(this).data('id');


      if(!id) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var update_url = BASE_URL+"ajax_core_product/delete/";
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

function init_core_product_edit() {

  $j('.edit_btn').off('click');
  $j('body').on('click','.edit_btn', function(event) {
    var id = $j(this).data('id');



    var edit_url = BASE_URL+"ajax_core_product/edit/"+id;

    crm.util.close_all_dlgs();

    crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
    event.preventDefault();
  });




  $j('.update_core_product_dlg_btn').off('click');
  $j('body').on('click','.update_core_product_dlg_btn',function(event) {
    var id = $j(this).data('id');


    var update_url = BASE_URL+"ajax_core_product/edit/"+id;
    crm.util.ajax_update('dlg', 'dlg_form', update_url,
        function() {
        //  alert("+++++")
          window.location.href =CURRENT_URL;
        }
    );
    event.preventDefault();
  });

}
function init_assign_job_ber() {

  $j('.edit_job_ber_btn').off('click');
  $j('body').on('click','.edit_job_ber_btn', function(event) {
    var id = $j(this).data('id');



    var edit_url = BASE_URL+"ajax_core_product/edit_job_ber/"+id;

    crm.util.close_all_dlgs();

    crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
    event.preventDefault();
  });




  $j('.update_job_ber_dlg_btn').off('click');
  $j('body').on('click','.update_job_ber_dlg_btn',function(event) {
    var id = $j(this).data('id');


    var update_url = BASE_URL+"ajax_core_product/edit_job_ber/"+id;
    crm.util.ajax_update('dlg', 'dlg_form', update_url,
        function() {
          window.location.href =CURRENT_URL;
        }
    );
    event.preventDefault();
  });
}

function init_show_hide_filter (cbx_id) {
  $j('body').on('click','#'+cbx_id,function(event) {
     var session_key = $j(this).attr('value');
    // alert(session_key);
    var update_url = BASE_URL+"ajax_core_product/toggle_show_hide_filter/";

      crm.util.ajax_exec('main',  update_url, {'session_key':session_key},
          function(message) {
              window.location.href =CURRENT_URL;
          }
      );
  });


}
</script>
