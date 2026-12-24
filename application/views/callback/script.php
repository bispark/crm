
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  init_callback_settings();
  init_edit_callback_note();

    /////////////////

});

function init_edit_callback_note() {
  $j('.edit_customer_or_enquiry_callback_note_btn').off('click');
  $j('body').on('click','.edit_customer_or_enquiry_callback_note_btn', function(event) {


    var edit_url = BASE_URL+"ajax_callback/edit_customer_or_enquiry_callback_note/<?=$tab_type?>";

    crm.util.close_all_dlgs();


    crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
    event.preventDefault();
  });




  $j('.update_customer_or_enquiry_callback_note_btn').off('click');
  $j('body').on('click','.update_customer_or_enquiry_callback_note_btn',function(event) {


    var update_url = BASE_URL+"ajax_callback/edit_customer_or_enquiry_callback_note/<?=$tab_type?>";
    crm.util.ajax_update('dlg', 'dlg_form', update_url,
        function() {
          window.location.href =CURRENT_URL;
        }
    );
    event.preventDefault();

  });
}

function init_callback_settings () {
  $j('body').on('click','.toggle_callback_settings',function(event) {
     var settings_key = $j(this).attr('value');


    var update_url = BASE_URL+"ajax_callback/toggle_callback_setting/";

      crm.util.ajax_exec('main',  update_url, {settings_key: settings_key},
          function(message) {
              window.location.href =CURRENT_URL;
          }
      );
  });

}

function show_customer_number_block() {
  var enquiry_id_block = document.getElementById('callback_note-enquiry-id-block');
  if(enquiry_id_block) {
    enquiry_id_block.style.display = "none";
  }
  var customer_number_block = document.getElementById('callback_note-customer-number-block');
  if(customer_number_block) {
      customer_number_block.style.display = "block";
  }
}

function show_enquiry_id_block() {
  var enquiry_id_block = document.getElementById('callback_note-enquiry-id-block');
  if(enquiry_id_block) {
    enquiry_id_block.style.display = "block";
  }
  var customer_number_block = document.getElementById('callback_note-customer-number-block');
  if(customer_number_block) {
      customer_number_block.style.display = "none";
  }

}
</script>
