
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
      var update_url = BASE_URL+"admin/ajax_label_template/delete/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(message) {

            window.location.href =CURRENT_URL;

          }
      );

    }

    event.preventDefault();
    });



    init_single_label_template();
    init_bulk_label_template();

});

function init_single_label_template() {
  $j('.edit_btn').off('click');
  $j('body').on('click','.edit_btn', function(event) {
    var id = $j(this).data('id');


    var edit_url = BASE_URL+"admin/ajax_label_template/edit/"+id;

    crm.util.close_all_dlgs();

    crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
    event.preventDefault();
  });




  $j('.update_dlg_btn').off('click');
  $j('body').on('click','.update_dlg_btn',function(event) {
    var id = $j(this).data('id');

    var update_url = BASE_URL+"admin/ajax_label_template/edit/"+id;
    crm.util.ajax_update('dlg', 'dlg_form', update_url,
        function() {
          window.location.href =CURRENT_URL;
        }
    );
    event.preventDefault();
  });
}

function init_bulk_label_template() {
  $j('.edit_btn_bulk').off('click');
  $j('body').on('click','.edit_btn_bulk', function(event) {

    var edit_url = BASE_URL+"admin/ajax_label_template/edit_bulk/";

    crm.util.close_all_dlgs();

    crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
    event.preventDefault();
  });




  $j('.update_dlg_btn_bulk').off('click');
  $j('body').on('click','.update_dlg_btn_bulk',function(event) {

    var update_url = BASE_URL+"admin/ajax_label_template/edit_bulk/";
    crm.util.ajax_update('dlg', 'dlg_form', update_url,
        function() {
          window.location.href =CURRENT_URL;
        }
    );
    event.preventDefault();
  });
}

function update_product_name(part_number) {
  var update_url = BASE_URL+"admin/ajax_label_template/get_product_name/";
  crm.util.ajax_exec('main',  update_url, {part_number:part_number},
    function(product_name) {
      $j("#product_name").val(product_name);
    }
  );
}


function update_product_name_bulk(part_number_pattern) {
  var update_url = BASE_URL+"admin/ajax_label_template/get_product_name_bulk/";
  crm.util.ajax_exec('main',  update_url, {part_number_pattern:part_number_pattern},
    function(option_block) {
      $j("#product_name_with_part_number").html(option_block);
    }
  );
}

function invalid_part_number_cb() {
  $j("#product_name_with_part_number").html('');
}

</script>
